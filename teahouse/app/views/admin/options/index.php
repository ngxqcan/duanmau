<?php
/**
 * Size & Topping: sửa trực tiếp trên từng dòng.
 * @var array $sizes  @var array $toppings
 */
?>
<div class="row g-3">
    <div class="col-xl-5">
        <div class="card-a p-4 h-100">
            <h2 class="h-card">Size ly</h2>
            <p class="text-muted small">Giá một ly = giá gốc của đồ uống + phụ thu size + giá các topping.</p>
            <div class="opt-table">
                <div class="opt-row opt-head size-row"><span>Size</span><span>Phụ thu</span><span></span></div>
                <?php foreach ($sizes as $s): ?>
                    <form class="opt-row size-row" method="post" action="<?= admin_url('size/save') ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <input class="form-control form-control-sm" name="name" value="<?= e($s['name']) ?>" maxlength="10" aria-label="Tên size">
                        <div class="input-group input-group-sm">
                            <input class="form-control" name="extra_price" inputmode="numeric" value="<?= (int) $s['extra_price'] ?>" aria-label="Phụ thu size <?= e($s['name']) ?>">
                            <span class="input-group-text">đ</span>
                        </div>
                        <div class="d-flex gap-1 justify-content-end">
                            <button class="btn btn-sm btn-primary" type="submit" title="Lưu"><i class="bi bi-check-lg"></i><span class="visually-hidden">Lưu</span></button>
                            <button class="btn btn-sm btn-light text-danger" type="submit" formaction="<?= admin_url('size/delete') ?>" title="Xóa"
                                    data-confirm="Xóa size <?= e($s['name']) ?>?"><i class="bi bi-trash"></i><span class="visually-hidden">Xóa</span></button>
                        </div>
                    </form>
                <?php endforeach; ?>
                <form class="opt-row size-row opt-new" method="post" action="<?= admin_url('size/save') ?>">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm" name="name" maxlength="10" placeholder="Size mới (vd: XL)" aria-label="Tên size mới">
                    <div class="input-group input-group-sm">
                        <input class="form-control" name="extra_price" inputmode="numeric" placeholder="Phụ thu" aria-label="Phụ thu size mới">
                        <span class="input-group-text">đ</span>
                    </div>
                    <div class="text-end"><button class="btn btn-sm btn-outline-primary text-nowrap" type="submit"><i class="bi bi-plus-lg"></i> Thêm</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="card-a p-4 h-100">
            <h2 class="h-card">Topping</h2>
            <p class="text-muted small">Topping "Hết" vẫn hiện trên trang đồ uống nhưng khách không chọn được.</p>
            <div class="opt-table">
                <div class="opt-row opt-head topping-row"><span>Tên topping</span><span>Giá</span><span>Trạng thái</span><span></span></div>
                <?php foreach ($toppings as $t): ?>
                    <?php $on = (int) $t['status'] === 1; ?>
                    <form class="opt-row topping-row<?= $on ? '' : ' row-muted' ?>" method="post" action="<?= admin_url('topping/save') ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                        <input class="form-control form-control-sm" name="name" value="<?= e($t['name']) ?>" maxlength="100" aria-label="Tên topping">
                        <div class="input-group input-group-sm">
                            <input class="form-control" name="price" inputmode="numeric" value="<?= (int) $t['price'] ?>" aria-label="Giá <?= e($t['name']) ?>">
                            <span class="input-group-text">đ</span>
                        </div>
                        <select class="form-select form-select-sm" name="status" aria-label="Trạng thái <?= e($t['name']) ?>">
                            <option value="1"<?= selected($t['status'], 1) ?>>Còn</option>
                            <option value="0"<?= selected($t['status'], 0) ?>>Hết</option>
                        </select>
                        <div class="d-flex gap-1 justify-content-end">
                            <button class="btn btn-sm btn-primary" type="submit" title="Lưu"><i class="bi bi-check-lg"></i><span class="visually-hidden">Lưu</span></button>
                            <button class="btn btn-sm btn-light text-danger" type="submit" formaction="<?= admin_url('topping/delete') ?>" title="Xóa"
                                    data-confirm="Xóa topping &quot;<?= e($t['name']) ?>&quot;?"><i class="bi bi-trash"></i><span class="visually-hidden">Xóa</span></button>
                        </div>
                    </form>
                <?php endforeach; ?>
                <form class="opt-row topping-row opt-new" method="post" action="<?= admin_url('topping/save') ?>">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm" name="name" maxlength="100" placeholder="Topping mới" aria-label="Tên topping mới">
                    <div class="input-group input-group-sm">
                        <input class="form-control" name="price" inputmode="numeric" placeholder="Giá" aria-label="Giá topping mới">
                        <span class="input-group-text">đ</span>
                    </div>
                    <select class="form-select form-select-sm" name="status" aria-label="Trạng thái topping mới">
                        <option value="1">Còn</option>
                        <option value="0">Hết</option>
                    </select>
                    <div class="text-end"><button class="btn btn-sm btn-outline-primary text-nowrap" type="submit"><i class="bi bi-plus-lg"></i> Thêm</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
