<?php
/**
 * Quản lý đánh giá: hiển thị / ẩn / xóa.
 * @var array $filters  @var array $reviews  @var int $total  @var int $page  @var int $pages  @var ?float $average
 */
$hasFilter = $filters['q'] !== '' || $filters['status'] !== '' || $filters['rating'];
?>
<div class="card-a filter-bar mb-3">
    <form class="row g-2 align-items-end" method="get" action="<?= admin_url() ?>">
        <input type="hidden" name="r" value="reviews">
        <div class="col-md-4">
            <label class="form-label" for="rq">Tìm kiếm</label>
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="rq" name="q" value="<?= e($filters['q']) ?>" placeholder="Đồ uống, khách hàng, nội dung">
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label" for="rrating">Số sao</label>
            <select class="form-select" id="rrating" name="rating">
                <option value="">Tất cả</option>
                <?php for ($s = 5; $s >= 1; $s--): ?>
                    <option value="<?= $s ?>"<?= selected($filters['rating'], $s) ?>><?= $s ?> sao</option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label" for="rstatus">Trạng thái</label>
            <select class="form-select" id="rstatus" name="status">
                <option value="">Tất cả</option>
                <option value="1"<?= selected($filters['status'], '1') ?>>Đang hiển thị</option>
                <option value="0"<?= selected($filters['status'], '0') ?>>Đã ẩn</option>
            </select>
        </div>
        <div class="col-md-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            <?php if ($hasFilter): ?><a class="btn btn-light" href="<?= admin_url('reviews') ?>">Xóa lọc</a><?php endif; ?>
        </div>
        <div class="col-md text-md-end">
            <div class="rating-summary">
                <span class="big"><?= $average !== null ? number_format($average, 1, ',', '.') : '–' ?></span>
                <div class="text-start"><?= stars((float) $average) ?><div class="small text-muted">Điểm trung bình (đánh giá đang hiển thị)</div></div>
            </div>
        </div>
    </form>
</div>

<div class="card-a">
    <div class="table-responsive">
        <table class="table table-a align-middle mb-0">
            <thead>
            <tr>
                <th>Đồ uống</th>
                <th>Khách hàng</th>
                <th>Đánh giá</th>
                <th style="min-width:260px">Nội dung</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$reviews): ?>
                <tr><td colspan="6" class="text-center text-muted py-5">Không có đánh giá phù hợp.</td></tr>
            <?php endif; ?>
            <?php foreach ($reviews as $r): ?>
                <?php $visible = (int) $r['status'] === 1; ?>
                <tr class="<?= $visible ? '' : 'row-muted' ?>">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img class="thumb thumb-sm" src="<?= e(img_url($r['product_image'])) ?>" alt="">
                            <a class="fw-semibold text-body" href="<?= url('product', ['id' => $r['product_id']]) ?>" target="_blank" rel="noopener"><?= e($r['product_name']) ?></a>
                        </div>
                    </td>
                    <td><?= e($r['user_name']) ?><div class="small text-muted"><?= date_vn($r['created_at']) ?></div></td>
                    <td class="text-nowrap"><?= stars((float) $r['rating']) ?> <span class="small text-muted"><?= (int) $r['rating'] ?>/5</span></td>
                    <td class="small"><?= $r['content'] !== null && $r['content'] !== '' ? nl2br(e($r['content'])) : '<span class="text-muted">(Không có nội dung)</span>' ?></td>
                    <td><span class="pill <?= $visible ? 'pill-on' : 'pill-off' ?>"><i class="bi bi-<?= $visible ? 'eye' : 'eye-slash' ?>"></i> <?= $visible ? 'Hiển thị' : 'Đã ẩn' ?></span></td>
                    <td class="text-end text-nowrap">
                        <form class="d-inline" method="post" action="<?= admin_url('review/toggle') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <input type="hidden" name="status" value="<?= $visible ? 0 : 1 ?>">
                            <button class="btn btn-sm btn-light" type="submit"><i class="bi bi-<?= $visible ? 'eye-slash' : 'eye' ?>"></i> <?= $visible ? 'Ẩn' : 'Hiện' ?></button>
                        </form>
                        <form class="d-inline" method="post" action="<?= admin_url('review/delete') ?>">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <button class="btn btn-sm btn-light text-danger" type="submit" data-confirm="Xóa vĩnh viễn đánh giá này? Thao tác không thể hoàn tác.">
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
        <span class="text-muted small">Tổng <?= $total ?> đánh giá</span>
        <?= pagination($page, $pages) ?>
    </div>
</div>
