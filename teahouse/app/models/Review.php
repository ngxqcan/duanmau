<?php
class Review extends Model
{
    public static function forProduct(int $productId, int $limit = 20): array
    {
        return self::all(
            "SELECT r.*, u.name AS user_name FROM tb_review r JOIN tb_user u ON u.id = r.user_id
             WHERE r.product_id = ? AND r.status = 1 ORDER BY r.created_at DESC LIMIT $limit",
            [$productId]
        );
    }

    /** Số lượng đánh giá theo từng mức sao: [5 => n, 4 => n, ...] */
    public static function distribution(int $productId): array
    {
        $result = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $rows = self::all(
            'SELECT rating, COUNT(*) AS total FROM tb_review WHERE product_id = ? AND status = 1 GROUP BY rating',
            [$productId]
        );
        foreach ($rows as $row) {
            $result[(int) $row['rating']] = (int) $row['total'];
        }
        return $result;
    }

    /** Khách chỉ được đánh giá đồ uống có trong đơn đã hoàn thành và chưa đánh giá trước đó. */
    public static function canReview(int $userId, int $productId): bool
    {
        $bought = self::value(
            'SELECT 1 FROM tb_order o JOIN tb_order_detail d ON d.order_id = o.id
             WHERE o.user_id = ? AND o.status = 3 AND d.product_id = ? LIMIT 1',
            [$userId, $productId]
        );
        return $bought && !self::hasReviewed($userId, $productId);
    }

    public static function hasReviewed(int $userId, int $productId): bool
    {
        return (bool) self::value('SELECT 1 FROM tb_review WHERE user_id = ? AND product_id = ?', [$userId, $productId]);
    }

    /** Danh sách id đồ uống mà khách đã đánh giá. */
    public static function reviewedProductIds(int $userId): array
    {
        return array_map('intval', array_column(
            self::all('SELECT product_id FROM tb_review WHERE user_id = ?', [$userId]),
            'product_id'
        ));
    }

    public static function create(int $userId, int $productId, int $rating, string $content): void
    {
        self::run(
            'INSERT INTO tb_review (user_id, product_id, rating, content, status) VALUES (?, ?, ?, ?, 1)',
            [$userId, $productId, $rating, $content]
        );
    }

    /* ---------- Quản trị ---------- */

    public static function search(array $f, int $page, int $perPage): array
    {
        $where = ['1 = 1'];
        $params = [];
        if (($f['status'] ?? '') !== '') {
            $where[] = 'r.status = ?';
            $params[] = (int) $f['status'];
        }
        if (!empty($f['rating'])) {
            $where[] = 'r.rating = ?';
            $params[] = (int) $f['rating'];
        }
        if (($f['q'] ?? '') !== '') {
            $where[] = '(p.name LIKE ? OR u.name LIKE ? OR r.content LIKE ?)';
            $like = '%' . addcslashes($f['q'], '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        $from = 'FROM tb_review r JOIN tb_user u ON u.id = r.user_id JOIN tb_product p ON p.id = r.product_id';
        $sqlWhere = implode(' AND ', $where);
        $total = (int) self::value("SELECT COUNT(*) $from WHERE $sqlWhere", $params);
        $offset = ($page - 1) * $perPage;
        $rows = self::all(
            "SELECT r.*, u.name AS user_name, p.name AS product_name, p.image AS product_image $from
             WHERE $sqlWhere ORDER BY r.created_at DESC, r.id DESC LIMIT $perPage OFFSET $offset",
            $params
        );
        return [$rows, $total];
    }

    public static function setStatus(int $id, int $status): void
    {
        self::run('UPDATE tb_review SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM tb_review WHERE id = ?', [$id]);
    }

    public static function averageAll(): ?float
    {
        $v = self::value('SELECT AVG(rating) FROM tb_review WHERE status = 1');
        return $v === null ? null : round((float) $v, 1);
    }
}
