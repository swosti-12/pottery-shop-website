<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Get user orders
$stmt = $db->prepare("
    SELECT o.*, COUNT(oi.order_item_id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    WHERE o.user_id = ?
    GROUP BY o.order_id
    ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$page_title = 'My Orders';
include 'includes/header.php';
?>

<section class="orders-page">
    <div class="container">
        <h1>My Orders</h1>
        
        <?php if (empty($orders)): ?>
        <div class="no-orders">
            <i class="fas fa-box-open"></i>
            <h2>No orders yet</h2>
            <p>Start shopping to see your orders here!</p>
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
        <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <h3>Order #<?php echo htmlspecialchars($order['order_number']); ?></h3>
                        <p class="order-date"><?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                    </div>
                    <div class="order-status">
                        <span class="status-badge status-<?php echo $order['order_status']; ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </div>
                </div>
                <div class="order-body">
                    <p><strong><?php echo $order['item_count']; ?></strong> item(s)</p>
                    <p><strong>Total:</strong> <?php echo formatPrice($order['total_amount']); ?></p>
                    <p><strong>Payment:</strong> <?php echo strtoupper($order['payment_method']); ?> 
                        <span class="payment-status payment-<?php echo $order['payment_status']; ?>">
                            (<?php echo ucfirst($order['payment_status']); ?>)
                        </span>
                    </p>
                </div>
                <div class="order-footer">
                    <a href="order_detail.php?id=<?php echo $order['order_id']; ?>" class="btn btn-outline">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.orders-page {
    padding: 40px 0;
    min-height: 60vh;
}

.no-orders {
    text-align: center;
    padding: 60px 20px;
}
.no-orders i {
    font-size: 5rem;
    color: var(--border-color);
    margin-bottom: 20px;
}

.orders-list {
    display: grid;
    gap: 20px;
}

.order-card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-color);
}

.order-header h3 {
    color: var(--primary-color);
    margin-bottom: 5px;
}

.order-date {
    color: #999;
    font-size: 0.9rem;
}

.status-badge {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
}

.status-pending { background: #FFF3E0; color: #F57C00; }
.status-confirmed { background: #E3F2FD; color: #1976D2; }
.status-processing { background: #F3E5F5; color: #7B1FA2; }
.status-shipped { background: #E0F2F1; color: #00796B; }
.status-delivered { background: #E8F5E9; color: #388E3C; }
.status-cancelled { background: #FFEBEE; color: #C62828; }

.payment-status {
    font-size: 0.9rem;
}
.payment-pending { color: #F57C00; }
.payment-completed { color: #388E3C; }
.payment-failed { color: #C62828; }

.order-body {
    margin: 15px 0;
}

.order-body p {
    margin-bottom: 8px;
}

.order-footer {
    margin-top: 15px;
    text-align: right;
}
</style>

<?php include 'includes/footer.php'; ?>