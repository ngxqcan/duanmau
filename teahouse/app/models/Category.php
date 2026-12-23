<?php
class Category extends Model
{
    /** Danh mục đang hiển thị kèm số đồ uống đang bán. */
    public static function active(): array
    {
        return self::all(
            'SELECT c.*, COUNT(p.id) AS product_count
             FROM tb_category c
             LEFT JOIN tb_product p ON p.category_id = c.id AND p.status = 1
             WHERE c.status = 1
             GROUP BY c.id
             ORDER BY c.id'
        );
    }

    /** Tất cả danh mục (trang quản trị) kèm tổng số đồ uống. */
    public static function allWithCounts(): array
    {
        return self::all(
            'SELECT c.*, COUNT(p.id) AS product_count, SUM(p.status = 1) AS active_count
             FROM tb_category c
             LEFT JOIN tb_product p ON p.category_id = c.id
             GROUP BY c.id
             ORDER BY c.id'
        );
    }

    public static function options(): array
    {
        return self::all('SELECT id, name, status FROM tb_category ORDER BY id');
    }

    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM tb_category WHERE id = ?', [$id]);
    }

    public static function create(string $name, ?string $image, int $status): int
    {
        return self::insert('INSERT INTO tb_category (name, image, status) VALUES (?, ?, ?)', [$name, $image, $status]);
    }

    public static function update(int $id, string $name, ?string $image, int $status): void
    {
        self::run('UPDATE tb_category SET name = ?, image = ?, status = ? WHERE id = ?', [$name, $image, $status, $id]);
    }

    public static function setStatus(int $id, int $status): void
    {
        self::run('UPDATE tb_category SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function productCount(int $id): int
    {
        return (int) self::value('SELECT COUNT(*) FROM tb_product WHERE category_id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM tb_category WHERE id = ?', [$id]);
    }
}
