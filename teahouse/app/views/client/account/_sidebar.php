<?php
/** Cột trái trang tài khoản. @var array $user  @var string $accountTab */
$tabs = [
    'profile'  => ['Thông tin cá nhân', 'bi-person', url('account')],
    'orders'   => ['Đơn hàng của tôi', 'bi-receipt', url('orders')],
    'password' => ['Đổi mật khẩu', 'bi-shield-lock', url('account/password')],
];
?>
<div class="account-card account-side">
    <div class="text-center p-4 pb-3">
        <span class="avatar avatar-lg"><?= e(initials($user['name'])) ?></span>
        <div class="fw-bold mt-2"><?= e($user['name']) ?></div>
        <div class="small text-muted mb-2"><?= e($user['email']) ?></div>
        <span class="points-chip"><i class="bi bi-star-fill"></i> <?= number_format((int) $user['point'], 0, ',', '.') ?> điểm tích lũy</span>
    </div>
    <nav class="account-nav">
        <?php foreach ($tabs as $key => [$label, $icon, $href]): ?>
            <a href="<?= e($href) ?>" class="<?= $accountTab === $key ? 'active' : '' ?>"><i class="bi <?= $icon ?>"></i> <?= $label ?></a>
        <?php endforeach; ?>
        <a href="<?= url('logout', ['_token' => csrf_token()]) ?>" class="text-danger"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a>
    </nav>
</div>
