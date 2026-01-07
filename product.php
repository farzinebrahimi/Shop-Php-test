<?php
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: /products.php');
    exit;
}

$productModel = new Product($db);
$product = $productModel->getById($_GET['id']);

if (!$product) {
    header('Location: /products.php');
    exit;
}

$pageTitle = $product['name'] . ' - فروشگاه دانشجویی';
?>

<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="product-detail-price"><?php echo number_format($product['price']); ?> تومان</p>
                <div class="product-detail-description">
                    <h3>توضیحات محصول</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                <form action="/add-to-cart.php" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="quantity-selector">
                        <label>تعداد:</label>
                        <input type="number" name="quantity" value="1" min="1" max="10">
                    </div>
                    <button type="submit" class="btn btn-primary btn-large">افزودن به سبد خرید</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

