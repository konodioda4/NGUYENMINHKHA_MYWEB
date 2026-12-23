<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $product = new Product($row["name"]);
            $product->id = (int) $row["id"];
            $product->categoryId = (int) $row["category_id"];
            $product->brandId = $row["brand_id"] !== null ? (int) $row["brand_id"] : null;
            $product->sku = $row["sku"];
            $product->slug = $row["slug"];
            $product->price = (float) $row["price"];
            $product->salePrice = $row["sale_price"] !== null ? (float) $row["sale_price"] : null;
            $product->quantity = (int) $row["quantity"];
            $product->image = $row["image"];
            $product->description = $row["description"];
            $product->isFeatured = (int) $row["is_featured"];
            $product->status = (int) $row["status"];
            $product->createdAt = $row["created_at"];
            $product->updatedAt = $row["updated_at"];
            $products[] = $product;
        }

        return $products;
    }
}