<?php
/**
 * Biểu đồ cột (SVG vẽ phía máy chủ) – một chuỗi dữ liệu, không cần chú thích (legend).
 * Quy ước: cột rộng tối đa 24px, bo 4px ở đầu cột, gốc vuông, cách nhau ít nhất 2px; lưới mảnh 1px nét liền;
 * chỉ ghi giá trị trực tiếp trên một cột (cột được chọn); rê chuột / focus bàn phím vào từng cột để xem tooltip;
 * luôn có bảng số liệu đi kèm ("Xem dạng bảng").
 *
 * @var array  $chartPoints  [['label' => '14/12', 'full' => 'Thứ Hai, 14/12/2026', 'value' => 120000, 'note' => '3 đơn', 'highlight' => bool], ...]
 * @var string $chartTitle   Tiêu đề (aria-label)
 * @var ?int   $labelIndex   Vị trí cột được ghi giá trị trực tiếp (null = không ghi)
 * @var string $chartClass   '' (mọi cột cùng màu) hoặc 'emphasis' (làm nổi cột highlight, các cột khác nhạt)
 * @var string $tableHead    Tiêu đề cột đầu của bảng số liệu
 *
 * Toàn bộ phần vẽ nằm trong một hàm ẩn danh để biến nội bộ không ghi đè biến của trang gọi.
 */
(static function (array $chartPoints, string $chartTitle, ?int $labelIndex, string $chartClass, string $tableHead): void {
$W = 720;
$H = 250;
$pad = ['top' => 28, 'right' => 8, 'bottom' => 34, 'left' => 56];
$plotW = $W - $pad['left'] - $pad['right'];
$plotH = $H - $pad['top'] - $pad['bottom'];
$n = max(1, count($chartPoints));
$maxValue = max(100000, ...array_map(fn($p) => (int) $p['value'], $chartPoints ?: [['value' => 0]]));

// Bước chia trục Y "tròn": 1 / 2 / 2,5 / 5 × 10^k, khoảng 4 vạch
$rawStep = $maxValue / 4;
$magnitude = 10 ** floor(log10($rawStep));
$step = 10 * $magnitude;
foreach ([1, 2, 2.5, 5, 10] as $m) {
    if ($m * $magnitude >= $rawStep) {
        $step = $m * $magnitude;
        break;
    }
}
$yMax = $step * ceil($maxValue / $step);
$axisUnit = $yMax >= 1000000 ? 'tr' : 'k';   // một kiểu đơn vị cho cả trục
$slot = $plotW / $n;
$barW = max(1, min(24, $slot * 0.62, $slot - 2));
$labelEvery = (int) ceil($n / 10);
$baseY = $pad['top'] + $plotH;
?>
<div class="bar-chart <?= e($chartClass) ?>">
    <svg viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-label="<?= e($chartTitle) ?>">
        <?php for ($t = 0; $t <= $yMax + 0.5; $t += $step): ?>
            <?php $y = round($baseY - ($t / $yMax) * $plotH, 1); ?>
            <?php if ($t > 0): ?><line class="grid" x1="<?= $pad['left'] ?>" x2="<?= $W - $pad['right'] ?>" y1="<?= $y ?>" y2="<?= $y ?>"/><?php endif; ?>
            <text class="tick" x="<?= $pad['left'] - 10 ?>" y="<?= $y + 4 ?>" text-anchor="end"><?= e(money_short($t, $axisUnit)) ?></text>
        <?php endfor; ?>
        <?php foreach ($chartPoints as $i => $p): ?>
            <?php
            $value = (int) $p['value'];
            $cx = $pad['left'] + $slot * $i + $slot / 2;
            $x = round($cx - $barW / 2, 1);
            $h = $value > 0 ? max(2, ($value / $yMax) * $plotH) : 0;
            $top = round($baseY - $h, 1);
            $r = min(4, $h, $barW / 2);
            $tipValue = money($value) . ($p['note'] !== '' ? ' · ' . $p['note'] : '');
            $showTick = $i === $n - 1 || ($i % $labelEvery === 0 && ($labelEvery === 1 || $n - 1 - $i >= $labelEvery));
            ?>
            <g class="bar-group<?= !empty($p['highlight']) ? ' is-highlight' : '' ?>">
                <?php if ($h > 0): ?>
                    <path class="bar" d="M<?= $x ?> <?= $baseY ?>V<?= round($top + $r, 1) ?>Q<?= $x ?> <?= $top ?> <?= round($x + $r, 1) ?> <?= $top ?>H<?= round($x + $barW - $r, 1) ?>Q<?= round($x + $barW, 1) ?> <?= $top ?> <?= round($x + $barW, 1) ?> <?= round($top + $r, 1) ?>V<?= $baseY ?>Z"/>
                <?php endif; ?>
                <?php if ($labelIndex !== null && $i === $labelIndex && $value > 0): ?>
                    <text class="value-label" x="<?= round($cx, 1) ?>" y="<?= round($top - 8, 1) ?>" text-anchor="middle"><?= e(money_short($value)) ?></text>
                <?php endif; ?>
                <?php if ($showTick): ?>
                    <text class="tick<?= !empty($p['highlight']) ? ' tick-strong' : '' ?>" x="<?= round($cx, 1) ?>" y="<?= $H - 12 ?>" text-anchor="middle"><?= e($p['label']) ?></text>
                <?php endif; ?>
                <rect class="hit" x="<?= round($pad['left'] + $slot * $i, 1) ?>" y="<?= $pad['top'] ?>" width="<?= round($slot, 1) ?>" height="<?= $plotH ?>"
                      tabindex="0" data-tip-value="<?= e($tipValue) ?>" data-tip-label="<?= e($p['full']) ?>"
                      aria-label="<?= e($p['full'] . ': ' . $tipValue) ?>"/>
            </g>
        <?php endforeach; ?>
        <line class="baseline" x1="<?= $pad['left'] ?>" x2="<?= $W - $pad['right'] ?>" y1="<?= $baseY ?>" y2="<?= $baseY ?>"/>
    </svg>
</div>
<details class="table-view">
    <summary>Xem dạng bảng</summary>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th><?= e($tableHead) ?></th><th class="text-end">Doanh thu</th><th class="text-end">Đơn hoàn thành</th></tr></thead>
            <tbody>
            <?php foreach ($chartPoints as $p): ?>
                <tr><td><?= e($p['full']) ?></td><td class="text-end num"><?= money($p['value']) ?></td><td class="text-end num"><?= e($p['note']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</details>
<?php
})($chartPoints, $chartTitle, $labelIndex ?? null, $chartClass ?? '', $tableHead ?? 'Ngày');
