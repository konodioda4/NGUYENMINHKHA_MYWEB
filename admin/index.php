<?php
require_once __DIR__ . "/../config/app.php";
$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";
$routes = [
    "dashboard" => "DashboardController", "category" => "CategoryController",
    "brand" => "BrandController", "product" => "ProductController", "user" => "UserController",
];
$name = $routes[$page] ?? null;
if ($name) require_once PROJECT_ROOT . "/controllers/admin/$name.php";
$actions = ["index", "create", "store", "edit", "update", "delete"];
if (!$name || !in_array($action, $actions, true) || !method_exists($name, $action)) {
    http_response_code(404);
    exit("Trang không tồn tại.");
}
(new $name())->$action();