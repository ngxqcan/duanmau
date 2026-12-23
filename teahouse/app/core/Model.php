<?php
/**
 * Lớp Model cơ sở: các hàm truy vấn dùng prepared statement.
 */
abstract class Model
{
    protected static function db(): PDO
    {
        return Database::conn();
    }

    protected static function all(string $sql, array $params = []): array
    {
        $st = self::db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    protected static function one(string $sql, array $params = []): ?array
    {
        $st = self::db()->prepare($sql);
        $st->execute($params);
        $row = $st->fetch();
        return $row === false ? null : $row;
    }

    protected static function value(string $sql, array $params = [])
    {
        $st = self::db()->prepare($sql);
        $st->execute($params);
        $v = $st->fetchColumn();
        return $v === false ? null : $v;
    }

    protected static function run(string $sql, array $params = []): int
    {
        $st = self::db()->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }

    protected static function insert(string $sql, array $params = []): int
    {
        self::run($sql, $params);
        return (int) self::db()->lastInsertId();
    }

    /** Tạo chuỗi "?, ?, ?" cho câu lệnh IN (...) */
    protected static function marks(array $values): string
    {
        return implode(', ', array_fill(0, max(1, count($values)), '?'));
    }
}
