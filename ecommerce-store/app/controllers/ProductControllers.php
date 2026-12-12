<?php

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Product.php';

final class ProductController
{
    public function catalog(?int $categoryId = null): array
    {
        $model = new Product(Database::connect());
        return [
            'products' => $model->all(),
            'categories' => $model->categories(),
            'categoryProductIds' => $categoryId === null ? [] : $model->categoryProductIds($categoryId),
        ];
    }
}
