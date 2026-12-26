<?php

// Xác định đường dẫn URL gốc của Project
$script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
$basePath = dirname($script);

if (basename($basePath) === "admin") {
    $basePath = dirname($basePath);
}

define("BASE_URL", rtrim($basePath, "/"));

// Xác định đường dẫn tuyệt đối đến thư mục gốc
define("PROJECT_ROOT", dirname(__DIR__));

// Nhúng các hàm hỗ trợ dùng chung
require_once __DIR__ . "/helpers.php";
