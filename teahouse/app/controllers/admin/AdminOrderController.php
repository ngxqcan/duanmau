<?php
/** Quản lý đơn hàng: nhân viên và quản trị viên xem, xác nhận, cập nhật trạng thái, hủy đơn. */
class AdminOrderController extends AdminController
{
    private const PER_PAGE = 15;

    public function index(): void
    {
        $statusParam = get_str('status');
        $filters = [
            'status' => $statusParam !== '' && ctype_digit($statusParam) && isset(ORDER_STATUS[(int) $statusParam]) ? (int) $statusParam : '',
            'q'      => mb_substr(get_str('q'), 0, 100),
            'date'   => preg_match('/^\d{4}-\d{2}-\d{2}$/', get_str('date')) ? get_str('date') : '',
        ];
        $page = page_param();
        [$orders, $total] = Order::adminSearch($filters, $page, self::PER_PAGE);
        $selected = null;
        $items = [];
        if ($id = get_int('id')) {
            $selected = Order::find($id);
            $items = $selected ? Order::items($id) : [];
        }
        $this->render('orders/index', [
            'title'    => 'Quản lý đơn hàng',
            'filters'  => $filters,
            'orders'   => $orders,
            'total'    => $total,
            'page'     => $page,
            'pages'    => max(1, (int) ceil($total / self::PER_PAGE)),
            'counts'   => Order::statusCounts($filters),
            'selected' => $selected,
            'items'    => $items,
        ]);
    }

    /** Chuyển đơn sang trạng thái tiếp theo (Xác nhận -> Đang pha chế -> Đang giao -> Hoàn thành). */
    public function updateStatus(): void
    {
        $this->requirePost();
        $id = post_int('order_id');
        [$ok, $message] = Order::advance($id, post_int('status', -1));
        flash($ok ? 'success' : 'error', $message);
        back(admin_url('orders', ['id' => $id]));
    }

    public function cancel(): void
    {
        $this->requirePost();
        $id = post_int('order_id');
        $reason = post_str('reason');
        if ($reason === '') {
            with_input(['reason' => 'Vui lòng nhập lý do hủy đơn.']);
            flash('error', 'Chưa hủy đơn: vui lòng nhập lý do hủy.');
            back(admin_url('orders', ['id' => $id]));
        }
        [$ok, $message] = Order::cancelByStaff($id, mb_substr($reason, 0, 150));
        flash($ok ? 'success' : 'error', $message);
        back(admin_url('orders', ['id' => $id]));
    }
}
