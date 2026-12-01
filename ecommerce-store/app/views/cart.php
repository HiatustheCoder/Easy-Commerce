<section class="shopping-cart">
    <h2>Your Shopping Cart</h2>
    <?php if (!$summary['items']): ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
    <div class="cart-items">
        <?php foreach ($summary['items'] as $product): ?>
            <article class="cart-item">
                <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p>Product ID: <?= (int) $product['product_id'] ?></p>
                <p>Unit cost: $<?= number_format((float) $product['price'], 2) ?></p>
                <p>Line total: $<?= number_format($product['lineTotal'] / 100, 2) ?></p>
                <?php require __DIR__ . '/cart_quantity.php'; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php require __DIR__ . '/order_summary.php'; ?>
    <div class="cart-actions">
        <a href="index.php?page=catalog">Continue Shopping</a>
        <?php if ($summary['items']): ?>
            <a href="index.php?page=checkout">Check Out</a>
        <?php endif; ?>
    </div>
</section>
