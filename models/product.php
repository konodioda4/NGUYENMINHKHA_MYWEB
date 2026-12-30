<?php
class Product
{
    public ?int $id = null;
    public ?int $categoryId = null;
    public ?int $brandId = null;
    public ?string $sku = null;
    public string $name;
    public ?string $slug = null;
    public float $price = 0;
    public ?float $salePrice = null;
    public int $quantity = 0;
    public ?string $image = null;
    public ?string $description = null;
    public int $isFeatured = 0;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;
    public ?string $categoryName = null;
    public ?string $brandName = null;

    // Hai thuộc tính này đang được sử dụng tại trang chủ có sẵn của Project.
    public ?string $category = null;
    public ?string $brand = null;

    public function __construct(string $name = "")
    {
        $this->name = $name;
    }
}