<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    try {
        $stmt = $db->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
        setFlashMessage('Product deleted successfully', 'success');
        redirect('products.php');
    } catch (Exception $e) {
        setFlashMessage('Cannot delete product. It may have orders associated.', 'error');
    }
}

// Handle toggle active status
if (isset($_GET['toggle'])) {
    $product_id = intval($_GET['toggle']);
    $stmt = $db->prepare("UPDATE products SET is_active = NOT is_active WHERE product_id = ?");
    $stmt->execute([$product_id]);
    redirect('products.php');
}

// Get all products without filters
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM products";
$stmt = $db->prepare($count_sql);
$stmt->execute();
$total = $stmt->fetch()['total'];
$total_pages = ceil($total / $per_page);

// Get products
$sql = "SELECT p.*, c.category_name, pi.image_url
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
        ORDER BY p.created_at DESC
        LIMIT $per_page OFFSET $offset";

$stmt = $db->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll();

$page_title = 'Products Management';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <div class="header-content">
            <h1>Products Management</h1>
            <p class="page-subtitle"><?php echo number_format($total); ?> total products</p>
        </div>
        <a href="product_form.php" class="btn btn-primary btn-with-icon">
            <i class="fas fa-plus"></i>
            <span>Add New Product</span>
        </a>
    </div>

    <!-- Products Table Card -->
    <div class="table-card">
        <div class="card-header">
            <h3>Products List</h3>
            <div class="table-actions">
                <span class="results-count">Showing <?php echo count($products); ?> of <?php echo number_format($total); ?> products</span>
            </div>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="image-col">Image</th>
                        <th class="name-col">Product Info</th>
                        <th class="category-col">Category</th>
                        <th class="price-col">Price</th>
                        <th class="stock-col">Stock</th>
                        <th class="status-col">Status</th>
                        <th class="actions-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <h3>No products found</h3>
                                <p>Add your first product to get started</p>
                                <a href="product_form.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Your First Product
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <tr class="product-row">
                        <td class="image-cell">
                            <div class="product-image">
                                <img src="<?php echo $product['image_url'] ? UPLOAD_URL . $product['image_url'] : '../assets/images/placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                     onerror="this.src='../assets/images/placeholder.jpg'">
                            </div>
                        </td>
                        <td class="info-cell">
                            <div class="product-info">
                                <h4 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h4>
                                <p class="product-sku">SKU: <?php echo htmlspecialchars($product['sku']); ?></p>
                                <?php if ($product['description']): ?>
                                <p class="product-desc"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?><?php echo strlen($product['description']) > 100 ? '...' : ''; ?></p>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="category-cell">
                            <span class="category-badge"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        </td>
                        <td class="price-cell">
                            <div class="price-info">
                                <?php if ($product['discount_price']): ?>
                                <div class="original-price"><?php echo formatPrice($product['price']); ?></div>
                                <div class="current-price"><?php echo formatPrice($product['discount_price']); ?></div>
                                <?php else: ?>
                                <div class="current-price single"><?php echo formatPrice($product['price']); ?></div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="stock-cell">
                            <div class="stock-info">
                                <span class="stock-quantity <?php echo $product['stock_quantity'] < 10 ? 'low-stock' : 'adequate-stock'; ?>">
                                    <?php echo $product['stock_quantity']; ?>
                                </span>
                                <?php if ($product['stock_quantity'] < 10): ?>
                                <div class="stock-warning">Low Stock</div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="status-cell">
                            <span class="status-badge <?php echo $product['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                <i class="fas fa-circle"></i>
                                <?php echo $product['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="product_form.php?id=<?php echo $product['product_id']; ?>" 
                                   class="btn-action btn-edit" title="Edit Product">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?toggle=<?php echo $product['product_id']; ?>" 
                                   class="btn-action btn-toggle" title="Toggle Status" 
                                   onclick="return confirm('Toggle product status?')">
                                    <i class="fas fa-power-off"></i>
                                </a>
                                <a href="?delete=<?php echo $product['product_id']; ?>" 
                                   class="btn-action btn-delete" title="Delete Product" 
                                   onclick="return confirm('Are you sure? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination-container">
            <div class="pagination-info">
                Page <?php echo $page; ?> of <?php echo $total_pages; ?>
            </div>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="page-link prev">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="page-link next">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.admin-page {
    max-width: 1400px;
    margin: 0 auto;
}

/* Page Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--accent-light);
}

.header-content h1 {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin: 0 0 8px 0;
    font-weight: 700;
}

.page-subtitle {
    color: #666;
    font-size: 1.1rem;
    margin: 0;
}

.btn-with-icon {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    font-weight: 600;
}

/* Table Card */
.table-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border: 1px solid var(--border-color);
    overflow: hidden;
}

.table-container {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: var(--sidebar-bg);
    color: white;
    padding: 15px 12px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.data-table td {
    padding: 16px 12px;
    border-bottom: 1px solid var(--border-color);
    vertical-align: top;
}

.product-row:hover {
    background: #f8f9fa;
}

/* Table Columns */
.image-cell {
    width: 80px;
}

.product-image {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    background: #f5f5f5;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.info-cell {
    min-width: 250px;
}

.product-name {
    margin: 0 0 5px 0;
    color: var(--dark-color);
    font-weight: 600;
}

.product-sku {
    margin: 0 0 5px 0;
    color: #666;
    font-size: 0.85rem;
}

.product-desc {
    margin: 0;
    color: #888;
    font-size: 0.9rem;
    line-height: 1.4;
}

.category-cell {
    width: 120px;
}

.category-badge {
    background: var(--accent-light);
    color: var(--dark-color);
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
}

.price-cell {
    width: 100px;
}

.price-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 0.8rem;
}

.current-price {
    color: var(--primary-color);
    font-weight: 600;
    font-size: 1rem;
}

.current-price.single {
    font-size: 1.1rem;
}

.stock-cell {
    width: 80px;
}

.stock-quantity {
    font-weight: 600;
    font-size: 1.1rem;
}

.stock-quantity.low-stock {
    color: #dc3545;
}

.stock-quantity.adequate-stock {
    color: #28a745;
}

.stock-warning {
    color: #dc3545;
    font-size: 0.75rem;
    margin-top: 2px;
}

.status-cell {
    width: 100px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
}

.status-badge i {
    font-size: 0.6rem;
}

.actions-cell {
    width: 120px;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s;
    cursor: pointer;
}

.btn-edit {
    background: #e3f2fd;
    color: #1976d2;
}

.btn-toggle {
    background: #fff3e0;
    color: #f57c00;
}

.btn-delete {
    background: #ffebee;
    color: #d32f2f;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #666;
    margin-bottom: 10px;
}

.empty-state p {
    color: #999;
    margin-bottom: 25px;
}

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-top: 1px solid var(--border-color);
    background: #f8f9fa;
}

.pagination-info {
    color: #666;
    font-size: 0.9rem;
}

.pagination {
    display: flex;
    gap: 5px;
}

.page-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    text-decoration: none;
    color: var(--dark-color);
    font-weight: 500;
    transition: all 0.3s;
    background: white;
}

.page-link:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.page-link.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

/* Responsive */
@media (max-width: 1024px) {
    .filter-grid {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    
    .filter-actions {
        grid-column: 1 / -1;
        justify-content: flex-end;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .pagination-container {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .data-table th,
    .data-table td {
        padding: 12px 8px;
    }
}

@media (max-width: 640px) {
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .btn-action {
        width: 32px;
        height: 32px;
    }
}
</style>

<?php include 'includes/admin_footer.php'; ?>