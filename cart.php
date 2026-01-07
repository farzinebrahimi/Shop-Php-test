<?php
$pageTitle = 'سبد خرید - فروشگاه دانشجویی';
include 'includes/header.php';

$cartItems = $cart->getItems();
$cartProducts = [];
$totalPrice = 0;

foreach ($cartItems as $productId => $quantity) {
    $product = $db->fetchOne("SELECT * FROM products WHERE id = ?", [$productId]);
    if ($product) {
        $product['quantity'] = $quantity;
        $product['subtotal'] = $product['price'] * $quantity;
        $totalPrice += $product['subtotal'];
        $cartProducts[] = $product;
    }
}
?>

<section class="page-header">
    <div class="container">
        <h1>سبد خرید</h1>
    </div>
</section>

<section class="cart-page">
    <div class="container">
        <?php if (empty($cartProducts)): ?>
            <div class="empty-cart">
                <p>سبد خرید شما خالی است</p>
                <a href="/products.php" class="btn btn-primary">مشاهده محصولات</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>محصول</th>
                                <th>قیمت</th>
                                <th>تعداد</th>
                                <th>جمع</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartProducts as $product): ?>
                                <tr>
                                    <td class="cart-product">
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <span><?php echo htmlspecialchars($product['name']); ?></span>
                                    </td>
                                    <td><?php echo number_format($product['price']); ?> تومان</td>
                                    <td>
                                        <form method="POST" action="/update-cart.php" class="quantity-form">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" min="1" max="10">
                                            <button type="submit" class="btn-update">به‌روزرسانی</button>
                                        </form>
                                    </td>
                                    <td><?php echo number_format($product['subtotal']); ?> تومان</td>
                                    <td>
                                        <a href="/remove-from-cart.php?id=<?php echo $product['id']; ?>" class="btn-remove">حذف</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="cart-summary">
                    <h3>خلاصه سبد خرید</h3>
                    <div class="summary-row">
                        <span>جمع کل:</span>
                        <span><?php echo number_format($totalPrice); ?> تومان</span>
                    </div>
                    <div class="summary-row">
                        <span>هزینه ارسال:</span>
                        <span><?php echo $totalPrice >= 500000 ? 'رایگان' : number_format(50000) . ' تومان'; ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>مجموع:</span>
                        <span><?php echo number_format($totalPrice >= 500000 ? $totalPrice : $totalPrice + 50000); ?> تومان</span>
                    </div>
                    <a href="#" class="btn btn-primary btn-large">تکمیل خرید</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

