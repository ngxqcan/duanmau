<?php
/**
 * Bộ định tuyến đơn giản: đọc tham số ?r=... và gọi Controller tương ứng.
 */
class App
{
    public static function run(array $routes): void
    {
        $route = trim((string) ($_GET['r'] ?? ''), '/');
        try {
            if (!isset($routes[$route])) {
                self::notFound();
                return;
            }
            [$class, $method] = $routes[$route];
            (new $class())->$method();
        } catch (PDOException $e) {
            self::fail(
                'Không kết nối được cơ sở dữ liệu',
                'Hãy kiểm tra Laragon đã bấm "Start All" và đã import file database/teahouse_db.sql.'
                . (APP_DEBUG ? ' Chi tiết: ' . $e->getMessage() : '')
            );
        } catch (Throwable $e) {
            self::fail(
                'Đã xảy ra lỗi',
                APP_DEBUG ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')' : 'Vui lòng thử lại sau.'
            );
        }
    }

    public static function notFound(): void
    {
        http_response_code(404);
        $title = 'Không tìm thấy trang';
        $message = 'Trang bạn yêu cầu không tồn tại hoặc đã bị gỡ bỏ.';
        require APP_PATH . '/views/errors/error.php';
    }

    private static function fail(string $title, string $message): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code(500);
        }
        require APP_PATH . '/views/errors/error.php';
    }
}
