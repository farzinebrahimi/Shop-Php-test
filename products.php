<?php
$pageTitle = 'محصولات - فروشگاه دانشجویی';
include 'includes/header.php';

$productModel = new Product($db);
$products = $productModel->getAll();

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $products = $productModel->search($_GET['search']);
}
?>

<section class="page-header">
    <div class="container">
        <h1>محصولات</h1>
    </div>
</section>

<section class="products-page">
    <div class="container">
        <div class="search-bar">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="جستجوی محصولات..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="btn btn-primary">جستجو</button>
            </form>
        </div>

        <div class="products-grid">
            <?php if (empty($products)): ?>
                <p class="no-products">هیچ محصولی یافت نشد</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                            <p class="product-price"><?php echo number_format($product['price']); ?> تومان</p>
                            <div class="product-actions">
                                <a href="/product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">مشاهده</a>
                                <a href="/add-to-cart.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">افزودن به سبد</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

