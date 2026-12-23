<?php
/**
 * Controller cơ sở của trang quản trị.
 * - Chưa đăng nhập: chuyển đến trang đăng nhập.
 * - Khách hàng (role = 0): chuyển về trang chủ, không cho truy cập.
 * - Nhân viên (role = 1): chỉ quản lý đơn hàng và tài khoản của mình.
 * - Quản trị (role = 2): toàn quyền.
 */
abstract class AdminController extends Controller
{
    protected string $area = 'admin';
    protected array $user;

    public function __construct()
    {
        $user = current_user();
        if (!$user) {
            $_SESSION['intended'] = safe_local_path($_SERVER['REQUEST_URI'] ?? '');
            flash('warning', 'Vui lòng đăng nhập để vào trang quản trị.');
            redirect(url('login'));
        }
        if ((int) $user['role'] === 0) {
            flash('error', 'Bạn không có quyền truy cập trang quản trị.');
            redirect(url());
        }
        $this->user = $user;
    }

    protected function adminOnly(): void
    {
        if (!is_admin($this->user)) {
            flash('error', 'Chức năng này chỉ dành cho quản trị viên.');
            redirect(admin_url('orders'));
        }
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}
