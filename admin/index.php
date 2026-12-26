<?php
require_once __DIR__ . "/../config/app.php";

// Nhúng Controller
require_once PROJECT_ROOT . "/controllers/admin/DashboardController.php";
require_once PROJECT_ROOT . "/controllers/admin/CategoryController.php";
require_once PROJECT_ROOT . "/controllers/admin/BrandController.php";
require_once PROJECT_ROOT . "/controllers/admin/ProductController.php";
require_once PROJECT_ROOT . "/controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

// Quy ước điều hướng: ?page=<chức năng>&action=<thao tác>
$routes = [
    "dashboard" => DashboardController::class,
    "category" => CategoryController::class,
    "brand" => BrandController::class,
    "product" => ProductController::class,
    "user" => UserController::class,
];

// Các thao tác được phép gọi (GET: index, create, edit | POST: store, update, delete)
$allowedActions = ["index", "create", "store", "edit", "update", "delete"];

if (!isset($routes[$page])) {
    // Trả về mã trạng thái HTTP 404 (Not Found)
    http_response_code(404);
    echo "Trang không tồn tại.";
    exit;
}

$controller = new $routes[$page]();

if (!in_array($action, $allowedActions, true) || !method_exists($controller, $action)) {
    http_response_code(404);
    echo "Chức năng không tồn tại.";
    exit;
}

$controller->$action();
