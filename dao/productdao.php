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

    private function mapRow(array $row): Product
    {
        $product = new Product($row["name"]);
        $product->id = (int)$row["id"];
        $product->sku = $row["sku"];
        $product->slug = $row["slug"];
        $product->categoryId = (int)$row["category_id"];
        $product->brandId = $row["brand_id"] !== null
            ? (int)$row["brand_id"] : null;
        $product->price = (float)$row["price"];
        $product->salePrice = $row["sale_price"] !== null
            ? (float)$row["sale_price"] : null;
        $product->quantity = (int)$row["quantity"];
        $product->image = $row["image"];
        $product->description = $row["description"];
        $product->isFeatured = (int)$row["is_featured"];
        $product->status = (int)$row["status"];
        $product->createdAt = $row["created_at"];
        $product->updatedAt = $row["updated_at"];
        $product->categoryName = $row["category_name"] ?? null;
        $product->brandName = $row["brand_name"] ?? null;
        $product->category = $product->categoryName;
        $product->brand = $product->brandName;

        return $product;
    }

    // Lab 7B: Lấy sản phẩm cùng tên danh mục và tên thương hiệu.
    public function getAll(): array
    {
        $sql = "SELECT p.*,
                       c.name AS category_name,
                       b.name AS brand_name
                FROM products p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id";

        $stmt = $this->conn->query($sql);
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $this->mapRow($row);
        }

        return $products;
    }

    // Lab 7D: Lấy thông tin sản phẩm theo ID.
    public function getById(int $id): ?Product
    {
        $sql = "SELECT p.*,
                       c.name AS category_name,
                       b.name AS brand_name
                FROM products p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRow($row) : null;
    }

    // Lab 7C: Thêm sản phẩm bằng Prepared Statement.
    public function insert(Product $product): bool
    {
        $sql = "INSERT INTO products
                    (name, sku, slug, category_id, brand_id, price,
                     sale_price, quantity, image, description,
                     is_featured, status)
                VALUES
                    (:name, :sku, :slug, :category_id, :brand_id, :price,
                     :sale_price, :quantity, :image, :description,
                     :is_featured, :status)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "name" => $product->name,
            "sku" => $product->sku,
            "slug" => $product->slug,
            "category_id" => $product->categoryId,
            "brand_id" => $product->brandId,
            "price" => $product->price,
            "sale_price" => $product->salePrice,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status" => $product->status
        ]);
    }

    // Lab 7D: Cập nhật sản phẩm theo ID.
    public function update(Product $product): bool
    {
        $sql = "UPDATE products SET
                    name = :name,
                    sku = :sku,
                    slug = :slug,
                    category_id = :category_id,
                    brand_id = :brand_id,
                    price = :price,
                    sale_price = :sale_price,
                    quantity = :quantity,
                    image = :image,
                    description = :description,
                    is_featured = :is_featured,
                    status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "name" => $product->name,
            "sku" => $product->sku,
            "slug" => $product->slug,
            "category_id" => $product->categoryId,
            "brand_id" => $product->brandId,
            "price" => $product->price,
            "sale_price" => $product->salePrice,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status" => $product->status,
            "id" => $product->id
        ]);
    }

    // Kiểm tra trùng SKU; khi cập nhật loại trừ ID hiện tại.
    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM products WHERE sku = :sku";
        $params = ["sku" => $sku];

        if ($excludeId !== null) {
            $sql .= " AND id <> :id";
            $params["id"] = $excludeId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }

    // Kiểm tra trùng Slug; khi cập nhật loại trừ ID hiện tại.
    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM products WHERE slug = :slug";
        $params = ["slug" => $slug];

        if ($excludeId !== null) {
            $sql .= " AND id <> :id";
            $params["id"] = $excludeId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }
}