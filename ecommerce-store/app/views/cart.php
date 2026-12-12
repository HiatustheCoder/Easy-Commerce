<section class="shopping-cart">
    <h2>Your Shopping Cart</h2>
    <?php if (!$summary['items']): ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
    <div class="cart-items compact-cart">
        <?php foreach ($summary['items'] as $product): ?>
            <article class="cart-item">
                <div class="product-media cart-thumbnail"><span>Image unavailable</span></div>
                <div class="cart-item-details">
                    <h3><a class="cart-product-link" href="index.php?page=catalog#product-<?= (int) $product['product_id'] ?>">
                        <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                    </a></h3>
                    <p>Unit cost: $<?= number_format((float) $product['price'], 2) ?></p>
                    <div class="product-actions">
                        <?php require __DIR__ . '/cart_quantity.php'; ?>
                    </div>
                </div>
                <p class="cart-line-total">Line total: <strong>$<?= number_format($product['lineTotal'] / 100, 2) ?></strong></p>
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
