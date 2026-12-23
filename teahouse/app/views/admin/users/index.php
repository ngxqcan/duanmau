<?php
/**
 * Quản lý người dùng: lọc, phân quyền, khóa / mở khóa, tạo tài khoản nhân viên.
 * @var array $filters  @var array $users  @var int $total  @var int $page  @var int $pages  @var int $me
 */
$hasFilter = $filters['q'] !== '' || $filters['role'] !== '' || $filters['status'] !== '';
$openCreate = (bool) old('open_create');
?>
<div class="card-a filter-bar mb-3">
    <form class="row g-2 align-items-end" method="get" action="<?= admin_url() ?>">
        <input type="hidden" name="r" value="users">
        <div class="col-md-4">
            <label class="form-label" for="uq">Tìm kiếm</label>
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="uq" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên, email hoặc số điện thoại">
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label" for="urole">Vai trò</label>
            <select class="form-select" id="urole" name="role">
                <option value="">Tất cả</option>
                <?php foreach (ROLES as $code => $label): ?>
                    <option value="<?= $code ?>"<?= selected($filters['role'], $code) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-md-2">
            <label class="form-label" for="ustatus">Trạng thái</label>
            <select class="form-select" id="ustatus" name="status">
                <option value="">Tất cả</option>
                <option value="1"<?= selected($filters['status'], '1') ?>>Hoạt động</option>
                <option value="0"<?= selected($filters['status'], '0') ?>>Đã khóa</option>
            </select>
        </div>
        <div class="col-md-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
            <?php if ($hasFilter): ?><a class="btn btn-light" href="<?= admin_url('users') ?>">Xóa lọc</a><?php endif; ?>
        </div>
        <div class="col-md text-md-end">
            <button class="btn btn-success-strong" type="button" data-bs-toggle="collapse" data-bs-target="#createUser" aria-expanded="<?= $openCreate ? 'true' : 'false' ?>" aria-controls="createUser">
                <i class="bi bi-person-plus"></i> Thêm nhân viên
            </button>
        </div>
    </form>
</div>

<div class="collapse<?= $openCreate ? ' show' : '' ?>" id="createUser">
    <form class="card-a p-4 mb-3" method="post" action="<?= admin_url('user/create') ?>" novalidate autocomplete="off">
        <?= csrf_field() ?>
        <h2 class="h-card">Tạo tài khoản mới</h2>
        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <label class="form-label" for="nname">Họ tên <span class="text-danger">*</span></label>
                <input class="form-control<?= invalid('name') ?>" id="nname" name="name" maxlength="100" value="<?= e(old('name')) ?>">
                <?= field_error('name') ?>
            </div>
            <div class="col-md-6 col-xl-3">
                <label class="form-label" for="nemail">Email <span class="text-danger">*</span></label>
                <input class="form-control<?= invalid('email') ?>" type="email" id="nemail" name="email" maxlength="100" value="<?= e(old('email')) ?>">
                <?= field_error('email') ?>
            </div>
            <div class="col-md-4 col-xl-2">
                <label class="form-label" for="nphone">Số điện thoại</label>
                <input class="form-control<?= invalid('phone') ?>" id="nphone" name="phone" inputmode="tel" maxlength="15" value="<?= e(old('phone')) ?>">
                <?= field_error('phone') ?>
            </div>
            <div class="col-md-4 col-xl-2">
                <label class="form-label" for="nrole">Vai trò</label>
                <select class="form-select<?= invalid('role') ?>" id="nrole" name="role">
                    <?php foreach ([1, 2, 0] as $code): ?>
                        <option value="<?= $code ?>"<?= selected(old('role', 1), $code) ?>><?= e(role_label($code)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error('role') ?>
            </div>
            <div class="col-md-4 col-xl-2">
                <label class="form-label" for="npass">Mật khẩu <span class="text-danger">*</span></label>
                <input class="form-control<?= invalid('password') ?>" type="password" id="npass" name="password" autocomplete="new-password">
                <?= field_error('password') ?>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> Tạo tài khoản</button>
            <button class="btn btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#createUser">Đóng</button>
        </div>
    </form>
</div>

<div class="card-a">
    <div class="table-responsive">
        <table class="table table-a align-middle mb-0">
            <thead>
            <tr>
                <th>Người dùng</th>
                <th>Số điện thoại</th>
                <th style="min-width:150px">Vai trò</th>
                <th class="text-end">Đơn hàng</th>
                <th class="text-end">Đã chi tiêu</th>
                <th class="text-end">Điểm</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">Không tìm thấy người dùng phù hợp.</td></tr>
            <?php endif; ?>
            <?php foreach ($users as $u): ?>
                <?php $isMe = (int) $u['id'] === $me; $active = (int) $u['status'] === 1; ?>
                <tr class="<?= $active ? '' : 'row-muted' ?>">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar avatar-sm role-<?= (int) $u['role'] ?>"><?= e(initials($u['name'])) ?></span>
                            <div class="min-w-0">
                                <div class="fw-semibold"><?= e($u['name']) ?><?= $isMe ? ' <span class="text-muted fw-normal">(bạn)</span>' : '' ?></div>
                                <div class="small text-muted text-truncate"><?= e($u['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="small"><?= e($u['phone'] ?: '—') ?></td>
                    <td>
                        <?php if ($isMe): ?>
                            <?= e(role_label((int) $u['role'])) ?>
                        <?php else: ?>
                            <form method="post" action="<?= admin_url('user/role') ?>" class="d-flex gap-1">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <select class="form-select form-select-sm js-auto-submit" name="role" aria-label="Vai trò của <?= e($u['name']) ?>"
                                        data-confirm-change="Đổi vai trò của <?= e($u['name']) ?>?">
                                    <?php foreach (ROLES as $code => $label): ?>
                                        <option value="<?= $code ?>"<?= selected($u['role'], $code) ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-sm btn-light no-js-only" type="submit">Lưu</button>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="text-end num"><?= (int) $u['order_count'] ?></td>
                    <td class="text-end num"><?= money($u['spent']) ?></td>
                    <td class="text-end num"><?= number_format((int) $u['point'], 0, ',', '.') ?></td>
                    <td><span class="pill <?= $active ? 'pill-on' : 'pill-off' ?>"><i class="bi bi-<?= $active ? 'check-circle' : 'lock' ?>"></i> <?= $active ? 'Hoạt động' : 'Đã khóa' ?></span></td>
                    <td class="text-end">
                        <?php if (!$isMe): ?>
                            <form class="d-inline" method="post" action="<?= admin_url('user/toggle') ?>">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button class="btn btn-sm <?= $active ? 'btn-light text-danger' : 'btn-light' ?> text-nowrap" type="submit"
                                    <?= $active ? 'data-confirm="Khóa tài khoản ' . e($u['name']) . '? Người dùng sẽ không thể đăng nhập."' : '' ?>>
                                    <i class="bi bi-<?= $active ? 'lock' : 'unlock' ?>"></i> <?= $active ? 'Khóa' : 'Mở khóa' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="table-foot">
        <span class="text-muted small">Tổng <?= $total ?> tài khoản</span>
        <?= pagination($page, $pages) ?>
    </div>
</div>
