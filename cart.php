<?php
require_once __DIR__ . '/config/auth.php';
requireLogin('cart.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Your Cart | SHOP.CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div data-header></div>
    <div class="wrap">
        <div class="crumbs"><span>Home</span>›<b>Cart</b></div>
        <h1 class="pt">Your Cart</h1>
        <div class="cart">
            <div class="items" id="it"></div>
            <aside class="sum" id="summary"></aside>
        </div>
    </div>
    <div data-footer></div>
    <script src="js/script.js"></script>

</body>

</html>