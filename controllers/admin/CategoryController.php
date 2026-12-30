<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/index.php";
        $content = ob_get_clean();

        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm danh mục";
        $error = "";
        $category = new Category();

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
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

        $title = "Thêm danh mục";
        $error = "";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $statusValue = $_POST["status"] ?? "1";
        $status = in_array($statusValue, ["0", "1"], true) ? (int)$statusValue : -1;

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $category = new Category($name);
                $category->slug = $slug !== "" ? $slug : null;
                $category->description = $description;
                $category->status = $status;

                $categoryDAO = new CategoryDAO();

                if ($categoryDAO->insert($category)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=category");
                    exit;
                }

                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục.";
            }
        }

        $category = new Category($name);
        $category->slug = $slug;
        $category->description = $description;
        $category->status = $status;

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
        $content = ob_get_clean();

        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật danh mục";
        $error = "";
        $id = (int)($_GET["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);

            if ($category === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=not_found");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=load_failed");
            exit;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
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
        $title = "Cập nhật danh mục";
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);

            if ($category === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=not_found");
                exit;
            }

            if ($name === "") {
                $error = "Tên danh mục không được để trống.";
            } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
                $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
            } elseif (!in_array($status, [0, 1], true)) {
                $error = "Trạng thái không hợp lệ.";
            } else {
                $category->name = $name;
                $category->slug = $slug !== "" ? $slug : null;
                $category->description = $description;
                $category->status = $status;

                if ($categoryDAO->update($category)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=updated");
                    exit;
                }

                $error = "Cập nhật danh mục không thành công.";
            }
        } catch (PDOException $e) {
            $error = "Không thể cập nhật danh mục.";
            $category = new Category($name);
            $category->id = $id;
        }

        $category->name = $name;
        $category->slug = $slug;
        $category->description = $description;
        $category->status = $status;

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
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
            $categoryDAO = new CategoryDAO();
            $mess = $categoryDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=" . $mess);
        exit;
    }
}