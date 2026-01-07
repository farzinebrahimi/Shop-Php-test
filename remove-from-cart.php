<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/Cart.php';

$cart = new Cart();

if (isset($_GET['id'])) {
    $cart->remove($_GET['id']);
}

header('Location: /cart.php');
exit;
?>

