<?php
require_once __DIR__ . '/config/database.php';
startSession();
$returnTo = trim((string) ($_GET['return'] ?? 'index.html'));
$allowedPages = ['index.html', 'category.php', 'cart.php', 'admin-products.php'];
$path = parse_url($returnTo, PHP_URL_PATH);
if (!in_array($path, $allowedPages, true) && $path !== 'product.php') {
    $returnTo = 'index.html';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | SHOP.CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-page">
    <main class="auth-shell">
        <a class="logo auth-logo" href="index.html">SHOP.CO</a>
        <section class="auth-card">
            <div class="auth-copy"><span>WELCOME BACK</span>
                <h1>Login to your account</h1>
                <p>Welcome back! Please enter your details.</p>
            </div>
            <form class="auth-form" id="loginForm" data-return-to="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>">
                <label>Email address<input type="email" name="email" placeholder="Enter your email" required></label>
                <label>Password<input type="password" name="password" placeholder="Enter your password" minlength="6" required></label>
                <p id="authError" class="auth-error" aria-live="polite"></p>
                <button class="btn" type="submit">Sign In</button>
                <p class="auth-switch">Don't have an account? <a href="register.php">Sign up</a></p>
            </form>
        </section>
    </main>
    <script src="js/script.js"></script>
</body>

</html>