<div class="d-flex justify-content-between mb-3">
  <h2>Quản lý người dùng</h2>
  <a class="btn btn-primary" href="index.php?page=user&action=create">+ Thêm người dùng</a>
</div>
<?php
$messages = ["saved" => ["success", "Lưu thành công."], "deleted" => ["success", "Xóa thành công."],
    "delete_failed" => ["danger", "Không thể xóa người dùng."], "not_found" => ["danger", "Không tìm thấy người dùng."]];
$mess = $messages[$_GET["mess"] ?? ""] ?? null;
?>
<?php if ($mess): ?><div class="alert alert-<?= $mess[0] ?>"><?= $mess[1] ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<table class="table table-bordered table-hover">
  <thead class="table-light"><tr><th>ID</th><th>Họ tên</th><th>Tài khoản</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
  <tbody>
  <?php foreach ($items as $u): ?>
    <tr>
      <td><?= $u->id ?></td>
      <td><?= e($u->fullname) ?></td>
      <td><?= e($u->username) ?></td>
      <td><?= e($u->email) ?></td>
      <td><?= e($u->role) ?></td>
      <td><?= $u->status == 1 ? "Hoạt động" : "Bị khóa" ?></td>
      <td>
        <a class="btn btn-warning btn-sm" href="index.php?page=user&action=edit&id=<?= $u->id ?>">Sửa</a>
        <form method="post" action="index.php?page=user&action=delete" class="d-inline"
              onsubmit="return confirm('Xóa người dùng này?')">
          <input type="hidden" name="id" value="<?= $u->id ?>">
          <button class="btn btn-danger btn-sm">Xóa</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>