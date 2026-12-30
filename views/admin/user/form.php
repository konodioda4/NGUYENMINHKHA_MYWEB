<h2><?= e($title) ?></h2>

<?php if ($error): ?>

    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<form
    method="post"
    action="index.php?page=user&action=<?= $user->id ? "update" : "store" ?>"
>

    <input
        type="hidden"
        name="id"
        value="<?= $user->id ?>"
    >

    <?php foreach (
        [
            "fullname" => ["Họ tên", "text", 100],
            "username" => ["Tên đăng nhập", "text", 50],
            "email" => ["Email", "email", 150],
            "phone" => ["Số điện thoại", "text", 20],
            "address" => ["Địa chỉ", "text", 255]
        ] as $name => [$text, $type, $max]
    ): ?>

        <label class="form-label">
            <?= $text ?>
        </label>

        <input
            type="<?= $type ?>"
            name="<?= $name ?>"
            maxlength="<?= $max ?>"
            class="form-control mb-3"
            value="<?= e($user->$name) ?>"
            <?= in_array(
                $name,
                ["fullname", "username", "email"]
            ) ? "required" : "" ?>
        >

    <?php endforeach; ?>

    <label class="form-label">
        Mật khẩu
    </label>

    <input
        type="password"
        name="password"
        minlength="6"
        class="form-control mb-3"
        <?= $user->id ? "" : "required" ?>
        placeholder="<?= $user->id
            ? "Để trống nếu không đổi"
            : "Ít nhất 6 ký tự" ?>"
    >

    <label class="form-label">
        Vai trò
    </label>

    <select
        name="role"
        class="form-select mb-3"
    >

        <?php foreach ($roles as $role): ?>

            <option <?= $user->role === $role ? "selected" : "" ?>>
                <?= $role ?>
            </option>

        <?php endforeach; ?>

    </select>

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
            <?= $user->status == 0 ? "selected" : "" ?>
        >
            Bị khóa
        </option>

    </select>

    <button class="btn btn-primary">
        Lưu dữ liệu
    </button>

    <a
        class="btn btn-secondary"
        href="index.php?page=user"
    >
        Quay lại
    </a>

</form>