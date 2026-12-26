<?php
$shopName = "TechZone - Cửa hàng phụ kiện công nghệ";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($shopName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5 text-center">
        <h1 class="display-5 fw-bold"><?= htmlspecialchars($shopName) ?></h1>
        <p class="lead text-muted">Chuột, bàn phím, màn hình, tai nghe và phụ kiện laptop chính hãng.</p>
        <a href="admin/" class="btn btn-primary">Vào khu vực quản trị</a>
    </div>
</body>
</html>
