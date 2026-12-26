<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class DashboardController
{
    public function index(): void
    {
        $stats = [];

        try {
            $stats = [
                "Danh mục" => count((new CategoryDAO())->getAll()),
                "Thương hiệu" => count((new BrandDAO())->getAll()),
                "Sản phẩm" => count((new ProductDAO())->getAll()),
                "Người dùng" => count((new UserDAO())->getAll()),
            ];
        } catch (PDOException $e) {
            // Chưa kết nối được CSDL: vẫn hiển thị trang tổng quan, không có số liệu
        }

        renderAdmin("dashboard", ["stats" => $stats], "Trang tổng quan");
    }
}
