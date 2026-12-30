<h2><?= e($title) ?></h2>

<?php if ($error): ?>

    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<form
    method="post"
    action="index.php?page=<?= $page ?>&action=<?= $item->id ? "update" : "store" ?>"
>

    <input
        type="hidden"
        name="id"
        value="<?= $item->id ?>"
    >

    <label class="form-label">
        Tên <?= $label ?>
    </label>

    <input
        name="name"
        class="form-control mb-3"
        maxlength="100"
        required
        value="<?= e($item->name) ?>"
    >

    <label class="form-label">
        Slug
    </label>

    <input
        name="slug"
        class="form-control mb-3"
        maxlength="150"
        value="<?= e($item->slug) ?>"
    >

    <label class="form-label">
        Mô tả
    </label>

    <textarea
        name="description"
        class="form-control mb-3"
        rows="4"
    ><?= e($item->description) ?></textarea>

    <label class="form-label">
        Trạng thái
    </label>

    <select
        name="status"
        class="form-select mb-3"
    >

        <option value="1">
            Hoạt động
        </option>

        <option
            value="0"
            <?= $item->status === 0 ? "selected" : "" ?>
        >
            Ngừng hoạt động
        </option>

    </select>

    <button class="btn btn-primary">
        Lưu dữ liệu
    </button>

    <a
        class="btn btn-secondary"
        href="index.php?page=<?= $page ?>"
    >
        Quay lại
    </a>

</form>