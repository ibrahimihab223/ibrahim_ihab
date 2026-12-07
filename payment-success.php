<?php
require_once __DIR__ . '/config/auth.php';
requireLogin('cart.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment status | SHOP.CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div data-header></div>
    <main class="wrap payment-result">
        <h1>Payment status</h1>
        <p id="paymentStatus" aria-live="polite">Verifying your payment…</p>
        <a class="btn" href="category.php">Continue shopping</a>
    </main>
    <div data-footer></div>
    <script src="js/script.js"></script>
</body>
</html>
