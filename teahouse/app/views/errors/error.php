<?php
/**
 * Trang lỗi độc lập (không phụ thuộc CSDL): 404, lỗi kết nối CSDL, lỗi hệ thống.
 * @var string $title
 * @var string $message
 */
$home = (defined('ADMIN_AREA') ? BASE_URL . '/admin/' : BASE_URL . '/');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> – TeaHouse</title>
    <link rel="icon" type="image/svg+xml" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600&family=Lora:wght@600;700&display=swap">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: #FAF7F2; font-family: "Be Vietnam Pro", "Segoe UI", system-ui, sans-serif; color: #1F1A17; }
        .box { max-width: 520px; margin: 1.5rem; padding: 2.5rem; background: #fff; border: 1px solid #E6DFD3;
               border-radius: 8px; text-align: center; }
        .brand { font-family: Lora, "Times New Roman", serif; font-weight: 700; font-size: 1.5rem; color: #1F1A17; }
        h1 { font-family: Lora, "Times New Roman", serif; font-weight: 600; font-size: 1.6rem; margin: 1.25rem 0 .5rem; }
        p { color: #6F655C; line-height: 1.6; margin: 0 0 1.5rem; word-break: break-word; }
        a.btn { display: inline-block; padding: .7rem 1.4rem; border-radius: 6px; background: #1F4D3A; color: #fff;
            text-decoration: none; font-weight: 600; }
        a.btn:hover { background: #163A2B; }
    </style>
</head>
<body>
<div class="box">
    <div class="brand">TeaHouse</div>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <a class="btn" href="<?= htmlspecialchars($home, ENT_QUOTES, 'UTF-8') ?>">Về trang chủ</a>
</div>
</body>
</html>
