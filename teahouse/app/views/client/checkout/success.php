<?php
/** @var array $order  @var array $items */
$cups = array_sum(array_column($items, 'quantity'));
?>
<div class="container py-4">
    <div class="checkout-steps">
        <span><i class="bi bi-bag"></i> Giỏ hàng</span>
        <i class="bi bi-chevron-right"></i>
        <span><i class="bi bi-card-checklist"></i> Đặt hàng</span>
        <i class="bi bi-chevron-right"></i>
        <span class="active"><i class="bi bi-check2-circle"></i> Hoàn tất</span>
    </div>
    <div class="success-card">
        <div class="success-icon"><i class="bi bi-check-lg"></i></div>
        <h1>Đặt hàng thành công!</h1>
        <p class="text-muted">Cảm ơn bạn đã chọn TeaHouse. Cửa hàng sẽ xác nhận và pha chế đơn của bạn ngay.</p>
        <div class="success-info">
            <div><span>Mã đơn hàng</span><strong>#<?= order_code((int) $order['id']) ?></strong></div>
            <div><span>Trạng thái</span><?= order_status_badge((int) $order['status']) ?></div>
            <div><span>Số lượng</span><strong><?= $cups ?> ly</strong></div>
            <div><span>Tổng thanh toán</span><strong class="text-caramel"><?= money($order['total']) ?></strong></div>
            <div><span>Thanh toán</span><strong><?= e(payment_label((int) $order['payment_method'])) ?>
                <?= (int) $order['payment_status'] === 1 ? ' · <span class="text-success">Đã thanh toán</span>' : '' ?></strong></div>
            <div><span>Giao đến</span><strong><?= e($order['receiver_name']) ?> · <?= e($order['receiver_phone']) ?><br><?= e($order['address']) ?></strong></div>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center mt-4">
            <a class="btn btn-primary btn-lg px-4" href="<?= url('order', ['id' => $order['id']]) ?>"><i class="bi bi-geo"></i> Theo dõi đơn hàng</a>
            <a class="btn btn-outline-primary btn-lg px-4" href="<?= url('menu') ?>">Tiếp tục mua sắm</a>
        </div>
    </div>
</div>
