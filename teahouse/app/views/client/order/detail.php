<?php
/**
 * Chi tiết đơn hàng của khách: tiến trình, thông tin nhận hàng, thanh toán, các ly, hủy đơn, đánh giá.
 * @var array $user  @var array $order  @var array $items  @var array $reviewed
 */
$accountTab = 'orders';
$status = (int) $order['status'];
$code = order_code((int) $order['id']);
$awaitingPayment = (int) $order['payment_method'] === 2 && (int) $order['payment_status'] === 0 && $status === 0;
?>
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?php require __DIR__ . '/../account/_sidebar.php'; ?></div>
        <div class="col-lg-9">
            <a class="btn btn-link px-0 mb-2" href="<?= url('orders') ?>"><i class="bi bi-arrow-left"></i> Đơn hàng của tôi</a>

            <div class="account-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <h1 class="h4 fw-bold mb-1">Đơn hàng #<?= $code ?></h1>
                        <div class="text-muted small">Đặt lúc <?= date_vn($order['created_at']) ?></div>
                    </div>
                    <?= order_status_badge($status) ?>
                </div>

                <?php if ($status === 4): ?>
                    <div class="alert alert-danger mt-3 mb-0">
                        <i class="bi bi-x-octagon"></i> Đơn hàng đã bị hủy.
                        <?php if ($order['note']): ?><div class="small mt-1">Ghi chú: <?= e($order['note']) ?></div><?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php $stepStatus = $status; require __DIR__ . '/../partials/order_steps.php'; ?>
                <?php endif; ?>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <?php if ($awaitingPayment): ?>
                        <a class="btn btn-primary" href="<?= url('payment', ['id' => $order['id']]) ?>"><i class="bi bi-qr-code-scan"></i> Thanh toán ngay</a>
                    <?php endif; ?>
                    <?php if ($status === 0): ?>
                        <form method="post" action="<?= url('order/cancel') ?>" data-confirm="Bạn chắc chắn muốn hủy đơn #<?= $code ?>?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <button class="btn btn-outline-danger" type="submit"><i class="bi bi-x-circle"></i> Hủy đơn hàng</button>
                        </form>
                    <?php elseif (in_array($status, [1, 2], true)): ?>
                        <div class="text-muted small d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle"></i> Đơn hàng đã được cửa hàng xác nhận nên không thể hủy. Cần hỗ trợ, vui lòng gọi 1900 6868.
                        </div>
                    <?php endif; ?>
                    <?php if (in_array($status, [3, 4], true)): ?>
                        <form method="post" action="<?= url('order/reorder') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-arrow-repeat"></i> Mua lại</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="account-card p-4 h-100">
                        <h2 class="card-heading"><i class="bi bi-geo-alt"></i> Thông tin nhận hàng</h2>
                        <div class="fw-semibold"><?= e($order['receiver_name']) ?></div>
                        <div><?= e($order['receiver_phone']) ?></div>
                        <div class="text-muted"><?= e($order['address']) ?></div>
                        <?php if ($order['note'] && $status !== 4): ?><div class="small mt-2"><i class="bi bi-chat-left-text"></i> <?= e($order['note']) ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="account-card p-4 h-100">
                        <h2 class="card-heading"><i class="bi bi-wallet2"></i> Thanh toán</h2>
                        <div><?= e(payment_label((int) $order['payment_method'])) ?></div>
                        <div class="mt-1">
                            <?php if ((int) $order['payment_status'] === 1): ?>
                                <span class="badge text-bg-success">Đã thanh toán</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Chưa thanh toán</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($order['voucher_code']): ?><div class="small mt-2">Mã giảm giá: <strong><?= e($order['voucher_code']) ?></strong></div><?php endif; ?>
                        <?php if ($status === 3): ?>
                            <div class="small mt-2 text-success"><i class="bi bi-star-fill"></i> Đơn này được cộng <?= intdiv((int) $order['total'], POINT_UNIT) ?> điểm tích lũy</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="account-card p-4" id="danh-gia">
                <h2 class="card-heading"><i class="bi bi-cup-straw"></i> Đồ uống trong đơn</h2>
                <?php foreach ($items as $item): ?>
                    <?php $canReview = $status === 3 && !in_array((int) $item['product_id'], $reviewed, true); ?>
                    <div class="order-line">
                        <img src="<?= e(img_url($item['product_image'])) ?>" alt="">
                        <div class="flex-grow-1">
                            <a class="fw-semibold" href="<?= url('product', ['id' => $item['product_id']]) ?>"><?= e($item['product_name']) ?></a>
                            <div class="cart-opts"><?= e(drink_options($item['size_name'], (int) $item['sugar'], (int) $item['ice'])) ?></div>
                            <?php if ($item['toppings']): ?>
                                <div class="cart-opts">Topping: <?= e(implode(', ', array_map(fn($t) => $t['name'] . ' (+' . money($t['price']) . ')', $item['toppings']))) ?></div>
                            <?php endif; ?>
                            <?php if ($canReview): ?>
                                <button class="btn btn-sm btn-outline-warning mt-2" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#review-<?= (int) $item['id'] ?>" aria-expanded="false">
                                    <i class="bi bi-star"></i> Đánh giá
                                </button>
                            <?php elseif ($status === 3): ?>
                                <div class="small text-success mt-1"><i class="bi bi-check2"></i> Đã đánh giá</div>
                            <?php endif; ?>
                        </div>
                        <div class="text-end text-nowrap">
                            <div class="small text-muted"><?= (int) $item['quantity'] ?> × <?= money($item['price']) ?></div>
                            <div class="fw-bold"><?= money((int) $item['quantity'] * (int) $item['price']) ?></div>
                        </div>
                    </div>
                    <?php if ($canReview): ?>
                        <div class="collapse" id="review-<?= (int) $item['id'] ?>">
                            <form class="review-inline" method="post" action="<?= url('review') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                <div class="star-input mb-2">
                                    <?php for ($s = 5; $s >= 1; $s--): ?>
                                        <input type="radio" name="rating" value="<?= $s ?>" id="rate-<?= (int) $item['id'] ?>-<?= $s ?>"<?= checked($s === 5) ?>>
                                        <label for="rate-<?= (int) $item['id'] ?>-<?= $s ?>" title="<?= $s ?> sao"><i class="bi bi-star-fill"></i></label>
                                    <?php endfor; ?>
                                </div>
                                <textarea class="form-control mb-2" name="content" rows="2" maxlength="1000" placeholder="Cảm nhận của bạn về <?= e($item['product_name']) ?>…"></textarea>
                                <button class="btn btn-primary btn-sm px-3" type="submit">Gửi đánh giá</button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="order-totals">
                    <div class="summary-row"><span>Tạm tính</span><span><?= money($order['subtotal']) ?></span></div>
                    <div class="summary-row"><span>Giảm giá</span><span><?= (int) $order['discount'] ? '-' . money($order['discount']) : '0đ' ?></span></div>
                    <div class="summary-row"><span>Phí giao hàng</span><span><?= (int) $order['shipping_fee'] ? money($order['shipping_fee']) : 'Miễn phí' ?></span></div>
                    <div class="summary-row total"><span>Tổng thanh toán</span><span class="summary-total"><?= money($order['total']) ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>
