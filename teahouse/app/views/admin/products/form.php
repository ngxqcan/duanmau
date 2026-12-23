<?php
/**
 * Form thêm / sửa đồ uống. Kiểm tra dữ liệu ở máy chủ (novalidate) để hiện đúng thông báo của hệ thống.
 * @var ?array $product  @var array $categories
 */
$hasOld = !empty($GLOBALS['_old']);
$value = fn(string $field, $default = '') => $hasOld ? old($field, $default) : ($product[$field] ?? $default);
$isHot = $hasOld ? (bool) old('is_hot') : (bool) ($product['is_hot'] ?? false);
$status = (int) $value('status', 1);
$price = $value('price', '');
if (!$hasOld && $price !== '') {
    $price = (string) (int) $price;
}
?>
<a class="back-link" href="<?= admin_url('products') ?>"><i class="bi bi-arrow-left"></i> Danh sách đồ uống</a>

<form method="post" action="<?= admin_url('product/save') ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($product['id'] ?? 0) ?>">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-a p-4">
                <h2 class="h-card">Thông tin đồ uống</h2>
                <div class="mb-3">
                    <label class="form-label" for="name">Tên đồ uống <span class="text-danger">*</span></label>
                    <input class="form-control<?= invalid('name') ?>" id="name" name="name" maxlength="150" value="<?= e($value('name')) ?>" placeholder="Ví dụ: Trà sữa trân châu đường đen" autofocus>
                    <?= field_error('name') ?>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="category_id">Danh mục <span class="text-danger">*</span></label>
                        <select class="form-select<?= invalid('category_id') ?>" id="category_id" name="category_id">
                            <option value="">— Chọn danh mục —</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['id'] ?>"<?= selected($value('category_id'), $c['id']) ?>><?= e($c['name']) ?><?= (int) $c['status'] !== 1 ? ' (đang ẩn)' : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error('category_id') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="price">Giá gốc – size S <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input class="form-control<?= invalid('price') ?>" id="price" name="price" inputmode="numeric" value="<?= e($price) ?>" placeholder="35000">
                            <span class="input-group-text">đ</span>
                        </div>
                        <?= field_error('price') ?>
                        <div class="form-text">Size M, L cộng thêm phụ thu (cấu hình ở mục Size & Topping).</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="description">Mô tả</label>
                    <textarea class="form-control<?= invalid('description') ?>" id="description" name="description" rows="5" maxlength="2000" placeholder="Hương vị, thành phần nổi bật..."><?= e($value('description')) ?></textarea>
                    <?= field_error('description') ?>
                </div>
                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <div class="form-label">Trạng thái</div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="st1" value="1"<?= checked($status === 1) ?>>
                            <label class="form-check-label" for="st1">Đang bán</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="st0" value="0"<?= checked($status === 0) ?>>
                            <label class="form-check-label" for="st0">Ngừng bán (ẩn khỏi thực đơn)</label>
                        </div>
                    </div>
                    <div>
                        <div class="form-label">Nổi bật</div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_hot" id="is_hot" value="1"<?= checked($isHot) ?>>
                            <label class="form-check-label" for="is_hot">Gắn nhãn HOT</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-a p-4">
                <h2 class="h-card">Ảnh đồ uống</h2>
                <div class="image-drop">
                    <img id="imgPreview" src="<?= e(img_url($product['image'] ?? null)) ?>" alt="Ảnh xem trước">
                </div>
                <label class="form-label mt-3" for="image"><?= $product ? 'Đổi ảnh' : 'Chọn ảnh' ?></label>
                <input class="form-control<?= invalid('image') ?>" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="#imgPreview">
                <?= field_error('image') ?>
                <div class="form-text">JPG, PNG, WEBP hoặc GIF, tối đa 2MB. Ảnh dọc tỉ lệ 4:5 (ví dụ 800×1000) hiển thị đẹp nhất.</div>
                <?php if ($product): ?>
                    <hr>
                    <div class="small text-muted d-grid gap-1">
                        <span>Đã bán: <strong class="text-body"><?= number_format((int) $product['sold'], 0, ',', '.') ?> ly</strong></span>
                        <span>Đánh giá: <strong class="text-body"><?= $product['rating'] ? $product['rating'] . '/5 (' . (int) $product['review_count'] . ' lượt)' : 'chưa có' ?></strong></span>
                        <a href="<?= url('product', ['id' => $product['id']]) ?>" target="_blank" rel="noopener">Xem trên website <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button class="btn btn-primary btn-lg-ish" type="submit"><i class="bi bi-check2"></i> <?= $product ? 'Lưu thay đổi' : 'Thêm đồ uống' ?></button>
                <a class="btn btn-light" href="<?= admin_url('products') ?>">Hủy</a>
            </div>
        </div>
    </div>
</form>
