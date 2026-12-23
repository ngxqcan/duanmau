<?php
/** @var array $user  @var int $orderCount */
$accountTab = 'profile';
?>
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3"><?php require __DIR__ . '/_sidebar.php'; ?></div>
        <div class="col-lg-9">
            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <div class="account-card stat-mini"><i class="bi bi-star-fill text-warning"></i><div><strong><?= number_format((int) $user['point'], 0, ',', '.') ?></strong><span>Điểm tích lũy</span></div></div>
                </div>
                <div class="col-sm-4">
                    <div class="account-card stat-mini"><i class="bi bi-bag-check text-success"></i><div><strong><?= $orderCount ?></strong><span>Đơn hoàn thành</span></div></div>
                </div>
                <div class="col-sm-4">
                    <div class="account-card stat-mini"><i class="bi bi-calendar-heart text-caramel"></i><div><strong><?= date_vn($user['created_at'], false) ?></strong><span>Thành viên từ</span></div></div>
                </div>
            </div>

            <div class="account-card p-4">
                <h1 class="h5 fw-bold mb-1">Thông tin cá nhân</h1>
                <p class="text-muted small">Thông tin này được dùng để điền sẵn khi bạn đặt hàng.</p>
                <form method="post" action="<?= url('account') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Họ và tên</label>
                            <input class="form-control<?= invalid('name') ?>" id="name" name="name" maxlength="100" value="<?= e(old('name', $user['name'])) ?>">
                            <?= field_error('name') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" value="<?= e($user['email']) ?>" disabled>
                            <div class="form-text">Email dùng để đăng nhập, không thể thay đổi.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Số điện thoại</label>
                            <input class="form-control<?= invalid('phone') ?>" type="tel" id="phone" name="phone" maxlength="15" value="<?= e(old('phone', (string) $user['phone'])) ?>">
                            <?= field_error('phone') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Địa chỉ nhận hàng</label>
                            <input class="form-control<?= invalid('address') ?>" id="address" name="address" maxlength="255" value="<?= e(old('address', (string) $user['address'])) ?>">
                            <?= field_error('address') ?>
                        </div>
                    </div>
                    <button class="btn btn-primary px-4 mt-4" type="submit">Lưu thay đổi</button>
                </form>
            </div>
        </div>
    </div>
</div>
