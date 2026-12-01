<div class="cart-summary">
    <h3>Order Summary</h3>
    <p>Subtotal: $<?= number_format($summary['subtotal'] / 100, 2) ?></p>
    <p>Tax (5%): $<?= number_format($summary['tax'] / 100, 2) ?></p>
    <p>Shipping &amp; Handling (10%): $<?= number_format($summary['shipping'] / 100, 2) ?></p>
    <p><strong>Order Total: $<?= number_format($summary['total'] / 100, 2) ?></strong></p>
</div>
