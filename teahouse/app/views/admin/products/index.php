<?php
/**
 * Danh sách đồ uống.
 * @var array $filters  @var array $products  @var int $total  @var int $page  @var int $pages  @var array $categories
 */
$hasFilter = $filters['q'] !== '' || $filters['cat'] || $filters['status'] !== '';
?>
<div class="card-a filter-bar mb-3">
    <form class="row g-2 align-items-end" method="get" action="<?= admin_url() ?>">
        <input type="hidden" name="r" value="products">
        <div class="col-md-4">
            <label class="form-label" for="pq">Tên đồ uống</label>
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="pq" name="q" value="<?= e($filters['q']) ?>" placeholder="Nhập tên đồ uống">
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-2">
            <label class="form-label" for="pcat">Danh mục</label>
            <select class="form-select" id="pcat" name="cat">
                <option value="">Tất cả</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"<?= selected($filters['cat'], $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label" for="pst">Trạng thái</label>
            <select class="form-select" id="pst" name="status">
                <option value="">Tất cả</option>
                <option value="1"<?= selected($filters['status'], '1') ?>>Đang bán</option>
                <option value="0"<?= selected($filters['status'], '0') ?>>Ngừng bán</option>
            </select>
        </div>
        <div class="col-md-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            <?php if ($hasFilter): ?><a class="btn btn-light" href="<?= admin_url('products') ?>">Xóa lọc</a><?php endif; ?>
        </div>
        <div class="col-md text-md-end">
            <a class="btn btn-success-strong" href="<?= admin_url('product/create') ?>"><i class="bi bi-plus-lg"></i> Thêm đồ uống</a>
        </div>
    </form>
</div>

<div class="card-a">
    <div class="table-responsive">
        <table class="table table-a align-middle mb-0">
            <thead>
            <tr>
                <th style="width:64px">Ảnh</th>
                <th>Tên đồ uống</th>
                <th>Danh mục</th>
                <th class="text-end">Giá gốc (S)</th>
                <th class="text-end">Đã bán</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$products): ?>
                <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-cup-straw fs-2 d-block mb-2"></i>Không tìm thấy đồ uống phù hợp.</td></tr>
            <?php endif; ?>
            <?php foreach ($products as $p): ?>
                <?php $active = (int) $p['status'] === 1; ?>
                <tr class="<?= $active ? '' : 'row-muted' ?>">
                    <td><img class="thumb" src="<?= e(img_url($p['image'])) ?>" alt=""></td>
                    <td>
                        <div class="fw-semibold"><?= e($p['name']) ?>
                            <?php if ((int) $p['is_hot'] === 1): ?><span class="tag-hot">HOT</span><?php endif; ?>
                        </div>
                        <div class="small text-muted">Mã #<?= (int) $p['id'] ?> · thêm <?= date_vn($p['created_at'], false) ?></div>
                    </td>
                    <td>
                        <?= e($p['category_name']) ?>
                        <?php if ((int) $p['category_status'] !== 1): ?><div class="small text-warning-strong"><i class="bi bi-eye-slash"></i> Danh mục đang ẩn</div><?php endif; ?>
                    </td>
                    <td class="text-end fw-semibold num"><?= money($p['price']) ?></td>
                    <td class="text-end num"><?= number_format((int) $p['sold'], 0, ',', '.') ?></td>
                    <td>
                        <span class="pill <?= $active ? 'pill-on' : 'pill-off' ?>"><i class="bi bi-<?= $active ? 'check-circle' : 'pause-circle' ?>"></i> <?= $active ? 'Đang bán' : 'Ngừng bán' ?></span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-light" href="<?= admin_url('product/edit', ['id' => $p['id']]) ?>" title="Sửa"><i class="bi bi-pencil"></i> Sửa</a>
                        <form class="d-inline" method="post" action="<?= admin_url('product/toggle') ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button class="btn btn-sm btn-light" type="submit" title="<?= $active ? 'Ngừng bán (ẩn khỏi thực đơn)' : 'Mở bán lại' ?>">
                                <i class="bi bi-<?= $active ? 'eye-slash' : 'eye' ?>"></i><span class="visually-hidden"><?= $active ? 'Ẩn' : 'Hiện' ?></span>
                            </button>
                        </form>
                        <form class="d-inline" method="post" action="<?= admin_url('product/delete') ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button class="btn btn-sm btn-light text-danger" type="submit" title="Xóa"
                                    data-confirm="Xóa đồ uống &quot;<?= e($p['name']) ?>&quot;? Nếu đồ uống đã có trong đơn hàng, hệ thống sẽ chuyển sang ngừng bán thay vì xóa.">
                                <i class="bi bi-trash"></i><span class="visually-hidden">Xóa</span>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="table-foot">
        <span class="text-muted small">Tổng <?= $total ?> đồ uống</span>
        <?= pagination($page, $pages) ?>
    </div>
</div>
