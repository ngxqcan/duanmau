<?php
/** Thẻ đồ uống dùng chung (trang chủ, thực đơn, đồ uống liên quan). @var array $p */
$detailUrl = url('product', ['id' => $p['id']]);
?>
<div class="product-card">
    <a class="thumb" href="<?= e($detailUrl) ?>">
        <img src="<?= e(img_url($p['image'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
        <?php if ((int) $p['is_hot'] === 1): ?>
            <span class="badge-hot">Bán chạy</span>
        <?php endif; ?>
    </a>
    <div class="body">
        <div class="cat"><?= e($p['category_name']) ?> · đã bán <?= number_format((int) $p['sold'], 0, ',', '.') ?></div>
        <a class="name" href="<?= e($detailUrl) ?>"><?= e($p['name']) ?></a>
        <div class="foot">
            <span class="price"><small>từ</small> <?= money($p['price']) ?></span>
            <form method="post" action="<?= url('cart/quick') ?>" class="js-quick-add">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                <button class="btn-plus" type="submit" title="Thêm nhanh: size S, 100% đường, đá bình thường"
                        aria-label="Thêm nhanh <?= e($p['name']) ?> vào giỏ hàng">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </form>
        </div>
    </div>
</div>
