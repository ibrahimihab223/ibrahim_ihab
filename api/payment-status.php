<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/stripe.php';

$userId = requireUser();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$sessionId = trim((string) ($_GET['session_id'] ?? ''));
if (!preg_match('/^cs_(test|live)_[A-Za-z0-9]+$/', $sessionId)) {
    jsonResponse(['error' => 'Invalid Checkout session'], 422);
}

$stmt = db()->prepare('SELECT id, total FROM orders WHERE user_id = ? AND payment_session_id = ?');
$stmt->execute([$userId, $sessionId]);
$order = $stmt->fetch();
if (!$order) {
    jsonResponse(['error' => 'Order not found'], 404);
}

try {
    $session = stripeRequest('GET', '/checkout/sessions/' . rawurlencode($sessionId));
    if (
        ($session['payment_status'] ?? '') === 'paid' &&
        (int) ($session['amount_total'] ?? -1) === (int) round((float) $order['total'] * 100) &&
        ($session['currency'] ?? '') === 'usd' &&
        markStripeOrderPaid(db(), (int) $order['id'], $sessionId)
    ) {
        jsonResponse(['paid' => true, 'order_id' => (int) $order['id']]);
    }
    jsonResponse(['paid' => false, 'order_id' => (int) $order['id']]);
} catch (Throwable $error) {
    error_log('Stripe payment status check failed: ' . $error->getMessage());
    jsonResponse(['error' => 'Payment status could not be verified'], 502);
}
