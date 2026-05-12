<?php
require_once 'config.php';
requireLogin();

$order_id = $_GET['id'] ?? 0;

if (!$order_id) {
    header('Location: orders.php');
    exit;
}

$db = Database::getInstance()->getConnection();

// First, let's check what columns actually exist in the orders table
try {
    $stmt = $db->prepare("DESCRIBE orders");
    $stmt->execute();
    $order_columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $order_columns = [];
}

// Build the query dynamically based on available columns
$select_columns = "o.*, u.full_name, u.email, u.phone, u.address";
if (in_array('shipping_fee', $order_columns)) {
    $select_columns .= ", o.shipping_fee";
}
if (in_array('discount_amount', $order_columns)) {
    $select_columns .= ", o.discount_amount";
}
if (in_array('payment_method', $order_columns)) {
    $select_columns .= ", o.payment_method";
}
if (in_array('payment_status', $order_columns)) {
    $select_columns .= ", o.payment_status";
}
if (in_array('status', $order_columns)) {
    $select_columns .= ", o.status";
}

$stmt = $db->prepare("
    SELECT $select_columns
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['error'] = 'Order not found.';
    header('Location: orders.php');
    exit;
}

// Get order items
$stmt = $db->prepare("
    SELECT oi.*, p.product_name, p.product_slug, p.price, p.discount_price,
           pi.image_url
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
    WHERE oi.order_id = ?
    ORDER BY oi.order_item_id
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
foreach ($order_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
}

// Fix shipping calculation - use actual shipping fee from order or calculate based on subtotal
$shipping = $order['shipping_fee'] ?? ($subtotal >= 5000 ? 0 : 150);
$discount_amount = $order['discount_amount'] ?? 0;
$total = $subtotal + $shipping - $discount_amount;

// Set default values for missing fields
$order_status = $order['status'] ?? 'pending';
$payment_method = $order['payment_method'] ?? 'Not specified';
$payment_status = $order['payment_status'] ?? 'pending';

$page_title = 'Order Details #' . $order_id;
include 'includes/header.php';
?>

<section class="order-detail-page">
    <div class="container">
        <div class="page-header">
            <h1>Order Details</h1>
            <div class="order-meta">
                <span class="order-number">Order #<?php echo $order_id; ?></span>
                <span class="order-date">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></span>
                <span class="order-status status-<?php echo strtolower($order_status); ?>">
                    <?php echo htmlspecialchars($order_status); ?>
                </span>
            </div>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div class="order-layout">
            <div class="order-main">
                <!-- Order Items -->
                <div class="order-section">
                    <h2>Order Items</h2>
                    <div class="order-items">
                        <?php if (empty($order_items)): ?>
                            <p class="no-items">No items found in this order.</p>
                        <?php else: ?>
                            <?php foreach ($order_items as $item): ?>
                            <div class="order-item">
                                <div class="item-image">
                                    <img src="<?php echo $item['image_url'] ? UPLOAD_URL . htmlspecialchars($item['image_url']) : 'assets/images/placeholder.jpg'; ?>" 
                                         alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                </div>
                                <div class="item-details">
                                    <h3>
                                        <a href="product.php?slug=<?php echo urlencode($item['product_slug']); ?>">
                                            <?php echo htmlspecialchars($item['product_name']); ?>
                                        </a>
                                    </h3>
                                    <p class="item-price">
                                        <?php echo formatPrice($item['discount_price'] ?: $item['price']); ?>
                                        <?php if ($item['discount_price']): ?>
                                        <span class="original-price"><?php echo formatPrice($item['price']); ?></span>
                                        <?php endif; ?>
                                    </p>
                                    <p class="item-quantity">Quantity: <?php echo $item['quantity']; ?></p>
                                </div>
                                <div class="item-total">
                                    <?php echo formatPrice(($item['discount_price'] ?: $item['price']) * $item['quantity']); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Order Actions -->
                <?php if (($order_status === 'pending' || $order_status === 'processing') && ($order_status !== 'cancelled')): ?>
                <div class="order-section">
                    <h2>Order Actions</h2>
                    <div class="order-actions">
                        <?php if ($order_status === 'pending'): ?>
                        <button class="btn btn-primary" onclick="cancelOrder(<?php echo $order_id; ?>)">
                            Cancel Order
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="order-sidebar">
                <!-- Order Summary -->
                <div class="order-section">
                    <h2>Order Summary</h2>
                    <div class="summary-content">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></span>
                        </div>
                        <?php if ($discount_amount > 0): ?>
                        <div class="summary-row">
                            <span>Discount:</span>
                            <span>-<?php echo formatPrice($discount_amount); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="order-section">
                    <h2>Shipping Address</h2>
                    <div class="address-details">
                        <p><strong><?php echo htmlspecialchars($order['full_name'] ?? 'N/A'); ?></strong></p>
                        <p><?php echo htmlspecialchars($order['address'] ?? 'Address not specified'); ?></p>
                        <p>Phone: <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
                        <p>Email: <?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></p>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="order-section">
                    <h2>Payment Information</h2>
                    <div class="payment-details">
                        <p><strong>Method:</strong> <?php echo htmlspecialchars($payment_method); ?></p>
                        <p><strong>Status:</strong> 
                            <span class="payment-status status-<?php echo strtolower($payment_status); ?>">
                                <?php echo htmlspecialchars(ucfirst($payment_status)); ?>
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="order-section">
                    <h2>Order Status</h2>
                    <div class="order-timeline">
                        <?php
                        $statuses = [
                            'pending' => 'Order Placed',
                            'confirmed' => 'Order Confirmed',
                            'processing' => 'Processing',
                            'shipped' => 'Shipped',
                            'delivered' => 'Delivered',
                            'cancelled' => 'Cancelled'
                        ];
                        ?>
                        
                        <?php foreach ($statuses as $status => $label): ?>
                        <div class="timeline-item <?php echo $status === $order_status ? 'active' : ''; ?>">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-label"><?php echo $label; ?></span>
                                <?php if ($status === $order_status): ?>
                                <span class="timeline-date">Current</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="order-actions-bottom">
            <a href="orders.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>
</section>

<style>
.order-detail-page {
    padding: 30px 0;
    min-height: 70vh;
}

.page-header {
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.order-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 10px;
    font-size: 0.9rem;
    color: #6c757d;
}

.order-status {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
    text-transform: uppercase;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-confirmed { background: #d1ecf1; color: #0c5460; }
.status-processing { background: #cce7ff; color: #004085; }
.status-shipped { background: #d4edda; color: #155724; }
.status-delivered { background: #28a745; color: white; }
.status-cancelled { background: #f8d7da; color: #721c24; }

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.order-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 30px;
    align-items: start;
}

.order-section {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.order-section h2 {
    margin-bottom: 20px;
    color: #333;
    font-size: 1.3rem;
}

.order-item {
    display: grid;
    grid-template-columns: 80px 1fr auto;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.order-item:last-child {
    border-bottom: none;
}

.no-items {
    text-align: center;
    padding: 40px;
    color: #6c757d;
    font-style: italic;
}

.item-image img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
}

.item-details h3 {
    margin-bottom: 8px;
}

.item-details h3 a {
    color: #333;
    text-decoration: none;
}

.item-details h3 a:hover {
    color: #007bff;
}

.item-price {
    color: #28a745;
    font-weight: bold;
    margin-bottom: 5px;
}

.original-price {
    color: #6c757d;
    text-decoration: line-through;
    font-size: 0.9rem;
    margin-left: 8px;
}

.item-quantity {
    color: #6c757d;
    font-size: 0.9rem;
}

.item-total {
    font-weight: bold;
    color: #333;
    font-size: 1.1rem;
}

.order-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.summary-content {
    margin-top: 15px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e9ecef;
}

.summary-row.total {
    border-bottom: none;
    border-top: 2px solid #e9ecef;
    padding-top: 12px;
    font-size: 1.2rem;
    font-weight: bold;
    color: #28a745;
}

.address-details p,
.payment-details p {
    margin-bottom: 8px;
}

.payment-status {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: bold;
}

.order-timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
    padding: 10px 0;
}

.timeline-item.active .timeline-marker {
    background: #28a745;
    border-color: #28a745;
}

.timeline-item.active .timeline-label {
    font-weight: bold;
    color: #28a745;
}

.timeline-marker {
    position: absolute;
    left: -20px;
    top: 15px;
    width: 12px;
    height: 12px;
    border: 2px solid #6c757d;
    border-radius: 50%;
    background: white;
}

.timeline-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.timeline-label {
    color: #6c757d;
}

.timeline-date {
    font-size: 0.8rem;
    color: #28a745;
    font-weight: bold;
}

.order-actions-bottom {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

@media (max-width: 768px) {
    .order-layout {
        grid-template-columns: 1fr;
    }
    
    .order-meta {
        flex-direction: column;
        gap: 5px;
    }
    
    .order-item {
        grid-template-columns: 60px 1fr;
    }
    
    .item-total {
        grid-column: 2;
    }
    
    .order-actions-bottom {
        flex-direction: column;
    }
}
</style>

<script>
function cancelOrder(orderId) {
    if (!confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
        return;
    }
    
    fetch('ajax/cancel_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'order_id=' + orderId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Order cancelled successfully.');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while cancelling the order.');
    });
}
</script>

<?php include 'includes/footer.php'; ?>