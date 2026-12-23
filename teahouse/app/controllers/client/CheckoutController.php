<?php
class CheckoutController extends Controller
{
    /** Form thông tin nhận hàng (điền sẵn từ tài khoản). */
    public function index(): void
    {
        $user = $this->requireCustomer();
        $items = Cart::items();
        foreach (Cart::notices() as $notice) {
            flash('warning', $notice);
        }
        if (!$items) {
            flash('warning', 'Giỏ hàng đang trống, hãy chọn đồ uống trước khi đặt hàng.');
            redirect(url('menu'));
        }
        $summary = Cart::summary($items);
        if ($summary['voucher_error']) {
            flash('warning', $summary['voucher_error']);
        }
        $this->render('checkout/index', [
            'title'   => 'Đặt hàng',
            'user'    => $user,
            'items'   => $items,
            'summary' => $summary,
        ]);
    }

    /** Kiểm tra dữ liệu, tính lại giá phía máy chủ và tạo đơn "Chờ xác nhận". */
    public function place(): void
    {
        $this->requirePost();
        $user = $this->requireCustomer();

        $info = [
            'receiver_name'  => post_str('receiver_name'),
            'receiver_phone' => normalize_phone(post_str('receiver_phone')),
            'address'        => post_str('address'),
            'note'           => post_str('note'),
            'payment_method' => post_int('payment_method'),
        ];
        $items = Cart::items();
        $notices = Cart::notices();
        if ($notices) {
            foreach ($notices as $notice) {
                flash('warning', $notice);
            }
            with_input([], $info);
            redirect(url('checkout'));
        }
        if (!$items) {
            flash('warning', 'Giỏ hàng đang trống.');
            redirect(url('menu'));
        }

        $errors = [];
        if ($info['receiver_name'] === '') {
            $errors['receiver_name'] = 'Vui lòng nhập tên người nhận.';
        } elseif (mb_strlen($info['receiver_name']) > 100) {
            $errors['receiver_name'] = 'Tên người nhận tối đa 100 ký tự.';
        }
        if ($info['receiver_phone'] === '') {
            $errors['receiver_phone'] = 'Vui lòng nhập số điện thoại người nhận.';
        } elseif (!valid_phone($info['receiver_phone'])) {
            $errors['receiver_phone'] = 'Số điện thoại không hợp lệ (gồm 10 chữ số, bắt đầu bằng 0).';
        }
        if ($info['address'] === '') {
            $errors['address'] = 'Vui lòng nhập địa chỉ giao hàng.';
        } elseif (mb_strlen($info['address']) > 255) {
            $errors['address'] = 'Địa chỉ tối đa 255 ký tự.';
        }
        if (mb_strlen($info['note']) > 200) {
            $errors['note'] = 'Ghi chú tối đa 200 ký tự.';
        }
        if (!isset(PAYMENT_METHODS[$info['payment_method']])) {
            $errors['payment_method'] = 'Vui lòng chọn phương thức thanh toán.';
        }
        if ($errors) {
            with_input($errors, $info);
            flash('error', 'Vui lòng kiểm tra lại các thông tin được đánh dấu.');
            redirect(url('checkout'));
        }

        $summary = Cart::summary($items);
        if ($summary['voucher_error']) {
            flash('warning', $summary['voucher_error']);
            with_input([], $info);
            redirect(url('checkout'));
        }
        // Tổng tiền khách nhìn thấy khi bấm đặt hàng phải khớp với giá tính lại từ CSDL
        $expected = post_int('expected_total', -1);
        if ($expected !== -1 && $expected !== $summary['total']) {
            flash('warning', 'Giá một số đồ uống vừa được cập nhật. Vui lòng kiểm tra lại tổng tiền trước khi xác nhận.');
            with_input([], $info);
            redirect(url('checkout'));
        }

        try {
            $orderId = Order::place((int) $user['id'], $info, $items, $summary);
        } catch (DomainException $e) {
            unset($_SESSION['cart_voucher']);
            flash('error', $e->getMessage() . ' Mã giảm giá đã được gỡ, vui lòng kiểm tra lại đơn hàng.');
            with_input([], $info);
            redirect(url('checkout'));
        }
        Cart::clear();

        if ($info['payment_method'] === 2) {
            redirect(url('payment', ['id' => $orderId]));
        }
        redirect(url('order-success', ['id' => $orderId]));
    }

    /** Trang thanh toán chuyển khoản / ví điện tử (mô phỏng hệ thống thanh toán). */
    public function payment(): void
    {
        $user = $this->requireCustomer();
        $order = Order::findForUser(get_int('id'), (int) $user['id']);
        if (!$order) {
            $this->notFound();
        }
        if (!$this->awaitingPayment($order)) {
            redirect(url('order', ['id' => $order['id']]));
        }
        $this->render('checkout/payment', ['title' => 'Thanh toán đơn hàng', 'order' => $order], 'gateway');
    }

    /** Kết quả giao dịch do hệ thống thanh toán phản hồi về. */
    public function paymentResult(): void
    {
        $this->requirePost();
        $user = $this->requireCustomer();
        $order = Order::findForUser(post_int('order_id'), (int) $user['id']);
        if (!$order) {
            $this->notFound();
        }
        if (!$this->awaitingPayment($order)) {
            redirect(url('order', ['id' => $order['id']]));
        }
        if (post_str('result') === 'success') {
            Order::markPaid((int) $order['id']);
            flash('success', 'Thanh toán thành công! Giao dịch cho đơn #' . order_code((int) $order['id']) . ' đã được ghi nhận.');
            redirect(url('order-success', ['id' => $order['id']]));
        }
        flash('error', 'Giao dịch chưa thành công. Đơn hàng vẫn được giữ ở trạng thái "Chờ xác nhận", bạn có thể thanh toán lại trong chi tiết đơn hàng.');
        redirect(url('order', ['id' => $order['id']]));
    }

    public function success(): void
    {
        $user = $this->requireCustomer();
        $order = Order::findForUser(get_int('id'), (int) $user['id']);
        if (!$order) {
            $this->notFound();
        }
        $this->render('checkout/success', [
            'title' => 'Đặt hàng thành công',
            'order' => $order,
            'items' => Order::items((int) $order['id']),
        ]);
    }

    private function awaitingPayment(array $order): bool
    {
        return (int) $order['payment_method'] === 2
            && (int) $order['payment_status'] === 0
            && (int) $order['status'] === 0;
    }
}
