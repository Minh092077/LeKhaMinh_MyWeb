<?php

require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM brands ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $items = [];

        while ($row = $stmt->fetch()) {
            $brand = new Brand($row["name"]);
            $brand->id = (int)$row["id"];
            $brand->slug = $row["slug"];
            $brand->description = $row["description"];
            $brand->image = $row["image"];
            $brand->status = (int)$row["status"];
            $brand->createdAt = $row["created_at"];
            $brand->updatedAt = $row["updated_at"];
            $items[] = $brand;
        }

        return $items;
    }

    public function getById(int $id): ?Brand
    {
        $sql = "SELECT * FROM brands WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $brand = new Brand($row["name"]);
        $brand->id = (int)$row["id"];
        $brand->slug = $row["slug"];
        $brand->description = $row["description"];
        $brand->image = $row["image"];
        $brand->status = (int)$row["status"];
        $brand->createdAt = $row["created_at"];
        $brand->updatedAt = $row["updated_at"];

        return $brand;
    }

    public function insert(Brand $brand): bool
    {
        $sql = "INSERT INTO brands (name, slug, description, image, status)
                VALUES (:name, :slug, :description, :image, :status)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "image" => $brand->image,
            "status" => $brand->status,
        ]);
    }

    public function update(Brand $brand): bool
    {
        if ($brand->id === null) {
            return false;
        }

        $sql = "UPDATE brands
                SET name = :name, slug = :slug, description = :description, image = :image, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "id" => $brand->id,
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "image" => $brand->image,
            "status" => $brand->status,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM brands WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->rowCount() > 0;
    }
}