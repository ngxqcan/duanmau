<h1 class="auth-title">Tạo tài khoản</h1>
<p class="auth-sub">Đăng ký để đặt hàng, theo dõi đơn và tích điểm thành viên.</p>

<form method="post" action="<?= url('register') ?>" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="name">Họ và tên</label>
        <input class="form-control<?= invalid('name') ?>" id="name" name="name" value="<?= e(old('name')) ?>"
               placeholder="Nguyễn Văn A" maxlength="100" autocomplete="name" autofocus>
        <?= field_error('name') ?>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-sm-7">
            <label class="form-label" for="email">Email</label>
            <input class="form-control<?= invalid('email') ?>" type="email" id="email" name="email" value="<?= e(old('email')) ?>"
                   placeholder="ban@example.com" maxlength="100" autocomplete="email">
            <?= field_error('email') ?>
        </div>
        <div class="col-sm-5">
            <label class="form-label" for="phone">Số điện thoại</label>
            <input class="form-control<?= invalid('phone') ?>" type="tel" id="phone" name="phone" value="<?= e(old('phone')) ?>"
                   placeholder="09xxxxxxxx" maxlength="15" autocomplete="tel">
            <?= field_error('phone') ?>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <label class="form-label" for="password">Mật khẩu</label>
            <input class="form-control<?= invalid('password') ?>" type="password" id="password" name="password"
                   placeholder="Tối thiểu 6 ký tự" autocomplete="new-password">
            <?= field_error('password') ?>
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="password_confirm">Nhập lại mật khẩu</label>
            <input class="form-control<?= invalid('password_confirm') ?>" type="password" id="password_confirm" name="password_confirm"
                   placeholder="Nhập lại mật khẩu" autocomplete="new-password">
            <?= field_error('password_confirm') ?>
        </div>
    </div>
    <button class="btn btn-primary btn-lg w-100" type="submit">Đăng ký</button>
</form>
<p class="text-center mt-4 mb-0">Đã có tài khoản? <a class="fw-semibold" href="<?= url('login') ?>">Đăng nhập</a></p>
