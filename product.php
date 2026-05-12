<?php
require_once 'config.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    redirect('products.php');
}

$db = Database::getInstance()->getConnection();

// Get product details
$stmt = $db->prepare("
    SELECT p.*, c.category_name, c.category_slug,
           COALESCE(AVG(r.rating), 0) as avg_rating,
           COUNT(DISTINCT r.review_id) as review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN reviews r ON p.product_id = r.product_id AND r.is_approved = 1
    WHERE p.product_slug = ? AND p.is_active = 1
    GROUP BY p.product_id
");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// Update view count
$db->prepare("UPDATE products SET views_count = views_count + 1 WHERE product_id = ?")->execute([$product['product_id']]);

// Get product images
$stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, display_order");
$stmt->execute([$product['product_id']]);
$images = $stmt->fetchAll();

// Get reviews
$stmt = $db->prepare("
    SELECT r.*, u.full_name, u.email
    FROM reviews r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.product_id = ? AND r.is_approved = 1
    ORDER BY r.created_at DESC
    LIMIT 10
");
$stmt->execute([$product['product_id']]);
$reviews = $stmt->fetchAll();

// Get related products
$stmt = $db->prepare("
    SELECT p.*, pi.image_url
    FROM products p
    LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
    WHERE p.category_id = ? AND p.product_id != ? AND p.is_active = 1
    ORDER BY RAND()
    LIMIT 4
");
$stmt->execute([$product['category_id'], $product['product_id']]);
$related_products = $stmt->fetchAll();

$page_title = $product['product_name'];
$page_description = substr(strip_tags($product['description']), 0, 160);
include 'includes/header.php';
?>

<section class="product-detail">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php">Home</a> 
            <span>/</span>
            <a href="products.php">Products</a> 
            <span>/</span>
            <a href="products.php?category=<?php echo urlencode($product['category_slug']); ?>">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a>
            <span>/</span>
            <span><?php echo htmlspecialchars($product['product_name']); ?></span>
        </div>

        <div class="product-main">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image">
                    <img id="mainImage" src="<?php echo !empty($images) ? UPLOAD_URL . htmlspecialchars($images[0]['image_url']) : 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
                <?php if (count($images) > 1): ?>
                <div class="thumbnail-images">
                    <?php foreach ($images as $index => $image): ?>
                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($image['image_url']); ?>" 
                         alt="Thumbnail <?php echo $index + 1; ?>"
                         onclick="changeImage('<?php echo UPLOAD_URL . htmlspecialchars($image['image_url']); ?>')"
                         class="<?php echo $index === 0 ? 'active' : ''; ?>">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div class="product-info-detail">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
                
                <div class="product-rating-detail">
                    <div class="stars">
                        <?php
                        $rating = round($product['avg_rating']);
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= $rating ? '★' : '☆';
                        }
                        ?>
                    </div>
                    <span>(<?php echo $product['review_count']; ?> reviews)</span>
                    <span class="sku">SKU: <?php echo htmlspecialchars($product['sku']); ?></span>
                </div>

                <div class="product-price-detail">
                    <?php if ($product['discount_price']): ?>
                    <span class="original-price"><?php echo formatPrice($product['price']); ?></span>
                    <span class="current-price"><?php echo formatPrice($product['discount_price']); ?></span>
                    <span class="discount-badge">Save <?php echo round((($product['price'] - $product['discount_price']) / $product['price']) * 100); ?>%</span>
                    <?php else: ?>
                    <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-description">
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <?php if ($product['dimensions']): ?>
                <div class="product-specs">
                    <h3>Specifications</h3>
                    <ul>
                        <li><strong>Dimensions:</strong> <?php echo htmlspecialchars($product['dimensions']); ?> cm</li>
                        <?php if ($product['weight']): ?>
                        <li><strong>Weight:</strong> <?php echo htmlspecialchars($product['weight']); ?> kg</li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <div class="product-actions">
                    <?php if ($product['stock_quantity'] > 0): ?>
                    <div class="quantity-selector">
                        <button onclick="changeQuantity(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" readonly>
                        <button onclick="changeQuantity(1)">+</button>
                    </div>
                    <button class="btn btn-primary btn-add-cart" onclick="addToCartDetail(<?php echo $product['product_id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <div class="stock-info">
                        <i class="fas fa-check-circle"></i> <?php echo $product['stock_quantity']; ?> in stock
                    </div>
                    <?php else: ?>
                    <div class="out-of-stock">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Product Details Tabs -->
        <div class="product-tabs">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="showTab('description')">Description</button>
                <button class="tab-btn" onclick="showTab('reviews')">Reviews (<?php echo $product['review_count']; ?>)</button>
            </div>

            <div class="tab-content active" id="description">
                <div class="long-description">
                    <?php echo nl2br(htmlspecialchars($product['long_description'] ?: $product['description'])); ?>
                </div>
            </div>

            <div class="tab-content" id="reviews">
                <div class="reviews-section">
                    <h3>Customer Reviews</h3>
                    
                    <?php if (isLoggedIn()): ?>
                    <div class="write-review">
                        <h4>Write a Review</h4>
                        <form id="reviewForm" onsubmit="submitReview(event)">
                            <div class="rating-input">
                                <label>Your Rating:</label>
                                <div class="star-rating">
                                    <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
                                    <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
                                    <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
                                    <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
                                    <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
                                </div>
                            </div>
                            <textarea name="review_text" placeholder="Share your experience..." rows="4" required></textarea>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div class="reviews-list">
                        <?php if (empty($reviews)): ?>
                        <p class="no-reviews">No reviews yet. Be the first to review!</p>
                        <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <div class="reviewer-info">
                                    <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                                    <span class="review-date"><?php echo date('F j, Y', strtotime($review['created_at'])); ?></span>
                                </div>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++) echo $i <= $review['rating'] ? '★' : '☆'; ?>
                                </div>
                            </div>
                            <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
        <div class="related-products">
            <h2>Related Products</h2>
            <div class="products-grid">
                <?php foreach ($related_products as $rel): ?>
                <div class="product-card">
                    <a href="product.php?slug=<?php echo urlencode($rel['product_slug']); ?>">
                        <div class="product-image">
                            <img src="<?php echo $rel['image_url'] ? UPLOAD_URL . htmlspecialchars($rel['image_url']) : 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($rel['product_name']); ?>">
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($rel['product_name']); ?></h3>
                            <div class="product-price">
                                <span class="current-price"><?php echo formatPrice($rel['discount_price'] ?: $rel['price']); ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.breadcrumb {
    padding: 20px 0;
    font-size: 0.9rem;
}
.breadcrumb a { color: var(--primary-color); text-decoration: none; }
.breadcrumb span { margin: 0 10px; color: #999; }

.product-main {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    margin-bottom: 50px;
}

.product-gallery .main-image {
    border: 2px solid var(--border-color);
    border-radius: 10px;
    overflow: hidden;
    background: white;
    margin-bottom: 15px;
}
.product-gallery .main-image img {
    width: 100%;
    height: auto;
    display: block;
}

.thumbnail-images {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 10px;
}
.thumbnail-images img {
    width: 100%;
    height: 80px;
    object-fit: cover;
    border: 2px solid var(--border-color);
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s;
}
.thumbnail-images img.active,
.thumbnail-images img:hover {
    border-color: var(--primary-color);
}

.product-info-detail h1 {
    color: var(--primary-color);
    font-size: 2rem;
    margin-bottom: 15px;
}

.product-rating-detail {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.product-rating-detail .stars {
    color: var(--warning);
    font-size: 1.2rem;
}
.sku {
    color: #999;
    font-size: 0.9rem;
}

.product-price-detail {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.product-price-detail .original-price {
    font-size: 1.2rem;
    text-decoration: line-through;
    color: #999;
}
.product-price-detail .current-price {
    font-size: 2rem;
    font-weight: bold;
    color: var(--primary-color);
}
.discount-badge {
    background: var(--error);
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 0.9rem;
}

.product-description {
    margin-bottom: 25px;
    line-height: 1.8;
}

.product-specs {
    background: var(--light-color);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
}
.product-specs h3 {
    margin-bottom: 15px;
    color: var(--primary-color);
}
.product-specs ul {
    list-style: none;
}
.product-specs li {
    margin-bottom: 10px;
}

.product-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 10px;
    width: fit-content;
}
.quantity-selector button {
    width: 40px;
    height: 40px;
    border: 1px solid var(--border-color);
    background: white;
    cursor: pointer;
    font-size: 1.2rem;
}
.quantity-selector input {
    width: 60px;
    height: 40px;
    text-align: center;
    border: 1px solid var(--border-color);
    font-size: 1rem;
}

.btn-add-cart {
    padding: 15px 30px;
    font-size: 1.1rem;
}

.stock-info {
    color: var(--success);
    font-weight: 600;
}

.out-of-stock {
    color: var(--error);
    font-weight: 600;
    font-size: 1.1rem;
}

.product-tabs {
    margin: 50px 0;
}

.tab-buttons {
    display: flex;
    gap: 10px;
    border-bottom: 2px solid var(--border-color);
    margin-bottom: 30px;
}

.tab-btn {
    padding: 15px 30px;
    background: none;
    border: none;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s;
}

.tab-btn.active {
    border-bottom-color: var(--primary-color);
    color: var(--primary-color);
    font-weight: 600;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.write-review {
    background: var(--light-color);
    padding: 25px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.star-rating input {
    display: none;
}

.star-rating label {
    cursor: pointer;
    font-size: 2rem;
    color: #ddd;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: var(--warning);
}

.write-review textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    font-family: inherit;
    margin: 15px 0;
}

.review-item {
    border-bottom: 1px solid var(--border-color);
    padding: 20px 0;
}

.review-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.review-rating {
    color: var(--warning);
}

.review-date {
    color: #999;
    font-size: 0.9rem;
    margin-left: 10px;
}

@media (max-width: 768px) {
    .product-main {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function changeImage(imageUrl) {
    document.getElementById('mainImage').src = imageUrl;
    document.querySelectorAll('.thumbnail-images img').forEach(img => {
        img.classList.remove('active');
    });
    event.target.classList.add('active');
}

let quantity = 1;
function changeQuantity(change) {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    quantity = Math.max(1, Math.min(max, quantity + change));
    input.value = quantity;
}

function addToCartDetail(productId) {
    <?php if (!isLoggedIn()): ?>
    window.location.href = 'login.php';
    return;
    <?php endif; ?>
    
    const qty = parseInt(document.getElementById('quantity').value);
    
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({product_id: productId, quantity: qty})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            showNotification('Added to cart successfully!', 'success');
        } else {
            showNotification(data.message, 'error');
        }
    });
}

function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    document.getElementById(tabName).classList.add('active');
    event.target.classList.add('active');
}

function submitReview(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('product_id', <?php echo $product['product_id']; ?>);
    
    fetch('ajax/submit_review.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Review submitted! It will be visible after approval.', 'success');
            e.target.reset();
        } else {
            showNotification(data.message, 'error');
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>