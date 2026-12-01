<?php

final class CheckoutController
{
    public function complete(): void
    {
        unset($_SESSION['cart']);
        $_SESSION['notice'] = 'Checkout complete. Your shopping cart is empty.';
    }
}
