<?php
class AccountController extends Controller
{
    public function profile(): void
    {
        $user = $this->customerOnly();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePost();
            $data = [
                'name'    => post_str('name'),
                'phone'   => normalize_phone(post_str('phone')),
                'address' => post_str('address'),
            ];
            $errors = [];
            if ($data['name'] === '') {
                $errors['name'] = 'Vui lòng nhập họ và tên.';
            } elseif (mb_strlen($data['name']) > 100) {
                $errors['name'] = 'Họ và tên tối đa 100 ký tự.';
            }
            if ($data['phone'] !== '' && !valid_phone($data['phone'])) {
                $errors['phone'] = 'Số điện thoại không hợp lệ (gồm 10 chữ số, bắt đầu bằng 0).';
            }
            if (mb_strlen($data['address']) > 255) {
                $errors['address'] = 'Địa chỉ tối đa 255 ký tự.';
            }
            if ($errors) {
                with_input($errors, $data);
                redirect(url('account'));
            }
            User::updateProfile((int) $user['id'], $data['name'], $data['phone'] ?: null, $data['address'] ?: null);
            flash('success', 'Cập nhật thông tin cá nhân thành công.');
            redirect(url('account'));
        }
        $this->render('account/profile', [
            'title'      => 'Thông tin cá nhân',
            'user'       => $user,
            'orderCount' => count(Order::forUser((int) $user['id'], 3)),
        ]);
    }

    public function password(): void
    {
        $user = $this->customerOnly();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePost();
            $errors = self::validatePasswordChange($user);
            if ($errors) {
                with_input($errors);
                redirect(url('account/password'));
            }
            User::updatePassword((int) $user['id'], (string) $_POST['password']);
            flash('success', 'Đổi mật khẩu thành công.');
            redirect(url('account/password'));
        }
        $this->render('account/password', ['title' => 'Đổi mật khẩu', 'user' => $user]);
    }

    /** Dùng chung cho trang tài khoản khách hàng và trang quản trị. */
    public static function validatePasswordChange(array $user): array
    {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirm'] ?? '');
        $errors = [];
        if (!password_verify($current, $user['password'])) {
            $errors['current_password'] = 'Mật khẩu hiện tại không đúng.';
        }
        if (mb_strlen($new) < 6) {
            $errors['password'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        } elseif ($new === $current) {
            $errors['password'] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
        }
        if ($confirm !== $new) {
            $errors['password_confirm'] = 'Mật khẩu nhập lại không khớp.';
        }
        return $errors;
    }

    /** Nhân viên / quản trị quản lý tài khoản trong trang quản trị. */
    private function customerOnly(): array
    {
        $user = $this->requireLogin();
        if (!is_customer($user)) {
            redirect(admin_url('account'));
        }
        return $user;
    }
}
