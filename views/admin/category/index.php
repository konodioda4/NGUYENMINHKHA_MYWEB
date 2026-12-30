<div class="d-flex justify-content-between mb-3">
  <h2>Quản lý <?= $label ?></h2>
  <a class="btn btn-primary" href="index.php?page=<?= $page ?>&action=create">+ Thêm <?= $label ?></a>
</div>
<?php
$messages = ["saved" => ["success", "Lưu thành công."], "deleted" => ["success", "Xóa thành công."],
    "delete_failed" => ["danger", "Không thể xóa (đang có sản phẩm hoặc không tồn tại)."],
    "not_found" => ["danger", "Không tìm thấy dữ liệu."]];
$mess = $messages[$_GET["mess"] ?? ""] ?? null;
?>
<?php if ($mess): ?><div class="alert alert-<?= $mess[0] ?>"><?= $mess[1] ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<table class="table table-bordered table-hover">
  <thead class="table-light"><tr><th>ID</th><th>Tên</th><th>Slug</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php foreach ($items as $item): ?>
    <tr>
      <td><?= $item->id ?></td>
      <td><?= e($item->name) ?></td>
      <td><?= e($item->slug) ?></td>
      <td><?= $item->status == 1 ? 
      "Hoạt động" : "Ngừng hoạt động" ?></td>
      <td>
        <a class="btn btn-warning btn-sm" href="index.php?page=<?= $page ?>&action=edit&id=<?= $item->id ?>">Sửa</a>
        <form method="post" action="index.php?page=<?= $page ?>&action=delete" class="d-inline"
              onsubmit="return confirm('Bạn có muốn xóa?')">
          <input type="hidden" name="id" value="<?= $item->id ?>">
          <button class="btn btn-danger btn-sm">Xóa</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>