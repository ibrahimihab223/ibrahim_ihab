<?php
require_once __DIR__ . '/config/auth.php';
requireLogin('category.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Casual | SHOP.CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div data-header></div>
    <div class="wrap">
        <div class="crumbs"><span>Home</span>›<b>Casual</b></div>
        <div class="cat">
            <main style="grid-column:1/-1">
                <div class="chead">
                    <h1>Casual</h1>
                </div>
                <div class="grid grid3" id="g"></div>
            </main>
        </div>
    </div>
    <div data-footer></div>
    <script src="js/script.js"></script>

</body>

</html>