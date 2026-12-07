<?php
require_once __DIR__ . '/database.php';

function stripeRequest(string $method, string $path, array $parameters = [], string $idempotencyKey = ''): array
{
    $secretKey = envValue('STRIPE_SECRET_KEY');
    if ($secretKey === '') {
        throw new RuntimeException('Stripe is not configured');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('The PHP cURL extension is required for Stripe payments');
    }

    $url = 'https://api.stripe.com/v1' . $path;
    if ($method === 'GET' && $parameters) {
        $url .= '?' . http_build_query($parameters);
    }

    $headers = ['Authorization: Bearer ' . $secretKey];
    if ($idempotencyKey !== '') {
        $headers[] = 'Idempotency-Key: ' . $idempotencyKey;
    }

    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
    ]);
    if ($method === 'POST') {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($parameters));
    }

    $response = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($response === false) {
        throw new RuntimeException('Stripe request failed: ' . $curlError);
    }

    $data = json_decode($response, true);
    if ($status < 200 || $status >= 300 || !is_array($data)) {
        $message = is_array($data) ? (string) ($data['error']['message'] ?? 'Stripe returned an invalid response') : 'Stripe returned an invalid response';
        throw new RuntimeException('Stripe request failed: ' . $message);
    }
    return $data;
}

function markStripeOrderPaid(PDO $pdo, int $orderId, string $sessionId): bool
{
    $pdo->beginTransaction();
    try {
        $orderQuery = $pdo->prepare('SELECT id, user_id, status, payment_session_id FROM orders WHERE id = ? FOR UPDATE');
        $orderQuery->execute([$orderId]);
        $order = $orderQuery->fetch();
        if (!$order || !hash_equals((string) $order['payment_session_id'], $sessionId)) {
            $pdo->rollBack();
            return false;
        }
        if ($order['status'] === 'paid') {
            $pdo->commit();
            return true;
        }
        if ($order['status'] !== 'pending') {
            $pdo->rollBack();
            return false;
        }

        $update = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ? AND status = ?');
        $update->execute(['paid', $orderId, 'pending']);
        if ($update->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        $clear = $pdo->prepare(
            'DELETE c FROM cart_items c
             JOIN order_items oi ON oi.product_id = c.product_id
                 AND oi.size = c.size AND oi.color = c.color AND oi.quantity = c.quantity
             WHERE c.user_id = ? AND oi.order_id = ?'
        );
        $clear->execute([(int) $order['user_id'], $orderId]);

        $pdo->commit();
        return true;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}
