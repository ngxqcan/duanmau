<?php
/**
 * Khởi tạo ứng dụng: cấu hình, session, autoload và các hàm tiện ích.
 * File này được nạp bởi index.php (trang khách hàng) và admin/index.php (trang quản trị).
 */
define('APP_PATH', ROOT_PATH . '/app');
require ROOT_PATH . '/config/config.php';

// Đường dẫn gốc của website, ví dụ "/teahouse" khi chạy tại http://localhost/teahouse
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (substr($scriptDir, -6) === '/admin') {
    $scriptDir = substr($scriptDir, 0, -6);
}
define('BASE_URL', rtrim($scriptDir, '/'));

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');

session_name('teahouse_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => BASE_URL === '' ? '/' : BASE_URL,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers/client', 'controllers/admin'] as $dir) {
        $file = APP_PATH . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP_PATH . '/core/helpers.php';
init_form_state();
