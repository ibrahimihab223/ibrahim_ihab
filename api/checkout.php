<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/stripe.php';

$userId = requireUser();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$appUrl = rtrim(envValue('APP_URL'), '/');
$appUrlParts = parse_url($appUrl);
if (
    envValue('STRIPE_SECRET_KEY') === '' ||
    $appUrl === '' ||
    !is_array($appUrlParts) ||
    !in_array($appUrlParts['scheme'] ?? '', ['http', 'https'], true) ||
    empty($appUrlParts['host'])
) {
    jsonResponse(['error' => 'Online payment is not configured. Set APP_URL and STRIPE_SECRET_KEY.'], 503);
}

$pdo = db();
$orderId = 0;
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare(
        'SELECT c.quantity, c.size, c.color, c.product_id, p.name, p.price
         FROM cart_items c JOIN products p ON p.id = c.product_id
         WHERE c.user_id = ? FOR UPDATE'
    );
    $stmt->execute([$userId]);
    $items = $stmt->fetchAll();
    if (!$items) {
        $pdo->rollBack();
        jsonResponse(['error' => 'Your cart is empty'], 422);
    }

    $subtotalCents = 0;
    foreach ($items as $item) {
        $subtotalCents += (int) round((float) $item['price'] * 100) * (int) $item['quantity'];
    }
    $discountCents = (int) round($subtotalCents * 0.20);
    $deliveryCents = 1500;
    $totalCents = $subtotalCents - $discountCents + $deliveryCents;

    $order = $pdo->prepare(
        "INSERT INTO orders (user_id, subtotal, discount, delivery_fee, total, status)
         VALUES (?, ?, ?, ?, ?, 'pending')"
    );
    $order->execute([
        $userId,
        number_format($subtotalCents / 100, 2, '.', ''),
        number_format($discountCents / 100, 2, '.', ''),
        number_format($deliveryCents / 100, 2, '.', ''),
        number_format($totalCents / 100, 2, '.', ''),
    ]);
    $orderId = (int) $pdo->lastInsertId();

    $orderItem = $pdo->prepare(
        'INSERT INTO order_items (order_id, product_id, quantity, price, size, color) VALUES (?, ?, ?, ?, ?, ?)'
    );
    foreach ($items as $item) {
        $orderItem->execute([
            $orderId,
            $item['product_id'],
            $item['quantity'],
            $item['price'],
            $item['size'],
            $item['color'],
        ]);
    }
    $pdo->commit();
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Checkout order creation failed: ' . $error->getMessage());
    jsonResponse(['error' => 'Checkout could not be started'], 500);
}

$productNames = array_map(
    static fn (array $item): string => (int) $item['quantity'] . ' × ' . $item['name'],
    $items
);
$description = implode(', ', $productNames);
if (function_exists('mb_substr')) {
    $description = mb_substr($description, 0, 500, 'UTF-8');
} else {
    $description = substr($description, 0, 500);
}
$parameters = [
    'mode' => 'payment',
    'client_reference_id' => (string) $userId,
    'success_url' => $appUrl . '/payment-success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => $appUrl . '/cart.php?payment=cancelled',
    'line_items' => [
        [
            'price_data' => [
                'currency' => 'usd',
                'unit_amount' => $totalCents,
                'product_data' => [
                    'name' => 'SHOP.CO order #' . $orderId,
                    'description' => $description,
                ],
            ],
            'quantity' => 1,
        ],
    ],
    'metadata' => ['order_id' => (string) $orderId],
    'payment_intent_data' => ['metadata' => ['order_id' => (string) $orderId]],
];

try {
    $session = stripeRequest('POST', '/checkout/sessions', $parameters, 'shopco-order-' . $orderId);
    if (empty($session['id']) || empty($session['url'])) {
        throw new RuntimeException('Stripe did not return a Checkout URL');
    }
    $saveSession = $pdo->prepare('UPDATE orders SET payment_session_id = ? WHERE id = ? AND status = ?');
    $saveSession->execute([$session['id'], $orderId, 'pending']);
    jsonResponse(['ok' => true, 'checkout_url' => $session['url']]);
} catch (Throwable $error) {
    error_log('Stripe Checkout session creation failed: ' . $error->getMessage());
    $removeOrder = $pdo->prepare('DELETE FROM orders WHERE id = ? AND status = ? AND payment_session_id IS NULL');
    $removeOrder->execute([$orderId, 'pending']);
    jsonResponse(['error' => 'Could not connect to the payment provider. Please try again.'], 502);
}
