<?php
class ProductController extends Controller
{
    private const PER_PAGE = 12;

    /** Thực đơn: tìm kiếm, lọc theo danh mục / khoảng giá, sắp xếp, phân trang. */
    public function menu(): void
    {
        $price = $_GET['price'] ?? [];
        $sort = get_str('sort', 'best');
        $filters = [
            'cat'   => max(0, get_int('cat')),
            'q'     => mb_substr(get_str('q'), 0, 100),
            'price' => array_values(array_intersect(
                array_filter(is_array($price) ? $price : [$price], 'is_string'),
                array_keys(Product::PRICE_RANGES)
            )),
            'sort'  => isset(Product::SORTS[$sort]) ? $sort : 'best',
        ];
        $page = page_param();
        [$products, $total] = Product::search($filters, $page, self::PER_PAGE);
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        if ($page > $pages) {
            $page = $pages;
            [$products, $total] = Product::search($filters, $page, self::PER_PAGE);
        }

        $categories = Category::active();
        $current = null;
        foreach ($categories as $category) {
            if ((int) $category['id'] === $filters['cat']) {
                $current = $category;
            }
        }
        $heading = $filters['q'] !== '' ? 'Kết quả tìm kiếm "' . $filters['q'] . '"' : ($current['name'] ?? 'Thực đơn');

        $this->render('product/menu', [
            'title'      => $heading,
            'heading'    => $heading,
            'filters'    => $filters,
            'products'   => $products,
            'total'      => $total,
            'page'       => $page,
            'pages'      => $pages,
            'categories' => $categories,
            'allCount'   => Product::countActive(),
            'current'    => $current,
        ]);
    }

    /** Chi tiết đồ uống: chọn size, đường, đá, topping và xem đánh giá. */
    public function detail(): void
    {
        $product = Product::find(get_int('id'));
        if (!$product) {
            $this->notFound();
        }
        $id = (int) $product['id'];
        $user = current_user();
        $canReview = is_customer($user) && Review::canReview((int) $user['id'], $id);
        $reviewed = is_customer($user) && Review::hasReviewed((int) $user['id'], $id);

        $this->render('product/detail', [
            'title'        => $product['name'],
            'product'      => $product,
            'available'    => (int) $product['status'] === 1 && (int) $product['category_status'] === 1,
            'sizes'        => Size::listAll(),
            'toppings'     => Topping::listAll(),
            'reviews'      => Review::forProduct($id, 10),
            'distribution' => Review::distribution($id),
            'related'      => Product::related((int) $product['category_id'], $id, 4),
            'canReview'    => $canReview,
            'reviewed'     => $reviewed,
        ]);
    }
}
