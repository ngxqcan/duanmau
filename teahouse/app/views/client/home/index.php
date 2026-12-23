<?php
/**
 * Trang chủ: ảnh lớn và lời giới thiệu, thông tin nhanh (giao hàng, mã giảm giá, tích điểm, giờ mở cửa),
 * danh mục, bán chạy nhất, đồ uống mới, thông tin quầy.
 * @var array $categories
 * @var array $bestSellers
 * @var array $newest
 */
?>
<section class="hero">
    <div class="container">
        <div class="row g-0 hero-inner">
            <div class="col-lg-7 order-lg-2 hero-media">
                <img src="<?= asset('assets/images/site/hero.jpg') ?>" alt="Ly trà đá trên bàn trong quán" width="1600" height="1000">
            </div>
            <div class="col-lg-5 hero-text">
                <p class="hero-kicker">Trà sữa · Trà trái cây · Cà phê</p>
                <h1>Trà pha trong ngày, giao tận nơi</h1>
                <p class="hero-lead">Chọn size, mức đường, mức đá và topping theo ý bạn, giá cập nhật ngay khi chọn. Đơn từ <?= money(FREESHIP_FROM) ?> được miễn phí giao hàng.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="<?= url('menu') ?>">Xem thực đơn</a>
                    <a class="hero-link" href="<?= url('product', ['id' => 2]) ?>">Món mới: Trà sữa Oolong nướng</a>
                </div>
                <p class="hero-note">Nhập mã <span class="code">TEAHOUSE20</span> giảm 20% cho đơn từ 50.000đ.</p>
            </div>
        </div>
    </div>
</section>

<section class="info-band">
    <div class="container">
        <ul class="info-list">
            <li><strong>Giao hàng</strong>Miễn phí cho đơn từ <?= money(FREESHIP_FROM) ?>, dưới mức này phí <?= money(SHIPPING_FEE) ?>.</li>
            <li><strong>Mã GIAM10K</strong>Giảm 10.000đ cho đơn từ 60.000đ. <a href="<?= url('promotions') ?>">Xem các mã khác</a></li>
            <li><strong>Tích điểm</strong>1 điểm cho mỗi <?= money(POINT_UNIT) ?> khi đơn hoàn thành.</li>
            <li><strong>Mở cửa</strong>8:00 – 22:00, tất cả các ngày trong tuần.</li>
        </ul>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="section-title">
            <h2>Danh mục</h2>
            <a href="<?= url('menu') ?>">Xem thực đơn</a>
        </div>
        <div class="cat-row">
            <?php foreach ($categories as $category): ?>
                <a class="cat-tile" href="<?= url('menu', ['cat' => $category['id']]) ?>">
                    <img src="<?= e(img_url($category['image'])) ?>" alt="" loading="lazy">
                    <span class="cat-name"><?= e($category['name']) ?></span>
                    <span class="cat-count"><?= (int) $category['product_count'] ?> đồ uống</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="section-title">
            <h2>Bán chạy nhất</h2>
            <a href="<?= url('menu', ['sort' => 'best']) ?>">Xem tất cả</a>
        </div>
        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            <?php foreach ($bestSellers as $p): ?>
                <div class="col"><?php require __DIR__ . '/../partials/product_card.php'; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="section-title">
            <h2>Đồ uống mới</h2>
            <a href="<?= url('menu', ['sort' => 'new']) ?>">Xem tất cả</a>
        </div>
        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            <?php foreach ($newest as $p): ?>
                <div class="col"><?php require __DIR__ . '/../partials/product_card.php'; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="row g-0 store-block">
            <div class="col-md-6">
                <img src="<?= asset('assets/images/site/about-brew.jpg') ?>" alt="Bình trà thủy tinh đang pha trên quầy" loading="lazy" width="1200" height="900">
            </div>
            <div class="col-md-6 store-text">
                <h2>Ghé quầy TeaHouse</h2>
                <p>Đồ uống được pha theo từng đơn, đúng size, mức đường, mức đá và topping bạn đã chọn. Bạn có thể đặt online rồi theo dõi đơn từ lúc chờ xác nhận đến khi giao xong.</p>
                <dl class="store-info">
                    <dt>Địa chỉ</dt><dd>88 Trần Duy Hưng, Cầu Giấy, Hà Nội</dd>
                    <dt>Giờ mở cửa</dt><dd>8:00 – 22:00, tất cả các ngày</dd>
                    <dt>Hotline</dt><dd><a href="tel:19006868">1900 6868</a></dd>
                </dl>
                <a class="btn btn-outline-primary mt-4" href="<?= url('about') ?>">Về TeaHouse</a>
            </div>
        </div>
    </div>
</section>
