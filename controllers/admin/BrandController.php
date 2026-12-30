<?php
require_once __DIR__ . "/CategoryController.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";
class BrandController extends CategoryController
{
    protected string $page = "brand";
    protected string $label = "thương hiệu";
    protected string $daoClass = BrandDAO::class;
    protected string $modelClass = Brand::class;
}