<?php
class User extends Model
{
    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM tb_user WHERE id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return self::one('SELECT * FROM tb_user WHERE email = ?', [$email]);
    }

    public static function emailExists(string $email): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_user WHERE email = ?', [$email]);
    }

    public static function create(string $name, string $email, string $password, ?string $phone, int $role = 0): int
    {
        return self::insert(
            'INSERT INTO tb_user (name, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, 1)',
            [$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $role]
        );
    }

    public static function updateProfile(int $id, string $name, ?string $phone, ?string $address): void
    {
        self::run('UPDATE tb_user SET name = ?, phone = ?, address = ? WHERE id = ?', [$name, $phone, $address, $id]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        self::run('UPDATE tb_user SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function addPoints(int $id, int $points): void
    {
        self::run('UPDATE tb_user SET point = point + ? WHERE id = ?', [$points, $id]);
    }

    public static function setRole(int $id, int $role): void
    {
        self::run('UPDATE tb_user SET role = ? WHERE id = ?', [$role, $id]);
    }

    public static function setStatus(int $id, int $status): void
    {
        self::run('UPDATE tb_user SET status = ? WHERE id = ?', [$status, $id]);
    }

    /** Danh sách cho trang quản trị: [rows, total] */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where = ['1 = 1'];
        $params = [];
        if (($f['role'] ?? '') !== '') {
            $where[] = 'u.role = ?';
            $params[] = (int) $f['role'];
        }
        if (($f['status'] ?? '') !== '') {
            $where[] = 'u.status = ?';
            $params[] = (int) $f['status'];
        }
        if (($f['q'] ?? '') !== '') {
            $where[] = '(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) self::value("SELECT COUNT(*) FROM tb_user u WHERE $sqlWhere", $params);
        $offset = ($page - 1) * $perPage;
        $rows = self::all(
            "SELECT u.*,
                    (SELECT COUNT(*) FROM tb_order o WHERE o.user_id = u.id) AS order_count,
                    (SELECT COALESCE(SUM(o.total), 0) FROM tb_order o WHERE o.user_id = u.id AND o.status = 3) AS spent
             FROM tb_user u WHERE $sqlWhere ORDER BY u.id DESC LIMIT $perPage OFFSET $offset",
            $params
        );
        return [$rows, $total];
    }

    public static function countCustomers(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM tb_user WHERE role = 0');
    }

    public static function countNewCustomers(string $from, string $to): int
    {
        return (int) self::value(
            'SELECT COUNT(*) FROM tb_user WHERE role = 0 AND created_at >= ? AND created_at < ?',
            [$from, $to]
        );
    }
}
