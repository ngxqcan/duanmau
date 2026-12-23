<?php
class Order extends Model
{
    /**
     * Tạo đơn hàng trong một transaction (đơn + từng ly + topping của từng ly).
     * Voucher được kiểm tra lại và khóa dòng (FOR UPDATE) để không bị dùng quá số lượt.
     * Ném DomainException khi voucher không còn hợp lệ.
     */
    public static function place(int $userId, array $info, array $items, array $summary): int
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $subtotal = (int) $summary['subtotal'];
            $voucherId = null;
            $discount = 0;
            if ($summary['voucher']) {
                [$voucher, $error] = Voucher::check($summary['voucher']['code'], $subtotal, true);
                if (!$voucher) {
                    throw new DomainException($error);
                }
                $voucherId = (int) $voucher['id'];
                $discount = Voucher::discountFor($voucher, $subtotal);
                Voucher::decrement($voucherId);
            }
            $shipping = (int) $summary['shipping'];
            $orderId = self::insert(
                'INSERT INTO tb_order (user_id, voucher_id, receiver_name, receiver_phone, address, note,
                                       subtotal, discount, shipping_fee, total, payment_method, payment_status, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0)',
                [
                    $userId, $voucherId, $info['receiver_name'], $info['receiver_phone'], $info['address'],
                    $info['note'] !== '' ? $info['note'] : null,
                    $subtotal, $discount, $shipping, $subtotal - $discount + $shipping, $info['payment_method'],
                ]
            );
            foreach ($items as $item) {
                $detailId = self::insert(
                    'INSERT INTO tb_order_detail (order_id, product_id, size_id, sugar, ice, quantity, price)
                     VALUES (?, ?, ?, ?, ?, ?, ?)',
                    [$orderId, $item['product']['id'], $item['size']['id'], $item['sugar'], $item['ice'], $item['qty'], $item['unit_price']]
                );
                foreach ($item['toppings'] as $topping) {
                    self::run(
                        'INSERT INTO tb_order_topping (order_detail_id, topping_id, price) VALUES (?, ?, ?)',
                        [$detailId, $topping['id'], $topping['price']]
                    );
                }
            }
            $db->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function find(int $id): ?array
    {
        return self::one(
            'SELECT o.*, u.name AS user_name, u.email AS user_email, u.point AS user_point, v.code AS voucher_code
             FROM tb_order o
             JOIN tb_user u ON u.id = o.user_id
             LEFT JOIN tb_voucher v ON v.id = o.voucher_id
             WHERE o.id = ?',
            [$id]
        );
    }

    public static function findForUser(int $id, int $userId): ?array
    {
        $order = self::find($id);
        return $order && (int) $order['user_id'] === $userId ? $order : null;
    }

    /** Các ly trong đơn, mỗi ly kèm danh sách topping. */
    public static function items(int $orderId): array
    {
        $rows = self::all(
            'SELECT d.*, p.name AS product_name, p.image AS product_image, p.status AS product_status, s.name AS size_name
             FROM tb_order_detail d
             JOIN tb_product p ON p.id = d.product_id
             JOIN tb_size s ON s.id = d.size_id
             WHERE d.order_id = ?
             ORDER BY d.id',
            [$orderId]
        );
        if (!$rows) {
            return [];
        }
        $ids = array_column($rows, 'id');
        $toppings = self::all(
            'SELECT ot.*, t.name FROM tb_order_topping ot JOIN tb_topping t ON t.id = ot.topping_id
             WHERE ot.order_detail_id IN (' . self::marks($ids) . ') ORDER BY ot.id',
            $ids
        );
        $byDetail = [];
        foreach ($toppings as $topping) {
            $byDetail[$topping['order_detail_id']][] = $topping;
        }
        foreach ($rows as &$row) {
            $row['toppings'] = $byDetail[$row['id']] ?? [];
        }
        unset($row);
        return $rows;
    }

    /* ---------- Phía khách hàng ---------- */

    public static function forUser(int $userId, ?int $status): array
    {
        $sql = 'SELECT o.*,
                       (SELECT SUM(d.quantity) FROM tb_order_detail d WHERE d.order_id = o.id) AS cup_count,
                       (SELECT GROUP_CONCAT(DISTINCT d.product_id) FROM tb_order_detail d WHERE d.order_id = o.id) AS product_ids,
                       (SELECT GROUP_CONCAT(p.name ORDER BY d.id SEPARATOR \', \')
                          FROM tb_order_detail d JOIN tb_product p ON p.id = d.product_id WHERE d.order_id = o.id) AS product_names,
                       (SELECT p.image FROM tb_order_detail d JOIN tb_product p ON p.id = d.product_id
                         WHERE d.order_id = o.id ORDER BY d.id LIMIT 1) AS first_image
                FROM tb_order o WHERE o.user_id = ?';
        $params = [$userId];
        if ($status !== null) {
            $sql .= ' AND o.status = ?';
            $params[] = $status;
        }
        return self::all($sql . ' ORDER BY o.created_at DESC, o.id DESC', $params);
    }

    public static function latestActiveForUser(int $userId): ?array
    {
        return self::one(
            'SELECT * FROM tb_order WHERE user_id = ? AND status IN (0, 1, 2) ORDER BY created_at DESC, id DESC LIMIT 1',
            [$userId]
        );
    }

    /** Khách chỉ được hủy khi đơn đang "Chờ xác nhận". */
    public static function cancelByCustomer(int $id, int $userId): bool
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $order = self::one('SELECT * FROM tb_order WHERE id = ? AND user_id = ? FOR UPDATE', [$id, $userId]);
            if (!$order || (int) $order['status'] !== 0) {
                $db->rollBack();
                return false;
            }
            $note = self::appendNote($order['note'], 'Khách hàng đã hủy đơn');
            if ((int) $order['payment_status'] === 1) {
                $note = self::appendNote($note, 'Cần hoàn tiền chuyển khoản cho khách');
            }
            self::run('UPDATE tb_order SET status = 4, note = ? WHERE id = ?', [$note, $id]);
            if ($order['voucher_id']) {
                Voucher::increment((int) $order['voucher_id']);
            }
            $db->commit();
            return true;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function markPaid(int $id): void
    {
        self::run('UPDATE tb_order SET payment_status = 1 WHERE id = ?', [$id]);
    }

    /* ---------- Phía nhân viên / quản trị ---------- */

    /**
     * Chuyển đơn sang trạng thái mới (chỉ được tiến lên: 0 -> 1 -> 2 -> 3).
     * Khi "Hoàn thành": đánh dấu đã thanh toán, cộng điểm cho khách (1 điểm / 10.000đ), cập nhật số lượng đã bán.
     */
    public static function advance(int $id, int $newStatus): array
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $order = self::one('SELECT * FROM tb_order WHERE id = ? FOR UPDATE', [$id]);
            $current = $order ? (int) $order['status'] : -1;
            $error = null;
            if (!$order) {
                $error = 'Không tìm thấy đơn hàng.';
            } elseif ($current >= 3) {
                $error = 'Đơn hàng đã ' . mb_strtolower(order_status_label($current)) . ', không thể cập nhật.';
            } elseif ($newStatus <= $current || $newStatus > 3) {
                $error = 'Trạng thái mới không hợp lệ.';
            }
            if ($error) {
                $db->rollBack();
                return [false, $error];
            }
            if ($newStatus === 3) {
                $points = intdiv((int) $order['total'], POINT_UNIT);
                self::run('UPDATE tb_order SET status = 3, payment_status = 1 WHERE id = ?', [$id]);
                User::addPoints((int) $order['user_id'], $points);
                self::run(
                    'UPDATE tb_product p
                     JOIN (SELECT product_id, SUM(quantity) AS qty FROM tb_order_detail WHERE order_id = ? GROUP BY product_id) d
                       ON d.product_id = p.id
                     SET p.sold = p.sold + d.qty',
                    [$id]
                );
                $message = 'Đơn #' . order_code($id) . ' đã hoàn thành. Khách hàng được cộng ' . $points . ' điểm tích lũy.';
            } else {
                self::run('UPDATE tb_order SET status = ? WHERE id = ?', [$newStatus, $id]);
                $message = 'Đã chuyển đơn #' . order_code($id) . ' sang "' . order_status_label($newStatus) . '".';
            }
            $db->commit();
            return [true, $message];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function cancelByStaff(int $id, string $reason): array
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $order = self::one('SELECT * FROM tb_order WHERE id = ? FOR UPDATE', [$id]);
            if (!$order || (int) $order['status'] >= 3) {
                $db->rollBack();
                return [false, 'Đơn hàng đã hoàn thành hoặc đã hủy, không thể hủy.'];
            }
            $note = self::appendNote($order['note'], 'Lý do hủy: ' . $reason);
            if ((int) $order['payment_status'] === 1) {
                $note = self::appendNote($note, 'Cần hoàn tiền chuyển khoản cho khách');
            }
            self::run('UPDATE tb_order SET status = 4, note = ? WHERE id = ?', [$note, $id]);
            if ($order['voucher_id']) {
                Voucher::increment((int) $order['voucher_id']);
            }
            $db->commit();
            return [true, 'Đã hủy đơn #' . order_code($id) . '.'];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    private static function appendNote(?string $note, string $text): string
    {
        $note = trim((string) $note);
        return mb_substr($note === '' ? $text : $note . ' | ' . $text, 0, 255);
    }

    /** Danh sách đơn cho trang quản lý: [rows, total] */
    public static function adminSearch(array $f, int $page, int $perPage): array
    {
        [$where, $params] = self::adminFilters($f, true);
        $total = (int) self::value("SELECT COUNT(*) FROM tb_order o WHERE $where", $params);
        $offset = ($page - 1) * $perPage;
        $rows = self::all(
            "SELECT o.*, u.name AS user_name,
                    (SELECT SUM(d.quantity) FROM tb_order_detail d WHERE d.order_id = o.id) AS cup_count
             FROM tb_order o JOIN tb_user u ON u.id = o.user_id
             WHERE $where ORDER BY o.created_at DESC, o.id DESC LIMIT $perPage OFFSET $offset",
            $params
        );
        return [$rows, $total];
    }

    /** Số đơn theo từng trạng thái, cùng điều kiện tìm kiếm / ngày. */
    public static function statusCounts(array $f): array
    {
        [$where, $params] = self::adminFilters($f, false);
        $counts = array_fill_keys(array_keys(ORDER_STATUS), 0);
        foreach (self::all("SELECT o.status, COUNT(*) AS total FROM tb_order o WHERE $where GROUP BY o.status", $params) as $row) {
            $counts[(int) $row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    private static function adminFilters(array $f, bool $withStatus): array
    {
        $where = ['1 = 1'];
        $params = [];
        if ($withStatus && ($f['status'] ?? '') !== '') {
            $where[] = 'o.status = ?';
            $params[] = (int) $f['status'];
        }
        $q = trim((string) ($f['q'] ?? ''));
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $id = order_id_from_code($q);
            if ($id !== null) {
                $where[] = '(o.id = ? OR o.receiver_phone LIKE ? OR o.receiver_name LIKE ?)';
                array_push($params, $id, $like, $like);
            } else {
                $where[] = '(o.receiver_phone LIKE ? OR o.receiver_name LIKE ?)';
                array_push($params, $like, $like);
            }
        }
        $date = (string) ($f['date'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $where[] = 'o.created_at >= ? AND o.created_at < ?';
            array_push($params, $date . ' 00:00:00', date('Y-m-d', strtotime($date . ' +1 day')) . ' 00:00:00');
        }
        return [implode(' AND ', $where), $params];
    }

    /* ---------- Thống kê ---------- */

    /** Tổng hợp trong khoảng [from, to): doanh thu (đơn hoàn thành), số đơn, ly đã bán... */
    public static function summaryBetween(string $from, string $to): array
    {
        $row = self::one(
            'SELECT COUNT(*) AS orders,
                    COALESCE(SUM(status = 3), 0) AS completed,
                    COALESCE(SUM(status = 4), 0) AS cancelled,
                    COALESCE(SUM(status IN (0, 1, 2)), 0) AS processing,
                    COALESCE(SUM(CASE WHEN status = 3 THEN total END), 0) AS revenue,
                    COALESCE(SUM(CASE WHEN status = 3 THEN discount END), 0) AS discount
             FROM tb_order WHERE created_at >= ? AND created_at < ?',
            [$from, $to]
        );
        $cups = (int) self::value(
            'SELECT COALESCE(SUM(d.quantity), 0) FROM tb_order_detail d JOIN tb_order o ON o.id = d.order_id
             WHERE o.status <> 4 AND o.created_at >= ? AND o.created_at < ?',
            [$from, $to]
        );
        return array_map('intval', $row) + ['cups' => $cups];
    }

    public static function countPending(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM tb_order WHERE status = 0');
    }

    /** Doanh thu từng ngày (đơn hoàn thành): ['Y-m-d' => ['revenue' => , 'orders' => ]] */
    public static function dailyRevenue(string $fromDate, string $toDate): array
    {
        $map = [];
        for ($t = strtotime($fromDate); $t <= strtotime($toDate); $t = strtotime('+1 day', $t)) {
            $map[date('Y-m-d', $t)] = ['revenue' => 0, 'orders' => 0];
        }
        $rows = self::all(
            'SELECT DATE(created_at) AS day, SUM(total) AS revenue, COUNT(*) AS orders
             FROM tb_order WHERE status = 3 AND created_at >= ? AND created_at < ?
             GROUP BY DATE(created_at)',
            [$fromDate . ' 00:00:00', date('Y-m-d', strtotime($toDate . ' +1 day')) . ' 00:00:00']
        );
        foreach ($rows as $row) {
            $map[$row['day']] = ['revenue' => (int) $row['revenue'], 'orders' => (int) $row['orders']];
        }
        return $map;
    }

    /** Đồ uống bán chạy trong khoảng thời gian (theo số ly của đơn hoàn thành). */
    public static function topProducts(string $from, string $to, int $limit): array
    {
        return self::all(
            "SELECT p.id, p.name, p.image, c.name AS category_name,
                    SUM(d.quantity) AS qty, SUM(d.quantity * d.price) AS revenue
             FROM tb_order_detail d
             JOIN tb_order o ON o.id = d.order_id
             JOIN tb_product p ON p.id = d.product_id
             JOIN tb_category c ON c.id = p.category_id
             WHERE o.status = 3 AND o.created_at >= ? AND o.created_at < ?
             GROUP BY p.id, p.name, p.image, c.name
             ORDER BY qty DESC, revenue DESC
             LIMIT $limit",
            [$from, $to]
        );
    }

    /** Doanh thu theo danh mục (tính theo thành tiền từng ly của đơn hoàn thành). */
    public static function revenueByCategory(string $from, string $to): array
    {
        return self::all(
            'SELECT c.name, SUM(d.quantity) AS qty, SUM(d.quantity * d.price) AS revenue
             FROM tb_order_detail d
             JOIN tb_order o ON o.id = d.order_id
             JOIN tb_product p ON p.id = d.product_id
             JOIN tb_category c ON c.id = p.category_id
             WHERE o.status = 3 AND o.created_at >= ? AND o.created_at < ?
             GROUP BY c.id, c.name
             ORDER BY revenue DESC',
            [$from, $to]
        );
    }

    public static function paymentSplit(string $from, string $to): array
    {
        $result = [1 => 0, 2 => 0];
        $rows = self::all(
            'SELECT payment_method, COUNT(*) AS total FROM tb_order
             WHERE status <> 4 AND created_at >= ? AND created_at < ? GROUP BY payment_method',
            [$from, $to]
        );
        foreach ($rows as $row) {
            $result[(int) $row['payment_method']] = (int) $row['total'];
        }
        return $result;
    }

    public static function latest(int $limit): array
    {
        return self::all(
            "SELECT o.*, u.name AS user_name FROM tb_order o JOIN tb_user u ON u.id = o.user_id
             ORDER BY o.created_at DESC, o.id DESC LIMIT $limit"
        );
    }
}
