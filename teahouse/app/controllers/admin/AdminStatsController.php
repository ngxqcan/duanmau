<?php
/** Thống kê, báo cáo: doanh thu, số đơn, đồ uống bán chạy theo khoảng thời gian. */
class AdminStatsController extends AdminController
{
    public const PRESETS = [
        'today'      => 'Hôm nay',
        '7d'         => '7 ngày',
        '30d'        => '30 ngày',
        'this_month' => 'Tháng này',
        'last_month' => 'Tháng trước',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->adminOnly();
    }

    public function index(): void
    {
        [$from, $to, $preset] = $this->range();
        $start = $from . ' 00:00:00';
        $end = date('Y-m-d', strtotime($to . ' +1 day')) . ' 00:00:00';

        $this->render('stats/index', [
            'title'      => 'Thống kê & báo cáo',
            'from'       => $from,
            'to'         => $to,
            'preset'     => $preset,
            'summary'    => Order::summaryBetween($start, $end),
            'daily'      => Order::dailyRevenue($from, $to),
            'top'        => Order::topProducts($start, $end, 10),
            'byCategory' => Order::revenueByCategory($start, $end),
            'payments'   => Order::paymentSplit($start, $end),
        ]);
    }

    /** Khoảng ngày theo nút chọn nhanh hoặc ngày tùy chọn (tối đa 366 ngày). */
    private function range(): array
    {
        $today = date('Y-m-d');
        $preset = get_str('preset');
        $from = get_str('from');
        $to = get_str('to');
        $valid = fn(string $d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) !== false;

        if ($preset === '' && $valid($from) && $valid($to)) {
            if ($from > $to) {
                [$from, $to] = [$to, $from];
            }
            if ((strtotime($to) - strtotime($from)) / 86400 > 366) {
                $from = date('Y-m-d', strtotime($to . ' -366 days'));
            }
            return [$from, $to, ''];
        }
        $preset = isset(self::PRESETS[$preset]) ? $preset : '30d';
        return match ($preset) {
            'today'      => [$today, $today, $preset],
            '7d'         => [date('Y-m-d', strtotime('-6 days')), $today, $preset],
            'this_month' => [date('Y-m-01'), $today, $preset],
            'last_month' => [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('last day of last month')), $preset],
            default      => [date('Y-m-d', strtotime('-29 days')), $today, '30d'],
        };
    }
}
