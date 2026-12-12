<form method="post" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="form_token" value="<?= $formToken ?>">
    <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
    <label>
        Quantity in cart
        <input type="number" name="quantity" min="0" step="1"
               value="<?= $quantities[$product['product_id']] ?? 0 ?>" required>
    </label>
    <button type="submit">Update cart</button>
    <?php if (!empty($quantities[$product['product_id']])): ?>
        <button type="submit" name="remove" value="1" formnovalidate>Remove</button>
    <?php endif; ?>
</form>
