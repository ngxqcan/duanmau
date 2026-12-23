<?php
/**
 * Thống kê & báo cáo theo khoảng thời gian.
 * Bộ lọc thời gian nằm trên cùng và áp dụng cho mọi số liệu / biểu đồ bên dưới.
 * @var string $from  @var string $to  @var string $preset  @var array $summary  @var array $daily
 * @var array $top  @var array $byCategory  @var array $payments
 */
$weekdayNames = ['Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
$days = count($daily);
$rangeLabel = $from === $to ? date('d/m/Y', strtotime($from)) : date('d/m/Y', strtotime($from)) . ' – ' . date('d/m/Y', strtotime($to));
$avgOrder = $summary['completed'] > 0 ? intdiv($summary['revenue'], $summary['completed']) : 0;
$cancelRate = $summary['orders'] > 0 ? round($summary['cancelled'] * 100 / $summary['orders']) : 0;

// Dữ liệu biểu đồ: theo ngày, hoặc gộp theo tháng nếu khoảng dài hơn 62 ngày
$chartPoints = [];
$byMonth = $days > 62;
if ($byMonth) {
    $months = [];
    foreach ($daily as $day => $row) {
        $key = substr($day, 0, 7);
        $months[$key] ??= ['revenue' => 0, 'orders' => 0];
        $months[$key]['revenue'] += $row['revenue'];
        $months[$key]['orders'] += $row['orders'];
    }
    foreach ($months as $key => $row) {
        $ts = strtotime($key . '-01');
        $chartPoints[] = ['label' => date('m/Y', $ts), 'full' => 'Tháng ' . date('m/Y', $ts), 'value' => $row['revenue'], 'note' => $row['orders'] . ' đơn'];
    }
} else {
    foreach ($daily as $day => $row) {
        $ts = strtotime($day);
        $chartPoints[] = ['label' => date('d/m', $ts), 'full' => $weekdayNames[(int) date('w', $ts)] . ', ' . date('d/m/Y', $ts), 'value' => $row['revenue'], 'note' => $row['orders'] . ' đơn'];
    }
}
$values = array_column($chartPoints, 'value');
$peak = $values ? max($values) : 0;
$labelIndex = $peak > 0 ? array_search($peak, $values, true) : null;
$chartTitle = 'Doanh thu theo ' . ($byMonth ? 'tháng' : 'ngày') . ', ' . $rangeLabel;
$chartClass = '';
$tableHead = $byMonth ? 'Tháng' : 'Ngày';

$topMax = max(1, (int) ($top[0]['qty'] ?? 1));
$catTotal = max(1, array_sum(array_map('intval', array_column($byCategory, 'revenue'))));
$catMax = max(1, (int) ($byCategory[0]['revenue'] ?? 1));
$payTotal = array_sum($payments);
?>
<div class="card-a filter-bar mb-3">
    <div class="d-flex flex-wrap align-items-end gap-3">
        <div>
            <div class="form-label">Khoảng thời gian</div>
            <nav class="seg" aria-label="Chọn nhanh khoảng thời gian">
                <?php foreach (AdminStatsController::PRESETS as $key => $label): ?>
                    <a href="<?= admin_url('stats', ['preset' => $key]) ?>" class="<?= $preset === $key ? 'active' : '' ?>"<?= $preset === $key ? ' aria-current="true"' : '' ?>>
                        <?php if ($preset === $key): ?><i class="bi bi-check-lg"></i><?php endif; ?><?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
        <form class="d-flex flex-wrap align-items-end gap-2" method="get" action="<?= admin_url() ?>">
            <input type="hidden" name="r" value="stats">
            <div>
                <label class="form-label" for="sfrom">Từ ngày</label>
                <input class="form-control" type="date" id="sfrom" name="from" value="<?= e($from) ?>" max="<?= date('Y-m-d') ?>">
            </div>
            <div>
                <label class="form-label" for="sto">Đến ngày</label>
                <input class="form-control" type="date" id="sto" name="to" value="<?= e($to) ?>" max="<?= date('Y-m-d') ?>">
            </div>
            <button class="btn <?= $preset === '' ? 'btn-primary' : 'btn-outline-primary' ?>" type="submit">Xem</button>
        </form>
        <div class="ms-auto text-muted small pb-2"><i class="bi bi-calendar3"></i> <?= e($rangeLabel) ?> · <?= $days ?> ngày</div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-4">
        <div class="card-a hero-card h-100">
            <div class="label">Doanh thu</div>
            <div class="hero-value"><?= money($summary['revenue']) ?></div>
            <div class="text-muted">Từ <?= $summary['completed'] ?> đơn hoàn thành · <?= e($rangeLabel) ?></div>
            <div class="hero-foot">
                <span>Giảm giá voucher: <strong><?= money($summary['discount']) ?></strong></span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 h-100">
            <div class="col-sm-6 col-xl-3">
                <div class="card-a stat-card h-100">
                    <span class="label">Tổng đơn hàng</span>
                    <div class="value"><?= $summary['orders'] ?></div>
                    <div class="delta text-muted"><?= $summary['processing'] ?> đang xử lý</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card-a stat-card h-100">
                    <span class="label">Ly đã bán</span>
                    <div class="value"><?= number_format($summary['cups'], 0, ',', '.') ?></div>
                    <div class="delta text-muted">Không tính đơn hủy</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card-a stat-card h-100">
                    <span class="label">Giá trị TB / đơn</span>
                    <div class="value"><?= money($avgOrder) ?></div>
                    <div class="delta text-muted">Trên đơn hoàn thành</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card-a stat-card h-100">
                    <span class="label">Đơn đã hủy</span>
                    <div class="value"><?= $summary['cancelled'] ?></div>
                    <div class="delta text-muted"><?= $cancelRate ?>% tổng số đơn</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-a p-4 mb-3">
    <div class="card-head">
        <div>
            <h2>Doanh thu theo <?= $byMonth ? 'tháng' : 'ngày' ?></h2>
            <div class="text-muted small">Tính theo đơn hoàn thành<?= $peak > 0 ? ' · cao nhất ' . money($peak) : '' ?></div>
        </div>
    </div>
    <?php if ($days < 2): ?>
        <p class="text-muted mb-0 py-3">Biểu đồ theo ngày cần khoảng từ 2 ngày trở lên. Doanh thu trong ngày: <strong class="text-body"><?= money($summary['revenue']) ?></strong> từ <?= $summary['completed'] ?> đơn hoàn thành.</p>
    <?php else: ?>
        <?php require __DIR__ . '/../partials/bar_chart.php'; ?>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="card-a p-4 h-100">
            <div class="card-head">
                <div>
                    <h2>Đồ uống bán chạy</h2>
                    <div class="text-muted small">Số ly trong các đơn hoàn thành</div>
                </div>
            </div>
            <?php if (!$top): ?>
                <p class="text-muted mb-0">Chưa có đơn hoàn thành trong khoảng thời gian này.</p>
            <?php else: ?>
                <ol class="hbars">
                    <?php foreach ($top as $i => $p): ?>
                        <?php $qty = (int) $p['qty']; ?>
                        <li class="hbar" tabindex="0" data-tip-value="<?= e($qty . ' ly · ' . money($p['revenue'])) ?>" data-tip-label="<?= e($p['name']) ?>">
                            <span class="hbar-name"><span class="rank"><?= $i + 1 ?></span><span class="text-truncate"><?= e($p['name']) ?></span></span>
                            <span class="hbar-track"><span class="hbar-fill" style="width: <?= round($qty * 82 / $topMax, 1) ?>%"></span><span class="hbar-value"><?= $qty ?></span></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <details class="table-view">
                    <summary>Xem dạng bảng</summary>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>#</th><th>Đồ uống</th><th>Danh mục</th><th class="text-end">Số ly</th><th class="text-end">Doanh thu</th></tr></thead>
                            <tbody>
                            <?php foreach ($top as $i => $p): ?>
                                <tr><td><?= $i + 1 ?></td><td><?= e($p['name']) ?></td><td><?= e($p['category_name']) ?></td><td class="text-end num"><?= (int) $p['qty'] ?></td><td class="text-end num"><?= money($p['revenue']) ?></td></tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card-a p-4 mb-3">
            <div class="card-head">
                <div>
                    <h2>Doanh thu theo danh mục</h2>
                    <div class="text-muted small">Thành tiền các ly trong đơn hoàn thành (chưa trừ giảm giá, phí giao)</div>
                </div>
            </div>
            <?php if (!$byCategory): ?>
                <p class="text-muted mb-0">Chưa có dữ liệu.</p>
            <?php else: ?>
                <ol class="hbars plain">
                    <?php foreach ($byCategory as $c): ?>
                        <?php $rev = (int) $c['revenue']; $share = round($rev * 100 / $catTotal); ?>
                        <li class="hbar" tabindex="0" data-tip-value="<?= e(money($rev) . ' · ' . $share . '%') ?>" data-tip-label="<?= e($c['name'] . ' · ' . (int) $c['qty'] . ' ly') ?>">
                            <span class="hbar-name"><span class="text-truncate"><?= e($c['name']) ?></span></span>
                            <span class="hbar-track"><span class="hbar-fill" style="width: <?= round($rev * 72 / $catMax, 1) ?>%"></span><span class="hbar-value"><?= e(money_short($rev)) ?></span></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <details class="table-view">
                    <summary>Xem dạng bảng</summary>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Danh mục</th><th class="text-end">Số ly</th><th class="text-end">Doanh thu</th><th class="text-end">Tỷ trọng</th></tr></thead>
                            <tbody>
                            <?php foreach ($byCategory as $c): ?>
                                <tr><td><?= e($c['name']) ?></td><td class="text-end num"><?= (int) $c['qty'] ?></td><td class="text-end num"><?= money($c['revenue']) ?></td><td class="text-end num"><?= round((int) $c['revenue'] * 100 / $catTotal) ?>%</td></tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
            <?php endif; ?>
        </div>
        <div class="card-a p-4">
            <div class="card-head"><h2>Phương thức thanh toán</h2></div>
            <div class="text-muted small mb-3">Số đơn không tính đơn đã hủy</div>
            <div class="row g-3">
                <?php foreach ([1 => ['COD (tiền mặt)', 'cash-coin'], 2 => ['Chuyển khoản / Ví', 'qr-code']] as $method => [$label, $icon]): ?>
                    <div class="col-6">
                        <div class="pay-figure">
                            <span class="small text-muted"><i class="bi bi-<?= $icon ?>"></i> <?= $label ?></span>
                            <div class="value"><?= $payTotal > 0 ? round($payments[$method] * 100 / $payTotal) : 0 ?>%</div>
                            <span class="small text-muted"><?= $payments[$method] ?> đơn</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
