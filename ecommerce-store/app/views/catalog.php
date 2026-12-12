<section class="catalog" aria-labelledby="catalog-title">
    <div class="catalog-heading">
        <div>
            <h2 id="catalog-title"><?= htmlspecialchars($selectedCategory['name'] ?? 'Product Catalog', ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= count($catalogProducts) ?> <?= count($catalogProducts) === 1 ? 'product' : 'products' ?></p>
        </div>
        <?php if ($selectedCategory !== null): ?>
            <a class="catalog-reset" href="index.php?page=catalog">All products</a>
        <?php endif; ?>
    </div>

    <?php if (!$catalogProducts): ?>
        <p>There are no products to display.</p>
    <?php else: ?>
        <div class="product-list catalog-grid">
            <?php foreach ($catalogProducts as $product): ?>
                <article class="product" id="product-<?= (int) $product['product_id'] ?>" tabindex="-1">
                    <div class="product-media">
                        <span>Image unavailable</span>
                    </div>
                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="product-price">$<?= number_format((float) $product['price'], 2) ?></p>
                        <p class="product-availability"><?= (int) $product['stock_quantity'] > 0 ? 'In stock' : 'Out of stock' ?></p>
                        <p class="product-description"><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="product-actions">
                        <?php if ((int) $product['stock_quantity'] > 0): ?>
                            <form method="post" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="form_token" value="<?= $formToken ?>">
                                <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                                <button type="submit" name="add" value="1">Add to cart</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a href="index.php?page=cart">View Shopping Cart</a>
</section>
