<?php
/** Quản lý danh mục: thêm, sửa, xóa (khi chưa có đồ uống), ẩn/hiện. */
class AdminCategoryController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        $editing = ($id = get_int('id')) ? Category::find($id) : null;
        $this->render('categories/index', [
            'title'      => 'Quản lý danh mục',
            'categories' => Category::allWithCounts(),
            'editing'    => $editing,
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $id = post_int('id');
        $category = $id ? Category::find($id) : null;
        if ($id && !$category) {
            $this->notFound();
        }
        $name = post_str('name');
        $status = post_int('status', 1) === 0 ? 0 : 1;
        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Vui lòng nhập tên danh mục.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Tên danh mục tối đa 100 ký tự.';
        }
        if (Upload::has('image') && ($uploadError = Upload::validate('image'))) {
            $errors['image'] = $uploadError;
        }
        if ($errors) {
            with_input($errors, ['name' => $name, 'status' => $status]);
            redirect(admin_url('categories', $category ? ['id' => $id] : []));
        }
        $image = $category['image'] ?? null;
        if (Upload::has('image')) {
            $image = Upload::store('image', 'categories');
            if ($category) {
                Upload::remove($category['image']);
            }
        }
        if ($category) {
            Category::update($id, $name, $image, $status);
            flash('success', 'Đã cập nhật danh mục "' . $name . '".');
        } else {
            Category::create($name, $image, $status);
            flash('success', 'Đã thêm danh mục "' . $name . '".');
        }
        redirect(admin_url('categories'));
    }

    public function toggle(): void
    {
        $this->requirePost();
        $category = Category::find(post_int('id'));
        if ($category) {
            $status = (int) $category['status'] === 1 ? 0 : 1;
            Category::setStatus((int) $category['id'], $status);
            flash('success', 'Danh mục "' . $category['name'] . '" đã ' . ($status ? 'hiển thị.' : 'bị ẩn khỏi thực đơn.'));
        }
        redirect(admin_url('categories'));
    }

    public function delete(): void
    {
        $this->requirePost();
        $category = Category::find(post_int('id'));
        if ($category) {
            if (Category::productCount((int) $category['id']) > 0) {
                flash('error', 'Danh mục "' . $category['name'] . '" đang có đồ uống, hãy chuyển hoặc xóa đồ uống trước (hoặc chọn Ẩn).');
            } else {
                Category::delete((int) $category['id']);
                Upload::remove($category['image']);
                flash('success', 'Đã xóa danh mục "' . $category['name'] . '".');
            }
        }
        redirect(admin_url('categories'));
    }
}
