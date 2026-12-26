<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    // Danh sách thương hiệu
    public function index(): void
    {
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        renderAdmin("brand/index", compact("brands", "error"), "Quản lý thương hiệu");
    }

    // Hiển thị Form thêm mới
    public function create(): void
    {
        $error = "";
        $old = ["name" => "", "slug" => "", "description" => "", "status" => 1];

        renderAdmin("brand/create", compact("error", "old"), "Thêm thương hiệu");
    }

    // Xử lý thêm mới
    public function store(): void
    {
        requirePost();

        $old = $this->readInput();
        $error = $this->validate($old);

        if ($error === "") {
            try {
                $brand = new Brand($old["name"]);
                $brand->slug = $old["slug"];
                $brand->description = $old["description"] !== "" ? $old["description"] : null;
                $brand->status = $old["status"];

                $brandDAO = new BrandDAO();
                if ($brandDAO->insert($brand)) {
                    redirectAdmin("brand", "created");
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = isDuplicateError($e)
                    ? "Slug đã tồn tại, vui lòng chọn slug khác."
                    : "Không thể thêm thương hiệu.";
            }
        }

        renderAdmin("brand/create", compact("error", "old"), "Thêm thương hiệu");
    }

    // Hiển thị Form cập nhật
    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $error = "";

        try {
            $brand = (new BrandDAO())->getById($id);
        } catch (PDOException $e) {
            $brand = null;
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        if ($brand === null) {
            notFound($error !== "" ? $error : "Thương hiệu không tồn tại.");
        }

        $old = [
            "name" => $brand->name,
            "slug" => $brand->slug ?? "",
            "description" => $brand->description ?? "",
            "status" => $brand->status,
        ];

        renderAdmin("brand/edit", compact("error", "old", "id"), "Cập nhật thương hiệu");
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
                $brandDAO = new BrandDAO();
                $brand = $brandDAO->getById($id);

                if ($brand === null) {
                    notFound("Thương hiệu không tồn tại.");
                }

                $brand->name = $old["name"];
                $brand->slug = $old["slug"];
                $brand->description = $old["description"] !== "" ? $old["description"] : null;
                $brand->status = $old["status"];

                if ($brandDAO->update($brand)) {
                    redirectAdmin("brand", "updated");
                }
                $error = "Cập nhật thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = isDuplicateError($e)
                    ? "Slug đã tồn tại, vui lòng chọn slug khác."
                    : "Không thể cập nhật thương hiệu.";
            }
        }

        renderAdmin("brand/edit", compact("error", "old", "id"), "Cập nhật thương hiệu");
    }

    // Xử lý xóa
    public function delete(): void
    {
        requirePost();

        $id = (int)($_POST["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $mess = $brandDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // Ví dụ: thương hiệu đang có sản phẩm (ràng buộc khóa ngoại)
            $mess = "delete_failed";
        }

        redirectAdmin("brand", $mess);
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
            return "Tên thương hiệu không được để trống.";
        }
        if (mb_strlen($data["name"]) > 100 || mb_strlen($data["slug"]) > 150) {
            return "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
        }
        if ($data["slug"] === "") {
            return "Không thể tạo Slug từ tên thương hiệu, vui lòng nhập Slug.";
        }
        if (!in_array($data["status"], [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }
}
