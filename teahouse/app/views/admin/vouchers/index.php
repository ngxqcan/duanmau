<?php
/**
 * Danh sách voucher kèm trạng thái thực tế (đang áp dụng, hết hạn, chưa bắt đầu, hết lượt, đã khóa).
 * @var array $vouchers
 */
$now = date('Y-m-d H:i:s');
$stateOf = function (array $v) use ($now): array {
    if ((int) $v['status'] !== 1) {
        return ['Đã khóa', 'pill-off', 'lock'];
    }
    if ($now < $v['start_date']) {
        return ['Chưa bắt đầu', 'pill-info', 'hourglass'];
    }
    if ($now > $v['end_date']) {
        return ['Hết hạn', 'pill-off', 'calendar-x'];
    }
    if ((int) $v['quantity'] <= 0) {
        return ['Hết lượt', 'pill-warn', 'exclamation-circle'];
    }
    return ['Đang áp dụng', 'pill-on', 'check-circle'];
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Khách nhập mã ở giỏ hàng hoặc trang thanh toán. Mã đã được dùng trong đơn hàng chỉ có thể khóa, không thể xóa.</p>
    <a class="btn btn-success-strong" href="<?= admin_url('voucher/form') ?>"><i class="bi bi-plus-lg"></i> Tạo voucher</a>
</div>

<div class="card-a">
    <div class="table-responsive">
        <table class="table table-a align-middle mb-0">
            <thead>
            <tr>
                <th>Mã giảm giá</th>
                <th>Mức giảm</th>
                <th class="text-end">Đơn tối thiểu</th>
                <th class="text-end">Còn lại</th>
                <th class="text-end">Đã dùng</th>
                <th>Thời gian áp dụng</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$vouchers): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">Chưa có voucher nào.</td></tr>
            <?php endif; ?>
            <?php foreach ($vouchers as $v): ?>
                <?php [$stateLabel, $stateClass, $stateIcon] = $stateOf($v); $locked = (int) $v['status'] !== 1; ?>
                <tr class="<?= $stateClass === 'pill-on' ? '' : 'row-muted' ?>">
                    <td><span class="code-chip"><?= e($v['code']) ?></span></td>
                    <td class="fw-semibold"><?= e(Voucher::label($v)) ?></td>
                    <td class="text-end num"><?= (int) $v['min_order'] > 0 ? money($v['min_order']) : '—' ?></td>
                    <td class="text-end num"><?= number_format((int) $v['quantity'], 0, ',', '.') ?></td>
                    <td class="text-end num"><?= (int) $v['used_count'] ?></td>
                    <td class="small text-nowrap"><?= date_vn($v['start_date'], false) ?> – <?= date_vn($v['end_date'], false) ?></td>
                    <td><span class="pill <?= $stateClass ?>"><i class="bi bi-<?= $stateIcon ?>"></i> <?= $stateLabel ?></span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= admin_url('voucher/form', ['id' => $v['id']]) ?>"><i class="bi bi-pencil"></i> Sửa</a>
                        <form class="d-inline" method="post" action="<?= admin_url('voucher/toggle') ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                            <button class="btn btn-sm btn-light" type="submit" title="<?= $locked ? 'Mở khóa mã' : 'Khóa mã' ?>">
                                <i class="bi bi-<?= $locked ? 'unlock' : 'lock' ?>"></i><span class="visually-hidden"><?= $locked ? 'Mở khóa' : 'Khóa' ?></span>
                            </button>
                        </form>
                        <form class="d-inline" method="post" action="<?= admin_url('voucher/delete') ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                            <button class="btn btn-sm btn-light text-danger" type="submit" title="Xóa" data-confirm="Xóa voucher <?= e($v['code']) ?>?">
                                <i class="bi bi-trash"></i><span class="visually-hidden">Xóa</span>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
