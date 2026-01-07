<?php
$pageTitle = 'فروشگاه دانشجویی - صفحه اصلی';
include 'includes/header.php';

$productModel = new Product($db);
$featuredProducts = $productModel->getFeatured();
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>فروشگاه دانشجویی</h1>
            <p>بهترین محصولات دانشجویی با قیمت مناسب</p>
            <a href="/products.php" class="btn btn-primary">مشاهده محصولات</a>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h3>ارسال سریع</h3>
                <p>ارسال رایگان برای خریدهای بالای 500 هزار تومان</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💯</div>
                <h3>ضمانت اصالت</h3>
                <p>تضمین اصل بودن تمامی محصولات</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💳</div>
                <h3>پرداخت امن</h3>
                <p>درگاه پرداخت امن و معتبر</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎓</div>
                <h3>ویژه دانشجویان</h3>
                <p>تخفیف‌های ویژه دانشجویی</p>
            </div>
        </div>
    </div>
</section>

<section class="products-section">
    <div class="container">
        <h2 class="section-title">محصولات ویژه</h2>
        <div class="products-grid">
            <?php if (empty($featuredProducts)): ?>
                <p class="no-products">هیچ محصولی یافت نشد</p>
            <?php else: ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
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

