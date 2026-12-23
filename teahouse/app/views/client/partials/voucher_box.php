<?php
/**
 * Ô nhập mã giảm giá.
 * $standalone = true : form riêng (trang giỏ hàng)
 * $standalone = false: nằm trong form đặt hàng, các nút dùng formaction để gửi kèm thông tin người nhận.
 * @var array $summary  @var bool $standalone
 */
$voucher = $summary['voucher'];
?>
<div class="voucher-box">
    <?php if ($voucher): ?>
        <div class="voucher-applied">
            <i class="bi bi-ticket-perforated-fill"></i>
            <div class="flex-grow-1">
                <strong><?= e($voucher['code']) ?></strong>
                <div class="small"><?= e(Voucher::label($voucher)) ?> · -<?= money($summary['discount']) ?></div>
            </div>
            <?php if ($standalone): ?>
                <form method="post" action="<?= url('cart/voucher-remove') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-link text-danger" type="submit">Gỡ mã</button>
                </form>
            <?php else: ?>
                <button class="btn btn-sm btn-link text-danger" type="submit" formaction="<?= url('cart/voucher-remove') ?>"
                        formnovalidate name="from" value="checkout">Gỡ mã</button>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php if ($standalone): ?><form method="post" action="<?= url('cart/voucher') ?>"><?= csrf_field() ?><?php endif; ?>
        <label class="form-label fw-semibold" for="voucherCode"><i class="bi bi-ticket-perforated"></i> Mã giảm giá</label>
        <div class="input-group">
            <input class="form-control text-uppercase<?= invalid('code') ?>" id="voucherCode" name="code" value="<?= e(old('code')) ?>"
                   placeholder="Nhập mã, vd: TEAHOUSE20" maxlength="50">
            <?php if ($standalone): ?>
                <button class="btn btn-outline-primary" type="submit">Áp dụng</button>
            <?php else: ?>
                <button class="btn btn-outline-primary" type="submit" formaction="<?= url('cart/voucher') ?>"
                        formnovalidate name="from" value="checkout">Áp dụng</button>
            <?php endif; ?>
        </div>
        <?= field_error('code') ?>
        <?php if ($standalone): ?></form><?php endif; ?>
        <a class="small d-inline-block mt-1" href="<?= url('promotions') ?>" target="_blank" rel="noopener">Xem mã đang có <i class="bi bi-box-arrow-up-right"></i></a>
    <?php endif; ?>
</div>
