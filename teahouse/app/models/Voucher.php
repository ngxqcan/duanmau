<?php
class Voucher extends Model
{
    /**
     * Kiểm tra mã giảm giá với giá trị đơn hàng.
     * Trả về [voucher, null] nếu hợp lệ, hoặc [null, thông báo lỗi].
     * $lock = true: khóa dòng voucher (SELECT ... FOR UPDATE) khi đặt hàng trong transaction.
     */
    public static function check(string $code, int $subtotal, bool $lock = false): array
    {
        $voucher = self::one('SELECT * FROM tb_voucher WHERE code = ?' . ($lock ? ' FOR UPDATE' : ''), [trim($code)]);
        if (!$voucher || (int) $voucher['status'] !== 1) {
            return [null, 'Mã giảm giá không hợp lệ.'];
        }
        $now = date('Y-m-d H:i:s');
        if ($now < $voucher['start_date']) {
            return [null, 'Mã giảm giá chưa đến thời gian áp dụng.'];
        }
        if ($now > $voucher['end_date']) {
            return [null, 'Mã giảm giá không hợp lệ hoặc đã hết hạn.'];
        }
        if ((int) $voucher['quantity'] <= 0) {
            return [null, 'Mã giảm giá đã hết lượt sử dụng.'];
        }
        if ($subtotal < (int) $voucher['min_order']) {
            return [null, 'Đơn hàng chưa đủ điều kiện áp dụng mã (đơn tối thiểu ' . money($voucher['min_order']) . ').'];
        }
        return [$voucher, null];
    }

    public static function discountFor(array $voucher, int $subtotal): int
    {
        $discount = (int) $voucher['type'] === 1
            ? (int) round($subtotal * (int) $voucher['value'] / 100)
            : (int) $voucher['value'];
        return min($discount, $subtotal);
    }

    public static function label(array $voucher): string
    {
        return (int) $voucher['type'] === 1 ? 'Giảm ' . (int) $voucher['value'] . '%' : 'Giảm ' . money($voucher['value']);
    }

    /** Mã đang áp dụng được (hiển thị ở trang Khuyến mãi). */
    public static function available(): array
    {
        return self::all(
            'SELECT * FROM tb_voucher
             WHERE status = 1 AND quantity > 0 AND start_date <= NOW() AND end_date >= NOW()
             ORDER BY min_order, id'
        );
    }

    /* ---------- Quản trị ---------- */

    public static function listAll(): array
    {
        return self::all(
            'SELECT v.*, (SELECT COUNT(*) FROM tb_order o WHERE o.voucher_id = v.id AND o.status <> 4) AS used_count
             FROM tb_voucher v ORDER BY v.id DESC'
        );
    }

    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM tb_voucher WHERE id = ?', [$id]);
    }

    public static function codeExists(string $code, int $exceptId = 0): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_voucher WHERE code = ? AND id <> ?', [$code, $exceptId]);
    }

    public static function save(?int $id, array $d): void
    {
        $params = [$d['code'], $d['type'], $d['value'], $d['min_order'], $d['quantity'], $d['start_date'], $d['end_date'], $d['status']];
        if ($id) {
            $params[] = $id;
            self::run(
                'UPDATE tb_voucher SET code = ?, type = ?, value = ?, min_order = ?, quantity = ?, start_date = ?, end_date = ?, status = ?
                 WHERE id = ?',
                $params
            );
        } else {
            self::run(
                'INSERT INTO tb_voucher (code, type, value, min_order, quantity, start_date, end_date, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                $params
            );
        }
    }

    public static function setStatus(int $id, int $status): void
    {
        self::run('UPDATE tb_voucher SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function isUsed(int $id): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_order WHERE voucher_id = ? LIMIT 1', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM tb_voucher WHERE id = ?', [$id]);
    }

    public static function decrement(int $id): void
    {
        self::run('UPDATE tb_voucher SET quantity = quantity - 1 WHERE id = ? AND quantity > 0', [$id]);
    }

    public static function increment(int $id): void
    {
        self::run('UPDATE tb_voucher SET quantity = quantity + 1 WHERE id = ?', [$id]);
    }
}
