<section class="checkout">
    <h2>Checkout</h2>
    <?php if ($summary['items']): ?>
        <?php require __DIR__ . '/order_summary.php'; ?>
        <form method="post" action="index.php?page=checkout">
            <input type="hidden" name="form_token" value="<?= $formToken ?>">
            <button type="submit">Complete Checkout</button>
        </form>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
    <a href="index.php?page=cart">Return to Cart</a>
</section>
