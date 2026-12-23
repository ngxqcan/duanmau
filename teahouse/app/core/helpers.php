<?php
/**
 * Các hàm tiện ích dùng chung cho Controller và View.
 */

const ORDER_STATUS = [
    0 => 'Chờ xác nhận',
    1 => 'Đang pha chế',
    2 => 'Đang giao',
    3 => 'Hoàn thành',
    4 => 'Đã hủy',
];
const ICE_LEVELS      = [0 => 'Không đá', 1 => 'Ít đá', 2 => 'Bình thường'];
const SUGAR_LEVELS    = [0, 30, 50, 70, 100];
const ROLES           = [0 => 'Khách hàng', 1 => 'Nhân viên', 2 => 'Quản trị'];
const PAYMENT_METHODS = [1 => 'Thanh toán khi nhận hàng (COD)', 2 => 'Chuyển khoản / Ví điện tử'];

/* ---------- Hiển thị an toàn ---------- */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function str_limit(string $text, int $length): string
{
    return mb_strlen($text) > $length ? rtrim(mb_substr($text, 0, $length)) . '…' : $text;
}

/* ---------- Đường dẫn ---------- */

/** Chuỗi truy vấn, giữ nguyên dấu "/" cho dễ đọc (?r=product/create). */
function build_query(array $query): string
{
    return $query ? '?' . str_replace('%2F', '/', http_build_query($query)) : '';
}

function url(string $route = '', array $params = []): string
{
    $query = $route === '' ? $params : ['r' => $route] + $params;
    return BASE_URL . '/' . build_query($query);
}

function admin_url(string $route = '', array $params = []): string
{
    $query = $route === '' ? $params : ['r' => $route] + $params;
    return BASE_URL . '/admin/' . build_query($query);
}

/** Đường dẫn trang hiện tại với một số tham số được thay đổi (dùng cho lọc, phân trang). */
function url_with(array $changes): string
{
    $params = array_merge($_GET, $changes);
    foreach ($params as $key => $value) {
        if ($value === null || $value === '' || $value === []) {
            unset($params[$key]);
        }
    }
    $base = defined('ADMIN_AREA') ? BASE_URL . '/admin/' : BASE_URL . '/';
    return $base . build_query($params);
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = ROOT_PATH . '/' . $path;
    return BASE_URL . '/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function img_url(?string $path): string
{
    if (!$path) {
        return asset('assets/images/no-image.svg');
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/** Quay lại trang trước (chỉ chấp nhận trang trong cùng website). */
function back(string $fallback = ''): never
{
    $target = safe_local_path($_SERVER['HTTP_REFERER'] ?? '');
    redirect($target ?? ($fallback !== '' ? $fallback : url()));
}

/** Trả về đường dẫn nội bộ (path + query) nếu $link thuộc website này, ngược lại null. */
function safe_local_path(?string $link): ?string
{
    if (!$link) {
        return null;
    }
    $parts = parse_url($link);
    if ($parts === false) {
        return null;
    }
    if (isset($parts['host'])) {
        $currentHost = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), PHP_URL_HOST);
        if (strcasecmp($parts['host'], (string) $currentHost) !== 0) {
            return null;
        }
    }
    $path = $parts['path'] ?? '/';
    if ($path === '' || $path[0] !== '/' || str_starts_with($path, '//')) {
        return null;
    }
    $base = BASE_URL . '/';
    if (BASE_URL !== '' && !str_starts_with($path . '/', $base)) {
        return null;
    }
    return $path . (isset($parts['query']) ? '?' . $parts['query'] : '');
}

/* ---------- Thông báo, lỗi nhập liệu, dữ liệu cũ ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][$type][] = $message;
}

function pull_flashes(): array
{
    $all = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $all;
}

/** Lưu lỗi từng trường + dữ liệu đã nhập để hiển thị lại sau khi chuyển hướng. */
function with_input(array $errors, array $old = []): void
{
    unset($old['password'], $old['password_confirm'], $old['current_password'], $old['_token']);
    $_SESSION['_errors'] = $errors;
    $_SESSION['_old'] = $old;
}

function init_form_state(): void
{
    $GLOBALS['_errors'] = $_SESSION['_errors'] ?? [];
    $GLOBALS['_old'] = $_SESSION['_old'] ?? [];
    unset($_SESSION['_errors'], $_SESSION['_old']);
}

function old(string $field, $default = '')
{
    return $GLOBALS['_old'][$field] ?? $default;
}

function error_for(string $field): ?string
{
    return $GLOBALS['_errors'][$field] ?? null;
}

function invalid(string $field): string
{
    return isset($GLOBALS['_errors'][$field]) ? ' is-invalid' : '';
}

function field_error(string $field): string
{
    $message = error_for($field);
    return $message ? '<div class="invalid-feedback d-block">' . e($message) . '</div>' : '';
}

/* ---------- Đọc dữ liệu từ request (luôn trả về đúng kiểu) ---------- */

function get_str(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function get_int(string $key, int $default = 0): int
{
    $value = $_GET[$key] ?? null;
    return is_string($value) && is_numeric($value) ? (int) $value : $default;
}

function post_str(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function post_int(string $key, int $default = 0): int
{
    $value = $_POST[$key] ?? null;
    return is_string($value) && is_numeric($value) ? (int) $value : $default;
}

/** Mảng số nguyên (vd: toppings[]) */
function post_ints(string $key): array
{
    $value = $_POST[$key] ?? [];
    if (!is_array($value)) {
        return [];
    }
    $ints = [];
    foreach ($value as $v) {
        if (is_string($v) && ctype_digit($v)) {
            $ints[] = (int) $v;
        }
    }
    return array_values(array_unique($ints));
}

function normalize_phone(string $phone): string
{
    return preg_replace('/[\s.\-]/', '', $phone);
}

/** Số điện thoại Việt Nam: 10 chữ số, bắt đầu bằng 0. */
function valid_phone(string $phone): bool
{
    return (bool) preg_match('/^0\d{9}$/', $phone);
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

function csrf_check(string $token): bool
{
    return $token !== '' && hash_equals(csrf_token(), $token);
}

/* ---------- Định dạng dữ liệu ---------- */

function money($amount): string
{
    return number_format((float) $amount, 0, ',', '.') . 'đ';
}

/** Số tiền rút gọn cho nhãn biểu đồ: 1,25tr · 350k · 0 */
function money_short($amount, ?string $unit = null): string
{
    $v = (float) $amount;
    if ($v == 0) {
        return '0';
    }
    $unit ??= $v >= 1000000 ? 'tr' : ($v >= 1000 ? 'k' : 'đ');
    $trim = fn(string $s) => str_contains($s, ',') ? rtrim(rtrim($s, '0'), ',') : $s;
    return match ($unit) {
        'tr'    => $trim(number_format($v / 1000000, 2, ',', '.')) . 'tr',
        'k'     => $trim(number_format($v / 1000, 1, ',', '.')) . 'k',
        default => number_format($v, 0, ',', '.') . 'đ',
    };
}

function order_code(int $id): string
{
    return 'TH' . (1000 + $id);
}

/** Chuyển "TH1048", "#TH1048" hoặc "1048" thành id đơn hàng. */
function order_id_from_code(string $code): ?int
{
    if (preg_match('/^#?(?:TH)?(\d+)$/i', trim($code), $m)) {
        $n = (int) $m[1];
        return $n > 1000 ? $n - 1000 : null;
    }
    return null;
}

function order_status_label(int $status): string
{
    return ORDER_STATUS[$status] ?? 'Không xác định';
}

function order_status_badge(int $status): string
{
    return '<span class="badge-status st-' . $status . '">' . e(order_status_label($status)) . '</span>';
}

function ice_label(int $ice): string
{
    return $ice === 2 ? 'Đá bình thường' : (ICE_LEVELS[$ice] ?? '');
}

function role_label(int $role): string
{
    return ROLES[$role] ?? '';
}

function payment_label(int $method): string
{
    return PAYMENT_METHODS[$method] ?? '';
}

/** Mô tả tùy chọn của một ly: "Size L · 50% đường · Ít đá" */
function drink_options(string $size, int $sugar, int $ice): string
{
    return 'Size ' . $size . ' · ' . $sugar . '% đường · ' . ice_label($ice);
}

function date_vn(?string $datetime, bool $withTime = true): string
{
    if (!$datetime) {
        return '';
    }
    return date($withTime ? 'H:i d/m/Y' : 'd/m/Y', strtotime($datetime));
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    if (!$parts || $parts[0] === '') {
        return '?';
    }
    $first = mb_substr($parts[0], 0, 1);
    $last = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
}

function stars(float $rating): string
{
    $html = '<span class="stars" aria-label="' . number_format($rating, 1) . ' trên 5 sao">';
    for ($i = 1; $i <= 5; $i++) {
        if ($rating >= $i) {
            $html .= '<i class="bi bi-star-fill"></i>';
        } elseif ($rating >= $i - 0.5) {
            $html .= '<i class="bi bi-star-half"></i>';
        } else {
            $html .= '<i class="bi bi-star"></i>';
        }
    }
    return $html . '</span>';
}

function selected($a, $b): string
{
    return (string) $a === (string) $b ? ' selected' : '';
}

function checked(bool $condition): string
{
    return $condition ? ' checked' : '';
}

/* ---------- Phân trang ---------- */

function page_param(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}

function pagination(int $page, int $pages): string
{
    if ($pages <= 1) {
        return '';
    }
    $item = function (string $label, ?int $target, bool $active = false, bool $disabled = false): string {
        $class = 'page-item' . ($active ? ' active' : '') . ($disabled ? ' disabled' : '');
        if ($target === null || $disabled) {
            return '<li class="' . $class . '"><span class="page-link">' . $label . '</span></li>';
        }
        return '<li class="' . $class . '"><a class="page-link" href="' . e(url_with(['page' => $target])) . '">' . $label . '</a></li>';
    };
    $html = '<nav aria-label="Phân trang"><ul class="pagination justify-content-center mb-0">';
    $html .= $item('<i class="bi bi-chevron-left"></i>', $page - 1, false, $page <= 1);
    for ($i = 1; $i <= $pages; $i++) {
        if ($pages > 7 && $i !== 1 && $i !== $pages && abs($i - $page) > 1) {
            if ($i === 2 || $i === $pages - 1) {
                $html .= $item('…', null, false, true);
            }
            continue;
        }
        $html .= $item((string) $i, $i, $i === $page);
    }
    $html .= $item('<i class="bi bi-chevron-right"></i>', $page + 1, false, $page >= $pages);
    return $html . '</ul></nav>';
}

/* ---------- Người dùng đăng nhập ---------- */

function current_user(bool $refresh = false): ?array
{
    static $loaded = false;
    static $user = null;
    if ($refresh) {
        $loaded = false;
    }
    if (!$loaded) {
        $loaded = true;
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $user = User::find((int) $_SESSION['user_id']);
            if (!$user || (int) $user['status'] !== 1) {
                unset($_SESSION['user_id']);
                $user = null;
            }
        }
    }
    return $user;
}

function is_customer(?array $user): bool
{
    return $user !== null && (int) $user['role'] === 0;
}

function is_admin(?array $user): bool
{
    return $user !== null && (int) $user['role'] === 2;
}
