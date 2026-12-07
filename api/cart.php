<?php
require_once __DIR__ . '/../config/database.php';
$userId = requireUser();
$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->prepare('SELECT c.id, c.quantity, c.size, c.color, p.id AS product_id, p.sku, p.name, p.price, p.image FROM cart_items c JOIN products p ON p.id = c.product_id WHERE c.user_id = ?');
    $stmt->execute([$userId]);
    jsonResponse(['items' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $quantity = min(99, max(1, (int) ($_POST['quantity'] ?? 1)));
    $size = trim((string) ($_POST['size'] ?? 'Large'));
    $color = trim((string) ($_POST['color'] ?? 'Black'));
    if ($productId < 1) jsonResponse(['error' => 'Invalid product'], 422);
    if (strlen($size) > 30 || strlen($color) > 30) jsonResponse(['error' => 'Invalid option'], 422);
    $allowedSizes = ['Small', 'Medium', 'Large', 'X-Large'];
    $allowedColors = ['Black', 'White', 'Red', 'Blue', 'Green'];
    if (!in_array($size, $allowedSizes, true) || !in_array($color, $allowedColors, true)) {
        jsonResponse(['error' => 'Invalid option'], 422);
    }

    $product = $pdo->prepare('SELECT id FROM products WHERE id = ?');
    $product->execute([$productId]);
    if (!$product->fetch()) jsonResponse(['error' => 'Product not found'], 404);

    $stmt = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE quantity = LEAST(99, quantity + VALUES(quantity))');
    $stmt->execute([$userId, $productId, $quantity, $size, $color]);
    jsonResponse(['ok' => true]);
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
if ($method === 'PUT') {
    $id = (int) ($input['id'] ?? 0);
    $quantity = min(99, max(1, (int) ($input['quantity'] ?? 1)));
    $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?');
    $stmt->execute([$quantity, $id, $userId]);
    jsonResponse(['ok' => true]);
}

if ($method === 'DELETE') {
    $id = (int) ($input['id'] ?? $_GET['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    jsonResponse(['ok' => true]);
}

jsonResponse(['error' => 'Method not allowed'], 405);
