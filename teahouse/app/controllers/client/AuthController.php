<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if ($user = current_user()) {
            redirect($this->homeFor($user));
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->render('auth/login', ['title' => 'Đăng nhập'], 'auth');
            return;
        }

        $this->requirePost();
        $email = mb_strtolower(post_str('email'));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];
        if ($email === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }
        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập mật khẩu.';
        }
        $user = null;
        if (!$errors) {
            $user = User::findByEmail($email);
            if (!$user || !password_verify($password, $user['password'])) {
                $errors['login'] = 'Email hoặc mật khẩu không đúng, vui lòng thử lại.';
            } elseif ((int) $user['status'] !== 1) {
                $errors['login'] = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng để được hỗ trợ.';
            }
        }
        if ($errors) {
            with_input($errors, ['email' => $email]);
            redirect(url('login'));
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            User::updatePassword((int) $user['id'], $password);
        }
        flash('success', 'Xin chào ' . $user['name'] . ', chúc bạn một ngày tốt lành!');
        redirect($this->homeFor($user, $this->pullIntended()));
    }

    public function register(): void
    {
        if (current_user()) {
            redirect(url());
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->render('auth/register', ['title' => 'Đăng ký tài khoản'], 'auth');
            return;
        }

        $this->requirePost();
        $data = [
            'name'  => post_str('name'),
            'email' => mb_strtolower(post_str('email')),
            'phone' => normalize_phone(post_str('phone')),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirm'] ?? '');

        $errors = [];
        if ($data['name'] === '') {
            $errors['name'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Họ và tên tối đa 100 ký tự.';
        }
        if ($data['email'] === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 100) {
            $errors['email'] = 'Email không đúng định dạng.';
        } elseif (User::emailExists($data['email'])) {
            $errors['email'] = 'Email đã được sử dụng.';
        }
        if ($data['phone'] === '') {
            $errors['phone'] = 'Vui lòng nhập số điện thoại.';
        } elseif (!valid_phone($data['phone'])) {
            $errors['phone'] = 'Số điện thoại không hợp lệ (gồm 10 chữ số, bắt đầu bằng 0).';
        }
        if (mb_strlen($password) < 6) {
            $errors['password'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        }
        if ($confirm !== $password) {
            $errors['password_confirm'] = 'Mật khẩu nhập lại không khớp.';
        }
        if ($errors) {
            with_input($errors, $data);
            redirect(url('register'));
        }

        try {
            User::create($data['name'], $data['email'], $password, $data['phone']);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            with_input(['email' => 'Email đã được sử dụng.'], $data);
            redirect(url('register'));
        }
        flash('success', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập để bắt đầu đặt hàng.');
        with_input([], ['email' => $data['email']]);
        redirect(url('login'));
    }

    public function logout(): void
    {
        $token = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? post_str('_token') : get_str('_token');
        if (!csrf_check($token)) {
            redirect(url());
        }
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Bạn đã đăng xuất. Hẹn gặp lại!');
        redirect(url());
    }

    private function pullIntended(): ?string
    {
        $intended = $_SESSION['intended'] ?? null;
        unset($_SESSION['intended']);
        return is_string($intended) ? safe_local_path($intended) : null;
    }

    /** Chuyển hướng theo vai trò: khách hàng -> trang chủ, nhân viên -> đơn hàng, quản trị -> dashboard. */
    private function homeFor(array $user, ?string $intended = null): string
    {
        $isAdminPath = $intended !== null && str_starts_with($intended, BASE_URL . '/admin');
        if ((int) $user['role'] === 0) {
            return $intended !== null && !$isAdminPath ? $intended : url();
        }
        if ($isAdminPath) {
            return $intended;
        }
        return (int) $user['role'] === 2 ? admin_url() : admin_url('orders');
    }
}
