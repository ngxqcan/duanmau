<?php
/** Quản lý voucher: tạo, sửa, khóa mã giảm giá; đặt điều kiện và thời hạn. */
class AdminVoucherController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        $this->render('vouchers/index', ['title' => 'Quản lý voucher', 'vouchers' => Voucher::listAll()]);
    }

    public function form(): void
    {
        $voucher = null;
        if ($id = get_int('id')) {
            $voucher = Voucher::find($id);
            if (!$voucher) {
                $this->notFound();
            }
        }
        $this->render('vouchers/form', ['title' => $voucher ? 'Sửa voucher' : 'Tạo voucher', 'voucher' => $voucher]);
    }

    public function save(): void
    {
        $this->requirePost();
        $id = post_int('id') ?: null;
        if ($id && !Voucher::find($id)) {
            $this->notFound();
        }
        $input = [
            'code'       => mb_strtoupper(post_str('code')),
            'type'       => post_int('type') === 2 ? 2 : 1,
            'value'      => str_replace(['.', ',', ' '], '', post_str('value')),
            'min_order'  => str_replace(['.', ',', ' '], '', post_str('min_order', '0')),
            'quantity'   => post_str('quantity'),
            'start_date' => post_str('start_date'),
            'end_date'   => post_str('end_date'),
            'status'     => post_int('status', 1) === 0 ? 0 : 1,
        ];
        $errors = [];
        if (!preg_match('/^[A-Z0-9_-]{3,50}$/', $input['code'])) {
            $errors['code'] = 'Mã gồm 3–50 ký tự: chữ in hoa, số, dấu gạch.';
        } elseif (Voucher::codeExists($input['code'], (int) $id)) {
            $errors['code'] = 'Mã giảm giá đã tồn tại.';
        }
        if (!ctype_digit($input['value']) || (int) $input['value'] <= 0) {
            $errors['value'] = 'Giá trị giảm phải là số nguyên dương.';
        } elseif ($input['type'] === 1 && (int) $input['value'] > 100) {
            $errors['value'] = 'Giảm theo % chỉ từ 1 đến 100.';
        } elseif ($input['type'] === 2 && (int) $input['value'] < 1000) {
            $errors['value'] = 'Số tiền giảm tối thiểu 1.000đ.';
        }
        if ($input['min_order'] === '' || !ctype_digit($input['min_order'])) {
            $errors['min_order'] = 'Giá trị đơn tối thiểu phải là số nguyên (0 nếu không giới hạn).';
        }
        if (!ctype_digit($input['quantity'])) {
            $errors['quantity'] = 'Số lượt sử dụng phải là số nguyên không âm.';
        }
        $start = $this->parseDate($input['start_date']);
        $end = $this->parseDate($input['end_date']);
        if (!$start) {
            $errors['start_date'] = 'Vui lòng chọn ngày bắt đầu.';
        }
        if (!$end) {
            $errors['end_date'] = 'Vui lòng chọn ngày kết thúc.';
        } elseif ($start && $end <= $start) {
            $errors['end_date'] = 'Ngày kết thúc phải sau ngày bắt đầu.';
        }
        if ($errors) {
            with_input($errors, $input);
            redirect(admin_url('voucher/form', $id ? ['id' => $id] : []));
        }
        Voucher::save($id, [
            'code'       => $input['code'],
            'type'       => $input['type'],
            'value'      => (int) $input['value'],
            'min_order'  => (int) $input['min_order'],
            'quantity'   => (int) $input['quantity'],
            'start_date' => $start,
            'end_date'   => $end,
            'status'     => $input['status'],
        ]);
        flash('success', ($id ? 'Đã cập nhật' : 'Đã tạo') . ' voucher ' . $input['code'] . '.');
        redirect(admin_url('vouchers'));
    }

    public function toggle(): void
    {
        $this->requirePost();
        $voucher = Voucher::find(post_int('id'));
        if ($voucher) {
            $status = (int) $voucher['status'] === 1 ? 0 : 1;
            Voucher::setStatus((int) $voucher['id'], $status);
            flash('success', 'Voucher ' . $voucher['code'] . ($status ? ' đã được mở khóa.' : ' đã bị khóa.'));
        }
        redirect(admin_url('vouchers'));
    }

    public function delete(): void
    {
        $this->requirePost();
        $voucher = Voucher::find(post_int('id'));
        if ($voucher) {
            if (Voucher::isUsed((int) $voucher['id'])) {
                Voucher::setStatus((int) $voucher['id'], 0);
                flash('warning', 'Voucher ' . $voucher['code'] . ' đã được dùng trong đơn hàng nên không thể xóa; hệ thống đã khóa mã.');
            } else {
                Voucher::delete((int) $voucher['id']);
                flash('success', 'Đã xóa voucher ' . $voucher['code'] . '.');
            }
        }
        redirect(admin_url('vouchers'));
    }

    /** Nhận giá trị từ ô datetime-local (Y-m-d\TH:i) và trả về Y-m-d H:i:s. */
    private function parseDate(string $value): ?string
    {
        $date = DateTime::createFromFormat('Y-m-d\TH:i', $value) ?: DateTime::createFromFormat('Y-m-d H:i:s', $value);
        return $date ? $date->format('Y-m-d H:i:s') : null;
    }
}
