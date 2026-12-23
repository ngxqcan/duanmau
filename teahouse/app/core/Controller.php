<?php
/**
 * Controller cơ sở: hiển thị View trong Layout, kiểm tra quyền và request POST.
 */
abstract class Controller
{
    protected string $area = 'client';

    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require APP_PATH . '/views/' . $this->area . '/' . $view . '.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/' . $this->area . '/layouts/' . $layout . '.php';
    }

    protected function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    /** Chỉ chấp nhận POST có CSRF token hợp lệ. */
    protected function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            redirect($this->area === 'admin' ? admin_url() : url());
        }
        if (!csrf_check((string) ($_POST['_token'] ?? ''))) {
            if ($this->isAjax()) {
                $this->json(['ok' => false, 'message' => 'Phiên làm việc đã hết hạn, vui lòng tải lại trang.'], 419);
            }
            flash('error', 'Phiên làm việc đã hết hạn, vui lòng thử lại.');
            back();
        }
    }

    /** Bắt buộc đăng nhập; ghi nhớ trang đang mở để quay lại sau khi đăng nhập. */
    protected function requireLogin(): array
    {
        $user = current_user();
        if ($user) {
            return $user;
        }
        $isGet = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';
        $_SESSION['intended'] = $isGet
            ? safe_local_path($_SERVER['REQUEST_URI'] ?? '')
            : safe_local_path($_SERVER['HTTP_REFERER'] ?? '');
        if ($this->isAjax()) {
            $this->json(['ok' => false, 'redirect' => url('login'), 'message' => 'Vui lòng đăng nhập để mua hàng.'], 401);
        }
        flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect(url('login'));
    }

    /** Chức năng mua hàng chỉ dành cho tài khoản khách hàng (role = 0). */
    protected function requireCustomer(): array
    {
        $user = $this->requireLogin();
        if (!is_customer($user)) {
            $message = 'Chức năng mua hàng chỉ dành cho tài khoản khách hàng.';
            if ($this->isAjax()) {
                $this->json(['ok' => false, 'message' => $message], 403);
            }
            flash('warning', $message);
            redirect(url());
        }
        return $user;
    }

    protected function notFound(): never
    {
        App::notFound();
        exit;
    }
}
