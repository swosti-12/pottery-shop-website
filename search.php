<?php
require_once 'config.php';

$query = $_GET['q'] ?? '';
$query = sanitize($query);

$db = Database::getInstance()->getConnection();
$products = [];

if ($query) {
    $search_term = "%$query%";
    $stmt = $db->prepare("
        SELECT p.*, pi.image_url, 
               COALESCE(AVG(r.rating), 0) as avg_rating,
               COUNT(DISTINCT r.review_id) as review_count
        FROM products p
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.is_approved = 1
        WHERE (p.product_name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)
        AND p.is_active = 1
        GROUP BY p.product_id
        ORDER BY p.product_name
        LIMIT 50
    ");
    $stmt->execute([$search_term, $search_term, $search_term]);
    $products = $stmt->fetchAll();
}

$page_title = 'Search Results';
include 'includes/header.php';
?>

<section class="search-page">
    <div class="container">
        <h1>Search Results for "<?php echo htmlspecialchars($query); ?>"</h1>
        <p class="search-info"><?php echo count($products); ?> product(s) found</p>

        <?php if (empty($products) && $query): ?>
        <div class="no-results">
            <i class="fas fa-search"></i>
            <h2>No products found</h2>
            <p>Try different keywords or browse our categories</p>
            <a href="products.php" class="btn btn-primary">Browse All Products</a>
        </div>
        <?php elseif (!$query): ?>
        <div class="no-results">
            <i class="fas fa-search"></i>
            <h2>Enter a search term</h2>
            <p>Try searching for vases, bowls, or planters</p>
        </div>
        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <a href="product.php?slug=<?php echo urlencode($product['product_slug']); ?>">
                    <div class="product-image">
                        <img src="<?php echo $product['image_url'] ? UPLOAD_URL . htmlspecialchars($product['image_url']) : 'assets/images/placeholder.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <div class="product-rating">
                            <?php
                            $rating = round($product['avg_rating']);
                            for ($i = 1; $i <= 5; $i++) echo $i <= $rating ? '★' : '☆';
                            ?>
                            <span>(<?php echo $product['review_count']; ?>)</span>
                        </div>
                        <div class="product-price">
                            <span class="current-price"><?php echo formatPrice($product['discount_price'] ?: $product['price']); ?></span>
                        </div>
                    </div>
                </a>
                <button class="btn btn-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.search-page {
    padding: 40px 0;
    min-height: 60vh;
}

.search-info {
    color: #666;
    margin-bottom: 30px;
}

.no-results {
    text-align: center;
    padding: 60px 20px;
}

.no-results i {
    font-size: 5rem;
    color: var(--border-color);
    margin-bottom: 20px;
}
</style>

<?php include 'includes/footer.php'; ?>