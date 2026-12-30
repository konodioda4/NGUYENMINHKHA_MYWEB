<?php
require_once __DIR__ . "/config/app.php";
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
$products = [];
$error = "";
try {
    $products = (new ProductDAO())->getAll();
} catch (PDOException $ex) {
    $error = "Chưa kết nối được CSDL. Hãy import database/myshop.sql.";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LaptopShop - Bán laptop chính hãng</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
  .hero { background: #10233f; color: #fff; border-bottom: 6px solid #ffc53d; }
  .price { color: #c62828; font-size: 1.25rem; font-weight: 700; }
</style>
</head>
<body class="bg-light">
<header class="hero py-5">
  <div class="container">
    <h1 class="fw-bold">LaptopShop</h1>
    <p class="mb-3">Laptop gaming, văn phòng, đồ họa và sinh viên.</p>
    <a class="btn btn-warning" href="admin/">Trang quản trị</a>
  </div>
</header>
<main class="container py-4">
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <div class="row g-3">
  <?php foreach ($products as $p): if ($p->status != 1) continue; ?>
    <div class="col-sm-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <small class="text-secondary"><?= e($p->brand) ?>, <?= e($p->category) ?></small>
        <h2 class="h5 mt-1"><?= e($p->name) ?></h2>
        <p class="small"><?= e($p->description) ?></p>
        <div class="price"><?= number_format((float)$p->price, 0, ",", ".") ?> ₫</div>
      </div></div>
    </div>
  <?php endforeach; ?>
  </div>
</main>
<footer class="text-center py-3 text-secondary">© 2026 LaptopShop</footer>
</body>
</html>