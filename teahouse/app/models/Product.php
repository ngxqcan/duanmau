<?php
class Product extends Model
{
    /** Khoảng giá lọc trên trang thực đơn: [nhãn, giá từ (>=), giá đến (<)] */
    public const PRICE_RANGES = [
        'u30'   => ['Dưới 30.000đ', 0, 30000],
        '30-40' => ['30.000đ – 40.000đ', 30000, 40000],
        '40-50' => ['40.000đ – 50.000đ', 40000, 50001],
        'o50'   => ['Trên 50.000đ', 50001, null],
    ];

    public const SORTS = [
        'best'       => 'Bán chạy nhất',
        'new'        => 'Mới nhất',
        'price_asc'  => 'Giá tăng dần',
        'price_desc' => 'Giá giảm dần',
    ];

    private const SELECT = 'SELECT p.*, c.name AS category_name, c.status AS category_status
                            FROM tb_product p JOIN tb_category c ON c.id = p.category_id';

    /** Tìm kiếm, lọc, sắp xếp cho trang thực đơn: [rows, total] */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where = ['p.status = 1', 'c.status = 1'];
        $params = [];
        if (!empty($f['cat'])) {
            $where[] = 'p.category_id = ?';
            $params[] = (int) $f['cat'];
        }
        if (($f['q'] ?? '') !== '') {
            $where[] = '(p.name LIKE ? OR c.name LIKE ?)';
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            array_push($params, $like, $like);
        }
        $ranges = [];
        foreach ((array) ($f['price'] ?? []) as $key) {
            if (!isset(self::PRICE_RANGES[$key])) {
                continue;
            }
            [, $min, $max] = self::PRICE_RANGES[$key];
            if ($max === null) {
                $ranges[] = 'p.price >= ?';
                $params[] = $min;
            } else {
                $ranges[] = '(p.price >= ? AND p.price < ?)';
                array_push($params, $min, $max);
            }
        }
        if ($ranges) {
            $where[] = '(' . implode(' OR ', $ranges) . ')';
        }
        $order = match ($f['sort'] ?? 'best') {
            'new'        => 'p.created_at DESC, p.id DESC',
            'price_asc'  => 'p.price ASC, p.id ASC',
            'price_desc' => 'p.price DESC, p.id ASC',
            default      => 'p.sold DESC, p.id ASC',
        };
        $sqlWhere = implode(' AND ', $where);
        $total = (int) self::value("SELECT COUNT(*) FROM tb_product p JOIN tb_category c ON c.id = p.category_id WHERE $sqlWhere", $params);
        $offset = ($page - 1) * $perPage;
        $rows = self::all(self::SELECT . " WHERE $sqlWhere ORDER BY $order LIMIT $perPage OFFSET $offset", $params);
        return [$rows, $total];
    }

    public static function countActive(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM tb_product p JOIN tb_category c ON c.id = p.category_id WHERE p.status = 1 AND c.status = 1');
    }

    public static function bestSellers(int $limit): array
    {
        return self::all(self::SELECT . " WHERE p.status = 1 AND c.status = 1 ORDER BY p.sold DESC, p.id LIMIT $limit");
    }

    public static function newest(int $limit): array
    {
        return self::all(self::SELECT . " WHERE p.status = 1 AND c.status = 1 ORDER BY p.created_at DESC, p.id DESC LIMIT $limit");
    }

    /** Đồ uống bán chạy nhất (theo tổng số ly đã bán). */
    public static function topSold(int $limit): array
    {
        return self::all(self::SELECT . " ORDER BY p.sold DESC, p.id LIMIT $limit");
    }

    public static function related(int $categoryId, int $exceptId, int $limit): array
    {
        return self::all(
            self::SELECT . " WHERE p.status = 1 AND c.status = 1 AND p.category_id = ? AND p.id <> ? ORDER BY p.sold DESC LIMIT $limit",
            [$categoryId, $exceptId]
        );
    }

    /** Chi tiết đồ uống kèm điểm đánh giá trung bình. */
    public static function find(int $id): ?array
    {
        return self::one(
            'SELECT p.*, c.name AS category_name, c.status AS category_status,
                    (SELECT ROUND(AVG(r.rating), 1) FROM tb_review r WHERE r.product_id = p.id AND r.status = 1) AS rating,
                    (SELECT COUNT(*) FROM tb_review r WHERE r.product_id = p.id AND r.status = 1) AS review_count
             FROM tb_product p JOIN tb_category c ON c.id = p.category_id
             WHERE p.id = ?',
            [$id]
        );
    }

    /** Lấy nhiều đồ uống theo id: [id => row] */
    public static function findMany(array $ids): array
    {
        $ids = array_values(array_map('intval', $ids));
        if (!$ids) {
            return [];
        }
        $rows = self::all(self::SELECT . ' WHERE p.id IN (' . self::marks($ids) . ')', $ids);
        return array_column($rows, null, 'id');
    }

    /* ---------- Quản trị ---------- */

    public static function adminSearch(array $f, int $page, int $perPage): array
    {
        $where = ['1 = 1'];
        $params = [];
        if (!empty($f['cat'])) {
            $where[] = 'p.category_id = ?';
            $params[] = (int) $f['cat'];
        }
        if (($f['status'] ?? '') !== '') {
            $where[] = 'p.status = ?';
            $params[] = (int) $f['status'];
        }
        if (($f['q'] ?? '') !== '') {
            $where[] = 'p.name LIKE ?';
            $params[] = '%' . addcslashes($f['q'], '%_\\') . '%';
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) self::value("SELECT COUNT(*) FROM tb_product p WHERE $sqlWhere", $params);
        $offset = ($page - 1) * $perPage;
        $rows = self::all(self::SELECT . " WHERE $sqlWhere ORDER BY p.id DESC LIMIT $perPage OFFSET $offset", $params);
        return [$rows, $total];
    }

    public static function create(array $d): int
    {
        return self::insert(
            'INSERT INTO tb_product (category_id, name, price, image, description, is_hot, sold, status)
             VALUES (?, ?, ?, ?, ?, ?, 0, ?)',
            [$d['category_id'], $d['name'], $d['price'], $d['image'], $d['description'], $d['is_hot'], $d['status']]
        );
    }

    public static function update(int $id, array $d): void
    {
        self::run(
            'UPDATE tb_product SET category_id = ?, name = ?, price = ?, image = ?, description = ?, is_hot = ?, status = ?
             WHERE id = ?',
            [$d['category_id'], $d['name'], $d['price'], $d['image'], $d['description'], $d['is_hot'], $d['status'], $id]
        );
    }

    public static function setStatus(int $id, int $status): void
    {
        self::run('UPDATE tb_product SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function hasOrders(int $id): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_order_detail WHERE product_id = ? LIMIT 1', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM tb_review WHERE product_id = ?', [$id]);
        self::run('DELETE FROM tb_product WHERE id = ?', [$id]);
    }
}
