<h1 class="auth-title">Đăng nhập</h1>
<p class="auth-sub">Chào mừng bạn quay lại TeaHouse!</p>

<?php if ($message = error_for('login')): ?>
    <div class="alert alert-danger d-flex gap-2" role="alert">
        <i class="bi bi-exclamation-octagon-fill"></i><span><?= e($message) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= url('login') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control form-control-lg<?= invalid('email') ?>" type="email" id="email" name="email"
               value="<?= e(old('email')) ?>" placeholder="ban@example.com" autocomplete="email" autofocus>
        <?= field_error('email') ?>
    </div>
    <div class="mb-4">
        <label class="form-label" for="password">Mật khẩu</label>
        <div class="input-group password-group">
            <input class="form-control form-control-lg<?= invalid('password') ?>" type="password" id="password" name="password"
                   placeholder="Nhập mật khẩu" autocomplete="current-password">
            <button class="btn btn-outline-secondary js-toggle-password" type="button" aria-label="Hiện mật khẩu"><i class="bi bi-eye"></i></button>
        </div>
        <?= field_error('password') ?>
    </div>
    <button class="btn btn-primary btn-lg w-100" type="submit">Đăng nhập</button>
</form>
<p class="text-center mt-4 mb-0">Chưa có tài khoản? <a class="fw-semibold" href="<?= url('register') ?>">Đăng ký ngay</a></p>
