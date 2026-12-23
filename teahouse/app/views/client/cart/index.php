<?php
/**
 * Giỏ hàng: tăng / giảm số lượng, xóa, áp mã giảm giá, xem tổng tiền.
 * @var array $items  @var array $summary
 */
$cups = 0;
foreach ($items as $item) {
    $cups += $item['qty'];
}
?>
<div class="container py-4">
    <div class="checkout-steps">
        <span class="active"><i class="bi bi-bag"></i> Giỏ hàng</span>
        <i class="bi bi-chevron-right"></i>
        <span><i class="bi bi-card-checklist"></i> Đặt hàng</span>
        <i class="bi bi-chevron-right"></i>
        <span><i class="bi bi-check2-circle"></i> Hoàn tất</span>
    </div>
    <h1 class="page-title">Giỏ hàng của bạn</h1>

    <?php if (!$items): ?>
        <div class="empty-state">
            <i class="bi bi-bag-heart"></i>
            <h2>Giỏ hàng đang trống</h2>
            <p>Chọn ngay một ly trà sữa thật ngon cho hôm nay nhé!</p>
            <a class="btn btn-primary px-4" href="<?= url('menu') ?>">Xem thực đơn</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-soft overflow-hidden">
                    <div class="table-responsive">
                        <table class="table cart-table align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Đồ uống</th>
                                <th class="text-nowrap">Đơn giá</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end text-nowrap">Thành tiền</th>
                                <th><span class="visually-hidden">Xóa</span></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex gap-3 align-items-center">
                                            <img class="cart-thumb" src="<?= e(img_url($item['product']['image'])) ?>" alt="">
                                            <div>
                                                <a class="cart-name" href="<?= url('product', ['id' => $item['product']['id']]) ?>"><?= e($item['product']['name']) ?></a>
                                                <div class="cart-opts"><?= e(drink_options($item['size']['name'], $item['sugar'], $item['ice'])) ?></div>
                                                <?php if ($item['toppings']): ?>
                                                    <div class="cart-opts">Topping: <?= e(implode(', ', array_map(fn($t) => $t['name'] . ' (+' . money($t['price']) . ')', $item['toppings']))) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap"><?= money($item['unit_price']) ?></td>
                                    <td>
                                        <div class="qty-stepper sm mx-auto">
                                            <form method="post" action="<?= url('cart/update') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                                <input type="hidden" name="qty" value="<?= $item['qty'] - 1 ?>">
                                                <button type="submit" aria-label="Giảm số lượng"><i class="bi bi-dash-lg"></i></button>
                                            </form>
                                            <span class="qty-value"><?= $item['qty'] ?></span>
                                            <form method="post" action="<?= url('cart/update') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                                <input type="hidden" name="qty" value="<?= $item['qty'] + 1 ?>">
                                                <button type="submit" aria-label="Tăng số lượng"<?= $item['qty'] >= Cart::MAX_QTY ? ' disabled' : '' ?>><i class="bi bi-plus-lg"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold text-caramel text-nowrap"><?= money($item['line_total']) ?></td>
                                    <td class="text-end">
                                        <form method="post" action="<?= url('cart/remove') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="key" value="<?= e($item['key']) ?>">
                                            <button class="btn-icon text-danger" type="submit" title="Xóa khỏi giỏ" aria-label="Xóa <?= e($item['product']['name']) ?>"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <a class="btn btn-link px-0 mt-2" href="<?= url('menu') ?>"><i class="bi bi-arrow-left"></i> Tiếp tục chọn đồ uống</a>
            </div>
            <div class="col-lg-4">
                <div class="summary-card">
                    <h2 class="h5 fw-bold mb-3">Tóm tắt đơn hàng</h2>
                    <?php $standalone = true; require __DIR__ . '/../partials/voucher_box.php'; ?>
                    <hr>
                    <?php require __DIR__ . '/../partials/summary_rows.php'; ?>
                    <a class="btn btn-primary btn-lg w-100 mt-3" href="<?= url('checkout') ?>">Tiến hành đặt hàng</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
