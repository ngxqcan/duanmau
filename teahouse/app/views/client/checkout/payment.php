<?php
/**
 * Trang của hệ thống thanh toán (mô phỏng): hiển thị thông tin chuyển khoản và phản hồi kết quả giao dịch.
 * @var array $order
 */
$code = order_code((int) $order['id']);

// Mã QR minh họa (không phải mã thật): sinh ngẫu nhiên có định theo mã đơn
$n = 25;
mt_srand(crc32($code));
$cells = '';
$finder = function (int $x, int $y): string {
    return '<rect x="' . $x . '" y="' . $y . '" width="7" height="7" fill="#1F2A24"/>'
        . '<rect x="' . ($x + 1) . '" y="' . ($y + 1) . '" width="5" height="5" fill="#fff"/>'
        . '<rect x="' . ($x + 2) . '" y="' . ($y + 2) . '" width="3" height="3" fill="#1F2A24"/>';
};
for ($y = 0; $y < $n; $y++) {
    for ($x = 0; $x < $n; $x++) {
        $inFinder = ($x < 8 && $y < 8) || ($x >= $n - 8 && $y < 8) || ($x < 8 && $y >= $n - 8);
        if (!$inFinder && mt_rand(0, 99) < 47) {
            $cells .= '<rect x="' . $x . '" y="' . $y . '" width="1" height="1"/>';
        }
    }
}
mt_srand();
?>
<div class="gateway">
    <div class="gateway-card">
        <div class="gateway-head">
            <div class="gateway-brand"><i class="bi bi-shield-lock-fill"></i> TeaHouse Pay</div>
            <span class="gateway-env">Môi trường mô phỏng</span>
        </div>
        <div class="gateway-body-inner">
            <div class="row g-4 align-items-center">
                <div class="col-md-5 text-center">
                    <div class="qr-box">
                        <svg viewBox="-2 -2 <?= $n + 4 ?> <?= $n + 4 ?>" width="200" height="200" role="img" aria-label="Mã QR minh họa" shape-rendering="crispEdges">
                            <rect x="-2" y="-2" width="<?= $n + 4 ?>" height="<?= $n + 4 ?>" fill="#fff"/>
                            <g fill="#1F2A24"><?= $cells ?></g>
                            <?= $finder(0, 0) . $finder($n - 7, 0) . $finder(0, $n - 7) ?>
                        </svg>
                    </div>
                    <small class="text-muted d-block mt-2">Mã QR minh họa – không dùng để chuyển tiền thật</small>
                </div>
                <div class="col-md-7">
                    <div class="text-muted small">Số tiền cần thanh toán</div>
                    <div class="gateway-amount"><?= money($order['total']) ?></div>
                    <dl class="gateway-info">
                        <dt>Đơn hàng</dt><dd>#<?= e($code) ?></dd>
                        <dt>Ngân hàng</dt><dd>TeaBank (mô phỏng)</dd>
                        <dt>Số tài khoản</dt><dd>0123 4567 8910</dd>
                        <dt>Chủ tài khoản</dt><dd>CỬA HÀNG TEAHOUSE</dd>
                        <dt>Nội dung</dt><dd><strong><?= e($code) ?></strong></dd>
                    </dl>
                </div>
            </div>
            <div class="alert alert-info small mt-4 mb-4">
                <i class="bi bi-info-circle"></i>
                Đây là trang mô phỏng hệ thống thanh toán. Chọn kết quả giao dịch để hệ thống thanh toán phản hồi về TeaHouse.
            </div>
            <form method="post" action="<?= url('payment/result') ?>" class="d-flex flex-column flex-sm-row gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                <button class="btn btn-primary btn-lg flex-grow-1" type="submit" name="result" value="success">
                    <i class="bi bi-check2-circle"></i> Xác nhận đã thanh toán
                </button>
                <button class="btn btn-outline-danger btn-lg" type="submit" name="result" value="fail">
                    Hủy giao dịch
                </button>
            </form>
        </div>
    </div>
    <p class="text-center small text-muted mt-3">Đơn hàng #<?= e($code) ?> đã được tạo ở trạng thái “Chờ xác nhận”.</p>
</div>
