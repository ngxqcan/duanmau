<?php
/**
 * Layout chính phía khách hàng: dải thông tin cửa hàng, header (tên quán, menu, tìm kiếm, giỏ hàng, tài khoản),
 * thông báo, footer.
 * @var string $content
 */
$authUser = current_user();
$isCustomer = is_customer($authUser);
$cartCount = $isCustomer ? Cart::count() : 0;
$route = trim(get_str('r'), '/');
$navActive = fn(string ...$routes): string => in_array($route, $routes, true) ? ' active' : '';
$flashes = pull_flashes();
$pageTitle = !empty($title) ? $title . ' – ' . APP_NAME : APP_NAME . ' – Trà sữa & đồ uống giao tận nơi';
$flashIcons = ['success' => 'check-circle', 'error' => 'exclamation-octagon', 'warning' => 'exclamation-triangle', 'info' => 'info-circle'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <script>document.documentElement.classList.add('js');</script>
    <meta name="description" content="TeaHouse – đặt trà sữa, trà trái cây, cà phê online. Tùy chỉnh size, đường, đá, topping và giao tận nơi.">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Lora:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
<div class="topbar d-none d-lg-block">
    <div class="container">
        <span>88 Trần Duy Hưng, Cầu Giấy, Hà Nội</span>
        <span>Mở cửa 8:00 – 22:00 mỗi ngày</span>
        <span class="ms-auto">Miễn phí giao hàng cho đơn từ <?= money(FREESHIP_FROM) ?></span>
        <span>Hotline <a href="tel:19006868">1900 6868</a></span>
    </div>
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="brand" href="<?= url() ?>" aria-label="TeaHouse – Trang chủ">TeaHouse</a>

            <div class="header-actions order-lg-last">
                <a class="cart-btn" href="<?= url('cart') ?>" aria-label="Giỏ hàng (<?= $cartCount ?> ly)">
                    <i class="bi bi-bag" aria-hidden="true"></i>
                    <span class="cart-label d-none d-xxl-inline">Giỏ hàng</span>
                    <span class="cart-badge<?= $cartCount ? '' : ' d-none' ?>" id="cartBadge"><?= $cartCount ?></span>
                </a>
                <?php if ($authUser): ?>
                    <div class="dropdown">
                        <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar"><?= e(initials($authUser['name'])) ?></span>
                            <span class="user-name d-none d-xxl-inline"><?= e($authUser['name']) ?></span>
                            <i class="bi bi-chevron-down small d-none d-xxl-inline"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end user-menu">
                            <li class="user-menu-head">
                                <div class="fw-semibold"><?= e($authUser['name']) ?></div>
                                <small class="text-muted"><?= e($authUser['email']) ?></small>
                                <?php if ($isCustomer): ?>
                                    <div class="mt-2"><span class="points-chip"><?= number_format((int) $authUser['point'], 0, ',', '.') ?> điểm tích lũy</span></div>
                                <?php else: ?>
                                    <div class="mt-2"><span class="role-chip"><?= e(role_label((int) $authUser['role'])) ?></span></div>
                                <?php endif; ?>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if ($isCustomer): ?>
                                <li><a class="dropdown-item" href="<?= url('account') ?>">Thông tin cá nhân</a></li>
                                <li><a class="dropdown-item" href="<?= url('orders') ?>">Đơn hàng của tôi</a></li>
                                <li><a class="dropdown-item" href="<?= url('account/password') ?>">Đổi mật khẩu</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?= admin_url() ?>">Trang quản trị</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= url('logout', ['_token' => csrf_token()]) ?>">Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-primary text-nowrap" href="<?= url('login') ?>">Đăng nhập</a>
                    <a class="btn btn-sm btn-primary text-nowrap d-none d-sm-inline-flex d-lg-none d-xl-inline-flex" href="<?= url('register') ?>">Đăng ký</a>
                <?php endif; ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                        aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav main-nav mx-lg-4">
                    <li class="nav-item"><a class="nav-link<?= $navActive('') ?>" href="<?= url() ?>">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive('menu', 'product') ?>" href="<?= url('menu') ?>">Thực đơn</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive('promotions') ?>" href="<?= url('promotions') ?>">Khuyến mãi</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive('about') ?>" href="<?= url('about') ?>">Giới thiệu</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive('contact') ?>" href="<?= url('contact') ?>">Liên hệ</a></li>
                </ul>
                <form class="search-box ms-lg-auto me-lg-3" action="<?= url() ?>" method="get" role="search">
                    <input type="hidden" name="r" value="menu">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input class="form-control" type="search" name="q" value="<?= e(get_str('q')) ?>"
                           placeholder="Tìm đồ uống…" aria-label="Tìm kiếm đồ uống" maxlength="100">
                </form>
            </div>
        </div>
    </nav>
</header>

<?php if ($flashes): ?>
    <div class="container flash-area">
        <?php foreach ($flashes as $type => $messages): ?>
            <?php foreach ($messages as $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : e($type) ?> alert-dismissible fade show" role="alert">
                    <i class="bi bi-<?= $flashIcons[$type] ?? 'info-circle' ?>"></i>
                    <span><?= e($message) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main class="site-main">
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="brand" href="<?= url() ?>">TeaHouse</a>
                <p class="mt-2 mb-0">Trà sữa, trà trái cây và cà phê pha trong ngày. Bạn chọn size, đường, đá, topping; chúng tôi pha đúng như vậy và giao tận nơi trong khoảng 30 phút.</p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h5>Về chúng tôi</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= url('about') ?>">Giới thiệu</a></li>
                    <li><a href="<?= url('menu') ?>">Thực đơn</a></li>
                    <li><a href="<?= url('promotions') ?>">Khuyến mãi</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Hỗ trợ</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= url('about') ?>#huong-dan">Hướng dẫn đặt hàng</a></li>
                    <li><a href="<?= url('promotions') ?>#chinh-sach">Phí giao hàng &amp; tích điểm</a></li>
                    <li><a href="<?= url('orders') ?>">Theo dõi đơn hàng</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>Cửa hàng</h5>
                <ul class="list-unstyled footer-contact">
                    <li>88 Trần Duy Hưng, Cầu Giấy, Hà Nội</li>
                    <li><a href="tel:19006868">1900 6868</a> · <a href="mailto:hotro@teahouse.vn">hotro@teahouse.vn</a></li>
                    <li>8:00 – 22:00, thứ Hai – Chủ nhật</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> TeaHouse. Dự án website bán trà sữa &amp; đồ uống.</span>
            <span>Ảnh minh họa: <a href="https://www.pexels.com" target="_blank" rel="noopener">Pexels</a></span>
        </div>
    </div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastArea"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
