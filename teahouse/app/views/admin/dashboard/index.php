<?php
/**
 * Dashboard quản trị.
 * @var array $todayStats  @var ?float $revenueChange  @var int $pending  @var int $newCustomers  @var int $totalCustomers
 * @var array $daily  @var array $topProducts  @var array $latestOrders
 */
$weekdays = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
$weekdayNames = ['Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
$todayKey = date('Y-m-d');
$chartPoints = [];
foreach ($daily as $day => $row) {
    $ts = strtotime($day);
    $isToday = $day === $todayKey;
    $chartPoints[] = [
        'label'     => $isToday ? 'Hôm nay' : $weekdays[(int) date('w', $ts)] . ' ' . date('d/m', $ts),
        'full'      => $weekdayNames[(int) date('w', $ts)] . ', ' . date('d/m/Y', $ts) . ($isToday ? ' (hôm nay)' : ''),
        'value'     => $row['revenue'],
        'note'      => $row['orders'] . ' đơn',
        'highlight' => $isToday,
    ];
}
$chartTitle = 'Doanh thu 7 ngày gần nhất';
$chartClass = 'emphasis';
$labelIndex = count($chartPoints) - 1;
$weekTotal = array_sum(array_column($daily, 'revenue'));
$maxSold = max(1, (int) ($topProducts[0]['sold'] ?? 1));
?>
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="card-a stat-card">
            <div class="stat-top"><span class="label">Doanh thu hôm nay</span><span class="stat-icon ic-green"><i class="bi bi-cash-stack"></i></span></div>
            <div class="value"><?= money($todayStats['revenue']) ?></div>
            <?php if ($revenueChange === null): ?>
                <div class="delta text-muted">Hôm qua chưa có doanh thu</div>
            <?php else: ?>
                <div class="delta <?= $revenueChange >= 0 ? 'up' : 'down' ?>">
                    <i class="bi bi-arrow-<?= $revenueChange >= 0 ? 'up' : 'down' ?>-right"></i>
                    <?= ($revenueChange >= 0 ? '+' : '') . (int) $revenueChange ?>% so với hôm qua
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-a stat-card">
            <div class="stat-top"><span class="label">Đơn hàng hôm nay</span><span class="stat-icon ic-blue"><i class="bi bi-receipt"></i></span></div>
            <div class="value"><?= $todayStats['orders'] ?></div>
            <a class="delta link-warning-strong" href="<?= admin_url('orders', ['status' => 0]) ?>"><i class="bi bi-hourglass-split"></i> <?= $pending ?> đơn chờ xác nhận</a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-a stat-card">
            <div class="stat-top"><span class="label">Ly đã bán hôm nay</span><span class="stat-icon ic-caramel"><i class="bi bi-cup-hot"></i></span></div>
            <div class="value"><?= $todayStats['cups'] ?></div>
            <div class="delta text-muted">Không tính đơn đã hủy</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-a stat-card">
            <div class="stat-top"><span class="label">Khách hàng mới</span><span class="stat-icon ic-violet"><i class="bi bi-person-plus"></i></span></div>
            <div class="value"><?= $newCustomers ?></div>
            <div class="delta text-muted">Tổng <?= number_format($totalCustomers, 0, ',', '.') ?> khách hàng</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-8">
        <div class="card-a p-4 h-100">
            <div class="card-head">
                <div>
                    <h2>Doanh thu 7 ngày gần nhất</h2>
                    <div class="text-muted small">Tính theo đơn hoàn thành · Tổng <?= money($weekTotal) ?></div>
                </div>
                <a class="btn btn-sm btn-light" href="<?= admin_url('stats', ['preset' => '7d']) ?>">Xem thống kê</a>
            </div>
            <?php require __DIR__ . '/../partials/bar_chart.php'; ?>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card-a p-4 h-100">
            <div class="card-head">
                <h2>Top 5 bán chạy</h2>
                <a class="small fw-semibold" href="<?= admin_url('products') ?>">Tất cả</a>
            </div>
            <ol class="top-list">
                <?php foreach ($topProducts as $i => $p): ?>
                    <li>
                        <span class="rank"><?= $i + 1 ?></span>
                        <img src="<?= e(img_url($p['image'])) ?>" alt="">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold text-truncate"><?= e($p['name']) ?></span>
                                <span class="num fw-semibold"><?= number_format((int) $p['sold'], 0, ',', '.') ?></span>
                            </div>
                            <div class="meter" role="img" aria-label="Đã bán <?= (int) $p['sold'] ?> ly"><span style="width: <?= round((int) $p['sold'] * 100 / $maxSold) ?>%"></span></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
            <div class="text-muted small">Số ly đã bán (tính đến hiện tại)</div>
        </div>
    </div>
</div>

<div class="card-a">
    <div class="card-head p-4 pb-2">
        <h2>Đơn hàng mới nhất</h2>
        <a class="btn btn-sm btn-light" href="<?= admin_url('orders') ?>">Quản lý đơn hàng</a>
    </div>
    <div class="table-responsive">
        <table class="table table-a align-middle mb-0">
            <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Thời gian</th><th class="text-end">Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th></tr></thead>
            <tbody>
            <?php foreach ($latestOrders as $o): ?>
                <tr class="row-link" data-href="<?= admin_url('orders', ['id' => $o['id']]) ?>">
                    <td><a class="fw-semibold" href="<?= admin_url('orders', ['id' => $o['id']]) ?>">#<?= order_code((int) $o['id']) ?></a></td>
                    <td><?= e($o['receiver_name']) ?><div class="small text-muted"><?= e($o['receiver_phone']) ?></div></td>
                    <td class="small text-nowrap"><?= date_vn($o['created_at']) ?></td>
                    <td class="text-end fw-semibold num"><?= money($o['total']) ?></td>
                    <td class="small"><?= (int) $o['payment_method'] === 1 ? 'COD' : 'Chuyển khoản' ?></td>
                    <td><?= order_status_badge((int) $o['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
