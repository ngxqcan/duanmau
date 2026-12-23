<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url() ?>">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Liên hệ</li>
        </ol>
    </nav>
    <header class="page-head">
        <h1>Liên hệ TeaHouse</h1>
        <p>Có câu hỏi về đơn hàng, đồ uống hay hợp tác? Liên hệ TeaHouse qua các kênh dưới đây.</p>
    </header>

    <div class="row g-4 g-lg-5">
        <div class="col-lg-5">
            <div class="contact-card">
                <h2 class="h5 fw-semibold mb-3">Cửa hàng</h2>
                <dl class="store-info">
                    <dt>Địa chỉ</dt><dd>88 Trần Duy Hưng, Cầu Giấy, Hà Nội</dd>
                    <dt>Hotline</dt><dd><a href="tel:19006868">1900 6868</a></dd>
                    <dt>Email</dt><dd><a href="mailto:hotro@teahouse.vn">hotro@teahouse.vn</a></dd>
                    <dt>Giờ mở cửa</dt><dd>8:00 – 22:00, tất cả các ngày trong tuần</dd>
                </dl>
            </div>
        </div>
        <div class="col-lg-7">
            <h2 class="section-heading">Câu hỏi thường gặp</h2>
            <div class="accordion accordion-flush faq" id="faq">
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Tôi có thể hủy đơn hàng không?</button></h3>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Bạn có thể tự hủy đơn trong mục “Đơn hàng của tôi” khi đơn còn ở trạng thái “Chờ xác nhận”. Khi cửa hàng đã bắt đầu pha chế, đơn không thể hủy.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Điểm tích lũy được cộng khi nào?</button></h3>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Điểm được cộng khi đơn hàng chuyển sang “Hoàn thành”, cứ mỗi <?= money(POINT_UNIT) ?> được 1 điểm.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Phí giao hàng được tính thế nào?</button></h3>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Đơn từ <?= money(FREESHIP_FROM) ?> được miễn phí giao hàng, đơn nhỏ hơn có phí <?= money(SHIPPING_FEE) ?>.</div></div>
                </div>
            </div>
        </div>
    </div>
</div>
