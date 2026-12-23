<?php
/**
 * TeaHouse – website bán trà sữa & đồ uống.
 * Front controller phía khách hàng: http://localhost/teahouse/?r=<route>
 */
define('ROOT_PATH', __DIR__);
require ROOT_PATH . '/app/bootstrap.php';

App::run([
    ''                   => ['HomeController', 'index'],
    'menu'               => ['ProductController', 'menu'],
    'product'            => ['ProductController', 'detail'],

    'login'              => ['AuthController', 'login'],
    'register'           => ['AuthController', 'register'],
    'logout'             => ['AuthController', 'logout'],

    'cart'               => ['CartController', 'index'],
    'cart/add'           => ['CartController', 'add'],
    'cart/quick'         => ['CartController', 'quick'],
    'cart/update'        => ['CartController', 'update'],
    'cart/remove'        => ['CartController', 'remove'],
    'cart/voucher'       => ['CartController', 'applyVoucher'],
    'cart/voucher-remove'=> ['CartController', 'removeVoucher'],

    'checkout'           => ['CheckoutController', 'index'],
    'checkout/place'     => ['CheckoutController', 'place'],
    'payment'            => ['CheckoutController', 'payment'],
    'payment/result'     => ['CheckoutController', 'paymentResult'],
    'order-success'      => ['CheckoutController', 'success'],

    'orders'             => ['OrderController', 'index'],
    'order'              => ['OrderController', 'detail'],
    'order/cancel'       => ['OrderController', 'cancel'],
    'order/reorder'      => ['OrderController', 'reorder'],
    'review'             => ['OrderController', 'review'],

    'account'            => ['AccountController', 'profile'],
    'account/password'   => ['AccountController', 'password'],

    'promotions'         => ['PageController', 'promotions'],
    'about'              => ['PageController', 'about'],
    'contact'            => ['PageController', 'contact'],
]);
