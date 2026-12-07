<?php
require_once __DIR__ . '/database.php';

function requireLogin(string $returnTo = ''): void
{
    startSession();
    if (empty($_SESSION['user_id'])) {
        $target = 'index.html';
        if ($returnTo !== '') {
            $parts = parse_url($returnTo);
            $path = basename((string) ($parts['path'] ?? ''));
            if (in_array($path, ['category.php', 'cart.php', 'product.php', 'admin-products.php'], true)) {
                $target = $path;
                if ($path === 'product.php' && !empty($parts['query'])) {
                    $target .= '?' . $parts['query'];
                }
            }
        }
        header('Location: login.php?return=' . rawurlencode($target));
        exit;
    }
}
