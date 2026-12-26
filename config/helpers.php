<?php

/** Escape dữ liệu trước khi hiển thị ra HTML. */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

/** Chuyển chuỗi tiếng Việt thành slug thân thiện với URL. */
function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), "UTF-8");
    $map = [
        "a" => "àáạảãâầấậẩẫăằắặẳẵ",
        "e" => "èéẹẻẽêềếệểễ",
        "i" => "ìíịỉĩ",
        "o" => "òóọỏõôồốộổỗơờớợởỡ",
        "u" => "ùúụủũưừứựửữ",
        "y" => "ỳýỵỷỹ",
        "d" => "đ",
    ];
    foreach ($map as $to => $chars) {
        foreach (mb_str_split($chars) as $char) {
            $text = str_replace($char, $to, $text);
        }
    }
    $text = preg_replace("/[^a-z0-9]+/", "-", $text);
    return trim($text, "-");
}

/** Hiển thị View trong Layout chính của Admin bằng Output Buffering. */
function renderAdmin(string $view, array $data = [], string $title = "MyShop Admin"): void
{
    $data["title"] = $title;
    extract($data, EXTR_SKIP);

    ob_start();
    require PROJECT_ROOT . "/views/admin/" . $view . ".php";
    $content = ob_get_clean();

    require PROJECT_ROOT . "/views/admin/layouts/main.php";
}

/** Chuyển hướng về trang danh sách kèm thông báo kết quả. */
function redirectAdmin(string $page, string $mess = ""): void
{
    $url = BASE_URL . "/admin/index.php?page=" . urlencode($page);
    if ($mess !== "") {
        $url .= "&mess=" . urlencode($mess);
    }
    header("Location: " . $url);
    exit;
}

/** Chỉ cho phép phương thức POST. */
function requirePost(): void
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        echo "Phương thức không được hỗ trợ.";
        exit;
    }
}

/** Lỗi trùng giá trị UNIQUE (SQLSTATE 23000, mã 1062). */
function isDuplicateError(PDOException $e): bool
{
    return $e->getCode() === "23000" && ($e->errorInfo[1] ?? 0) === 1062;
}

/** Trả về 404 và dừng xử lý. */
function notFound(string $message = "Không tìm thấy dữ liệu."): void
{
    http_response_code(404);
    echo e($message);
    exit;
}
