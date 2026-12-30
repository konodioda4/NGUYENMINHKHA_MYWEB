<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $page = "product";
        $items = [];
        $error = "";
        try {
            $items = (new ProductDAO())->getAll();
        } catch (PDOException $ex) {
            $error = "Không thể tải dữ liệu.";
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}