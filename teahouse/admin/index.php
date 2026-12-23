<?php
/**
 * Front controller trang quản trị: http://localhost/teahouse/admin/?r=<route>
 * Quyền truy cập được kiểm tra trong AdminController.
 */
define('ROOT_PATH', dirname(__DIR__));
define('ADMIN_AREA', true);
require ROOT_PATH . '/app/bootstrap.php';

App::run([
    ''                => ['AdminDashboardController', 'index'],

    'orders'          => ['AdminOrderController', 'index'],
    'order/status'    => ['AdminOrderController', 'updateStatus'],
    'order/cancel'    => ['AdminOrderController', 'cancel'],

    'products'        => ['AdminProductController', 'index'],
    'product/create'  => ['AdminProductController', 'create'],
    'product/edit'    => ['AdminProductController', 'edit'],
    'product/save'    => ['AdminProductController', 'save'],
    'product/toggle'  => ['AdminProductController', 'toggle'],
    'product/delete'  => ['AdminProductController', 'delete'],

    'categories'      => ['AdminCategoryController', 'index'],
    'category/save'   => ['AdminCategoryController', 'save'],
    'category/toggle' => ['AdminCategoryController', 'toggle'],
    'category/delete' => ['AdminCategoryController', 'delete'],

    'options'         => ['AdminOptionController', 'index'],
    'size/save'       => ['AdminOptionController', 'saveSize'],
    'size/delete'     => ['AdminOptionController', 'deleteSize'],
    'topping/save'    => ['AdminOptionController', 'saveTopping'],
    'topping/delete'  => ['AdminOptionController', 'deleteTopping'],

    'vouchers'        => ['AdminVoucherController', 'index'],
    'voucher/form'    => ['AdminVoucherController', 'form'],
    'voucher/save'    => ['AdminVoucherController', 'save'],
    'voucher/toggle'  => ['AdminVoucherController', 'toggle'],
    'voucher/delete'  => ['AdminVoucherController', 'delete'],

    'users'           => ['AdminUserController', 'index'],
    'user/create'     => ['AdminUserController', 'create'],
    'user/role'       => ['AdminUserController', 'role'],
    'user/toggle'     => ['AdminUserController', 'toggle'],

    'reviews'         => ['AdminReviewController', 'index'],
    'review/toggle'   => ['AdminReviewController', 'toggle'],
    'review/delete'   => ['AdminReviewController', 'delete'],

    'stats'           => ['AdminStatsController', 'index'],

    'account'         => ['AdminAccountController', 'index'],
    'account/profile' => ['AdminAccountController', 'profile'],
    'account/password'=> ['AdminAccountController', 'password'],
]);
