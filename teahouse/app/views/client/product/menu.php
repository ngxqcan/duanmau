<?php
/**
 * Thực đơn: lọc theo danh mục, khoảng giá; sắp xếp; phân trang.
 * @var array $filters  @var array $products  @var int $total  @var int $page  @var int $pages
 * @var array $categories  @var int $allCount  @var ?array $current  @var string $heading
 */
?>
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url() ?>">Trang chủ</a></li>
            <?php if ($current): ?>
                <li class="breadcrumb-item"><a href="<?= url('menu') ?>">Thực đơn</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($current['name']) ?></li>
            <?php else: ?>
                <li class="breadcrumb-item active" aria-current="page">Thực đơn</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="row g-4">
        <aside class="col-lg-3">
            <form class="filter-card" method="get" action="<?= url() ?>">
                <input type="hidden" name="r" value="menu">
                <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
                <?php if ($filters['cat']): ?><input type="hidden" name="cat" value="<?= (int) $filters['cat'] ?>"><?php endif; ?>
                <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">

                <h6>Danh mục</h6>
                <div class="cat-list">
                    <a href="<?= e(url_with(['cat' => null, 'page' => null])) ?>" class="<?= $filters['cat'] ? '' : 'active' ?>">
                        <span>Tất cả</span><span class="count">(<?= $allCount ?>)</span>
                    </a>
                    <?php foreach ($categories as $category): ?>
                        <a href="<?= e(url_with(['cat' => $category['id'], 'page' => null])) ?>"
                           class="<?= (int) $category['id'] === $filters['cat'] ? 'active' : '' ?>">
                            <span><?= e($category['name']) ?></span><span class="count">(<?= (int) $category['product_count'] ?>)</span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <h6 class="mt-4">Khoảng giá</h6>
                <?php foreach (Product::PRICE_RANGES as $key => $range): ?>
                    <div class="form-check">
                        <input class="form-check-input js-auto-submit" type="checkbox" name="price[]" value="<?= e($key) ?>"
                               id="price-<?= e($key) ?>"<?= checked(in_array($key, $filters['price'], true)) ?>>
                        <label class="form-check-label" for="price-<?= e($key) ?>"><?= e($range[0]) ?></label>
                    </div>
                <?php endforeach; ?>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary btn-sm px-3 js-hide-if-js" type="submit">Lọc</button>
                    <?php if ($filters['cat'] || $filters['price'] || $filters['q'] !== ''): ?>
                        <a class="btn btn-light btn-sm px-3" href="<?= url('menu') ?>"><i class="bi bi-x-lg"></i> Xóa bộ lọc</a>
                    <?php endif; ?>
                </div>
            </form>
        </aside>

        <section class="col-lg-9">
            <div class="menu-toolbar">
                <div>
                    <h1 class="h3 fw-bold mb-1"><?= e($heading) ?></h1>
                    <div class="text-muted">Hiển thị <?= count($products) ?> / <?= $total ?> đồ uống</div>
                </div>
                <form method="get" action="<?= url() ?>" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="r" value="menu">
                    <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
                    <?php if ($filters['cat']): ?><input type="hidden" name="cat" value="<?= (int) $filters['cat'] ?>"><?php endif; ?>
                    <?php foreach ($filters['price'] as $key): ?><input type="hidden" name="price[]" value="<?= e($key) ?>"><?php endforeach; ?>
                    <label for="sort" class="text-muted small text-nowrap">Sắp xếp</label>
                    <select id="sort" name="sort" class="form-select form-select-sm sort-select js-auto-submit">
                        <?php foreach (Product::SORTS as $key => $label): ?>
                            <option value="<?= e($key) ?>"<?= selected($key, $filters['sort']) ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-light btn-sm js-hide-if-js" type="submit">OK</button>
                </form>
            </div>

            <?php if (!$products): ?>
                <div class="empty-state">
                    <i class="bi bi-cup-straw"></i>
                    <h2>Không tìm thấy đồ uống phù hợp</h2>
                    <p>Hãy thử từ khóa khác hoặc bỏ bớt bộ lọc nhé.</p>
                    <a class="btn btn-primary px-4" href="<?= url('menu') ?>">Xem toàn bộ thực đơn</a>
                </div>
            <?php else: ?>
                <div class="row row-cols-2 row-cols-md-3 g-3 g-lg-4">
                    <?php foreach ($products as $p): ?>
                        <div class="col"><?php require __DIR__ . '/../partials/product_card.php'; ?></div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4"><?= pagination($page, $pages) ?></div>
            <?php endif; ?>
        </section>
    </div>
</div>
