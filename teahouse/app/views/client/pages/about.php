<?php /** @var array $categories  @var ?float $rating */ ?>
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url() ?>">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
        </ol>
    </nav>
    <header class="page-head">
        <h1>TeaHouse – trà ngon mỗi ngày</h1>
        <p>Từ một quầy trà nhỏ, TeaHouse mang đến những ly trà sữa, trà trái cây và cà phê được pha chế mỗi ngày từ nguyên liệu tươi.</p>
    </header>

    <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6 order-lg-2">
            <img class="about-photo" src="<?= asset('assets/images/site/about-tea.jpg') ?>" alt="Lá trà đen khô bên cạnh tách trà" width="1200" height="900">
        </div>
        <div class="col-lg-6">
            <h2 class="section-heading">Câu chuyện của TeaHouse</h2>
            <p>Chúng tôi tin rằng mỗi người có một “công thức” riêng cho ly trà yêu thích: người thích ít ngọt, người cần thêm đá, người không thể thiếu trân châu. Vì vậy TeaHouse cho phép bạn tự chọn size, mức đường, mức đá và topping, rồi cập nhật giá ngay khi bạn thay đổi.</p>
            <p>Đơn hàng được tiếp nhận và pha chế đúng theo tùy chọn, bạn có thể theo dõi từng bước từ lúc chờ xác nhận đến khi giao thành công.</p>
            <dl class="about-stats">
                <div><dt>Danh mục</dt><dd><?= count($categories) ?></dd></div>
                <div><dt>Đồ uống</dt><dd><?= array_sum(array_column($categories, 'product_count')) ?>+</dd></div>
                <div><dt>Điểm đánh giá</dt><dd><?= $rating !== null ? number_format($rating, 1) . '/5' : '—' ?></dd></div>
            </dl>
        </div>
    </div>

    <div class="row g-4 g-lg-5 align-items-center mt-2 mt-lg-4">
        <div class="col-lg-5">
            <img class="about-photo" src="<?= asset('assets/images/site/about-brew.jpg') ?>" alt="Bình trà thủy tinh đang pha trên quầy" loading="lazy" width="1200" height="900">
        </div>
        <div class="col-lg-7">
            <h2 class="section-heading" id="huong-dan">Hướng dẫn đặt hàng</h2>
            <ol class="how-list">
                <li><h3>Chọn đồ uống</h3><p>Xem thực đơn, tìm kiếm hoặc lọc theo danh mục, khoảng giá.</p></li>
                <li><h3>Tùy chỉnh</h3><p>Chọn size, mức đường, mức đá, topping rồi thêm vào giỏ.</p></li>
                <li><h3>Đặt hàng</h3><p>Nhập thông tin nhận hàng, mã giảm giá và chọn cách thanh toán.</p></li>
                <li><h3>Theo dõi &amp; nhận</h3><p>Theo dõi trạng thái đơn và nhận điểm khi đơn hoàn thành.</p></li>
            </ol>
        </div>
    </div>
</div>
