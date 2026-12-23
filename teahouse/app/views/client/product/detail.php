<?php
/**
 * Chi tiết đồ uống: tùy chỉnh size, mức đường, mức đá, topping; giá cập nhật ngay bằng JavaScript.
 * @var array $product  @var bool $available  @var array $sizes  @var array $toppings
 * @var array $reviews  @var array $distribution  @var array $related  @var bool $canReview  @var bool $reviewed
 */
$base = (int) $product['price'];
$rating = $product['rating'] !== null ? (float) $product['rating'] : 0.0;
$reviewCount = (int) $product['review_count'];
$defaultSize = $sizes[0] ?? null;
?>
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url() ?>">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?= url('menu') ?>">Thực đơn</a></li>
            <li class="breadcrumb-item"><a href="<?= url('menu', ['cat' => $product['category_id']]) ?>"><?= e($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5">
        <div class="col-lg-5">
            <div class="detail-img">
                <img src="<?= e(img_url($product['image'])) ?>" alt="<?= e($product['name']) ?>">
                <?php if ((int) $product['is_hot'] === 1): ?><span class="badge-hot">Bán chạy</span><?php endif; ?>
            </div>
        </div>
        <div class="col-lg-7">
            <form method="post" action="<?= url('cart/add') ?>" id="drinkForm" data-base="<?= $base ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                <?php if ($available): ?>
                    <span class="stock-badge"><i class="bi bi-check-circle-fill"></i> Còn hàng</span>
                <?php else: ?>
                    <span class="stock-badge off"><i class="bi bi-slash-circle"></i> Ngừng bán</span>
                <?php endif; ?>
                <h1 class="detail-name"><?= e($product['name']) ?></h1>
                <div class="detail-meta">
                    <?= stars($rating) ?>
                    <strong><?= $reviewCount ? number_format($rating, 1) : '—' ?></strong>
                    <a href="#reviews">(<?= $reviewCount ?> đánh giá)</a>
                    <span class="dot-sep">·</span>
                    <span>Đã bán <?= number_format((int) $product['sold'], 0, ',', '.') ?></span>
                </div>
                <p class="detail-desc"><?= nl2br(e($product['description'] ?? '')) ?></p>

                <div class="price-box">
                    <div class="detail-price" id="unitPrice"><?= money($base) ?></div>
                    <div class="price-breakdown" id="priceBreakdown">Giá gốc <?= money($base) ?></div>
                </div>

                <fieldset class="opt-group">
                    <legend>Chọn size</legend>
                    <?php foreach ($sizes as $i => $size): ?>
                        <input class="pill-input" type="radio" name="size_id" id="size-<?= (int) $size['id'] ?>" value="<?= (int) $size['id'] ?>"
                               data-price="<?= (int) $size['extra_price'] ?>" data-name="<?= e($size['name']) ?>"<?= checked($i === 0) ?>>
                        <label class="pill" for="size-<?= (int) $size['id'] ?>"><strong><?= e($size['name']) ?></strong> · +<?= money($size['extra_price']) ?></label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="opt-group">
                    <legend>Mức đường</legend>
                    <?php foreach (SUGAR_LEVELS as $level): ?>
                        <input class="pill-input" type="radio" name="sugar" id="sugar-<?= $level ?>" value="<?= $level ?>"<?= checked($level === 100) ?>>
                        <label class="pill" for="sugar-<?= $level ?>"><?= $level ?>%</label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="opt-group">
                    <legend>Mức đá</legend>
                    <?php foreach (ICE_LEVELS as $value => $label): ?>
                        <input class="pill-input" type="radio" name="ice" id="ice-<?= $value ?>" value="<?= $value ?>"<?= checked($value === 2) ?>>
                        <label class="pill" for="ice-<?= $value ?>"><?= e($label) ?></label>
                    <?php endforeach; ?>
                </fieldset>

                <?php if ($toppings): ?>
                    <fieldset class="opt-group">
                        <legend>Thêm topping <small class="text-muted fw-normal">(chọn nhiều)</small></legend>
                        <div class="topping-grid">
                            <?php foreach ($toppings as $topping): ?>
                                <?php $soldOut = (int) $topping['status'] !== 1; ?>
                                <input class="topping-check" type="checkbox" name="toppings[]" id="top-<?= (int) $topping['id'] ?>"
                                       value="<?= (int) $topping['id'] ?>" data-price="<?= (int) $topping['price'] ?>"
                                       data-name="<?= e($topping['name']) ?>"<?= $soldOut ? ' disabled' : '' ?>>
                                <label class="topping-item" for="top-<?= (int) $topping['id'] ?>">
                                    <span><i class="bi bi-plus-circle off-icon"></i><i class="bi bi-check-circle-fill on-icon"></i> <?= e($topping['name']) ?></span>
                                    <?php if ($soldOut): ?>
                                        <span class="badge text-bg-light">Hết</span>
                                    <?php else: ?>
                                        <span class="topping-price">+<?= money($topping['price']) ?></span>
                                    <?php endif; ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                <?php endif; ?>

                <div class="buy-row">
                    <div class="qty-stepper" data-stepper>
                        <button type="button" data-step="-1" aria-label="Giảm số lượng"><i class="bi bi-dash-lg"></i></button>
                        <input type="number" name="qty" id="qtyInput" value="1" min="1" max="<?= Cart::MAX_QTY ?>" aria-label="Số lượng">
                        <button type="button" data-step="1" aria-label="Tăng số lượng"><i class="bi bi-plus-lg"></i></button>
                    </div>
                    <button class="btn btn-primary btn-lg btn-add" type="submit"<?= $available && $defaultSize ? '' : ' disabled' ?>>
                        <i class="bi bi-bag-plus"></i>
                        <?php if ($available): ?>
                            Thêm vào giỏ · <span id="totalPrice"><?= money($base) ?></span>
                        <?php else: ?>
                            Đồ uống tạm ngừng bán
                        <?php endif; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <section class="detail-section" id="reviews">
        <h2 class="section-heading">Đánh giá từ khách hàng</h2>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-soft p-4 text-center review-summary">
                    <div class="review-score"><?= $reviewCount ? number_format($rating, 1) : '—' ?></div>
                    <?= stars($rating) ?>
                    <div class="text-muted small mt-1"><?= $reviewCount ?> đánh giá</div>
                    <div class="dist mt-3">
                        <?php foreach ($distribution as $star => $count): ?>
                            <?php $pct = $reviewCount ? round($count * 100 / $reviewCount) : 0; ?>
                            <div class="dist-row">
                                <span><?= $star ?> <i class="bi bi-star-fill"></i></span>
                                <div class="dist-bar"><span style="width: <?= $pct ?>%"></span></div>
                                <span class="text-muted"><?= $count ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($canReview): ?>
                    <form class="card-soft p-4 mt-3" method="post" action="<?= url('review') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <h3 class="h6 fw-bold">Bạn đã thưởng thức đồ uống này?</h3>
                        <div class="star-input mb-2">
                            <?php for ($s = 5; $s >= 1; $s--): ?>
                                <input type="radio" name="rating" value="<?= $s ?>" id="rate-<?= $s ?>"<?= checked($s === 5) ?>>
                                <label for="rate-<?= $s ?>" title="<?= $s ?> sao"><i class="bi bi-star-fill"></i></label>
                            <?php endfor; ?>
                        </div>
                        <textarea class="form-control mb-3" name="content" rows="3" maxlength="1000" placeholder="Chia sẻ cảm nhận của bạn…"></textarea>
                        <button class="btn btn-primary w-100" type="submit">Gửi đánh giá</button>
                    </form>
                <?php elseif ($reviewed): ?>
                    <div class="alert alert-success mt-3 mb-0"><i class="bi bi-check-circle"></i> Bạn đã đánh giá đồ uống này. Cảm ơn bạn!</div>
                <?php endif; ?>
            </div>
            <div class="col-lg-8">
                <?php if (!$reviews): ?>
                    <div class="empty-state small-state">
                        <i class="bi bi-chat-heart"></i>
                        <p>Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá sau khi thưởng thức nhé!</p>
                    </div>
                <?php else: ?>
                    <div class="review-list">
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-item">
                                <span class="avatar avatar-sm"><?= e(initials($review['user_name'])) ?></span>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap justify-content-between gap-2">
                                        <strong><?= e($review['user_name']) ?></strong>
                                        <small class="text-muted"><?= date_vn($review['created_at']) ?></small>
                                    </div>
                                    <?= stars((float) $review['rating']) ?>
                                    <?php if (trim((string) $review['content']) !== ''): ?>
                                        <p class="mb-0 mt-1"><?= nl2br(e($review['content'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($related): ?>
        <section class="detail-section">
            <div class="section-title mt-0">
                <h2>Có thể bạn cũng thích</h2>
                <a href="<?= url('menu', ['cat' => $product['category_id']]) ?>">Xem thêm</a>
            </div>
            <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
                <?php foreach ($related as $p): ?>
                    <div class="col"><?php require __DIR__ . '/../partials/product_card.php'; ?></div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
