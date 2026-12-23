<?php
/**
 * Quản lý đơn hàng: lọc theo trạng thái / từ khóa / ngày, xem chi tiết bên phải, cập nhật trạng thái, hủy đơn.
 * @var array $filters  @var array $orders  @var int $total  @var int $page  @var int $pages
 * @var array $counts  @var ?array $selected  @var array $items
 */
$statusFilter = $filters['status'];
$allCount = array_sum($counts);
$hasFilter = $filters['q'] !== '' || $filters['date'] !== '';
?>
<div class="card-a filter-bar mb-3">
    <form class="row g-2 align-items-end" method="get" action="<?= admin_url() ?>">
        <input type="hidden" name="r" value="orders">
        <?php if ($statusFilter !== ''): ?><input type="hidden" name="status" value="<?= (int) $statusFilter ?>"><?php endif; ?>
        <div class="col-md-5 col-lg-4">
            <label class="form-label" for="fq">Tìm kiếm</label>
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="fq" name="q" value="<?= e($filters['q']) ?>" placeholder="Mã đơn, tên khách hoặc SĐT">
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-2">
            <label class="form-label" for="fdate">Ngày đặt</label>
            <input type="date" class="form-control" id="fdate" name="date" value="<?= e($filters['date']) ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-sm-6 col-md-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            <?php if ($hasFilter): ?><a class="btn btn-light" href="<?= e(url_with(['q' => null, 'date' => null, 'page' => null, 'id' => null])) ?>">Xóa lọc</a><?php endif; ?>
        </div>
    </form>
</div>

<nav class="status-tabs mb-3" aria-label="Lọc theo trạng thái">
    <a href="<?= e(url_with(['status' => null, 'page' => null, 'id' => null])) ?>" class="<?= $statusFilter === '' ? 'active' : '' ?>">Tất cả <span><?= $allCount ?></span></a>
    <?php foreach (ORDER_STATUS as $code => $label): ?>
        <a href="<?= e(url_with(['status' => $code, 'page' => null, 'id' => null])) ?>" class="<?= $statusFilter === $code ? 'active' : '' ?>">
            <?= e($label) ?> <span class="<?= $code === 0 && $counts[0] > 0 ? 'hot' : '' ?>"><?= $counts[$code] ?></span>
        </a>
    <?php endforeach; ?>
</nav>

<div class="row g-3">
    <div class="<?= $selected ? 'col-xl-7' : 'col-12' ?>">
        <div class="card-a">
            <div class="table-responsive">
                <table class="table table-a align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <?php if (!$selected): ?><th class="text-center">Số ly</th><?php endif; ?>
                        <th class="text-end">Tổng tiền</th>
                        <?php if (!$selected): ?><th>Thanh toán</th><th>Thời gian</th><?php endif; ?>
                        <th>Trạng thái</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$orders): ?>
                        <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Không có đơn hàng phù hợp.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($orders as $o): ?>
                        <?php $link = url_with(['id' => $o['id']]); $created = strtotime($o['created_at']); ?>
                        <tr class="row-link<?= $selected && (int) $selected['id'] === (int) $o['id'] ? ' is-selected' : '' ?>" data-href="<?= e($link) ?>">
                            <td class="text-nowrap">
                                <a class="fw-semibold" href="<?= e($link) ?>">#<?= order_code((int) $o['id']) ?></a>
                                <?php if ($selected): ?><div class="small text-muted"><?= date('H:i d/m', $created) ?></div><?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= e($o['receiver_name']) ?></div>
                                <div class="small text-muted"><?= e($o['receiver_phone']) ?><?= $selected ? ' · ' . (int) $o['cup_count'] . ' ly' : '' ?></div>
                            </td>
                            <?php if (!$selected): ?><td class="text-center num"><?= (int) $o['cup_count'] ?></td><?php endif; ?>
                            <td class="text-end fw-semibold num text-nowrap"><?= money($o['total']) ?></td>
                            <?php if (!$selected): ?>
                                <td class="small">
                                    <?= (int) $o['payment_method'] === 1 ? 'COD' : 'Chuyển khoản' ?>
                                    <div class="<?= (int) $o['payment_status'] === 1 ? 'text-success-strong' : 'text-muted' ?>">
                                        <?= (int) $o['payment_status'] === 1 ? 'Đã thanh toán' : 'Chưa thanh toán' ?>
                                    </div>
                                </td>
                                <td class="small text-nowrap"><?= date('H:i', $created) ?><div class="text-muted"><?= date('d/m/Y', $created) ?></div></td>
                            <?php endif; ?>
                            <td><?= order_status_badge((int) $o['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-foot">
                <span class="text-muted small">Tổng <?= $total ?> đơn hàng</span>
                <?= pagination($page, $pages) ?>
            </div>
        </div>
    </div>

    <?php if ($selected): ?>
        <?php
        $status = (int) $selected['status'];
        $nextLabels = [1 => 'Xác nhận & bắt đầu pha chế', 2 => 'Bắt đầu giao hàng', 3 => 'Hoàn thành đơn'];
        $cups = array_sum(array_column($items, 'quantity'));
        ?>
        <div class="col-xl-5">
            <aside class="card-a order-panel">
                <div class="order-panel-head">
                    <div>
                        <div class="small text-muted">Chi tiết đơn hàng</div>
                        <h2 class="mb-0">#<?= order_code((int) $selected['id']) ?></h2>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <?= order_status_badge($status) ?>
                        <a class="btn btn-icon btn-light" href="<?= e(url_with(['id' => null])) ?>" aria-label="Đóng chi tiết"><i class="bi bi-x-lg"></i></a>
                    </div>
                </div>

                <div class="order-progress" aria-label="Tiến trình đơn hàng">
                    <?php foreach ([0 => 'Chờ xác nhận', 1 => 'Pha chế', 2 => 'Đang giao', 3 => 'Hoàn thành'] as $step => $stepLabel): ?>
                        <div class="op-step<?= $status !== 4 && $status >= $step ? ' done' : '' ?><?= $status === $step ? ' current' : '' ?>">
                            <span class="dot"><i class="bi bi-check-lg"></i></span><small><?= $stepLabel ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="panel-section">
                    <div class="info-grid">
                        <div><span>Người nhận</span><strong><?= e($selected['receiver_name']) ?></strong></div>
                        <div><span>Điện thoại</span><strong><a href="tel:<?= e($selected['receiver_phone']) ?>"><?= e($selected['receiver_phone']) ?></a></strong></div>
                        <div class="span-2"><span>Địa chỉ giao hàng</span><strong><?= e($selected['address']) ?></strong></div>
                        <div><span>Tài khoản đặt</span><strong><?= e($selected['user_name']) ?></strong></div>
                        <div><span>Thời gian đặt</span><strong><?= date_vn($selected['created_at']) ?></strong></div>
                    </div>
                    <?php if ($selected['note']): ?>
                        <div class="note-box mt-3"><i class="bi bi-chat-left-text"></i> <?= e($selected['note']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="panel-section">
                    <h3><?= $cups ?> ly</h3>
                    <ul class="order-items">
                        <?php foreach ($items as $item): ?>
                            <li>
                                <img src="<?= e(img_url($item['product_image'])) ?>" alt="">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between gap-2">
                                        <span class="fw-semibold"><?= e($item['product_name']) ?> <span class="text-muted fw-normal">× <?= (int) $item['quantity'] ?></span></span>
                                        <span class="fw-semibold num"><?= money($item['price'] * $item['quantity']) ?></span>
                                    </div>
                                    <div class="small text-muted"><?= e(drink_options($item['size_name'], (int) $item['sugar'], (int) $item['ice'])) ?></div>
                                    <?php if ($item['toppings']): ?>
                                        <div class="small text-muted">Topping: <?= e(implode(', ', array_column($item['toppings'], 'name'))) ?></div>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <dl class="sum-rows">
                        <div><dt>Tạm tính</dt><dd class="num"><?= money($selected['subtotal']) ?></dd></div>
                        <?php if ((int) $selected['discount'] > 0): ?>
                            <div><dt>Giảm giá<?= $selected['voucher_code'] ? ' (' . e($selected['voucher_code']) . ')' : '' ?></dt><dd class="num">−<?= money($selected['discount']) ?></dd></div>
                        <?php endif; ?>
                        <div><dt>Phí giao hàng</dt><dd class="num"><?= (int) $selected['shipping_fee'] > 0 ? money($selected['shipping_fee']) : 'Miễn phí' ?></dd></div>
                        <div class="total"><dt>Tổng thanh toán</dt><dd class="num"><?= money($selected['total']) ?></dd></div>
                    </dl>
                    <div class="pay-line">
                        <span><i class="bi bi-<?= (int) $selected['payment_method'] === 1 ? 'cash-coin' : 'qr-code' ?>"></i> <?= e(payment_label((int) $selected['payment_method'])) ?></span>
                        <?php if ((int) $selected['payment_status'] === 1): ?>
                            <span class="text-success-strong fw-semibold"><i class="bi bi-check-circle-fill"></i> Đã thanh toán</span>
                        <?php else: ?>
                            <span class="text-muted"><i class="bi bi-clock"></i> Chưa thanh toán</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="panel-section panel-actions">
                    <?php if ($status < 3): ?>
                        <form method="post" action="<?= admin_url('order/status') ?>" class="mb-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_id" value="<?= (int) $selected['id'] ?>">
                            <input type="hidden" name="status" value="<?= $status + 1 ?>">
                            <button class="btn btn-primary w-100 btn-lg-ish" type="submit"
                                <?= $status + 1 === 3 ? 'data-confirm="Xác nhận đơn #' . order_code((int) $selected['id']) . ' đã giao thành công? Khách hàng sẽ được cộng ' . intdiv((int) $selected['total'], POINT_UNIT) . ' điểm."' : '' ?>>
                                <i class="bi bi-<?= $status === 0 ? 'check2-circle' : ($status === 1 ? 'truck' : 'bag-check') ?>"></i>
                                <?= $status === 0 ? 'Xác nhận đơn' : $nextLabels[$status + 1] ?>
                            </button>
                        </form>
                        <?php if ($status + 1 < 3): ?>
                            <form method="post" action="<?= admin_url('order/status') ?>" class="d-flex gap-2 mb-3">
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_id" value="<?= (int) $selected['id'] ?>">
                                <label class="visually-hidden" for="nextStatus">Chuyển trạng thái</label>
                                <select class="form-select form-select-sm" id="nextStatus" name="status">
                                    <?php for ($s = $status + 1; $s <= 3; $s++): ?>
                                        <option value="<?= $s ?>"><?= e(order_status_label($s)) ?></option>
                                    <?php endfor; ?>
                                </select>
                                <button class="btn btn-sm btn-outline-secondary text-nowrap" type="submit">Cập nhật</button>
                            </form>
                        <?php endif; ?>

                        <button class="btn btn-link link-danger p-0 small" type="button" data-bs-toggle="collapse" data-bs-target="#cancelBox" aria-expanded="false" aria-controls="cancelBox">
                            <i class="bi bi-x-circle"></i> Hủy đơn hàng
                        </button>
                        <div class="collapse<?= error_for('reason') ? ' show' : '' ?>" id="cancelBox">
                            <form method="post" action="<?= admin_url('order/cancel') ?>" class="cancel-box mt-2" novalidate>
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_id" value="<?= (int) $selected['id'] ?>">
                                <label class="form-label small fw-semibold" for="cancelReason">Lý do hủy <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm mb-2" data-fill-target="#cancelReason" aria-label="Chọn lý do có sẵn">
                                    <option value="">— Chọn lý do thường gặp —</option>
                                    <option>Khách yêu cầu hủy qua điện thoại</option>
                                    <option>Không liên lạc được với khách hàng</option>
                                    <option>Quán hết nguyên liệu cho đồ uống trong đơn</option>
                                    <option>Địa chỉ ngoài khu vực giao hàng</option>
                                </select>
                                <input class="form-control form-control-sm<?= invalid('reason') ?>" id="cancelReason" name="reason" maxlength="150" placeholder="Nhập lý do hủy đơn">
                                <div class="mb-2"><?= field_error('reason') ?></div>
                                <button class="btn btn-sm btn-danger" type="submit" data-confirm="Hủy đơn #<?= order_code((int) $selected['id']) ?>? Thao tác này không thể hoàn tác.">Xác nhận hủy đơn</button>
                            </form>
                        </div>
                    <?php elseif ($status === 3): ?>
                        <div class="done-box"><i class="bi bi-patch-check-fill"></i> Đơn đã hoàn thành · khách được cộng <?= intdiv((int) $selected['total'], POINT_UNIT) ?> điểm tích lũy.</div>
                    <?php else: ?>
                        <div class="done-box cancelled"><i class="bi bi-x-octagon-fill"></i> Đơn đã hủy. Không thể cập nhật thêm.</div>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>
