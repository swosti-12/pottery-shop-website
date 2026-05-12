<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Filters
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$payment = $_GET['payment'] ?? '';

$where = ["1=1"];
$params = [];

if ($search) {
    $where[] = "(o.order_number LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($status) {
    $where[] = "o.order_status = ?";
    $params[] = $status;
}

if ($payment) {
    $where[] = "o.payment_status = ?";
    $params[] = $payment;
}

$where_clause = implode(' AND ', $where);

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM orders o JOIN users u ON o.user_id = u.user_id WHERE $where_clause";
$stmt = $db->prepare($count_sql);
$stmt->execute($params);
$total = $stmt->fetch()['total'];
$total_pages = ceil($total / $per_page);

// Get orders
$sql = "SELECT o.*, u.full_name, u.email, u.phone, COUNT(oi.order_item_id) as item_count
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        LEFT JOIN order_items oi ON o.order_id = oi.order_id
        WHERE $where_clause
        GROUP BY o.order_id
        ORDER BY o.created_at DESC
        LIMIT $per_page OFFSET $offset";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

$page_title = 'Orders Management';
include 'includes/admin_header.php';
?>
    <link rel="stylesheet" href="admin/assets/admin.css">


<div class="admin-page">
    <div class="page-header">
        <div class="header-content">
            <h1>Orders Management</h1>
            <p class="page-subtitle"><?php echo number_format($total); ?> total orders</p>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="filter-card">
        <div class="card-header">
            <h3>Filters & Search</h3>
        </div>
        <form method="GET" class="filter-form">
            <div class="filter-grid">
                <div class="filter-group">
                    <label>Search Orders</label>
                    <div class="search-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" placeholder="Search by order #, customer name or email..." 
                               value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                    </div>
                </div>
                
                <div class="filter-group">
                    <label>Order Status</label>
                    <select name="status" class="filter-select">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="processing" <?php echo $status === 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="shipped" <?php echo $status === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?php echo $status === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Payment Status</label>
                    <select name="payment" class="filter-select">
                        <option value="">All Payments</option>
                        <option value="pending" <?php echo $payment === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="completed" <?php echo $payment === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="failed" <?php echo $payment === 'failed' ? 'selected' : ''; ?>>Failed</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary btn-filter">
                        <i class="fas fa-filter"></i>
                        Apply Filters
                    </button>
                    <a href="orders.php" class="btn btn-outline btn-clear">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Orders Table Card -->
    <div class="table-card">
        <div class="card-header">
            <h3>Orders List</h3>
            <div class="table-actions">
                <span class="results-count">Showing <?php echo count($orders); ?> of <?php echo number_format($total); ?> orders</span>
            </div>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="order-col">Order #</th>
                        <th class="customer-col">Customer</th>
                        <th class="items-col">Items</th>
                        <th class="total-col">Total</th>
                        <th class="payment-col">Payment</th>
                        <th class="status-col">Status</th>
                        <th class="date-col">Date</th>
                        <th class="actions-col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <h3>No orders found</h3>
                                <p>Try adjusting your search filters</p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr class="order-row">
                        <td class="order-cell">
                            <div class="order-number">
                                <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                            </div>
                        </td>
                        <td class="customer-cell">
                            <div class="customer-info">
                                <h4 class="customer-name"><?php echo htmlspecialchars($order['full_name']); ?></h4>
                                <p class="customer-email"><?php echo htmlspecialchars($order['email']); ?></p>
                                <?php if ($order['phone']): ?>
                                <p class="customer-phone"><?php echo htmlspecialchars($order['phone']); ?></p>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="items-cell">
                            <div class="items-count">
                                <span class="count-number"><?php echo $order['item_count']; ?></span>
                                <span class="count-label">items</span>
                            </div>
                        </td>
                        <td class="total-cell">
                            <div class="total-amount">
                                <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                            </div>
                        </td>
                        <td class="payment-cell">
                            <div class="payment-info">
                                <span class="payment-method"><?php echo strtoupper($order['payment_method']); ?></span>
                                <span class="payment-status status-<?php echo $order['payment_status']; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </div>
                        </td>
                        <td class="status-cell">
                            <span class="order-status status-<?php echo $order['order_status']; ?>">
                                <i class="fas fa-circle"></i>
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </td>
                        <td class="date-cell">
                            <div class="order-date">
                                <span class="date"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></span>
                                <span class="time"><?php echo date('g:i A', strtotime($order['created_at'])); ?></span>
                            </div>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="order_detail.php?id=<?php echo $order['order_id']; ?>" 
                                   class="btn-action btn-view" title="View Order Details">
                                    <i class="fas fa-eye"></i>
                                    <span class="action-text">View</span>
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
                <a href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>" 
                   class="page-link prev">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>" 
                   class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => ''])); ?>" 
                   class="page-link next">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/admin_footer.php'; ?>