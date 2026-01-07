<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/Cart.php';

$cart = new Cart();

if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $cart->update($_POST['product_id'], (int)$_POST['quantity']);
}

header('Location: /cart.php');
exit;
?>

