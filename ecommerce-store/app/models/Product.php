<?php

final class Product
{
    public function __construct(private PDO $database)
    {
    }

    public function all(): array
    {
        return $this->database->query(
            'SELECT product_id, name, description, price, stock_quantity
             FROM products ORDER BY product_id'
        )->fetchAll();
    }
}
