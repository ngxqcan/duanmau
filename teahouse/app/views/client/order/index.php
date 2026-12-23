<?php
/**
 * Đơn hàng của tôi: theo dõi đơn đang xử lý + lịch sử (lọc theo trạng thái, xem, đánh giá, mua lại).
 * @var array $user  @var array $orders  @var ?int $status  @var ?array $tracking  @var array $trackingItems  @var array $reviewed
 */
$accountTab = 'orders';
?>
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?php require __DIR__ . '/../account/_sidebar.php'; ?></div>
        <div class="col-lg-9">
            <?php if ($tracking): ?>
                <div class="account-card p-4 mb-4 tracking-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <div class="text-muted small">Đơn hàng đang xử lý</div>
                            <h2 class="h5 fw-bold mb-1">#<?= order_code((int) $tracking['id']) ?></h2>
                            <div class="small text-muted">Đặt lúc <?= date_vn($tracking['created_at']) ?> · <?= money($tracking['total']) ?></div>
                        </div>
                        <?= order_status_badge((int) $tracking['status']) ?>
                    </div>
                    <?php $stepStatus = (int) $tracking['status']; require __DIR__ . '/../partials/order_steps.php'; ?>
                    <div class="tracking-items">
                        <?php foreach (array_slice($trackingItems, 0, 3) as $item): ?>
                            <span class="tracking-item"><img src="<?= e(img_url($item['product_image'])) ?>" alt=""> <?= (int) $item['quantity'] ?> × <?= e($item['product_name']) ?></span>
                        <?php endforeach; ?>
                        <?php if (count($trackingItems) > 3): ?><span class="text-muted small">+<?= count($trackingItems) - 3 ?> món khác</span><?php endif; ?>
                        <a class="btn btn-sm btn-outline-primary ms-auto" href="<?= url('order', ['id' => $tracking['id']]) ?>">Xem chi tiết</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="account-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h1 class="h5 fw-bold mb-0">Lịch sử đơn hàng</h1>
                    <form method="get" action="<?= url() ?>" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="r" value="orders">
                        <label class="small text-muted text-nowrap" for="statusFilter">Trạng thái</label>
                        <select class="form-select form-select-sm js-auto-submit" id="statusFilter" name="status">
                            <option value="">Tất cả</option>
                            <?php foreach (ORDER_STATUS as $value => $label): ?>
                                <option value="<?= $value ?>"<?= $status === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-sm btn-light js-hide-if-js" type="submit">Lọc</button>
                    </form>
                </div>

                <?php if (!$orders): ?>
                    <div class="empty-state small-state">
                        <i class="bi bi-receipt"></i>
                        <p>Chưa có đơn hàng nào<?= $status !== null ? ' ở trạng thái này' : '' ?>.</p>
                        <a class="btn btn-primary px-4" href="<?= url('menu') ?>">Đặt đồ uống ngay</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle order-table mb-0">
                            <thead>
                            <tr><th>Đơn hàng</th><th>Đồ uống</th><th class="text-end">Tổng tiền</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($orders as $order): ?>
                                <?php
                                $productIds = array_map('intval', explode(',', (string) $order['product_ids']));
                                $needReview = (int) $order['status'] === 3 && array_diff($productIds, $reviewed);
                                ?>
                                <tr>
                                    <td class="text-nowrap">
                                        <div class="fw-semibold">#<?= order_code((int) $order['id']) ?></div>
                                        <small class="text-muted" title="<?= e(date_vn($order['created_at'])) ?>"><?= date('d/m/Y', strtotime($order['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img class="order-thumb" src="<?= e(img_url($order['first_image'])) ?>" alt="">
                                            <div class="small">
                                                <div class="text-truncate order-names"><?= e($order['product_names']) ?></div>
                                                <span class="text-muted"><?= (int) $order['cup_count'] ?> ly</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold text-nowrap"><?= money($order['total']) ?></td>
                                    <td><?= order_status_badge((int) $order['status']) ?></td>
                                    <td class="text-end">
                                        <div class="order-actions">
                                        <a class="btn btn-sm btn-light" href="<?= url('order', ['id' => $order['id']]) ?>">Xem</a>
                                        <?php if ($needReview): ?>
                                            <a class="btn btn-sm btn-outline-warning" href="<?= url('order', ['id' => $order['id']]) ?>#danh-gia">Đánh giá</a>
                                        <?php endif; ?>
                                        <?php if (in_array((int) $order['status'], [3, 4], true)): ?>
                                            <form class="d-inline" method="post" action="<?= url('order/reorder') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                                <button class="btn btn-sm btn-outline-primary" type="submit">Mua lại</button>
                                            </form>
                                        <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
