<?php

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Product.php';

final class ProductController
{
    public function catalog(): array
    {
        return (new Product(Database::connect()))->all();
    }
}
