<?php
require_once __DIR__ . '/../config/database.php';

$userId = requireUser();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$admin = db()->prepare('SELECT is_admin FROM users WHERE id = ?');
$admin->execute([$userId]);
if (!(bool) $admin->fetchColumn()) {
    jsonResponse(['error' => 'Administrator access required'], 403);
}

$sku = trim((string) ($_POST['sku'] ?? ''));
$name = trim((string) ($_POST['name'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$price = trim((string) ($_POST['price'] ?? ''));
$oldPrice = trim((string) ($_POST['old_price'] ?? ''));
$rating = trim((string) ($_POST['rating'] ?? ''));
$length = static function (string $value): int {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
};

if (
    !preg_match('/^[A-Za-z0-9_-]{1,60}$/', $sku) ||
    $name === '' || $length($name) > 190 ||
    $description === '' || $length($description) > 5000 ||
    !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $price) ||
    (float) $price <= 0 ||
    ($oldPrice !== '' && (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $oldPrice) || (float) $oldPrice < (float) $price)) ||
    !is_numeric($rating) || (float) $rating < 0 || (float) $rating > 5 ||
    abs((float) $rating * 10 - round((float) $rating * 10)) > 0.00001
) {
    jsonResponse(['error' => 'Check the product details and try again.'], 422);
}

$image = $_FILES['image'] ?? null;
if (!is_array($image) || ($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    jsonResponse(['error' => 'Choose a valid product image to upload.'], 422);
}
if ((int) $image['size'] < 1 || (int) $image['size'] > 5 * 1024 * 1024) {
    jsonResponse(['error' => 'The product image must be smaller than 5 MB.'], 422);
}
if (!class_exists('finfo')) {
    jsonResponse(['error' => 'The PHP fileinfo extension is required to validate images.'], 503);
}

$imageInfo = getimagesize($image['tmp_name']);
$fileInfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $fileInfo->file($image['tmp_name']);
$extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
if ($imageInfo === false || !isset($extensions[$mime])) {
    jsonResponse(['error' => 'Only valid PNG, JPEG or WebP images are accepted.'], 422);
}

$imageDirectory = dirname(__DIR__) . '/images';
if (!is_dir($imageDirectory) || !is_writable($imageDirectory)) {
    jsonResponse(['error' => 'The images folder must be writable by PHP.'], 500);
}
$filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
$imagePath = $imageDirectory . '/' . $filename;
if (!move_uploaded_file($image['tmp_name'], $imagePath)) {
    jsonResponse(['error' => 'The product image could not be saved.'], 500);
}

try {
    $insert = db()->prepare(
        'INSERT INTO products (sku, name, rating, price, old_price, image, description)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $insert->execute([
        $sku,
        $name,
        number_format((float) $rating, 1, '.', ''),
        $price,
        $oldPrice === '' ? null : $oldPrice,
        $filename,
        $description,
    ]);
    jsonResponse(['ok' => true, 'product_id' => (int) db()->lastInsertId()]);
} catch (PDOException $error) {
    if (is_file($imagePath) && !unlink($imagePath)) {
        error_log('Could not remove unused product image: ' . $imagePath);
    }
    if ((int) $error->getCode() === 23000) {
        jsonResponse(['error' => 'That SKU is already in use. Choose another SKU.'], 409);
    }
    throw $error;
}
