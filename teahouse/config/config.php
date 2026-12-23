<?php
/**
 * Cấu hình chung của website TeaHouse.
 * Laragon mặc định: MySQL user "root", không có mật khẩu.
 */
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'teahouse_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'TeaHouse');
define('APP_DEBUG', true);          // Đặt false khi triển khai thật

define('SHIPPING_FEE', 15000);      // Phí giao hàng
define('FREESHIP_FROM', 99000);     // Miễn phí giao hàng cho đơn từ 99.000đ
define('POINT_UNIT', 10000);        // Cộng 1 điểm cho mỗi 10.000đ khi đơn hoàn thành

date_default_timezone_set('Asia/Ho_Chi_Minh');
