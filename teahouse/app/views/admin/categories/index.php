<?php
/**
 * Quản lý danh mục: bảng bên trái, form thêm / sửa bên phải.
 * @var array $categories  @var ?array $editing
 */
$hasOld = !empty($GLOBALS['_old']);
$formName = $hasOld ? old('name') : ($editing['name'] ?? '');
$formStatus = (int) ($hasOld ? old('status', 1) : ($editing['status'] ?? 1));
?>
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card-a">
            <div class="table-responsive">
                <table class="table table-a align-middle mb-0">
                    <thead>
                    <tr>
                        <th style="width:64px">Ảnh</th>
                        <th>Tên danh mục</th>
                        <th class="text-center">Đồ uống đang bán / tổng</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories as $c): ?>
                        <?php $active = (int) $c['status'] === 1; ?>
                        <tr class="<?= $editing && (int) $editing['id'] === (int) $c['id'] ? 'is-selected' : '' ?><?= $active ? '' : ' row-muted' ?>">
                            <td><img class="thumb" src="<?= e(img_url($c['image'])) ?>" alt=""></td>
                            <td><span class="fw-semibold"><?= e($c['name']) ?></span><div class="small text-muted">Mã #<?= (int) $c['id'] ?></div></td>
                            <td class="text-center num"><?= (int) $c['active_count'] ?> / <?= (int) $c['product_count'] ?></td>
                            <td><span class="pill <?= $active ? 'pill-on' : 'pill-off' ?>"><i class="bi bi-<?= $active ? 'eye' : 'eye-slash' ?>"></i> <?= $active ? 'Hiển thị' : 'Đang ẩn' ?></span></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-light" href="<?= admin_url('categories', ['id' => $c['id']]) ?>"><i class="bi bi-pencil"></i> Sửa</a>
                                <form class="d-inline" method="post" action="<?= admin_url('category/toggle') ?>">
                                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button class="btn btn-sm btn-light" type="submit" title="<?= $active ? 'Ẩn danh mục khỏi thực đơn' : 'Hiển thị lại danh mục' ?>"
                                        <?= $active && (int) $c['active_count'] > 0 ? 'data-confirm="Ẩn danh mục &quot;' . e($c['name']) . '&quot;? ' . (int) $c['active_count'] . ' đồ uống trong danh mục sẽ không còn hiển thị trên thực đơn."' : '' ?>>
                                        <i class="bi bi-<?= $active ? 'eye-slash' : 'eye' ?>"></i><span class="visually-hidden"><?= $active ? 'Ẩn' : 'Hiện' ?></span>
                                    </button>
                                </form>
                                <form class="d-inline" method="post" action="<?= admin_url('category/delete') ?>">
                                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button class="btn btn-sm btn-light text-danger" type="submit" title="Xóa" data-confirm="Xóa danh mục &quot;<?= e($c['name']) ?>&quot;?">
                                        <i class="bi bi-trash"></i><span class="visually-hidden">Xóa</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-foot"><span class="text-muted small">Danh mục đang có đồ uống không thể xóa – hãy chọn Ẩn.</span></div>
        </div>
    </div>
    <div class="col-xl-4">
        <form class="card-a p-4" method="post" action="<?= admin_url('category/save') ?>" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h-card mb-0"><?= $editing ? 'Sửa danh mục' : 'Thêm danh mục' ?></h2>
                <?php if ($editing): ?><a class="small" href="<?= admin_url('categories') ?>">+ Thêm mới</a><?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="cname">Tên danh mục <span class="text-danger">*</span></label>
                <input class="form-control<?= invalid('name') ?>" id="cname" name="name" maxlength="100" value="<?= e($formName) ?>" placeholder="Ví dụ: Trà trái cây">
                <?= field_error('name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="cimage">Ảnh đại diện</label>
                <div class="d-flex gap-3 align-items-center">
                    <img class="thumb thumb-lg" id="catPreview" src="<?= e(img_url($editing['image'] ?? null)) ?>" alt="">
                    <input class="form-control<?= invalid('image') ?>" type="file" id="cimage" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="#catPreview">
                </div>
                <?= field_error('image') ?>
                <div class="form-text">JPG, PNG, WEBP hoặc GIF, tối đa 2MB.</div>
            </div>
            <div class="mb-4">
                <div class="form-label">Trạng thái</div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" id="cst1" value="1"<?= checked($formStatus === 1) ?>>
                    <label class="form-check-label" for="cst1">Hiển thị</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="status" id="cst0" value="0"<?= checked($formStatus === 0) ?>>
                    <label class="form-check-label" for="cst0">Ẩn</label>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-check2"></i> <?= $editing ? 'Lưu thay đổi' : 'Thêm danh mục' ?></button>
                <?php if ($editing): ?><a class="btn btn-light" href="<?= admin_url('categories') ?>">Hủy</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>
