<?php
/** Quản lý người dùng: xem danh sách, phân quyền, khóa / mở khóa, tạo tài khoản nhân viên. */
class AdminUserController extends AdminController
{
    private const PER_PAGE = 15;

    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        $role = get_str('role');
        $status = get_str('status');
        $filters = [
            'q'      => mb_substr(get_str('q'), 0, 100),
            'role'   => in_array($role, ['0', '1', '2'], true) ? $role : '',
            'status' => in_array($status, ['0', '1'], true) ? $status : '',
        ];
        $page = page_param();
        [$users, $total] = User::search($filters, $page, self::PER_PAGE);
        $this->render('users/index', [
            'title'   => 'Quản lý người dùng',
            'filters' => $filters,
            'users'   => $users,
            'total'   => $total,
            'page'    => $page,
            'pages'   => max(1, (int) ceil($total / self::PER_PAGE)),
            'me'      => (int) $this->user['id'],
        ]);
    }

    /** Admin tạo tài khoản (thường dùng để thêm nhân viên). */
    public function create(): void
    {
        $this->requirePost();
        $data = [
            'name'  => post_str('name'),
            'email' => mb_strtolower(post_str('email')),
            'phone' => normalize_phone(post_str('phone')),
            'role'  => post_int('role', 1),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];
        if ($data['name'] === '' || mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Vui lòng nhập họ tên (tối đa 100 ký tự).';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 100) {
            $errors['email'] = 'Email không đúng định dạng.';
        } elseif (User::emailExists($data['email'])) {
            $errors['email'] = 'Email đã được sử dụng.';
        }
        if ($data['phone'] !== '' && !valid_phone($data['phone'])) {
            $errors['phone'] = 'Số điện thoại không hợp lệ.';
        }
        if (!isset(ROLES[$data['role']])) {
            $errors['role'] = 'Vai trò không hợp lệ.';
        }
        if (mb_strlen($password) < 6) {
            $errors['password'] = 'Mật khẩu tối thiểu 6 ký tự.';
        }
        if ($errors) {
            with_input($errors, $data + ['open_create' => 1]);
            redirect(admin_url('users'));
        }
        User::create($data['name'], $data['email'], $password, $data['phone'] ?: null, $data['role']);
        flash('success', 'Đã tạo tài khoản ' . role_label($data['role']) . ' cho ' . $data['name'] . '.');
        redirect(admin_url('users'));
    }

    public function role(): void
    {
        $this->requirePost();
        $target = User::find(post_int('id'));
        $role = post_int('role', -1);
        if (!$target || !isset(ROLES[$role])) {
            flash('error', 'Dữ liệu phân quyền không hợp lệ.');
        } elseif ((int) $target['id'] === (int) $this->user['id']) {
            flash('error', 'Bạn không thể tự thay đổi vai trò của chính mình.');
        } else {
            User::setRole((int) $target['id'], $role);
            flash('success', 'Đã phân quyền ' . $target['name'] . ' thành ' . role_label($role) . '.');
        }
        back(admin_url('users'));
    }

    public function toggle(): void
    {
        $this->requirePost();
        $target = User::find(post_int('id'));
        if (!$target) {
            back(admin_url('users'));
        }
        if ((int) $target['id'] === (int) $this->user['id']) {
            flash('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
        } else {
            $status = (int) $target['status'] === 1 ? 0 : 1;
            User::setStatus((int) $target['id'], $status);
            flash('success', 'Tài khoản ' . $target['name'] . ($status ? ' đã được mở khóa.' : ' đã bị khóa.'));
        }
        back(admin_url('users'));
    }
}
