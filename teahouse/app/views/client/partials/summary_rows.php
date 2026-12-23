<?php
/** Các dòng tạm tính / giảm giá / phí giao / tổng cộng. @var array $summary  @var int $cups */
?>
<div class="summary-rows">
    <div class="summary-row"><span>Tạm tính (<?= $cups ?> ly)</span><span><?= money($summary['subtotal']) ?></span></div>
    <div class="summary-row">
        <span>Giảm giá<?= $summary['voucher'] ? ' (' . e($summary['voucher']['code']) . ')' : '' ?></span>
        <span class="<?= $summary['discount'] ? 'text-success fw-semibold' : '' ?>"><?= $summary['discount'] ? '-' . money($summary['discount']) : '0đ' ?></span>
    </div>
    <div class="summary-row">
        <span>Phí giao hàng</span>
        <span><?= $summary['shipping'] ? money($summary['shipping']) : '<span class="text-success fw-semibold">Miễn phí</span>' ?></span>
    </div>
    <?php if ($summary['freeship_left'] > 0): ?>
        <div class="freeship-hint"><i class="bi bi-truck"></i> Mua thêm <?= money($summary['freeship_left']) ?> để được miễn phí giao hàng</div>
    <?php endif; ?>
    <div class="summary-row total"><span>Tổng cộng</span><span class="summary-total"><?= money($summary['total']) ?></span></div>
</div>
