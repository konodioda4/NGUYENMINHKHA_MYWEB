<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/index.php";
        $content = ob_get_clean();

        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm thương hiệu";
        $error = "";
        $brand = new Brand();

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();

        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm thương hiệu";
        $error = "";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $statusValue = $_POST["status"] ?? "1";
        $status = in_array($statusValue, ["0", "1"], true) ? (int)$statusValue : -1;

        if ($name === "") {
            $error = "Tên thương hiệu không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $brand = new Brand($name);
                $brand->slug = $slug !== "" ? $slug : null;
                $brand->description = $description;
                $brand->status = $status;

                $brandDAO = new BrandDAO();
                if ($brandDAO->insert($brand)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=created");
                    exit;
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm thương hiệu.";
            }
        }

        $brand = new Brand($name);
        $brand->slug = $slug;
        $brand->description = $description;
        $brand->status = $status;

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật thương hiệu";
        $error = "";
        $id = (int)($_GET["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $brand = $brandDAO->getById($id);

            if ($brand === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=not_found");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=load_failed");
            exit;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $statusValue = $_POST["status"] ?? "1";
        $status = in_array($statusValue, ["0", "1"], true) ? (int)$statusValue : -1;
        $title = "Cập nhật thương hiệu";
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brand = $brandDAO->getById($id);

            if ($brand === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=not_found");
                exit;
            }

            if ($name === "") {
                $error = "Tên thương hiệu không được để trống.";
            } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
                $error = "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
            } elseif (!in_array($status, [0, 1], true)) {
                $error = "Trạng thái không hợp lệ.";
            } else {
                $brand->name = $name;
                $brand->slug = $slug !== "" ? $slug : null;
                $brand->description = $description;
                $brand->status = $status;

                if ($brandDAO->update($brand)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=updated");
                    exit;
                }
                $error = "Cập nhật thương hiệu không thành công.";
            }
        } catch (PDOException $e) {
            $error = "Không thể cập nhật thương hiệu.";
            $brand = new Brand($name);
            $brand->id = $id;
        }

        $brand->name = $name;
        $brand->slug = $slug;
        $brand->description = $description;
        $brand->status = $status;

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $mess = $brandDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=" . $mess);
        exit;
    }
}