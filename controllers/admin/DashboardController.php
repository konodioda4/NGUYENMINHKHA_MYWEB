<?php
class DashboardController
{
    public function index(): void
    {
        $title = "Trang tổng quan";
        $page = "dashboard";
        ob_start();
        require PROJECT_ROOT . "/views/admin/dashboard.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}