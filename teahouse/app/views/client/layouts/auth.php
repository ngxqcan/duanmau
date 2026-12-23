<?php
/**
 * Layout trang Đăng nhập / Đăng ký.
 * @var string $content
 */
$flashes = pull_flashes();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? '') . ' – ' . APP_NAME) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/images/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Lora:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="auth-body">
<div class="auth-wrap">
    <aside class="auth-art">
        <img class="auth-photo" src="<?= asset('assets/images/site/auth.jpg') ?>" alt="">
        <a class="brand brand-light" href="<?= url() ?>">TeaHouse</a>
        <div class="auth-art-text">
            <h2>Mỗi ly trà, một cách riêng của bạn</h2>
            <p>Chọn size, mức đường, mức đá và topping yêu thích. Tích điểm với mỗi đơn hàng hoàn thành.</p>
            <ul class="auth-perks">
                <li>Hơn 20 đồ uống pha chế mỗi ngày</li>
                <li>Miễn phí giao hàng cho đơn từ <?= money(FREESHIP_FROM) ?></li>
                <li>1 điểm cho mỗi <?= money(POINT_UNIT) ?></li>
            </ul>
        </div>
    </aside>
    <main class="auth-main">
        <div class="auth-box">
            <a class="auth-back" href="<?= url() ?>"><i class="bi bi-chevron-left"></i> Về trang chủ</a>
            <?php foreach ($flashes as $type => $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'danger' : e($type) ?> alert-dismissible fade show" role="alert">
                        <?= e($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <?= $content ?>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
