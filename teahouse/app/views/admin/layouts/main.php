<?php
/**
 * Layout trang quản trị: thanh bên (menu theo quyền), thanh trên (tiêu đề, tài khoản), thông báo.
 * @var string $content
 */
$authUser = current_user();
$isAdmin = is_admin($authUser);
$route = trim(get_str('r'), '/');
$section = explode('/', $route)[0];
$aliases = ['order' => 'orders', 'product' => 'products', 'category' => 'categories', 'size' => 'options',
            'topping' => 'options', 'voucher' => 'vouchers', 'user' => 'users', 'review' => 'reviews'];
$section = $aliases[$section] ?? $section;
$pending = Order::countPending();
$menu = [
    ['',           'Dashboard',      'bi-grid-1x2',          true],
    ['orders',     'Đơn hàng',       'bi-receipt',           false],
    ['products',   'Đồ uống',        'bi-cup-straw',         true],
    ['categories', 'Danh mục',       'bi-tags',              true],
    ['options',    'Size & Topping', 'bi-sliders',           true],
    ['vouchers',   'Voucher',        'bi-ticket-perforated', true],
    ['users',      'Người dùng',     'bi-people',            true],
    ['reviews',    'Đánh giá',       'bi-star',              true],
    ['stats',      'Thống kê',       'bi-bar-chart-line',    true],
];
$flashes = pull_flashes();
$flashIcons = ['success' => 'check-circle-fill', 'error' => 'exclamation-octagon-fill', 'warning' => 'exclamation-triangle-fill', 'info' => 'info-circle-fill'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? 'Quản trị') . ' – TeaHouse Admin') ?></title>
    <script>document.documentElement.classList.add('js');</script>
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Lora:wght@600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head>
<body class="admin">
<aside class="admin-sidebar" id="adminSidebar">
    <a class="admin-brand" href="<?= admin_url() ?>">
        TeaHouse
    </a>
    <div class="admin-role"><?= $isAdmin ? 'Quản trị hệ thống' : 'Khu vực nhân viên' ?></div>
    <nav class="admin-nav">
        <?php foreach ($menu as [$key, $label, $icon, $adminOnly]): ?>
            <?php if ($adminOnly && !$isAdmin) { continue; } ?>
            <a href="<?= admin_url($key) ?>" class="<?= $section === $key ? 'active' : '' ?>">
                <i class="bi <?= $icon ?>"></i> <span><?= $label ?></span>
                <?php if ($key === 'orders' && $pending > 0): ?><span class="nav-badge" title="Đơn chờ xác nhận"><?= $pending ?></span><?php endif; ?>
            </a>
        <?php endforeach; ?>
        <a href="<?= admin_url('account') ?>" class="<?= $section === 'account' ? 'active' : '' ?>"><i class="bi bi-person-gear"></i> <span>Tài khoản</span></a>
    </nav>
    <div class="admin-sidebar-foot">
        <a href="<?= url() ?>" target="_blank" rel="noopener"><i class="bi bi-shop"></i> <span>Xem website</span></a>
        <a href="<?= url('logout', ['_token' => csrf_token()]) ?>"><i class="bi bi-box-arrow-right"></i> <span>Đăng xuất</span></a>
    </div>
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>

<div class="admin-main">
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-icon d-lg-none" type="button" data-sidebar-toggle aria-label="Mở menu"><i class="bi bi-list"></i></button>
            <h1><?= e($title ?? '') ?></h1>
        </div>
        <div class="topbar-user">
            <span class="avatar"><?= $isAdmin ? 'AD' : e(initials($authUser['name'])) ?></span>
            <div class="d-none d-sm-block lh-sm">
                <div class="fw-semibold"><?= e($authUser['name']) ?></div>
                <small class="text-muted"><?= e(role_label((int) $authUser['role'])) ?></small>
            </div>
        </div>
    </header>

    <div class="admin-content">
        <?php foreach ($flashes as $type => $messages): ?>
            <?php foreach ($messages as $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : e($type) ?> alert-dismissible fade show" role="alert">
                    <i class="bi bi-<?= $flashIcons[$type] ?? 'info-circle-fill' ?>"></i>
                    <span><?= e($message) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <?= $content ?>
    </div>
</div>

<div class="chart-tip" id="chartTip" role="tooltip" hidden><strong></strong><span></span></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('assets/js/admin.js') ?>"></script>
</body>
</html>
