<?php
require_once __DIR__ . '/config/database.php';
startSession();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Create Account | SHOP.CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-page">
    <main class="auth-shell">
        <a class="logo auth-logo" href="index.html">SHOP.CO</a>
        <section class="auth-card">
            <div class="auth-copy"><span>JOIN SHOP.CO</span>
                <h1>Create an account</h1>
                <p>Join us and discover clothes that match your style.</p>
            </div>
            <form class="auth-form" id="registerForm">
                <label>Full name<input type="text" name="name" placeholder="Enter your name" required></label>
                <label>Email address<input type="email" name="email" placeholder="Enter your email" required></label>
                <label>Password<input type="password" name="password" placeholder="Create a password" minlength="6" required></label>
                <label>Confirm password<input type="password" name="confirm" placeholder="Confirm your password" minlength="6" required></label>
                <label class="check terms"><input type="checkbox" required>I agree to the Terms &amp; Privacy Policy</label>
                <p id="authError" class="auth-error" aria-live="polite"></p>
                <button class="btn" type="submit">Create Account</button>
                <p class="auth-switch">Already have an account? <a href="login.php">Sign in</a></p>
            </form>
        </section>
    </main>
    <script src="js/script.js"></script>
</body>

</html>