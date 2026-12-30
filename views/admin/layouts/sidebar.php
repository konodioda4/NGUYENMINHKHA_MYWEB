<div class="list-group list-group-flush">
<?php foreach (["dashboard" => "Tổng quan", "category" => "Quản lý danh mục", "brand" => "Quản lý thương hiệu",
    "product" => "Quản lý sản phẩm", "user" => "Quản lý người dùng"] as $key => $text): ?>
  <a href="index.php?page=<?= $key ?>" class="list-group-item list-group-item-action <?= $page === $key ? "active" : "" ?>"><?= $text ?></a>
<?php endforeach; ?>
</div>