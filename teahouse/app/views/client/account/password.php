<?php
/** @var array $user */
$accountTab = 'password';
?>
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?php require __DIR__ . '/_sidebar.php'; ?></div>
        <div class="col-lg-9">
            <div class="account-card p-4">
                <h1 class="h5 fw-bold mb-1">Đổi mật khẩu</h1>
                <p class="text-muted small">Mật khẩu mới cần có ít nhất 6 ký tự.</p>
                <form method="post" action="<?= url('account/password') ?>" class="form-narrow" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Mật khẩu hiện tại</label>
                        <input class="form-control<?= invalid('current_password') ?>" type="password" id="current_password" name="current_password" autocomplete="current-password">
                        <?= field_error('current_password') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Mật khẩu mới</label>
                        <input class="form-control<?= invalid('password') ?>" type="password" id="password" name="password" autocomplete="new-password">
                        <?= field_error('password') ?>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password_confirm">Nhập lại mật khẩu mới</label>
                        <input class="form-control<?= invalid('password_confirm') ?>" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password">
                        <?= field_error('password_confirm') ?>
                    </div>
                    <button class="btn btn-primary px-4" type="submit">Cập nhật mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</div>
