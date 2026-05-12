<?php
require_once 'config.php';

$db = Database::getInstance()->getConnection();

// Get filter parameters
$category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Build query
$where_conditions = ["p.is_active = 1"];
$params = [];

if ($category) {
    $where_conditions[] = "c.category_slug = ?";
    $params[] = $category;
}

if ($min_price !== '') {
    $where_conditions[] = "COALESCE(p.discount_price, p.price) >= ?";
    $params[] = floatval($min_price);
}

if ($max_price !== '') {
    $where_conditions[] = "COALESCE(p.discount_price, p.price) <= ?";
    $params[] = floatval($max_price);
}

$where_clause = implode(' AND ', $where_conditions);

// Sorting
$order_by = match($sort) {
    'price_low' => 'COALESCE(p.discount_price, p.price) ASC',
    'price_high' => 'COALESCE(p.discount_price, p.price) DESC',
    'popular' => 'p.views_count DESC',
    'rating' => 'avg_rating DESC',
    default => 'p.created_at DESC'
};

// Get total count
$count_sql = "SELECT COUNT(DISTINCT p.product_id) as total 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.category_id 
              WHERE $where_clause";
$stmt = $db->prepare($count_sql);
$stmt->execute($params);
$total_products = $stmt->fetch()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "SELECT p.*, c.category_name, pi.image_url, 
        COALESCE(AVG(r.rating), 0) as avg_rating, 
        COUNT(DISTINCT r.review_id) as review_count
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
        LEFT JOIN reviews r ON p.product_id = r.product_id AND r.is_approved = 1
        WHERE $where_clause
        GROUP BY p.product_id
        ORDER BY $order_by
        LIMIT $per_page OFFSET $offset";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categories = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY category_name")->fetchAll();

// Get price range
$price_range = $db->query("SELECT MIN(COALESCE(discount_price, price)) as min_price, 
                           MAX(COALESCE(discount_price, price)) as max_price 
                           FROM products WHERE is_active = 1")->fetch();

$page_title = $category ? ucfirst($category) . ' Pottery' : 'All Products';
include 'includes/header.php';
?>

<section class="products-page">
    <div class="container">
        <div class="page-header">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <p><?php echo $total_products; ?> products found</p>
        </div>

        <div class="products-layout">
            <!-- Filters Sidebar -->
            <aside class="filters-sidebar">
                <div class="filter-section">
                    <h3>Categories</h3>
                    <ul class="filter-list">
                        <li>
                            <a href="products.php" class="<?php echo !$category ? 'active' : ''; ?>">
                                All Products
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="products.php?category=<?php echo urlencode($cat['category_slug']); ?>" 
                               class="<?php echo $category === $cat['category_slug'] ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="filter-section">
                    <h3>Price Range</h3>
                    <form id="priceFilter" method="GET">
                        <?php if ($category): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                        <?php endif; ?>
                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                        
                        <div class="price-inputs">
                            <input type="number" name="min_price" placeholder="Min" 
                                   value="<?php echo htmlspecialchars($min_price); ?>" 
                                   min="<?php echo floor($price_range['min_price']); ?>">
                            <span>to</span>
                            <input type="number" name="max_price" placeholder="Max" 
                                   value="<?php echo htmlspecialchars($max_price); ?>" 
                                   max="<?php echo ceil($price_range['max_price']); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Apply</button>
                    </form>
                </div>

                <button class="btn btn-outline" onclick="clearFilters()">Clear All Filters</button>
            </aside>

            <!-- Products Grid -->
            <div class="products-main">
                <div class="products-toolbar">
                    <div class="view-toggle">
                        <button onclick="setView('grid')" class="active"><i class="fas fa-th"></i></button>
                        <button onclick="setView('list')"><i class="fas fa-list"></i></button>
                    </div>
                    
                    <div class="sort-select">
                        <label>Sort by:</label>
                        <select onchange="sortProducts(this.value)" id="sortSelect">
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                            <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>Highest Rated</option>
                        </select>
                    </div>
                </div>

                <?php if (empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-box-open"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your filters</p>
                    <a href="products.php" class="btn btn-primary">View All Products</a>
                </div>
                <?php else: ?>
                <div class="products-grid" id="productsGrid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="product.php?slug=<?php echo urlencode($product['product_slug']); ?>">
                            <div class="product-image">
                                <img src="<?php echo $product['image_url'] ? UPLOAD_URL . htmlspecialchars($product['image_url']) : 'assets/images/placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                                <?php if ($product['discount_price']): ?>
                                <span class="badge discount">
                                    -<?php echo round((($product['price'] - $product['discount_price']) / $product['price']) * 100); ?>%
                                </span>
                                <?php endif; ?>
                                <?php if ($product['stock_quantity'] <= 0): ?>
                                <span class="badge" style="background: #666; left: 10px;">Out of Stock</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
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
                        <?php if ($product['stock_quantity'] > 0): ?>
                        <button class="btn btn-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                            Add to Cart
                        </button>
                        <?php else: ?>
                        <button class="btn btn-cart" disabled style="background: #999; cursor: not-allowed;">
                            Out of Stock
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" class="page-btn">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                       class="page-btn <?php echo $i === $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" class="page-btn">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.products-page {
    padding: 40px 0;
}

.page-header {
    text-align: center;
    margin-bottom: 40px;
}

.page-header h1 {
    color: var(--primary-color);
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.products-layout {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 30px;
}

.filters-sidebar {
    background: white;
    padding: 25px;
    border-radius: 10px;
    height: fit-content;
    position: sticky;
    top: 100px;
}

.filter-section {
    margin-bottom: 30px;
}

.filter-section h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.filter-list {
    list-style: none;
}

.filter-list li {
    margin-bottom: 10px;
}

.filter-list a {
    text-decoration: none;
    color: var(--text-color);
    padding: 8px 12px;
    display: block;
    border-radius: 5px;
    transition: all 0.3s;
}

.filter-list a:hover, .filter-list a.active {
    background-color: var(--light-color);
    color: var(--primary-color);
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.price-inputs input {
    width: 100px;
    padding: 8px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
}

.products-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding: 15px;
    background: white;
    border-radius: 8px;
}

.view-toggle button {
    background: none;
    border: 1px solid var(--border-color);
    padding: 8px 12px;
    cursor: pointer;
    font-size: 1rem;
}

.view-toggle button:first-child {
    border-radius: 5px 0 0 5px;
}

.view-toggle button:last-child {
    border-radius: 0 5px 5px 0;
}

.view-toggle button.active {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.sort-select select {
    padding: 8px 15px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    margin-left: 10px;
}

.product-category {
    font-size: 0.85rem;
    color: var(--secondary-color);
    text-transform: uppercase;
}

.no-products {
    text-align: center;
    padding: 60px 20px;
}

.no-products i {
    font-size: 4rem;
    color: var(--border-color);
    margin-bottom: 20px;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 40px;
}

.page-btn {
    padding: 10px 15px;
    text-decoration: none;
    color: var(--text-color);
    border: 1px solid var(--border-color);
    border-radius: 5px;
    transition: all 0.3s;
}

.page-btn:hover, .page-btn.active {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

@media (max-width: 768px) {
    .products-layout {
        grid-template-columns: 1fr;
    }
    
    .filters-sidebar {
        position: static;
    }
    
    .products-toolbar {
        flex-direction: column;
        gap: 15px;
    }
}
</style>

<script>
function sortProducts(sortBy) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortBy);
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

function clearFilters() {
    window.location.href = 'products.php';
}

function setView(view) {
    const grid = document.getElementById('productsGrid');
    const buttons = document.querySelectorAll('.view-toggle button');
    
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.closest('button').classList.add('active');
    
    if (view === 'list') {
        grid.style.gridTemplateColumns = '1fr';
    } else {
        grid.style.gridTemplateColumns = 'repeat(auto-fill, minmax(250px, 1fr))';
    }
}
</script>

<?php include 'includes/footer.php'; ?>