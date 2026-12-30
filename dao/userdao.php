<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";
class UserDAO
{
    private PDO $conn;
    private string $select = "SELECT id, fullname, username, email, phone, address, role, status FROM users";

    public function __construct() { $this->conn = DatabasePDO::getConnection(); }

    public function getAll(): array
    {
        return $this->conn->query($this->select . " ORDER BY id")->fetchAll(PDO::FETCH_CLASS, User::class);
    }
    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare($this->select . " WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, User::class);
        return $stmt->fetch() ?: null;
    }
    public function insert(User $u, string $password): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO users (fullname, username, email, phone, address, role, status, password_hash)
            VALUES (:fullname, :username, :email, :phone, :address, :role, :status, :hash)");
        return $stmt->execute($this->params($u) + ["hash" => password_hash($password, PASSWORD_DEFAULT)]);
    }
    public function update(User $u, string $password = ""): bool
    {
        $params = $this->params($u) + ["id" => $u->id];
        $setHash = "";
        if ($password !== "") {
            $setHash = ", password_hash = :hash";
            $params["hash"] = password_hash($password, PASSWORD_DEFAULT);
        }
        $stmt = $this->conn->prepare("UPDATE users SET fullname = :fullname, username = :username, email = :email,
            phone = :phone, address = :address, role = :role, status = :status $setHash WHERE id = :id");
        return $stmt->execute($params);
    }
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
    private function params(User $u): array
    {
        return ["fullname" => $u->fullname, "username" => $u->username, "email" => $u->email,
            "phone" => $u->phone, "address" => $u->address, "role" => $u->role, "status" => $u->status];
    }
}