<h2>Quản lý sản phẩm</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<table class="table table-bordered table-hover">
  <thead class="table-light"><tr><th>ID</th><th>Tên</th><th>Danh mục</th><th>Thương hiệu</th><th>Giá</th><th>Kho</th></tr></thead>
  <tbody>
  <?php foreach ($items as $p): ?>
    <tr><td><?= $p->id ?></td><td><?= e($p->name) ?></td><td><?= e($p->category) ?></td><td><?= e($p->brand) ?></td>
      <td><?= number_format((float)$p->price, 0, ",", ".") ?> ₫</td><td><?= $p->quantity ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>