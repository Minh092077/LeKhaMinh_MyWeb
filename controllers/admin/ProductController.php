<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class ProductController
{
    // Danh sách sản phẩm (CRUD sản phẩm hoàn thiện ở Lab 07)
    public function index(): void
    {
        $products = [];
        $categoryNames = [];
        $brandNames = [];
        $error = "";

        try {
            $products = (new ProductDAO())->getAll();

            foreach ((new CategoryDAO())->getAll() as $category) {
                $categoryNames[$category->id] = $category->name;
            }
            foreach ((new BrandDAO())->getAll() as $brand) {
                $brandNames[$brand->id] = $brand->name;
            }
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu sản phẩm.";
        }

        renderAdmin(
            "product/index",
            compact("products", "categoryNames", "brandNames", "error"),
            "Quản lý sản phẩm"
        );
    }
}
