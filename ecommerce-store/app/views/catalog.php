<section class="catalog">
    <h2>Furniture Catalog</h2>
    <div class="product-list">
        <?php if (!$products): ?>
            <p>There are no products to display.</p>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
            <article class="product">
                <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p>Product ID: <?= (int) $product['product_id'] ?></p>
                <p><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <p>Unit cost: $<?= number_format((float) $product['price'], 2) ?></p>
                <p><?= (int) $product['stock_quantity'] > 0 ? 'In stock' : 'Out of stock' ?></p>
                <?php require __DIR__ . '/cart_quantity.php'; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <a href="index.php?page=cart">View Shopping Cart</a>
</section>
