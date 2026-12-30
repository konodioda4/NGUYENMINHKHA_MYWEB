<?php
require_once __DIR__ . "/../config/app.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

switch ($page) {
    case "dashboard":
        require_once PROJECT_ROOT . "/controllers/admin/DashboardController.php";
        $controller = new DashboardController();
        if ($action === "index") {
            $controller->index();
        } else {
            http_response_code(404);
            echo "Chức năng không tồn tại.";
        }
        break;

    case "category":
        require_once PROJECT_ROOT . "/controllers/admin/CategoryController.php";
        $controller = new CategoryController();
        switch ($action) {
            case "index": $controller->index(); break;
            case "create": $controller->create(); break;
            case "store": $controller->store(); break;
            case "edit": $controller->edit(); break;
            case "update": $controller->update(); break;
            case "delete": $controller->delete(); break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
        }
        break;

    case "brand":
        require_once PROJECT_ROOT . "/controllers/admin/BrandController.php";
        $controller = new BrandController();
        switch ($action) {
            case "index": $controller->index(); break;
            case "create": $controller->create(); break;
            case "store": $controller->store(); break;
            case "edit": $controller->edit(); break;
            case "update": $controller->update(); break;
            case "delete": $controller->delete(); break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
        }
        break;

    case "product":
        require_once PROJECT_ROOT . "/controllers/admin/ProductController.php";
        $controller = new ProductController();
        switch ($action) {
            case "index": $controller->index(); break;
            case "create": $controller->create(); break;
            case "store": $controller->store(); break;
            case "edit": $controller->edit(); break;
            case "update": $controller->update(); break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
        }
        break;

    case "user":
        require_once PROJECT_ROOT . "/controllers/admin/UserController.php";
        $controller = new UserController();
        switch ($action) {
            case "index": $controller->index(); break;
            case "create": $controller->create(); break;
            case "store": $controller->store(); break;
            case "edit": $controller->edit(); break;
            case "update": $controller->update(); break;
            case "delete": $controller->delete(); break;
            default:
                http_response_code(404);
                echo "Chức năng không tồn tại.";
        }
        break;

    default:
        http_response_code(404);
        echo "Trang không tồn tại.";
        break;
}