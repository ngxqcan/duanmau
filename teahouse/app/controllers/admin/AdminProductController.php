<?php
/** Quản lý đồ uống: thêm, sửa, xóa, ẩn/hiện, cập nhật ảnh, giá, mô tả. */
class AdminProductController extends AdminController
{
    private const PER_PAGE = 12;

    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        $statusParam = get_str('status');
        $filters = [
            'q'      => mb_substr(get_str('q'), 0, 100),
            'cat'    => max(0, get_int('cat')),
            'status' => in_array($statusParam, ['0', '1'], true) ? $statusParam : '',
        ];
        $page = page_param();
        [$products, $total] = Product::adminSearch($filters, $page, self::PER_PAGE);
        $this->render('products/index', [
            'title'      => 'Quản lý đồ uống',
            'filters'    => $filters,
            'products'   => $products,
            'total'      => $total,
            'page'       => $page,
            'pages'      => max(1, (int) ceil($total / self::PER_PAGE)),
            'categories' => Category::options(),
        ]);
    }

    public function create(): void
    {
        $this->render('products/form', ['title' => 'Thêm đồ uống', 'product' => null, 'categories' => Category::options()]);
    }

    public function edit(): void
    {
        $product = Product::find(get_int('id'));
        if (!$product) {
            $this->notFound();
        }
        $this->render('products/form', ['title' => 'Sửa đồ uống', 'product' => $product, 'categories' => Category::options()]);
    }

    /** Lưu (thêm mới hoặc cập nhật). Dữ liệu không hợp lệ thì báo lỗi và không lưu gì. */
    public function save(): void
    {
        $this->requirePost();
        $id = post_int('id');
        $product = $id ? Product::find($id) : null;
        if ($id && !$product) {
            $this->notFound();
        }
        $data = [
            'name'        => post_str('name'),
            'category_id' => post_int('category_id'),
            'price'       => post_str('price'),
            'description' => post_str('description'),
            'is_hot'      => isset($_POST['is_hot']) ? 1 : 0,
            'status'      => post_int('status', 1) === 0 ? 0 : 1,
        ];
        $priceDigits = str_replace(['.', ',', ' '], '', $data['price']);

        $errors = [];
        if ($data['name'] === '') {
            $errors['name'] = 'Vui lòng nhập tên đồ uống.';
        } elseif (mb_strlen($data['name']) > 150) {
            $errors['name'] = 'Tên đồ uống tối đa 150 ký tự.';
        }
        if (!$data['category_id'] || !Category::find($data['category_id'])) {
            $errors['category_id'] = 'Vui lòng chọn danh mục.';
        }
        if ($priceDigits === '' || !ctype_digit($priceDigits)) {
            $errors['price'] = 'Vui lòng nhập giá gốc (size S) là số nguyên.';
        } elseif ((int) $priceDigits < 1000 || (int) $priceDigits > 10000000) {
            $errors['price'] = 'Giá gốc phải từ 1.000đ đến 10.000.000đ.';
        }
        if (mb_strlen($data['description']) > 2000) {
            $errors['description'] = 'Mô tả tối đa 2000 ký tự.';
        }
        if (Upload::has('image') && ($uploadError = Upload::validate('image'))) {
            $errors['image'] = $uploadError;
        }
        $back = $id ? admin_url('product/edit', ['id' => $id]) : admin_url('product/create');
        if ($errors) {
            with_input($errors, $data);
            flash('error', 'Chưa lưu được đồ uống, vui lòng kiểm tra các trường được đánh dấu.');
            redirect($back);
        }

        $data['price'] = (int) $priceDigits;
        $data['description'] = $data['description'] !== '' ? $data['description'] : null;
        $data['image'] = $product['image'] ?? null;
        if (Upload::has('image')) {
            $data['image'] = Upload::store('image', 'products');
            if ($product) {
                Upload::remove($product['image']);
            }
        }
        if ($product) {
            Product::update($id, $data);
            flash('success', 'Đã cập nhật đồ uống "' . $data['name'] . '".');
        } else {
            Product::create($data);
            flash('success', 'Đã thêm đồ uống "' . $data['name'] . '".');
        }
        redirect(admin_url('products'));
    }

    /** Ẩn / hiện (ngừng bán / đang bán). */
    public function toggle(): void
    {
        $this->requirePost();
        $product = Product::find(post_int('id'));
        if ($product) {
            $status = (int) $product['status'] === 1 ? 0 : 1;
            Product::setStatus((int) $product['id'], $status);
            flash('success', '"' . $product['name'] . '" đã chuyển sang ' . ($status ? 'đang bán.' : 'ngừng bán.'));
        }
        back(admin_url('products'));
    }

    /** Xóa: đồ uống đã có trong đơn hàng thì chỉ chuyển sang ngừng bán để giữ lịch sử đơn. */
    public function delete(): void
    {
        $this->requirePost();
        $product = Product::find(post_int('id'));
        if (!$product) {
            back(admin_url('products'));
        }
        if (Product::hasOrders((int) $product['id'])) {
            Product::setStatus((int) $product['id'], 0);
            flash('warning', '"' . $product['name'] . '" đã có trong đơn hàng nên không thể xóa; hệ thống đã chuyển sang ngừng bán.');
        } else {
            Product::delete((int) $product['id']);
            Upload::remove($product['image']);
            flash('success', 'Đã xóa đồ uống "' . $product['name'] . '".');
        }
        back(admin_url('products'));
    }
}
