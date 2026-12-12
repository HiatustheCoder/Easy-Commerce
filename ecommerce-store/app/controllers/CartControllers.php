<?php

final class CartController
{
    public function update(array $products, array $input, bool $addOne = false): ?string
    {
        $id = filter_var($input['product_id'] ?? null, FILTER_VALIDATE_INT);
        if ($addOne) {
            if ($id === false) {
                return 'Choose a product from the catalog.';
            }
            $quantity = ($_SESSION['cart'][$id] ?? 0) + 1;
        } else {
            $quantity = ($input['remove'] ?? null) === '1'
                ? 0
                : filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT);
        }

        if ($quantity === false || $quantity < 0) {
            return 'Enter a whole quantity of zero or more.';
        }

        foreach ($products as $product) {
            if ($id !== (int) $product['product_id']) {
                continue;
            }

            if ($quantity > 0 && $quantity > (int) $product['stock_quantity']) {
                return 'The requested quantity exceeds available stock.';
            }

            if ($quantity === 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = $quantity;
            }

            return null;
        }

        return 'Choose a product from the catalog.';
    }
}
