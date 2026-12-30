<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";
class ProductDAO
{
    public function getAll(): array
    {
        $sql = "SELECT p.id, p.sku, p.name, p.price, p.quantity, p.description, p.status,
                c.name AS category, b.name AS brand
            FROM products p
            JOIN categories c ON c.id = p.category_id
            LEFT JOIN brands b ON b.id = p.brand_id
            ORDER BY p.id DESC";
        return DatabasePDO::getConnection()->query($sql)->fetchAll(PDO::FETCH_CLASS, Product::class);
    }
}