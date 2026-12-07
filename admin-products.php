<?php
require_once __DIR__ . '/config/auth.php';
requireLogin('admin-products.php');
require_once __DIR__ . '/config/database.php';

$stmt = db()->prepare('SELECT is_admin FROM users WHERE id = ?');
$stmt->execute([(int) $_SESSION['user_id']]);
if (!(bool) $stmt->fetchColumn()) {
    http_response_code(403);
    exit('Administrator access required');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add a product | SHOP.CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div data-header></div>
    <main class="wrap admin-products">
        <div class="crumbs"><a href="index.html">Home</a>›<b>Add a product</b></div>
        <h1>Add a product</h1>
        <form id="newProductForm" enctype="multipart/form-data">
            <label>SKU<input name="sku" maxlength="60" pattern="[A-Za-z0-9_-]+" required></label>
            <label>Product name<input name="name" maxlength="190" required></label>
            <div class="admin-product-row">
                <label>Price (USD)<input name="price" type="number" min="0.01" max="99999999.99" step="0.01" required></label>
                <label>Original price (optional)<input name="old_price" type="number" min="0.01" max="99999999.99" step="0.01"></label>
                <label>Rating (0–5)<input name="rating" type="number" min="0" max="5" step="0.1" value="0" required></label>
            </div>
            <label>Description<textarea name="description" rows="4" maxlength="5000" required></textarea></label>
            <label>Product image (PNG, JPEG or WebP, max 5 MB)<input name="image" type="file" accept="image/png,image/jpeg,image/webp" required></label>
            <p id="productFormStatus" aria-live="polite"></p>
            <button class="btn" type="submit">Add product</button>
        </form>
    </main>
    <div data-footer></div>
    <script src="js/script.js"></script>
</body>
</html>
