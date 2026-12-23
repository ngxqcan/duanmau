<?php
/** Tài khoản của nhân viên / quản trị viên: cập nhật thông tin và đổi mật khẩu. */
class AdminAccountController extends AdminController
{
    public function index(): void
    {
        $this->render('account/index', ['title' => 'Tài khoản của tôi', 'user' => $this->user]);
    }

    public function profile(): void
    {
        $this->requirePost();
        $name = post_str('name');
        $phone = normalize_phone(post_str('phone'));
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Vui lòng nhập họ tên (tối đa 100 ký tự).';
        }
        if ($phone !== '' && !valid_phone($phone)) {
            $errors['phone'] = 'Số điện thoại không hợp lệ (gồm 10 chữ số, bắt đầu bằng 0).';
        }
        if ($errors) {
            with_input($errors, ['name' => $name, 'phone' => $phone]);
            redirect(admin_url('account'));
        }
        User::updateProfile((int) $this->user['id'], $name, $phone ?: null, $this->user['address']);
        flash('success', 'Đã cập nhật thông tin tài khoản.');
        redirect(admin_url('account'));
    }

    public function password(): void
    {
        $this->requirePost();
        $errors = AccountController::validatePasswordChange($this->user);
        if ($errors) {
            with_input($errors);
            redirect(admin_url('account'));
        }
        User::updatePassword((int) $this->user['id'], (string) $_POST['password']);
        flash('success', 'Đổi mật khẩu thành công.');
        redirect(admin_url('account'));
    }
}
