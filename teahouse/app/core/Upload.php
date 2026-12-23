<?php
/**
 * Tải ảnh lên thư mục uploads/ (ảnh đồ uống, ảnh danh mục).
 * Chỉ nhận JPG / PNG / WEBP / GIF, tối đa 2MB, kiểm tra nội dung thật bằng finfo + getimagesize.
 */
class Upload
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /** Có file được chọn hay không. */
    public static function has(string $field): bool
    {
        return isset($_FILES[$field]) && is_array($_FILES[$field]) && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /** Kiểm tra file ảnh; trả về thông báo lỗi hoặc null nếu hợp lệ. */
    public static function validate(string $field): ?string
    {
        $file = $_FILES[$field];
        if (!is_string($file['tmp_name'] ?? null) || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? 'Ảnh vượt quá dung lượng cho phép (tối đa 2MB).'
                : 'Tải ảnh lên không thành công, vui lòng thử lại.';
        }
        if ($file['size'] > self::MAX_BYTES) {
            return 'Ảnh vượt quá dung lượng cho phép (tối đa 2MB).';
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            return 'Chỉ chấp nhận ảnh JPG, PNG, WEBP hoặc GIF.';
        }
        return null;
    }

    /** Lưu ảnh đã kiểm tra, trả về đường dẫn tương đối (vd: uploads/products/ab12.jpg). */
    public static function store(string $field, string $dir): string
    {
        $file = $_FILES[$field];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . self::TYPES[$mime];
        $target = ROOT_PATH . '/uploads/' . $dir;
        if (!is_dir($target)) {
            mkdir($target, 0775, true);
        }
        if (!move_uploaded_file($file['tmp_name'], $target . '/' . $name)) {
            throw new RuntimeException('Không thể lưu ảnh tải lên.');
        }
        return 'uploads/' . $dir . '/' . $name;
    }

    /** Xóa ảnh cũ do người dùng tải lên (không xóa ảnh mẫu trong assets/). */
    public static function remove(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && !str_contains($path, '..')) {
            $file = ROOT_PATH . '/' . $path;
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
}
