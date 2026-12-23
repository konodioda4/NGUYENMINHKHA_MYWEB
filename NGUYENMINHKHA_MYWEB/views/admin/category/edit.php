<h2>Cập nhật danh mục</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=category&action=update">
    <input type="hidden" name="id" value="<?= $category->id ?>">
    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($_POST["name"] ?? $category->name) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control"
               value="<?= htmlspecialchars($_POST["slug"] ?? ($category->slug ?? "")) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($_POST["description"] ?? ($category->description ?? "")) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <?php $currentStatus = (int) ($_POST["status"] ?? $category->status); ?>
        <select name="status" class="form-select">
            <option value="1" <?= $currentStatus === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $currentStatus === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
</form>