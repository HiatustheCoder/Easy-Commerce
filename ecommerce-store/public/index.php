<?php

session_start();

$basePath = dirname(__DIR__);
$page = $_GET['page'] ?? 'catalog';
$allowedPages = ['catalog', 'cart', 'checkout'];
$method = $_SERVER['REQUEST_METHOD'];
$notice = $_SESSION['notice'] ?? null;
unset($_SESSION['notice']);

$_SESSION['form_token'] ??= bin2hex(random_bytes(32));
$formToken = $_SESSION['form_token'];
$error = null;
$storeUnavailable = false;

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $page = '404';
}

if ($method === 'POST') {
    $submittedToken = $_POST['form_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals($formToken, $submittedToken)) {
        http_response_code(403);
        exit('This form has expired. Return to the store and try again.');
    }
}

if ($page !== '404') {
    require $basePath . '/app/controllers/ProductControllers.php';
    require $basePath . '/app/models/Cart.php';
    $products = [];

    try {
        $products = (new ProductController())->catalog();
    } catch (RuntimeException $exception) {
        error_log('Store database error: ' . $exception->getMessage());
        http_response_code(503);
        $storeUnavailable = true;
    }

    if (!$storeUnavailable && $method === 'POST' && $page !== 'checkout') {
        require $basePath . '/app/controllers/CartControllers.php';
        $error = (new CartController())->update($products, $_POST);

        if ($error === null) {
            header("Location: index.php?page=$page", true, 303);
            exit;
        }

        http_response_code(422);
    }

    $quantities = $_SESSION['cart'] ?? [];
    $summary = Cart::summarize($products, $quantities);

    if (!$storeUnavailable && $method === 'POST' && $page === 'checkout') {
        require $basePath . '/app/controllers/CheckoutController.php';
        if ($summary['items']) {
            (new CheckoutController())->complete();
        }
        header('Location: index.php?page=catalog', true, 303);
        exit;
    }
}

require $basePath . '/app/views/layouts/header.php';

if ($page === '404') {
    echo '<h2>Page not found</h2>';
} elseif ($storeUnavailable) {
    echo '<p>The store is temporarily unavailable. Please try again later.</p>';
} else {
    if ($notice !== null) {
        echo '<p role="status">' . htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    if ($error !== null) {
        echo '<p role="alert">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    require $basePath . '/app/views/' . $page . '.php';
}

require $basePath . '/app/views/layouts/footer.php';
