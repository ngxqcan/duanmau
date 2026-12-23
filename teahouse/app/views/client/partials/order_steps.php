<?php
/** Thanh tiến trình 4 bước của đơn hàng. @var int $stepStatus (0..3) */
$steps = [
    0 => ['Chờ xác nhận', 'bi-receipt'],
    1 => ['Đang pha chế', 'bi-cup-hot'],
    2 => ['Đang giao', 'bi-truck'],
    3 => ['Hoàn thành', 'bi-check2-circle'],
];
?>
<div class="order-steps" role="list">
    <span class="progress-line" style="width: <?= $stepStatus * 25 ?>%"></span>
    <?php foreach ($steps as $value => [$label, $icon]): ?>
        <div class="step<?= $value <= $stepStatus ? ' done' : '' ?><?= $value === $stepStatus ? ' current' : '' ?>" role="listitem"
             <?= $value === $stepStatus ? 'aria-current="step"' : '' ?>>
            <span class="dot"><i class="bi <?= $icon ?>"></i></span>
            <div class="label"><?= $label ?></div>
        </div>
    <?php endforeach; ?>
</div>
