<?php
/**
 * Form tạo / sửa voucher.
 * @var ?array $voucher
 */
$hasOld = !empty($GLOBALS['_old']);
$toInput = fn(?string $dt) => $dt ? date('Y-m-d\TH:i', strtotime($dt)) : '';
$value = function (string $field, $default = '') use ($hasOld, $voucher) {
    return $hasOld ? old($field, $default) : ($voucher[$field] ?? $default);
};
$type = (int) $value('type', 1);
$status = (int) $value('status', 1);
$start = $hasOld ? old('start_date') : ($voucher ? $toInput($voucher['start_date']) : date('Y-m-d\T00:00'));
$end = $hasOld ? old('end_date') : ($voucher ? $toInput($voucher['end_date']) : date('Y-m-d\T23:59', strtotime('+30 days')));
?>
<a class="back-link" href="<?= admin_url('vouchers') ?>"><i class="bi bi-arrow-left"></i> Danh sách voucher</a>

<form class="card-a p-4 form-narrow" method="post" action="<?= admin_url('voucher/save') ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($voucher['id'] ?? 0) ?>">
    <h2 class="h-card"><?= $voucher ? 'Sửa voucher ' . e($voucher['code']) : 'Tạo voucher mới' ?></h2>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="code">Mã giảm giá <span class="text-danger">*</span></label>
            <input class="form-control text-uppercase<?= invalid('code') ?>" id="code" name="code" maxlength="50" value="<?= e($value('code')) ?>" placeholder="VD: GIAM20K">
            <?= field_error('code') ?>
        </div>
        <div class="col-md-6">
            <div class="form-label">Loại giảm</div>
            <div class="btn-group w-100" role="group" aria-label="Loại giảm">
                <input type="radio" class="btn-check" name="type" id="type1" value="1"<?= checked($type === 1) ?>>
                <label class="btn btn-outline-primary" for="type1">Theo %</label>
                <input type="radio" class="btn-check" name="type" id="type2" value="2"<?= checked($type === 2) ?>>
                <label class="btn btn-outline-primary" for="type2">Số tiền</label>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="value">Giá trị giảm <span class="text-danger">*</span></label>
            <div class="input-group has-validation">
                <input class="form-control<?= invalid('value') ?>" id="value" name="value" inputmode="numeric" value="<?= e($value('value')) ?>">
                <span class="input-group-text" data-type-unit><?= $type === 1 ? '%' : 'đ' ?></span>
            </div>
            <?= field_error('value') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="min_order">Đơn tối thiểu</label>
            <div class="input-group has-validation">
                <input class="form-control<?= invalid('min_order') ?>" id="min_order" name="min_order" inputmode="numeric" value="<?= e($value('min_order', '0')) ?>">
                <span class="input-group-text">đ</span>
            </div>
            <?= field_error('min_order') ?>
            <div class="form-text">Nhập 0 nếu áp dụng cho mọi đơn.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="quantity">Số lượt còn lại <span class="text-danger">*</span></label>
            <input class="form-control<?= invalid('quantity') ?>" id="quantity" name="quantity" inputmode="numeric" value="<?= e($value('quantity', '100')) ?>">
            <?= field_error('quantity') ?>
        </div>
        <div class="col-md-6">
            <div class="form-label">Trạng thái</div>
            <div class="form-check form-switch mt-2">
                <input type="hidden" name="status" value="0">
                <input class="form-check-input" type="checkbox" role="switch" id="vstatus" name="status" value="1"<?= checked($status === 1) ?>>
                <label class="form-check-label" for="vstatus">Cho phép sử dụng</label>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="start_date">Bắt đầu <span class="text-danger">*</span></label>
            <input class="form-control<?= invalid('start_date') ?>" type="datetime-local" id="start_date" name="start_date" value="<?= e($start) ?>">
            <?= field_error('start_date') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="end_date">Kết thúc <span class="text-danger">*</span></label>
            <input class="form-control<?= invalid('end_date') ?>" type="datetime-local" id="end_date" name="end_date" value="<?= e($end) ?>">
            <?= field_error('end_date') ?>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> <?= $voucher ? 'Lưu thay đổi' : 'Tạo voucher' ?></button>
        <a class="btn btn-light" href="<?= admin_url('vouchers') ?>">Hủy</a>
    </div>
</form>
