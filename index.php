<?php
require_once 'config.php';

$db = Database::getInstance()->getConnection();

// Fetch active banners
$stmt = $db->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY display_order LIMIT 5");
$banners = $stmt->fetchAll();

// Fetch featured products
$stmt = $db->query("
    SELECT p.*, pi.image_url, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.review_id) as review_count
    FROM products p
    LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN reviews r ON p.product_id = r.product_id AND r.is_approved = 1
    WHERE p.is_featured = 1 AND p.is_active = 1
    GROUP BY p.product_id
    ORDER BY p.created_at DESC
    LIMIT 8
");
$featured_products = $stmt->fetchAll();

// Fetch categories
$stmt = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order");
$categories = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slider-container">

        <?php if (count($banners) > 0): ?>
            <!-- Show banners from database -->
            <?php foreach ($banners as $index => $banner): ?>
            <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>" 
                 style="background-image: url('<?php echo UPLOAD_URL . htmlspecialchars($banner['image_url']); ?>');">
                <div class="slide-content">
                    <div class="container">
                        <h1><?php echo htmlspecialchars($banner['title']); ?></h1>
                        <?php if ($banner['subtitle']): ?>
                        <p><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                        <?php endif; ?>
                        <?php if ($banner['link_url']): ?>
                        <a href="<?php echo htmlspecialchars($banner['link_url']); ?>" class="btn btn-primary">
                            <?php echo htmlspecialchars($banner['button_text'] ?: 'Shop Now'); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (count($banners) > 1): ?>
            <button class="slider-btn prev" onclick="changeSlide(-1)">&#10094;</button>
            <button class="slider-btn next" onclick="changeSlide(1)">&#10095;</button>
            <div class="slider-dots">
                <?php foreach ($banners as $index => $banner): ?>
                <span class="dot <?php echo $index === 0 ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $index; ?>)"></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- FALLBACK PLACEHOLDER IMAGE -->
            <div class="slide active" style="
                background-image: url('assets/images/placeholder.png');
                background-size: contain;
                background-position: center;
                height: 52px;
                width: 100%;
                height: 420px; /* Adjust height as needed */
                background-size: cover;
                background-repeat: no-repeat;
                position: relative;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
}

            ">
                <div class="slide-content">
                    <div class="container">
                        <h1>Handcrafted Pottery</h1>
                        <p>Where tradition meets modern design</p>
                        <a href="products.php" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
<!-- Hero Placeholder Image -->
<section class="homepage-hero">
    <div class="hero-overlay"></div>
</section>


<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Shop by Category</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
            <a href="products.php?category=<?php echo urlencode($category['category_slug']); ?>" class="category-card">
                <div class="category-image">
                    <img src="<?php echo $category['image_url'] ? UPLOAD_URL . htmlspecialchars($category['image_url']) : 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($category['category_name']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products">
    <div class="container">
        <h2 class="section-title">Featured Pottery</h2>
        <div class="products-grid">
            <?php foreach ($featured_products as $product): ?>
            <div class="product-card">
                <a href="product.php?slug=<?php echo urlencode($product['product_slug']); ?>">
                    <div class="product-image">
                        <img src="<?php echo $product['image_url'] ? UPLOAD_URL . htmlspecialchars($product['image_url']) : 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if ($product['discount_price']): ?>
                        <span class="badge discount">Sale</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <div class="product-rating">
                            <?php
                            $rating = round($product['avg_rating']);
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating ? '★' : '☆';
                            }
                            ?>
                            <span>(<?php echo $product['review_count']; ?>)</span>
                        </div>
                        <div class="product-price">
                            <?php if ($product['discount_price']): ?>
                            <span class="original-price"><?php echo formatPrice($product['price']); ?></span>
                            <span class="current-price"><?php echo formatPrice($product['discount_price']); ?></span>
                            <?php else: ?>
                            <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
                <button class="btn btn-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center">
            <a href="products.php" class="btn btn-outline">View All Products</a>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="about-preview">
    <div class="container">
        <div class="about-content">
            <div class="about-image">
                <img src="assets/images/pottery.jpg" alt="Handmade Pottery">
            </div>
            <div class="about-text">
                <h2>Handcrafted with Love</h2>
                <p>Each piece in our collection is carefully handcrafted by skilled artisans using traditional pottery techniques passed down through generations. We take pride in creating unique, high-quality pottery that brings warmth and character to your home.</p>
                <a href="about.php" class="btn btn-primary">Learn More About Us</a>
            </div>
        </div>
    </div>
</section>

<script>
let slideIndex = 0;

function changeSlide(n) {
    showSlide(slideIndex += n);
}

function currentSlide(n) {
    showSlide(slideIndex = n);
}

function showSlide(n) {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    
    if (n >= slides.length) slideIndex = 0;
    if (n < 0) slideIndex = slides.length - 1;
    
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    slides[slideIndex].classList.add('active');
    dots[slideIndex].classList.add('active');
}

// Auto advance slides
setInterval(() => changeSlide(1), 5000);

function addToCart(productId) {
    <?php if (!isLoggedIn()): ?>
    window.location.href = 'login.php';
    return;
    <?php endif; ?>
    
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({product_id: productId, quantity: 1})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            showNotification('Product added to cart!', 'success');
        } else {
            showNotification(data.message || 'Failed to add to cart', 'error');
        }
    })
    .catch(error => {
        showNotification('An error occurred', 'error');
    });
}
</script>

<?php include 'includes/footer.php'; ?>