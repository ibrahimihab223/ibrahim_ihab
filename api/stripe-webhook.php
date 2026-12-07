<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/stripe.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$webhookSecret = envValue('STRIPE_WEBHOOK_SECRET');
if ($webhookSecret === '') {
    http_response_code(503);
    exit('Webhook is not configured');
}

$payload = file_get_contents('php://input');
$signatureHeader = (string) ($_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '');
$timestamp = '';
$signatures = [];
foreach (explode(',', $signatureHeader) as $part) {
    $pair = explode('=', trim($part), 2);
    if (count($pair) === 2 && $pair[0] === 't') {
        $timestamp = $pair[1];
    } elseif (count($pair) === 2 && $pair[0] === 'v1') {
        $signatures[] = $pair[1];
    }
}

if (!ctype_digit($timestamp) || abs(time() - (int) $timestamp) > 300 || !$signatures) {
    http_response_code(400);
    exit('Invalid Stripe signature');
}
$expected = hash_hmac('sha256', $timestamp . '.' . $payload, $webhookSecret);
$validSignature = false;
foreach ($signatures as $signature) {
    if (hash_equals($expected, $signature)) {
        $validSignature = true;
    }
}
if (!$validSignature) {
    http_response_code(400);
    exit('Invalid Stripe signature');
}

$event = json_decode($payload, true);
if (!is_array($event)) {
    http_response_code(400);
    exit('Invalid event');
}

$eventType = (string) ($event['type'] ?? '');
if (in_array($eventType, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
    $session = $event['data']['object'] ?? [];
    $orderId = (int) ($session['metadata']['order_id'] ?? 0);
    $sessionId = (string) ($session['id'] ?? '');
    if (($session['payment_status'] ?? '') === 'paid' && $orderId > 0 && $sessionId !== '') {
        try {
            if (!markStripeOrderPaid(db(), $orderId, $sessionId)) {
                http_response_code(400);
                exit('Order does not match Checkout session');
            }
        } catch (Throwable $error) {
            error_log('Stripe webhook order update failed: ' . $error->getMessage());
            http_response_code(500);
            exit('Order update failed');
        }
    }
}

http_response_code(200);
echo 'ok';
