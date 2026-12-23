<?php
/**
 * Giỏ hàng lưu trong SESSION.
 * Mỗi dòng được xác định bởi: đồ uống + size + mức đường + mức đá + danh sách topping.
 *  - Cùng đồ uống, cùng tùy chọn  -> cộng dồn số lượng trên cùng một dòng.
 *  - Khác một tùy chọn bất kỳ    -> tạo dòng mới.
 * Giá luôn được tính lại từ CSDL, không lấy giá do trình duyệt gửi lên.
 */
class Cart
{
    public const MAX_QTY = 99;

    private static array $notices = [];

    public static function key(int $productId, int $sizeId, int $sugar, int $ice, array $toppings): string
    {
        sort($toppings);
        return md5($productId . '|' . $sizeId . '|' . $sugar . '|' . $ice . '|' . implode(',', $toppings));
    }

    public static function raw(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    /** Thêm vào giỏ. Trả về true nếu cộng dồn vào dòng đã có. */
    public static function add(int $productId, int $sizeId, int $sugar, int $ice, array $toppings, int $qty): bool
    {
        $toppings = array_values(array_unique(array_map('intval', $toppings)));
        sort($toppings);
        $key = self::key($productId, $sizeId, $sugar, $ice, $toppings);
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['qty'] = min(self::MAX_QTY, $_SESSION['cart'][$key]['qty'] + $qty);
            return true;
        }
        $_SESSION['cart'][$key] = [
            'product_id' => $productId,
            'size_id'    => $sizeId,
            'sugar'      => $sugar,
            'ice'        => $ice,
            'toppings'   => $toppings,
            'qty'        => min(self::MAX_QTY, $qty),
        ];
        return false;
    }

    public static function setQty(string $key, int $qty): void
    {
        if (!isset($_SESSION['cart'][$key])) {
            return;
        }
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            $_SESSION['cart'][$key]['qty'] = min(self::MAX_QTY, $qty);
        }
    }

    public static function remove(string $key): void
    {
        unset($_SESSION['cart'][$key]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart'], $_SESSION['cart_voucher']);
    }

    public static function count(): int
    {
        return (int) array_sum(array_column(self::raw(), 'qty'));
    }

    /** Danh sách dòng trong giỏ kèm thông tin và giá lấy từ CSDL. */
    public static function items(): array
    {
        $raw = self::raw();
        if (!$raw) {
            return [];
        }
        $products = Product::findMany(array_unique(array_column($raw, 'product_id')));
        $sizes = Size::map();
        $toppings = Topping::map();

        $items = [];
        foreach ($raw as $key => $line) {
            $product = $products[$line['product_id']] ?? null;
            $size = $sizes[$line['size_id']] ?? null;
            if (!$product || (int) $product['status'] !== 1 || (int) $product['category_status'] !== 1 || !$size) {
                self::$notices[] = 'Đồ uống "' . ($product['name'] ?? 'không xác định') . '" đã ngừng bán nên được xóa khỏi giỏ hàng.';
                unset($_SESSION['cart'][$key]);
                continue;
            }
            $chosen = [];
            foreach ($line['toppings'] as $toppingId) {
                $topping = $toppings[$toppingId] ?? null;
                if (!$topping || (int) $topping['status'] !== 1) {
                    $chosen = null;
                    break;
                }
                $chosen[] = $topping;
            }
            if ($chosen === null) {
                self::$notices[] = 'Một topping của "' . $product['name'] . '" đã hết nên dòng này được xóa khỏi giỏ hàng, vui lòng chọn lại.';
                unset($_SESSION['cart'][$key]);
                continue;
            }
            $unit = (int) $product['price'] + (int) $size['extra_price'];
            foreach ($chosen as $topping) {
                $unit += (int) $topping['price'];
            }
            $items[] = [
                'key'        => $key,
                'product'    => $product,
                'size'       => $size,
                'sugar'      => (int) $line['sugar'],
                'ice'        => (int) $line['ice'],
                'toppings'   => $chosen,
                'qty'        => (int) $line['qty'],
                'unit_price' => $unit,
                'line_total' => $unit * (int) $line['qty'],
            ];
        }
        return $items;
    }

    /** Thông báo phát sinh khi đọc giỏ (đồ uống ngừng bán, topping hết...). */
    public static function notices(): array
    {
        $notices = self::$notices;
        self::$notices = [];
        return $notices;
    }

    /** Tạm tính, giảm giá, phí giao hàng, tổng tiền. */
    public static function summary(array $items): array
    {
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['line_total'];
        }
        $voucher = null;
        $voucherError = null;
        $discount = 0;
        $code = $_SESSION['cart_voucher'] ?? null;
        if ($code !== null && $items) {
            [$voucher, $voucherError] = Voucher::check($code, $subtotal);
            if ($voucher) {
                $discount = Voucher::discountFor($voucher, $subtotal);
            } else {
                $voucherError = 'Mã "' . $code . '" đã được gỡ: ' . $voucherError;
                unset($_SESSION['cart_voucher']);
            }
        }
        $shipping = ($subtotal === 0 || $subtotal >= FREESHIP_FROM) ? 0 : SHIPPING_FEE;
        return [
            'subtotal'      => $subtotal,
            'discount'      => $discount,
            'shipping'      => $shipping,
            'total'         => $subtotal - $discount + $shipping,
            'voucher'       => $voucher,
            'voucher_error' => $voucherError,
            'freeship_left' => $subtotal > 0 && $subtotal < FREESHIP_FROM ? FREESHIP_FROM - $subtotal : 0,
        ];
    }
}
