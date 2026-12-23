<?php
class AdminDashboardController extends AdminController
{
    public function index(): void
    {
        if (!is_admin($this->user)) {
            redirect(admin_url('orders'));
        }
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $todayStats = Order::summaryBetween($today, $tomorrow);
        $yesterdayStats = Order::summaryBetween($yesterday, $today);
        $change = $yesterdayStats['revenue'] > 0
            ? round(($todayStats['revenue'] - $yesterdayStats['revenue']) * 100 / $yesterdayStats['revenue'])
            : null;

        $this->render('dashboard/index', [
            'title'          => 'Dashboard',
            'todayStats'     => $todayStats,
            'revenueChange'  => $change,
            'pending'        => Order::countPending(),
            'newCustomers'   => User::countNewCustomers($today, $tomorrow),
            'totalCustomers' => User::countCustomers(),
            'daily'          => Order::dailyRevenue(date('Y-m-d', strtotime('-6 days')), $today),
            'topProducts'    => Product::topSold(5),
            'latestOrders'   => Order::latest(6),
        ]);
    }
}
