<?php
class CartController extends Controller
{
    public function index(): void
    {
        $this->requireCustomer();
        $items = Cart::items();
        foreach (Cart::notices() as $notice) {
            flash('warning', $notice);
        }
        $summary = Cart::summary($items);
        if ($summary['voucher_error']) {
            flash('warning', $summary['voucher_error']);
        }
        $this->render('cart/index', ['title' => 'Giỏ hàng', 'items' => $items, 'summary' => $summary]);
    }

    /** Thêm đồ uống với các tùy chọn đã chọn ở trang chi tiết. */
    public function add(): void
    {
        $this->requirePost();
        $this->requireCustomer();

        $product = $this->sellableProduct(post_int('product_id'));
        $size = Size::find(post_int('size_id'));
        if (!$size) {
            $this->fail('Vui lòng chọn size cho đồ uống.');
        }
        $sugar = post_int('sugar', 100);
        if (!in_array($sugar, SUGAR_LEVELS, true)) {
            $this->fail('Mức đường không hợp lệ.');
        }
        $ice = post_int('ice', 2);
        if (!isset(ICE_LEVELS[$ice])) {
            $this->fail('Mức đá không hợp lệ.');
        }
        $toppingIds = post_ints('toppings');
        $toppings = Topping::map();
        foreach ($toppingIds as $toppingId) {
            if (!isset($toppings[$toppingId]) || (int) $toppings[$toppingId]['status'] !== 1) {
                $this->fail('Topping bạn chọn hiện đã hết, vui lòng chọn lại.');
            }
        }
        $qty = max(1, min(Cart::MAX_QTY, post_int('qty', 1)));

        $merged = Cart::add((int) $product['id'], (int) $size['id'], $sugar, $ice, $toppingIds, $qty);
        $message = $merged
            ? 'Đã cộng thêm ' . $qty . ' ly "' . $product['name'] . '" vào dòng cùng tùy chọn trong giỏ hàng.'
            : 'Đã thêm ' . $qty . ' ly "' . $product['name'] . '" vào giỏ hàng.';
        $this->done($message, url('cart'));
    }

    /** Nút "+" trên thẻ đồ uống: thêm nhanh với tùy chọn mặc định (size nhỏ nhất, 100% đường, đá bình thường). */
    public function quick(): void
    {
        $this->requirePost();
        $this->requireCustomer();
        $product = $this->sellableProduct(post_int('product_id'));
        $sizes = Size::listAll();
        if (!$sizes) {
            $this->fail('Cửa hàng chưa cấu hình size đồ uống.');
        }
        Cart::add((int) $product['id'], (int) $sizes[0]['id'], 100, 2, [], 1);
        $message = 'Đã thêm "' . $product['name'] . '" (' . drink_options($sizes[0]['name'], 100, 2) . ') vào giỏ hàng.';
        $this->done($message, null);
    }

    public function update(): void
    {
        $this->requirePost();
        $this->requireCustomer();
        Cart::setQty(post_str('key'), post_int('qty'));
        redirect(url('cart'));
    }

    public function remove(): void
    {
        $this->requirePost();
        $this->requireCustomer();
        Cart::remove(post_str('key'));
        flash('success', 'Đã xóa đồ uống khỏi giỏ hàng.');
        redirect(url('cart'));
    }

    /** Áp dụng mã giảm giá (dùng ở trang giỏ hàng và trang đặt hàng). */
    public function applyVoucher(): void
    {
        $this->requirePost();
        $this->requireCustomer();
        $code = mb_strtoupper(post_str('code'));
        [$back, $keep] = $this->voucherReturn();

        if ($code === '') {
            with_input(['code' => 'Vui lòng nhập mã giảm giá.'], $keep);
            redirect($back);
        }
        $subtotal = 0;
        foreach (Cart::items() as $item) {
            $subtotal += $item['line_total'];
        }
        if ($subtotal === 0) {
            redirect(url('cart'));
        }
        [$voucher, $error] = Voucher::check($code, $subtotal);
        if (!$voucher) {
            with_input(['code' => $error], $keep + ['code' => $code]);
            redirect($back);
        }
        $_SESSION['cart_voucher'] = $voucher['code'];
        with_input([], $keep);
        flash('success', 'Áp dụng mã ' . $voucher['code'] . ' thành công: ' . Voucher::label($voucher)
            . ' (-' . money(Voucher::discountFor($voucher, $subtotal)) . ').');
        redirect($back);
    }

    public function removeVoucher(): void
    {
        $this->requirePost();
        $this->requireCustomer();
        [$back, $keep] = $this->voucherReturn();
        unset($_SESSION['cart_voucher']);
        with_input([], $keep);
        flash('success', 'Đã gỡ mã giảm giá.');
        redirect($back);
    }

    /** Trang quay về sau khi áp mã, giữ lại thông tin người nhận đang nhập ở trang đặt hàng. */
    private function voucherReturn(): array
    {
        if (post_str('from') !== 'checkout') {
            return [url('cart'), []];
        }
        $keep = [];
        foreach (['receiver_name', 'receiver_phone', 'address', 'note', 'payment_method'] as $field) {
            $keep[$field] = post_str($field);
        }
        return [url('checkout'), $keep];
    }

    private function sellableProduct(int $id): array
    {
        $product = Product::find($id);
        if (!$product || (int) $product['status'] !== 1 || (int) $product['category_status'] !== 1) {
            $this->fail('Đồ uống không tồn tại hoặc đã ngừng bán.');
        }
        return $product;
    }

    private function done(string $message, ?string $redirectTo): never
    {
        if ($this->isAjax()) {
            $this->json(['ok' => true, 'message' => $message, 'count' => Cart::count(), 'cartUrl' => url('cart')]);
        }
        flash('success', $message);
        $redirectTo === null ? back(url('cart')) : redirect($redirectTo);
    }

    private function fail(string $message): never
    {
        if ($this->isAjax()) {
            $this->json(['ok' => false, 'message' => $message], 422);
        }
        flash('error', $message);
        back(url('menu'));
    }
}
