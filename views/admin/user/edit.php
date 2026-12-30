<h2>Cập nhật người dùng</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?page=user&action=update">
    <input type="hidden" name="id" value="<?= $user->id ?>">

    <div class="mb-3">
        <label class="form-label">Họ tên</label>
        <input type="text" name="fullname" class="form-control" maxlength="100"
               value="<?= e($user->fullname) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tên đăng nhập</label>
        <input type="text" name="username" class="form-control" maxlength="50"
               value="<?= e($user->username) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" maxlength="150"
               value="<?= e($user->email) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input type="password" name="password" class="form-control" >
        <small class="text-muted">Để trống nếu không đổi mật khẩu.</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" maxlength="20"
               value="<?= e($user->phone ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="address" class="form-control" maxlength="255"
               value="<?= e($user->address ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Vai trò</label>
        <select name="role" class="form-select">
            <option value="admin" <?= $user->role === "admin" ? "selected" : "" ?>>admin</option>
            <option value="staff" <?= $user->role === "staff" ? "selected" : "" ?>>staff</option>
            <option value="customer" <?= $user->role === "customer" ? "selected" : "" ?>>customer</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= $user->status == 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $user->status == 0 ? "selected" : "" ?>>Bị khóa</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
</form>