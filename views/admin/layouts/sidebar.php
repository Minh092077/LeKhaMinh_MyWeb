<?php
$currentPage = $_GET["page"] ?? "dashboard";
$menu = [
    "dashboard" => "Tổng quan",
    "category" => "Quản lý danh mục",
    "brand" => "Quản lý thương hiệu",
    "product" => "Quản lý sản phẩm",
    "user" => "Quản lý người dùng",
];
?>
<div class="list-group list-group-flush">
    <?php foreach ($menu as $key => $label): ?>
        <a href="index.php?page=<?= $key ?>"
           class="list-group-item list-group-item-action <?= $currentPage === $key ? "active" : "" ?>"><?= $label ?></a>
    <?php endforeach; ?>
</div>
