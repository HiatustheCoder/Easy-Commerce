<?php

final class Product
{
    public function __construct(private PDO $database)
    {
    }

    public function categories(): array
    {
        return $this->database->query(
            'SELECT category_id, name FROM categories ORDER BY name, category_id'
        )->fetchAll();
    }

    public function categoryProductIds(int $categoryId): array
    {
        $query = $this->database->prepare(
            'SELECT product_id FROM product_categories WHERE category_id = :category_id'
        );
        $query->execute(['category_id' => $categoryId]);
        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    public function all(): array
    {
        return $this->database->query(
            'SELECT product_id, name, description, price, stock_quantity
             FROM products ORDER BY product_id'
        )->fetchAll();
    }
}
