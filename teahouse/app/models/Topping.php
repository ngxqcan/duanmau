<?php
class Topping extends Model
{
    public static function listAll(): array
    {
        return self::all('SELECT * FROM tb_topping ORDER BY id');
    }

    public static function active(): array
    {
        return self::all('SELECT * FROM tb_topping WHERE status = 1 ORDER BY id');
    }

    /** [id => row] (gồm cả topping đã hết) */
    public static function map(): array
    {
        return array_column(self::listAll(), null, 'id');
    }

    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM tb_topping WHERE id = ?', [$id]);
    }

    public static function save(?int $id, string $name, int $price, int $status): void
    {
        if ($id) {
            self::run('UPDATE tb_topping SET name = ?, price = ?, status = ? WHERE id = ?', [$name, $price, $status, $id]);
        } else {
            self::run('INSERT INTO tb_topping (name, price, status) VALUES (?, ?, ?)', [$name, $price, $status]);
        }
    }

    public static function setStatus(int $id, int $status): void
    {
        self::run('UPDATE tb_topping SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function isUsed(int $id): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_order_topping WHERE topping_id = ? LIMIT 1', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM tb_topping WHERE id = ?', [$id]);
    }
}
