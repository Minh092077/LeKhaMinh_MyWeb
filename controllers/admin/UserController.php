<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    private const ROLES = ["admin", "staff", "customer"];

    // Danh sách người dùng (không hiển thị mật khẩu/hash)
    public function index(): void
    {
        $users = [];
        $error = "";

        try {
            $userDAO = new UserDAO();
            $users = $userDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        renderAdmin("user/index", compact("users", "error"), "Quản lý người dùng");
    }

    // Hiển thị Form thêm mới
    public function create(): void
    {
        $error = "";
        $old = [
            "fullname" => "", "username" => "", "email" => "",
            "phone" => "", "address" => "", "role" => "customer", "status" => 1,
        ];

        renderAdmin("user/create", compact("error", "old"), "Thêm người dùng");
    }

    // Xử lý thêm mới
    public function store(): void
    {
        requirePost();

        $old = $this->readInput();
        $password = (string)($_POST["password"] ?? "");
        $error = $this->validate($old);

        if ($error === "" && mb_strlen($password) < 6) {
            $error = "Mật khẩu phải có ít nhất 6 ký tự.";
        }

        if ($error === "") {
            try {
                $user = $this->buildUser(new User(), $old);
                $user->passwordHash = "";

                $userDAO = new UserDAO();
                // UserDAO băm mật khẩu bằng password_hash() trước khi lưu
                if ($userDAO->insert($user, $password)) {
                    redirectAdmin("user", "created");
                }
                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = isDuplicateError($e)
                    ? "Tên đăng nhập hoặc Email đã tồn tại."
                    : "Không thể thêm người dùng.";
            }
        }

        renderAdmin("user/create", compact("error", "old"), "Thêm người dùng");
    }

    // Hiển thị Form cập nhật
    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $error = "";

        try {
            $user = (new UserDAO())->getById($id);
        } catch (PDOException $e) {
            $user = null;
            $error = "Không thể tải dữ liệu người dùng.";
        }

        if ($user === null) {
            notFound($error !== "" ? $error : "Người dùng không tồn tại.");
        }

        $old = [
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "phone" => $user->phone ?? "",
            "address" => $user->address ?? "",
            "role" => $user->role,
            "status" => $user->status,
        ];

        renderAdmin("user/edit", compact("error", "old", "id"), "Cập nhật người dùng");
    }

    // Xử lý cập nhật (mật khẩu để trống = giữ nguyên)
    public function update(): void
    {
        requirePost();

        $id = (int)($_POST["id"] ?? 0);
        $old = $this->readInput();
        $password = (string)($_POST["password"] ?? "");
        $error = $this->validate($old);

        if ($error === "" && $password !== "" && mb_strlen($password) < 6) {
            $error = "Mật khẩu mới phải có ít nhất 6 ký tự.";
        }

        if ($error === "") {
            try {
                $userDAO = new UserDAO();
                $user = $userDAO->getById($id);

                if ($user === null) {
                    notFound("Người dùng không tồn tại.");
                }

                $this->buildUser($user, $old);

                if ($userDAO->update($user, $password !== "" ? $password : null)) {
                    redirectAdmin("user", "updated");
                }
                $error = "Cập nhật người dùng không thành công.";
            } catch (PDOException $e) {
                $error = isDuplicateError($e)
                    ? "Tên đăng nhập hoặc Email đã tồn tại."
                    : "Không thể cập nhật người dùng.";
            }
        }

        renderAdmin("user/edit", compact("error", "old", "id"), "Cập nhật người dùng");
    }

    // Xử lý xóa
    public function delete(): void
    {
        requirePost();

        $id = (int)($_POST["id"] ?? 0);

        try {
            $userDAO = new UserDAO();
            $mess = $userDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        redirectAdmin("user", $mess);
    }

    private function readInput(): array
    {
        return [
            "fullname" => trim($_POST["fullname"] ?? ""),
            "username" => trim($_POST["username"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "address" => trim($_POST["address"] ?? ""),
            "role" => trim($_POST["role"] ?? "customer"),
            "status" => (int)($_POST["status"] ?? 1),
        ];
    }

    private function validate(array $data): string
    {
        if ($data["fullname"] === "" || $data["username"] === "" || $data["email"] === "") {
            return "Họ tên, tên đăng nhập và email không được để trống.";
        }
        if (mb_strlen($data["fullname"]) > 100 || mb_strlen($data["username"]) > 50
            || mb_strlen($data["email"]) > 150 || mb_strlen($data["address"]) > 255) {
            return "Dữ liệu nhập vượt quá độ dài cho phép.";
        }
        if (!preg_match('/^[A-Za-z0-9_.]+$/', $data["username"])) {
            return "Tên đăng nhập chỉ gồm chữ không dấu, số, dấu chấm và gạch dưới.";
        }
        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            return "Email không hợp lệ.";
        }
        if ($data["phone"] !== "" && !preg_match('/^[0-9+\s.\-]{8,20}$/', $data["phone"])) {
            return "Số điện thoại không hợp lệ.";
        }
        if (!in_array($data["role"], self::ROLES, true)) {
            return "Vai trò không hợp lệ.";
        }
        if (!in_array($data["status"], [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }

    private function buildUser(User $user, array $data): User
    {
        $user->fullname = $data["fullname"];
        $user->username = $data["username"];
        $user->email = $data["email"];
        $user->phone = $data["phone"] !== "" ? $data["phone"] : null;
        $user->address = $data["address"] !== "" ? $data["address"] : null;
        $user->role = $data["role"];
        $user->status = $data["status"];

        return $user;
    }
}
