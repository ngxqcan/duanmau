<?php
/** Quản lý đánh giá: duyệt (hiển thị) hoặc ẩn đánh giá không phù hợp. */
class AdminReviewController extends AdminController
{
    private const PER_PAGE = 15;

    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        $status = get_str('status');
        $filters = [
            'q'      => mb_substr(get_str('q'), 0, 100),
            'status' => in_array($status, ['0', '1'], true) ? $status : '',
            'rating' => min(5, max(0, get_int('rating'))),
        ];
        $page = page_param();
        [$reviews, $total] = Review::search($filters, $page, self::PER_PAGE);
        $this->render('reviews/index', [
            'title'   => 'Quản lý đánh giá',
            'filters' => $filters,
            'reviews' => $reviews,
            'total'   => $total,
            'page'    => $page,
            'pages'   => max(1, (int) ceil($total / self::PER_PAGE)),
            'average' => Review::averageAll(),
        ]);
    }

    public function toggle(): void
    {
        $this->requirePost();
        $id = post_int('id');
        $status = post_int('status') === 1 ? 1 : 0;
        Review::setStatus($id, $status);
        flash('success', $status ? 'Đánh giá đã được hiển thị.' : 'Đánh giá đã bị ẩn khỏi trang đồ uống.');
        back(admin_url('reviews'));
    }

    public function delete(): void
    {
        $this->requirePost();
        Review::delete(post_int('id'));
        flash('success', 'Đã xóa đánh giá.');
        back(admin_url('reviews'));
    }
}
