<?php /** @var array $vouchers */ ?>
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url() ?>">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Khuyến mãi</li>
        </ol>
    </nav>
    <header class="page-head">
        <h1>Khuyến mãi tháng <?= date('n') ?></h1>
        <p>Sao chép mã và nhập ở bước Giỏ hàng hoặc Đặt hàng để được giảm giá ngay.</p>
    </header>

    <h2 class="section-heading">Mã giảm giá đang áp dụng</h2>
    <?php if (!$vouchers): ?>
        <div class="empty-state small-state"><i class="bi bi-ticket-perforated"></i><p>Hiện chưa có mã giảm giá nào. Hãy quay lại sau nhé!</p></div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($vouchers as $voucher): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="voucher-ticket">
                        <div class="ticket-left">
                            <span><?= (int) $voucher['type'] === 1 ? (int) $voucher['value'] . '%' : number_format((int) $voucher['value'] / 1000) . 'K' ?></span>
                            <small>GIẢM</small>
                        </div>
                        <div class="ticket-right">
                            <div class="fw-semibold"><?= e(Voucher::label($voucher)) ?></div>
                            <div class="small text-muted">Đơn tối thiểu <?= money($voucher['min_order']) ?></div>
                            <div class="small text-muted">HSD: <?= date_vn($voucher['end_date'], false) ?> · Còn <?= (int) $voucher['quantity'] ?> lượt</div>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <code class="ticket-code"><?= e($voucher['code']) ?></code>
                                <button class="btn btn-sm btn-outline-primary js-copy" type="button" data-copy="<?= e($voucher['code']) ?>">Sao chép</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 class="section-heading mt-5" id="chinh-sach">Phí giao hàng &amp; tích điểm</h2>
    <div class="row g-4 policy-list">
        <div class="col-md-4 policy">
            <h3>Miễn phí giao hàng</h3>
            <p>Đơn từ <?= money(FREESHIP_FROM) ?> được miễn phí giao hàng. Đơn dưới mức này phí giao là <?= money(SHIPPING_FEE) ?>.</p>
        </div>
        <div class="col-md-4 policy">
            <h3>Tích điểm thành viên</h3>
            <p>Cứ mỗi <?= money(POINT_UNIT) ?> trong đơn hoàn thành, bạn được cộng 1 điểm vào tài khoản.</p>
        </div>
        <div class="col-md-4 policy">
            <h3>Mỗi đơn một mã</h3>
            <p>Mỗi đơn hàng áp dụng một mã giảm giá. Mã giảm trên tạm tính, không áp dụng cho phí giao hàng.</p>
        </div>
    </div>
</div>
