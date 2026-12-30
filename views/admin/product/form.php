<?php


$formData = $formData ?? [];

$isEdit = $isEdit ?? false;


$value = static function (
    string $key,
    mixed $fallback = ""
) use ($formData): string {
    return (string)($formData[$key] ?? $fallback);
};
$product = new Product();
$name = $value("name", $product->name);
$sku = $value("sku", $product->sku ?? "");
$slug = $value("slug", $product->slug ?? "");

$categoryId = $value(
    "category_id",
    $product->categoryId ?? ""
);

$brandId = $value(
    "brand_id",
    $product->brandId ?? ""
);

$price = $value(
    "price",
    $product->price ?? ""
);

$salePrice = $value(
    "sale_price",
    $product->salePrice ?? ""
);

$quantity = $value(
    "quantity",
    $product->quantity ?? 0
);

$description = $value(
    "description",
    $product->description ?? ""
);

$isFeatured = $value(
    "is_featured",
    $product->isFeatured ?? 0
);

$status = $value(
    "status",
    $product->status ?? 1
);

$formAction = $isEdit ? "update" : "store";

?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

    <h2 class="h4 mb-0">
        <?= $isEdit ? "Cập nhật sản phẩm" : "Thêm sản phẩm" ?>
    </h2>

    <a
        href="index.php?page=product"
        class="btn btn-outline-secondary btn-sm"
    >
        Quay lại danh sách
    </a>

</div>

<?php if (!empty($error)): ?>

    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<form
    method="POST"
    action="index.php?page=product&action=<?= e($formAction) ?>"
    enctype="multipart/form-data"
    class="card shadow-sm"
    style="max-width: 920px"
>

    <div class="card-body p-4">

        <?php if ($isEdit): ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int)$product->id ?>"
            >

        <?php endif; ?>

        <h3 class="h6 mb-3">
            Thông tin sản phẩm
        </h3>

        <div class="row g-3">

            <div class="col-12">

                <label for="name" class="form-label">
                    Tên sản phẩm
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    maxlength="200"
                    value="<?= e($name) ?>"
                    placeholder="Nhập tên sản phẩm"
                    required
                >

            </div>

            <div class="col-md-6">

                <label for="sku" class="form-label">
                    Mã SKU
                </label>

                <input
                    type="text"
                    id="sku"
                    name="sku"
                    class="form-control"
                    maxlength="50"
                    value="<?= e($sku) ?>"
                    placeholder="Nhập mã sản phẩm"
                >

            </div>

            <div class="col-md-6">

                <label for="slug" class="form-label">
                    Slug
                </label>

                <input
                    type="text"
                    id="slug"
                    name="slug"
                    class="form-control"
                    maxlength="250"
                    value="<?= e($slug) ?>"
                    placeholder="ten-san-pham"
                >

            </div>

            <div class="col-md-6">

                <label for="category_id" class="form-label">
                    Danh mục
                    <span class="text-danger">*</span>
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    class="form-select"
                    required
                >

                    <option value="">
                        -- Chọn danh mục --
                    </option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= (int)$category->id ?>"
                            <?= (string)$categoryId === (string)$category->id
                                ? "selected" : "" ?>
                        >
                            <?= e($category->name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6">

                <label for="brand_id" class="form-label">
                    Thương hiệu
                </label>

                <select
                    id="brand_id"
                    name="brand_id"
                    class="form-select"
                >

                    <option value="">
                        -- Chọn thương hiệu --
                    </option>

                    <?php foreach ($brands as $brand): ?>

                        <option
                            value="<?= (int)$brand->id ?>"
                            <?= (string)$brandId === (string)$brand->id
                                ? "selected" : "" ?>
                        >
                            <?= e($brand->name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

        <hr class="my-4">

        <h3 class="h6 mb-3">
            Giá bán và tồn kho
        </h3>

        <div class="row g-3">

            <div class="col-md-4">

                <label for="price" class="form-label">
                    Giá bán (đ)
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    class="form-control"
                    min="0"
                    step="0.01"
                    value="<?= e($price) ?>"
                    required
                >

            </div>

            <div class="col-md-4">

                <label for="sale_price" class="form-label">
                    Giá khuyến mãi (đ)
                </label>

                <input
                    type="number"
                    id="sale_price"
                    name="sale_price"
                    class="form-control"
                    min="0"
                    step="0.01"
                    value="<?= e($salePrice) ?>"
                >

            </div>

            <div class="col-md-4">

                <label for="quantity" class="form-label">
                    Số lượng tồn kho
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    min="0"
                    step="1"
                    value="<?= e($quantity) ?>"
                    required
                >

            </div>

        </div>

        <hr class="my-4">

        <h3 class="h6 mb-3">
            Hình ảnh và mô tả
        </h3>

        <?php if ($isEdit): ?>

            <div class="mb-3">

                <label class="form-label d-block">
                    Hình ảnh hiện tại
                </label>

                <?php if (!empty($product->image)): ?>

                    <img
                        src="<?= e(
                            BASE_URL . "/uploads/" .
                            rawurlencode(basename($product->image))
                        ) ?>"
                        alt="<?= e($product->name) ?>"
                        style="width:110px;height:110px;object-fit:cover"
                        class="rounded border"
                    >

                <?php else: ?>

                    <span class="text-secondary">
                        Sản phẩm chưa có hình ảnh.
                    </span>

                <?php endif; ?>

            </div>

        <?php else: ?>

            <div class="mb-3">

                <label for="image" class="form-label">
                    Hình ảnh
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    class="form-control"
                    accept="image/*"
                >

                <div class="form-text">
                    Phần xử lý lưu hình ảnh sẽ được thực hiện ở câu Upload;
                    hiện tại file chưa được lưu.
                </div>

            </div>

        <?php endif; ?>

        <div class="mb-3">

            <label for="description" class="form-label">
                Mô tả sản phẩm
            </label>

            <textarea
                id="description"
                name="description"
                rows="4"
                class="form-control"
                placeholder="Nhập nội dung mô tả..."
            ><?= e($description) ?></textarea>

        </div>

        <div class="row g-3">

            <div class="col-md-6">

                <label for="status" class="form-label">
                    Trạng thái
                </label>

                <select
                    id="status"
                    name="status"
                    class="form-select"
                >

                    <option
                        value="1"
                        <?= $status === "1" ? "selected" : "" ?>
                    >
                        Hoạt động
                    </option>

                    <option
                        value="0"
                        <?= $status === "0" ? "selected" : "" ?>
                    >
                        Ngừng hoạt động
                    </option>

                </select>

            </div>

            <div class="col-md-6 d-flex align-items-end">

                <div class="form-check mb-2">

                    <input
                        type="checkbox"
                        id="is_featured"
                        name="is_featured"
                        value="1"
                        class="form-check-input"
                        <?= $isFeatured === "1" ? "checked" : "" ?>
                    >

                    <label
                        for="is_featured"
                        class="form-check-label"
                    >
                        Sản phẩm nổi bật
                    </label>

                </div>

            </div>

        </div>

        <div class="mt-4 d-flex gap-2">

            <button
                type="submit"
                class="btn btn-primary"
            >
                <?= $isEdit ? "Cập nhật" : "Lưu dữ liệu" ?>
            </button>

            <a
                href="index.php?page=product"
                class="btn btn-secondary"
            >
                Quay lại
            </a>

        </div>

    </div>

</form>