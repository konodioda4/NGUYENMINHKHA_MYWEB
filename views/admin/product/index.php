<?php

$messages = [
    "created" => [
        "success",
        "Thêm sản phẩm thành công."
    ],

    "updated" => [
        "success",
        "Cập nhật sản phẩm thành công."
    ],

    "not_found" => [
        "danger",
        "Không tìm thấy sản phẩm."
    ],

    "load_failed" => [
        "danger",
        "Không thể tải thông tin sản phẩm."
    ],
];

$message = $messages[$_GET["mess"] ?? ""] ?? null;

?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

    <h2 class="h4 mb-0">
        Quản lý sản phẩm
    </h2>

    <a
        href="index.php?page=product&action=create"
        class="btn btn-primary"
    >
        + Thêm sản phẩm
    </a>

</div>

<?php if ($message): ?>

    <div class="alert alert-<?= e($message[0]) ?>">
        <?= e($message[1]) ?>
    </div>

<?php endif; ?>

<?php if (!empty($error)): ?>

    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle bg-white">

        <thead class="table-dark">

            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Thương hiệu</th>
                <th>Giá bán</th>
                <th>Tồn kho</th>
                <th>Nổi bật</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>

        </thead>

        <tbody>

        <?php if (empty($products)): ?>

            <tr>
                <td
                    colspan="11"
                    class="text-center text-secondary py-4"
                >
                    Chưa có sản phẩm nào.
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($products as $index => $product): ?>

                <tr>

                    <td>
                        <?= $index + 1 ?>
                    </td>

                    <td class="text-center">

                        <?php if (!empty($product->image)): ?>

                            <img
                                src="<?= e(
                                    BASE_URL . "/uploads/" .
                                    rawurlencode(basename($product->image))
                                ) ?>"
                                alt="<?= e($product->name) ?>"
                                width="52"
                                height="52"
                                style="object-fit:cover"
                                class="rounded"
                            >

                        <?php else: ?>

                            <span class="text-secondary small">
                                Chưa có ảnh
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= e($product->sku ?? "") ?>
                    </td>

                    <td>
                        <?= e($product->name) ?>
                    </td>

                    <td>
                        <?= e($product->categoryName ?? "") ?>
                    </td>

                    <td>
                        <?= e($product->brandName ?? "") ?>
                    </td>

                    <td>

                        <?php if (
                            $product->salePrice !== null &&
                            $product->salePrice < $product->price
                        ): ?>

                            <div class="text-muted text-decoration-line-through small">

                                <?= number_format(
                                    $product->price,
                                    0,
                                    ",",
                                    "."
                                ) ?> đ

                            </div>

                            <div class="text-danger fw-bold">

                                <?= number_format(
                                    $product->salePrice,
                                    0,
                                    ",",
                                    "."
                                ) ?> đ

                            </div>

                        <?php else: ?>

                            <?= number_format(
                                $product->price,
                                0,
                                ",",
                                "."
                            ) ?> đ

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= (int)$product->quantity ?>
                    </td>

                    <!-- Cột nổi bật -->
                    <td class="text-center">

                        <?php if ($product->isFeatured == 1): ?>

                            <span class="text-warning fs-4">
                                ★
                            </span>

                        <?php else: ?>

                            <span class="text-secondary">
                                —
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- Cột trạng thái -->
                    <td>

                        <?php if ($product->status == 1): ?>

                            <span class="badge bg-success">
                                Hoạt động
                            </span>

                        <?php else: ?>

                            <span class="badge bg-secondary">
                                Ngừng hoạt động
                            </span>

                        <?php endif; ?>

                    </td>

                    <!-- Cột thao tác -->
                    <td class="text-nowrap">

                        <a
                            href="index.php?page=product&action=edit&id=<?= (int)$product->id ?>"
                            class="btn btn-warning btn-sm"
                        >
                            Sửa
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>

</div>