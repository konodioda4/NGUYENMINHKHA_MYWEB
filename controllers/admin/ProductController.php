<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $products = [];
        $error = "";

        try {
            $productDAO = new ProductDAO();
            $products = $productDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách sản phẩm.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
{
    $title = "Thêm sản phẩm";
    $error = "";

    $product = new Product("");
    $formData = [];
    $isEdit = false;

    try {
        $categoryDAO = new CategoryDAO();
        $categories = $categoryDAO->getAll();

        $brandDAO = new BrandDAO();
        $brands = $brandDAO->getAll();

    } catch (PDOException $e) {
        $categories = [];
        $brands = [];
        $error = "Không thể tải dữ liệu.";
    }

    ob_start();

    require PROJECT_ROOT . "/views/admin/product/create.php";

    $content = ob_get_clean();

    require PROJECT_ROOT . "/views/admin/layouts/main.php";
}

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $title = "Thêm sản phẩm";
        $error = "";
        $formData = $this->getFormData();
        $product = new Product($formData["name"]);

        try {
            $productDAO = new ProductDAO();
            $error = $this->validate($formData, $productDAO);

            if ($error === "") {
                $this->assignProduct($product, $formData);
                // Lab 7C chưa thực hiện Upload hình ảnh.
                $product->image = null;

                if ($productDAO->insert($product)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=product&mess=created");
                    exit;
                }

                $error = "Thêm sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = "Không thể thêm sản phẩm.";
        }

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $categories = [];
            $brands = [];
            $error = "Không thể tải lại dữ liệu danh mục và thương hiệu.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
{
    $title = "Cập nhật sản phẩm";
    $error = "";

    // Lấy ID sản phẩm từ URL
    $id = (int)($_GET["id"] ?? 0);

    if ($id <= 0) {
        header("Location: index.php?page=product");
        exit;
    }

    try {
        // Lấy thông tin sản phẩm cần sửa
        $productDAO = new ProductDAO();
        $product = $productDAO->getById($id);

        if ($product === null) {
            header("Location: index.php?page=product&mess=not_found");
            exit;
        }

        // Lấy danh sách danh mục
        $categoryDAO = new CategoryDAO();
        $categories = $categoryDAO->getAll();

        // Lấy danh sách thương hiệu
        $brandDAO = new BrandDAO();
        $brands = $brandDAO->getAll();

    } catch (PDOException $e) {
        header("Location: index.php?page=product&mess=load_failed");
        exit;
    }

    // Hiển thị form cập nhật
    ob_start();

    require PROJECT_ROOT . "/views/admin/product/edit.php";

    $content = ob_get_clean();

    require PROJECT_ROOT . "/views/admin/layouts/main.php";
}

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        if ($id <= 0) {
            header("Location: " . BASE_URL . "/admin/index.php?page=product&mess=not_found");
            exit;
        }

        $title = "Cập nhật sản phẩm";
        $error = "";
        $formData = $this->getFormData();

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);

            if ($product === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=product&mess=not_found");
                exit;
            }

            $error = $this->validate($formData, $productDAO, $id);

            if ($error === "") {
                // Giữ nguyên hình ảnh hiện tại ở câu D.
                $currentImage = $product->image;
                $this->assignProduct($product, $formData);
                $product->image = $currentImage;

                if ($productDAO->update($product)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=product&mess=updated");
                    exit;
                }

                $error = "Cập nhật sản phẩm không thành công.";
            }

            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể cập nhật sản phẩm.";
            $categories = [];
            $brands = [];

            try {
                $categories = (new CategoryDAO())->getAll();
                $brands = (new BrandDAO())->getAll();
            } catch (PDOException $loadError) {
                $error = "Không thể tải dữ liệu danh mục và thương hiệu.";
            }

            if (!isset($product)) {
                $product = new Product($formData["name"]);
                $product->id = $id;
            }
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    private function getFormData(): array
    {
        return [
            "name" => trim($_POST["name"] ?? ""),
            "sku" => trim($_POST["sku"] ?? ""),
            "slug" => trim($_POST["slug"] ?? ""),
            "category_id" => trim($_POST["category_id"] ?? ""),
            "brand_id" => trim($_POST["brand_id"] ?? ""),
            "price" => trim($_POST["price"] ?? ""),
            "sale_price" => trim($_POST["sale_price"] ?? ""),
            "quantity" => trim($_POST["quantity"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "is_featured" => isset($_POST["is_featured"]) ? 1 : 0,
            "status" => trim($_POST["status"] ?? "1")
        ];
    }

    private function validate(
        array $data,
        ProductDAO $productDAO,
        ?int $excludeId = null
    ): string {
        if ($data["name"] === "") {
            return "Tên sản phẩm không được để trống.";
        }

        if (mb_strlen($data["name"]) > 200) {
            return "Tên sản phẩm không vượt quá 200 ký tự.";
        }

        if (mb_strlen($data["sku"]) > 50) {
            return "SKU không vượt quá 50 ký tự.";
        }

        if ($data["sku"] !== "" && $productDAO->skuExists($data["sku"], $excludeId)) {
            return "Mã SKU đã tồn tại.";
        }

        if (mb_strlen($data["slug"]) > 250) {
            return "Slug không vượt quá 250 ký tự.";
        }

        if ($data["slug"] !== "" && $productDAO->slugExists($data["slug"], $excludeId)) {
            return "Slug đã tồn tại.";
        }

        if ($data["category_id"] === "" || !ctype_digit($data["category_id"])) {
            return "Vui lòng chọn danh mục hợp lệ.";
        }

        if ((new CategoryDAO())->getById((int)$data["category_id"]) === null) {
            return "Danh mục đã chọn không tồn tại.";
        }

        if ($data["brand_id"] !== "") {
            if (!ctype_digit($data["brand_id"])) {
                return "Thương hiệu không hợp lệ.";
            }

            if ((new BrandDAO())->getById((int)$data["brand_id"]) === null) {
                return "Thương hiệu đã chọn không tồn tại.";
            }
        }

        $maxPrice = 9999999999.99;
        if (
            $data["price"] === "" ||
            !is_numeric($data["price"]) ||
            (float)$data["price"] < 0 ||
            (float)$data["price"] > $maxPrice
        ) {
            return "Giá bán không hợp lệ.";
        }

        if (
            $data["sale_price"] !== "" &&
            (!is_numeric($data["sale_price"]) ||
             (float)$data["sale_price"] < 0 ||
             (float)$data["sale_price"] >= (float)$data["price"] ||
             (float)$data["sale_price"] > $maxPrice)
        ) {
            return "Giá khuyến mãi không hợp lệ.";
        }

        if ($data["quantity"] === "" || !ctype_digit($data["quantity"])) {
            return "Số lượng tồn kho phải là số nguyên không âm.";
        }

        if (!in_array($data["status"], ["0", "1"], true)) {
            return "Trạng thái không hợp lệ.";
        }

        return "";
    }

    private function assignProduct(Product $product, array $data): void
    {
        $product->name = $data["name"];
        $product->sku = $data["sku"] !== "" ? $data["sku"] : null;
        $product->slug = $data["slug"] !== "" ? $data["slug"] : null;
        $product->categoryId = (int)$data["category_id"];
        $product->brandId = $data["brand_id"] !== "" ? (int)$data["brand_id"] : null;
        $product->price = (float)$data["price"];
        $product->salePrice = $data["sale_price"] !== "" ? (float)$data["sale_price"] : null;
        $product->quantity = (int)$data["quantity"];
        $product->description = $data["description"];
        $product->isFeatured = (int)$data["is_featured"];
        $product->status = (int)$data["status"];
    }
}