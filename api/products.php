<?php
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    $stmt = db()->prepare('SELECT id, sku, name, rating, price, old_price, image, description FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    $product ? jsonResponse(['product' => $product]) : jsonResponse(['error' => 'Product not found'], 404);
}

$sku = trim((string) ($_GET['sku'] ?? ''));
if ($sku !== '') {
    $stmt = db()->prepare('SELECT id, sku, name, rating, price, old_price, image, description FROM products WHERE sku = ?');
    $stmt->execute([$sku]);
    $product = $stmt->fetch();
    $product ? jsonResponse(['product' => $product]) : jsonResponse(['error' => 'Product not found'], 404);
}

$stmt = db()->query('SELECT id, sku, name, rating, price, old_price, image, description FROM products ORDER BY id');
jsonResponse(['products' => $stmt->fetchAll()]);
