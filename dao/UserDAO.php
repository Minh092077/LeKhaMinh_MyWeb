<?php

require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $items = [];

        while ($row = $stmt->fetch()) {
            $items[] = $this->mapRow($row);
        }

        return $items;
    }

    public function getById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function insert(User $user, string $plainPassword): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, avatar, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :avatar, :role, :status)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => password_hash($plainPassword, PASSWORD_DEFAULT),
            "phone" => $user->phone,
            "address" => $user->address,
            "avatar" => $user->avatar,
            "role" => $user->role,
            "status" => $user->status,
        ]);
    }

    public function update(User $user, ?string $newPlainPassword = null): bool
    {
        if ($user->id === null) {
            return false;
        }

        if ($newPlainPassword !== null && $newPlainPassword !== "") {
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        password_hash = :password_hash, phone = :phone, address = :address,
                        avatar = :avatar, role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "id" => $user->id,
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "password_hash" => password_hash($newPlainPassword, PASSWORD_DEFAULT),
                "phone" => $user->phone,
                "address" => $user->address,
                "avatar" => $user->avatar,
                "role" => $user->role,
                "status" => $user->status,
            ];
        } else {
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        phone = :phone, address = :address, avatar = :avatar,
                        role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "id" => $user->id,
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "phone" => $user->phone,
                "address" => $user->address,
                "avatar" => $user->avatar,
                "role" => $user->role,
                "status" => $user->status,
            ];
        }

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->rowCount() > 0;
    }

    private function mapRow(array $row): User
    {
        $user = new User();
        $user->id = (int)$row["id"];
        $user->fullname = $row["fullname"];
        $user->username = $row["username"];
        $user->email = $row["email"];
        $user->passwordHash = $row["password_hash"];
        $user->phone = $row["phone"];
        $user->address = $row["address"];
        $user->avatar = $row["avatar"];
        $user->role = $row["role"];
        $user->status = (int)$row["status"];
        $user->createdAt = $row["created_at"];
        $user->updatedAt = $row["updated_at"];

        return $user;
    }
}