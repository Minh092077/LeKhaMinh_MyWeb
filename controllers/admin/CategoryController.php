<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    // Danh sách danh mục
    public function index(): void
    {
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        renderAdmin("category/index", compact("categories", "error"), "Quản lý danh mục");
    }

    // Hiển thị Form thêm mới
    public function create(): void
    {
        $error = "";
        $old = ["name" => "", "slug" => "", "description" => "", "status" => 1];

        renderAdmin("category/create", compact("error", "old"), "Thêm danh mục");
    }

    // Xử lý thêm mới
    public function store(): void
    {
        requirePost();

        $old = $this->readInput();
        $error = $this->validate($old);

        if ($error === "") {
            try {
                $category = new Category($old["name"]);
                $category->slug = $old["slug"];
                $category->description = $old["description"] !== "" ? $old["description"] : null;
                $category->status = $old["status"];

                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    redirectAdmin("category", "created");
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = isDuplicateError($e)
                    ? "Slug đã tồn tại, vui lòng chọn slug khác."
                    : "Không thể thêm danh mục.";
            }
        }

        // Hiển thị lại Form nếu có lỗi
        renderAdmin("category/create", compact("error", "old"), "Thêm danh mục");
    }

    // Hiển thị Form cập nhật
    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $error = "";

        try {
            $category = (new CategoryDAO())->getById($id);
        } catch (PDOException $e) {
            $category = null;
            $error = "Không thể tải dữ liệu danh mục.";
        }

        if ($category === null) {
            notFound($error !== "" ? $error : "Danh mục không tồn tại.");
        }

        $old = [
            "name" => $category->name,
            "slug" => $category->slug ?? "",
            "description" => $category->description ?? "",
            "status" => $category->status,
        ];

        renderAdmin("category/edit", compact("error", "old", "id"), "Cập nhật danh mục");
    }

    // Xử lý cập nhật
    public function update(): void
    {
        requirePost();

        $id = (int)($_POST["id"] ?? 0);
        $old = $this->readInput();
        $error = $this->validate($old);

        if ($error === "") {
            try {
                $categoryDAO = new CategoryDAO();
                $category = $categoryDAO->getById($id);

                if ($category === null) {
                    notFound("Danh mục không tồn tại.");
                }

                $category->name = $old["name"];
                $category->slug = $old["slug"];
                $category->description = $old["description"] !== "" ? $old["description"] : null;
                $category->status = $old["status"];

                if ($categoryDAO->update($category)) {
                    redirectAdmin("category", "updated");
                }
                $error = "Cập nhật danh mục không thành công.";
            } catch (PDOException $e) {
                $error = isDuplicateError($e)
                    ? "Slug đã tồn tại, vui lòng chọn slug khác."
                    : "Không thể cập nhật danh mục.";
            }
        }

        renderAdmin("category/edit", compact("error", "old", "id"), "Cập nhật danh mục");
    }

    // Xử lý xóa
    public function delete(): void
    {
        requirePost();

        $id = (int)($_POST["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            $mess = $categoryDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // Ví dụ: danh mục đang chứa sản phẩm (ràng buộc khóa ngoại)
            $mess = "delete_failed";
        }

        redirectAdmin("category", $mess);
    }

    private function readInput(): array
    {
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");

        return [
            "name" => $name,
            "slug" => $slug !== "" ? $slug : slugify($name),
            "description" => trim($_POST["description"] ?? ""),
            "status" => (int)($_POST["status"] ?? 1),
        ];
    }

    private function validate(array $data): string
    {
        if ($data["name"] === "") {
            return "Tên danh mục không được để trống.";
        }
        if (mb_strlen($data["name"]) > 100 || mb_strlen($data["slug"]) > 150) {
            return "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        }
        if ($data["slug"] === "") {
            return "Không thể tạo Slug từ tên danh mục, vui lòng nhập Slug.";
        }
        if (!in_array($data["status"], [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
