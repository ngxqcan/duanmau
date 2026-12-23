<?php
class OrderController extends Controller
{
    /** Theo dõi đơn đang xử lý + lịch sử đơn hàng. */
    public function index(): void
    {
        $user = $this->requireCustomer();
        $statusParam = get_str('status');
        $status = $statusParam !== '' && ctype_digit($statusParam) && isset(ORDER_STATUS[(int) $statusParam])
            ? (int) $statusParam : null;
        $tracking = Order::latestActiveForUser((int) $user['id']);

        $this->render('order/index', [
            'title'         => 'Đơn hàng của tôi',
            'user'          => $user,
            'orders'        => Order::forUser((int) $user['id'], $status),
            'status'        => $status,
            'tracking'      => $tracking,
            'trackingItems' => $tracking ? Order::items((int) $tracking['id']) : [],
            'reviewed'      => Review::reviewedProductIds((int) $user['id']),
        ]);
    }

    public function detail(): void
    {
        $user = $this->requireCustomer();
        $order = Order::findForUser(get_int('id'), (int) $user['id']);
        if (!$order) {
            $this->notFound();
        }
        $this->render('order/detail', [
            'title'    => 'Đơn hàng #' . order_code((int) $order['id']),
            'user'     => $user,
            'order'    => $order,
            'items'    => Order::items((int) $order['id']),
            'reviewed' => Review::reviewedProductIds((int) $user['id']),
        ]);
    }

    /** Khách chỉ hủy được đơn đang "Chờ xác nhận". */
    public function cancel(): void
    {
        $this->requirePost();
        $user = $this->requireCustomer();
        $id = post_int('order_id');
        if (Order::cancelByCustomer($id, (int) $user['id'])) {
            flash('success', 'Đã hủy đơn hàng #' . order_code($id) . '.');
        } else {
            flash('error', 'Không thể hủy đơn #' . order_code($id) . ': chỉ hủy được đơn đang ở trạng thái "Chờ xác nhận".');
        }
        redirect(url('order', ['id' => $id]));
    }

    /** Đặt lại nhanh: đưa các ly của đơn cũ vào giỏ (giá tính theo thời điểm hiện tại). */
    public function reorder(): void
    {
        $this->requirePost();
        $user = $this->requireCustomer();
        $order = Order::findForUser(post_int('order_id'), (int) $user['id']);
        if (!$order) {
            $this->notFound();
        }
        $sizes = Size::map();
        $toppings = Topping::map();
        $added = 0;
        $skipped = 0;
        foreach (Order::items((int) $order['id']) as $item) {
            $toppingIds = array_map(fn($t) => (int) $t['topping_id'], $item['toppings']);
            $ok = (int) $item['product_status'] === 1 && isset($sizes[$item['size_id']]);
            foreach ($toppingIds as $toppingId) {
                $ok = $ok && isset($toppings[$toppingId]) && (int) $toppings[$toppingId]['status'] === 1;
            }
            if (!$ok) {
                $skipped++;
                continue;
            }
            Cart::add((int) $item['product_id'], (int) $item['size_id'], (int) $item['sugar'], (int) $item['ice'], $toppingIds, (int) $item['quantity']);
            $added++;
        }
        if ($added) {
            flash('success', 'Đã thêm ' . $added . ' món từ đơn #' . order_code((int) $order['id']) . ' vào giỏ hàng (giá theo thời điểm hiện tại).');
        }
        if ($skipped) {
            flash('warning', $skipped . ' món không thể đặt lại vì đã ngừng bán hoặc topping đã hết.');
        }
        redirect(url('cart'));
    }

    /** Đánh giá đồ uống có trong đơn đã hoàn thành. */
    public function review(): void
    {
        $this->requirePost();
        $user = $this->requireCustomer();
        $productId = post_int('product_id');
        $rating = post_int('rating');
        $content = post_str('content');
        $backTo = safe_local_path($_SERVER['HTTP_REFERER'] ?? '') ?? url('product', ['id' => $productId]);

        if ($rating < 1 || $rating > 5) {
            flash('error', 'Vui lòng chọn số sao từ 1 đến 5.');
            redirect($backTo);
        }
        if (mb_strlen($content) > 1000) {
            flash('error', 'Nội dung đánh giá tối đa 1000 ký tự.');
            redirect($backTo);
        }
        if (!Review::canReview((int) $user['id'], $productId)) {
            flash('error', 'Bạn chỉ có thể đánh giá đồ uống trong đơn đã hoàn thành, mỗi đồ uống một lần.');
            redirect($backTo);
        }
        Review::create((int) $user['id'], $productId, $rating, $content);
        flash('success', 'Cảm ơn bạn đã đánh giá! Ý kiến của bạn giúp TeaHouse phục vụ tốt hơn.');
        redirect($backTo);
    }
}
