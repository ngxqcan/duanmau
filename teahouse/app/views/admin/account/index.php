<?php
/**
 * Tài khoản nhân viên / quản trị viên.
 * @var array $user
 */
$hasOld = !empty($GLOBALS['_old']);
?>
<div class="row g-3">
    <div class="col-lg-6">
        <form class="card-a p-4 h-100" method="post" action="<?= admin_url('account/profile') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="avatar avatar-lg role-<?= (int) $user['role'] ?>"><?= e(initials($user['name'])) ?></span>
                <div>
                    <h2 class="h-card mb-1"><?= e($user['name']) ?></h2>
                    <span class="pill pill-info"><i class="bi bi-shield-check"></i> <?= e(role_label((int) $user['role'])) ?></span>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="aemail">Email đăng nhập</label>
                <input class="form-control" id="aemail" value="<?= e($user['email']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label" for="aname">Họ tên <span class="text-danger">*</span></label>
                <input class="form-control<?= invalid('name') ?>" id="aname" name="name" maxlength="100" value="<?= e($hasOld ? old('name') : $user['name']) ?>">
                <?= field_error('name') ?>
            </div>
            <div class="mb-4">
                <label class="form-label" for="aphone">Số điện thoại</label>
                <input class="form-control<?= invalid('phone') ?>" id="aphone" name="phone" inputmode="tel" maxlength="15" value="<?= e($hasOld ? old('phone') : (string) $user['phone']) ?>">
                <?= field_error('phone') ?>
            </div>
            <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> Lưu thông tin</button>
            <div class="small text-muted mt-3">Tài khoản tạo ngày <?= date_vn($user['created_at'], false) ?></div>
        </form>
    </div>
    <div class="col-lg-6">
        <form class="card-a p-4 h-100" method="post" action="<?= admin_url('account/password') ?>" novalidate>
            <?= csrf_field() ?>
            <h2 class="h-card">Đổi mật khẩu</h2>
            <div class="mb-3">
                <label class="form-label" for="cur">Mật khẩu hiện tại</label>
                <input class="form-control<?= invalid('current_password') ?>" type="password" id="cur" name="current_password" autocomplete="current-password">
                <?= field_error('current_password') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="newp">Mật khẩu mới</label>
                <input class="form-control<?= invalid('password') ?>" type="password" id="newp" name="password" autocomplete="new-password">
                <?= field_error('password') ?>
                <div class="form-text">Tối thiểu 6 ký tự.</div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="conf">Nhập lại mật khẩu mới</label>
                <input class="form-control<?= invalid('password_confirm') ?>" type="password" id="conf" name="password_confirm" autocomplete="new-password">
                <?= field_error('password_confirm') ?>
            </div>
            <button class="btn btn-primary" type="submit"><i class="bi bi-key"></i> Đổi mật khẩu</button>
        </form>
    </div>
</div>
