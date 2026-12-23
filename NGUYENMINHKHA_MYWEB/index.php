<?php
require_once __DIR__ . "/config/app.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Cửa hàng thiết bị công nghệ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5 text-center">
        <h1 class="mb-3">MyShop</h1>
        <p class="text-muted">Website bán hàng thiết bị công nghệ (Client sẽ hoàn thiện ở Lab 08–09).</p>
        <a href="<?= BASE_URL ?>/admin/" class="btn btn-primary">Vào trang quản trị Admin</a>
    </div>
</body>
</html>