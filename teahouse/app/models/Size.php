<?php
class Size extends Model
{
    public static function listAll(): array
    {
        return self::all('SELECT * FROM tb_size ORDER BY extra_price, id');
    }

    /** [id => row] */
    public static function map(): array
    {
        return array_column(self::listAll(), null, 'id');
    }

    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM tb_size WHERE id = ?', [$id]);
    }

    public static function save(?int $id, string $name, int $extra): void
    {
        if ($id) {
            self::run('UPDATE tb_size SET name = ?, extra_price = ? WHERE id = ?', [$name, $extra, $id]);
        } else {
            self::run('INSERT INTO tb_size (name, extra_price) VALUES (?, ?)', [$name, $extra]);
        }
    }

    public static function nameExists(string $name, int $exceptId = 0): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_size WHERE name = ? AND id <> ?', [$name, $exceptId]);
    }

    public static function isUsed(int $id): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_order_detail WHERE size_id = ? LIMIT 1', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM tb_size WHERE id = ?', [$id]);
    }
}
