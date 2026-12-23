<?php
/** Quản lý size (phụ thu) và topping (giá, trạng thái còn/hết). */
class AdminOptionController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        $this->render('options/index', [
            'title'    => 'Size & Topping',
            'sizes'    => Size::listAll(),
            'toppings' => Topping::listAll(),
        ]);
    }

    public function saveSize(): void
    {
        $this->requirePost();
        $id = post_int('id') ?: null;
        $name = mb_strtoupper(post_str('name'));
        $extra = str_replace(['.', ',', ' '], '', post_str('extra_price'));
        $error = null;
        if ($name === '' || mb_strlen($name) > 10) {
            $error = 'Tên size không được để trống và tối đa 10 ký tự.';
        } elseif ($extra === '' || !ctype_digit($extra) || (int) $extra > 1000000) {
            $error = 'Phụ thu phải là số nguyên từ 0 đến 1.000.000đ.';
        } elseif (Size::nameExists($name, (int) $id)) {
            $error = 'Size "' . $name . '" đã tồn tại.';
        } elseif ($id && !Size::find($id)) {
            $error = 'Không tìm thấy size.';
        }
        if ($error) {
            flash('error', $error);
        } else {
            Size::save($id, $name, (int) $extra);
            flash('success', ($id ? 'Đã cập nhật' : 'Đã thêm') . ' size ' . $name . '.');
        }
        redirect(admin_url('options'));
    }

    public function deleteSize(): void
    {
        $this->requirePost();
        $size = Size::find(post_int('id'));
        if ($size) {
            if (Size::isUsed((int) $size['id'])) {
                flash('error', 'Size ' . $size['name'] . ' đã được dùng trong đơn hàng nên không thể xóa.');
            } elseif (count(Size::listAll()) <= 1) {
                flash('error', 'Cần giữ lại ít nhất một size.');
            } else {
                Size::delete((int) $size['id']);
                flash('success', 'Đã xóa size ' . $size['name'] . '.');
            }
        }
        redirect(admin_url('options'));
    }

    public function saveTopping(): void
    {
        $this->requirePost();
        $id = post_int('id') ?: null;
        $name = post_str('name');
        $price = str_replace(['.', ',', ' '], '', post_str('price'));
        $status = post_int('status', 1) === 0 ? 0 : 1;
        $error = null;
        if ($name === '' || mb_strlen($name) > 100) {
            $error = 'Tên topping không được để trống và tối đa 100 ký tự.';
        } elseif ($price === '' || !ctype_digit($price) || (int) $price > 1000000) {
            $error = 'Giá topping phải là số nguyên từ 0 đến 1.000.000đ.';
        } elseif ($id && !Topping::find($id)) {
            $error = 'Không tìm thấy topping.';
        }
        if ($error) {
            flash('error', $error);
        } else {
            Topping::save($id, $name, (int) $price, $status);
            flash('success', ($id ? 'Đã cập nhật' : 'Đã thêm') . ' topping "' . $name . '".');
        }
        redirect(admin_url('options'));
    }

    public function deleteTopping(): void
    {
        $this->requirePost();
        $topping = Topping::find(post_int('id'));
        if ($topping) {
            if (Topping::isUsed((int) $topping['id'])) {
                Topping::setStatus((int) $topping['id'], 0);
                flash('warning', 'Topping "' . $topping['name'] . '" đã có trong đơn hàng nên không thể xóa; hệ thống đã chuyển sang "Hết".');
            } else {
                Topping::delete((int) $topping['id']);
                flash('success', 'Đã xóa topping "' . $topping['name'] . '".');
            }
        }
        redirect(admin_url('options'));
    }
}
