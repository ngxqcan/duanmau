<?php
/**
 * Đặt hàng: thông tin nhận hàng (điền sẵn từ tài khoản), ghi chú, voucher, phương thức thanh toán.
 * @var array $user  @var array $items  @var array $summary
 */
$cups = 0;
foreach ($items as $item) {
    $cups += $item['qty'];
}
$payment = (int) old('payment_method', 1) ?: 1;
?>
<div class="container py-4">
    <div class="checkout-steps">
        <a href="<?= url('cart') ?>"><i class="bi bi-bag"></i> Giỏ hàng</a>
        <i class="bi bi-chevron-right"></i>
        <span class="active"><i class="bi bi-card-checklist"></i> Đặt hàng</span>
        <i class="bi bi-chevron-right"></i>
        <span><i class="bi bi-check2-circle"></i> Hoàn tất</span>
    </div>
    <h1 class="page-title">Thông tin đặt hàng</h1>

    <form method="post" action="<?= url('checkout/place') ?>" id="checkoutForm" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="expected_total" value="<?= (int) $summary['total'] ?>">
        <?php /* Nút mặc định khi nhấn Enter trong form = Đặt hàng (không phải nút Áp dụng mã) */ ?>
        <button type="submit" class="visually-hidden" tabindex="-1" aria-hidden="true">Xác nhận đặt hàng</button>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card-soft p-4 mb-4">
                    <h2 class="card-heading"><i class="bi bi-geo-alt"></i> Thông tin nhận hàng</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="receiver_name">Tên người nhận <span class="text-danger">*</span></label>
                            <input class="form-control<?= invalid('receiver_name') ?>" id="receiver_name" name="receiver_name" maxlength="100"
                                   value="<?= e(old('receiver_name', $user['name'])) ?>" autocomplete="name">
                            <?= field_error('receiver_name') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="receiver_phone">Số điện thoại <span class="text-danger">*</span></label>
                            <input class="form-control<?= invalid('receiver_phone') ?>" type="tel" id="receiver_phone" name="receiver_phone" maxlength="15"
                                   value="<?= e(old('receiver_phone', (string) $user['phone'])) ?>" placeholder="09xxxxxxxx" autocomplete="tel">
                            <?= field_error('receiver_phone') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <input class="form-control<?= invalid('address') ?>" id="address" name="address" maxlength="255"
                                   value="<?= e(old('address', (string) $user['address'])) ?>" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" autocomplete="street-address">
                            <?= field_error('address') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="note">Ghi chú cho cửa hàng</label>
                            <textarea class="form-control<?= invalid('note') ?>" id="note" name="note" rows="2" maxlength="200"
                                      placeholder="Ví dụ: gọi trước khi giao, để ở quầy lễ tân…"><?= e(old('note')) ?></textarea>
                            <?= field_error('note') ?>
                        </div>
                    </div>
                </div>

                <div class="card-soft p-4">
                    <h2 class="card-heading"><i class="bi bi-wallet2"></i> Phương thức thanh toán</h2>
                    <div class="pay-options">
                        <input class="pay-input" type="radio" name="payment_method" id="pay-1" value="1"<?= checked($payment === 1) ?>>
                        <label class="pay-option" for="pay-1">
                            <span class="pay-icon"><i class="bi bi-cash-coin"></i></span>
                            <span><strong>Thanh toán khi nhận hàng (COD)</strong><small>Trả tiền mặt cho nhân viên giao hàng.</small></span>
                        </label>
                        <input class="pay-input" type="radio" name="payment_method" id="pay-2" value="2"<?= checked($payment === 2) ?>>
                        <label class="pay-option" for="pay-2">
                            <span class="pay-icon"><i class="bi bi-qr-code-scan"></i></span>
                            <span><strong>Chuyển khoản / Ví điện tử</strong><small>Chuyển sang trang của hệ thống thanh toán để hoàn tất.</small></span>
                        </label>
                    </div>
                    <?= field_error('payment_method') ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="summary-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">Đơn hàng (<?= $cups ?> ly)</h2>
                        <a class="small fw-semibold" href="<?= url('cart') ?>">Sửa giỏ hàng</a>
                    </div>
                    <div class="mini-items">
                        <?php foreach ($items as $item): ?>
                            <div class="mini-item">
                                <img src="<?= e(img_url($item['product']['image'])) ?>" alt="">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold"><?= $item['qty'] ?> × <?= e($item['product']['name']) ?></div>
                                    <div class="cart-opts"><?= e(drink_options($item['size']['name'], $item['sugar'], $item['ice'])) ?></div>
                                    <?php if ($item['toppings']): ?>
                                        <div class="cart-opts">+ <?= e(implode(', ', array_column($item['toppings'], 'name'))) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="fw-semibold text-nowrap"><?= money($item['line_total']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <hr>
                    <?php $standalone = false; require __DIR__ . '/../partials/voucher_box.php'; ?>
                    <hr>
                    <?php require __DIR__ . '/../partials/summary_rows.php'; ?>
                    <button class="btn btn-primary btn-lg w-100 mt-3" type="submit">
                        <i class="bi bi-check2-circle"></i> Xác nhận đặt hàng
                    </button>
                    <p class="small text-muted text-center mt-2 mb-0">Giá được kiểm tra lại trên hệ thống trước khi tạo đơn.</p>
                </div>
            </div>
        </div>
    </form>
</div>
