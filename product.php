<?php
require_once __DIR__ . '/config/auth.php';
requireLogin($_SERVER['REQUEST_URI']);
require_once __DIR__ . '/config/database.php';
$sku = trim((string) ($_GET['sku'] ?? 'tape'));
$stmt = db()->prepare('SELECT id, sku, name, rating, price, old_price, image, description FROM products WHERE sku = ?');
$stmt->execute([$sku]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    exit('Product not found');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($product['name']) ?> | SHOP.CO</title><link rel="stylesheet" href="css/style.css">
</head>
<body>
<div data-header></div>
<div class="wrap">
    <div class="crumbs"><span>Home</span>›<span>Shop</span>›<b><?= htmlspecialchars($product['name']) ?></b></div>
    <div class="pd">
        <div class="big"><img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"></div>
        <div class="info">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <div class="row"><span class="rate"><b><?= htmlspecialchars((string) $product['rating']) ?></b>/5</span></div>
            <div class="price">$<?= number_format((float) $product['price'], 2) ?><?= $product['old_price'] ? '<s>$' . number_format((float) $product['old_price'], 2) . '</s>' : '' ?></div>
            <p class="d"><?= htmlspecialchars($product['description']) ?></p>
            <h6>Choose Size</h6><div class="sizes"><span>Small</span><span>Medium</span><span class="sel">Large</span><span>X-Large</span></div>
            <div class="buy"><div class="qty"><span>−</span><b>1</b><span>+</span></div><button class="btn" id="addCart" type="button" data-product-id="<?= (int) $product['id'] ?>">Add to Cart</button></div>
            <p id="cartStatus" aria-live="polite"></p>
        </div>
    </div>
</div>
<div data-footer></div>
<script src="js/script.js"></script>
</body>
</html>
