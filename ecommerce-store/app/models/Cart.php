<?php

final class Cart
{
    public static function summarize(array $products, array $quantities): array
    {
        $items = [];
        $subtotal = 0;

        foreach ($products as $product) {
            $quantity = $quantities[$product['product_id']] ?? 0;
            if ($quantity < 1) {
                continue;
            }

            $unitPrice = (int) str_replace('.', '', $product['price']);
            $lineTotal = $unitPrice * $quantity;
            $subtotal += $lineTotal;
            $items[] = $product + ['quantity' => $quantity, 'lineTotal' => $lineTotal];
        }

        $tax = intdiv($subtotal * 5 + 50, 100);
        $shipping = intdiv($subtotal * 10 + 50, 100);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $subtotal + $tax + $shipping,
        ];
    }
}
