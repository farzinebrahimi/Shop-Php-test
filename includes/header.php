<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Cart.php';

$db = new Database($pdo);
$cart = new Cart();
$cartCount = $cart->getCount();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'فروشگاه دانشجویی'; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="/index.php">فروشگاه دانشجویی</a>
            </div>
            <ul class="nav-menu">
                <li><a href="/index.php">صفحه اصلی</a></li>
                <li><a href="/products.php">محصولات</a></li>
                <li><a href="/cart.php">سبد خرید <span class="cart-badge"><?php echo $cartCount; ?></span></a></li>
            </ul>
        </div>
    </nav>

