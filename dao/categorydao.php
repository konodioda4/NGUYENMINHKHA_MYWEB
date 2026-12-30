<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";
class CategoryDAO
{
    protected PDO $conn;
    protected string $table = "categories";
    protected string $model = Category::class;

    public function __construct() { $this->conn = DatabasePDO::getConnection(); }

    protected function map(array $row): Category
    {
        $item = new $this->model($row["name"]);
        $item->id = (int)$row["id"];
        $item->slug = $row["slug"];
        $item->description = $row["description"];
        $item->image = $row["image"];
        $item->status = (int)$row["status"];
        $item->createdAt = $row["created_at"];
        $item->updatedAt = $row["updated_at"];
        return $item;
    }
    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return array_map([$this, "map"], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    public function getById(int $id): ?Category
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }
    public function insert(Category $c): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (name, slug, description, status)
            VALUES (:name, :slug, :description, :status)");
        return $stmt->execute($this->params($c));
    }
    public function update(Category $c): bool
    {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET name = :name, slug = :slug,
            description = :description, status = :status WHERE id = :id");
        return $stmt->execute($this->params($c) + ["id" => $c->id]);
    }
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
    private function params(Category $c): array
    {
        return ["name" => $c->name, "slug" => $c->slug, "description" => $c->description, "status" => $c->status];
    }
}