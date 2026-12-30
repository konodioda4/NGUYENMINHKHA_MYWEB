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
        $sql = "SELECT id, fullname, username, email, phone, address,
                       avatar, role, status, created_at, updated_at
                FROM users ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $user = new User();
            $user->id = (int)$row["id"];
            $user->fullname = $row["fullname"];
            $user->username = $row["username"];
            $user->email = $row["email"];
            $user->phone = $row["phone"];
            $user->address = $row["address"];
            $user->avatar = $row["avatar"];
            $user->role = $row["role"];
            $user->status = (int)$row["status"];
            $user->createdAt = $row["created_at"];
            $user->updatedAt = $row["updated_at"];
            $users[] = $user;
        }

        return $users;
    }

    public function getById(int $id): ?User
    {
        $sql = "SELECT id, fullname, username, email, phone, address,
                       avatar, role, status, created_at, updated_at
                FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new User();
        $user->id = (int)$row["id"];
        $user->fullname = $row["fullname"];
        $user->username = $row["username"];
        $user->email = $row["email"];
        $user->phone = $row["phone"];
        $user->address = $row["address"];
        $user->avatar = $row["avatar"];
        $user->role = $row["role"];
        $user->status = (int)$row["status"];
        $user->createdAt = $row["created_at"];
        $user->updatedAt = $row["updated_at"];

        return $user;
    }

    public function insert(User $user, string $password): bool
    {
        $sql = "INSERT INTO users
                    (fullname, username, email, password_hash,
                     phone, address, role, status)
                VALUES
                    (:fullname, :username, :email, :password_hash,
                     :phone, :address, :role, :status)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => password_hash($password, PASSWORD_DEFAULT),
            "phone" => $user->phone,
            "address" => $user->address,
            "role" => $user->role,
            "status" => $user->status
        ]);
    }

    public function update(User $user, string $password = ""): bool
    {
        $sql = "UPDATE users SET
                    fullname = :fullname,
                    username = :username,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    role = :role,
                    status = :status";

        $params = [
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "phone" => $user->phone,
            "address" => $user->address,
            "role" => $user->role,
            "status" => $user->status,
            "id" => $user->id
        ];

        if ($password !== "") {
            $sql .= ", password_hash = :password_hash";
            $params["password_hash"] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        $sql .= " WHERE id = :id";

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
}