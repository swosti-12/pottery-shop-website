<?php
require_once '../config.php';
requireAdmin();

$order_id = $_GET['id'] ?? null;
if (!$order_id) redirect('orders.php');

$db = Database::getInstance()->getConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = sanitize($_POST['order_status']);
    $notes = sanitize($_POST['notes']);
    
    $stmt = $db->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->execute([$new_status, $order_id]);
    
    $stmt = $db->prepare("INSERT INTO order_status_history (order_id, status, notes, created_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_id, $new_status, $notes, $_SESSION['user_id']]);
    
    setFlashMessage('Order status updated successfully', 'success');
    redirect("order_detail.php?id=$order_id");
}

// Get order details
$stmt = $db->prepare("
    SELECT o.*, u.full_name, u.email, u.phone 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    WHERE o.order_id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) redirect('orders.php');

// Get order items
$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

// Get status history
$stmt = $db->prepare("
    SELECT sh.*, u.full_name as updated_by_name 
    FROM order_status_history sh 
    LEFT JOIN users u ON sh.created_by = u.user_id 
    WHERE sh.order_id = ? 
    ORDER BY sh.created_at DESC
");
$stmt->execute([$order_id]);
$history = $stmt->fetchAll();

$page_title = 'Order Details';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h2>Order #<?php echo htmlspecialchars($order['order_number']); ?></h2>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Order
            </button>
            <a href="orders.php" class="btn btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <div class="order-layout">
        <div class="order-main">
            <!-- Order Items -->
            <div class="card">
                <div class="card-title">Order Items</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($item['product_name']); ?></strong></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo formatPrice($item['unit_price']); ?></td>
                            <td><?php echo formatPrice($item['subtotal']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="3" class="text-right">Total:</td>
                            <td><?php echo formatPrice($order['total_amount']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Status History -->
            <div class="card">
                <div class="card-title">Order Timeline</div>
                <div class="timeline">
                    <?php foreach ($history as $h): ?>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <strong class="status-badge status-<?php echo $h['status']; ?>">
                                <?php echo ucfirst($h['status']); ?>
                            </strong>
                            <p><?php echo htmlspecialchars($h['notes']); ?></p>
                            <small>
                                <?php echo date('M j, Y g:i A', strtotime($h['created_at'])); ?>
                                <?php if ($h['updated_by_name']): ?>
                                by <?php echo htmlspecialchars($h['updated_by_name']); ?>
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="order-sidebar">
            <!-- Update Status -->
            <div class="card">
                <div class="card-title">Update Status</div>
                <form method="POST">
                    <div class="form-group">
                        <label>Order Status</label>
                        <select name="order_status" class="form-control">
                            <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $order['order_status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Add notes about this status change..."></textarea>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary btn-block">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Customer Info -->
            <div class="card">
                <div class="card-title">Customer Information</div>
                <div class="info-group">
                    <label>Name:</label>
                    <p><?php echo htmlspecialchars($order['full_name']); ?></p>
                </div>
                <div class="info-group">
                    <label>Email:</label>
                    <p><?php echo htmlspecialchars($order['email']); ?></p>
                </div>
                <div class="info-group">
                    <label>Phone:</label>
                    <p><?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card">
                <div class="card-title">Shipping Address</div>
                <p>
                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?><br>
                    <?php echo htmlspecialchars($order['shipping_city']); ?>
                    <?php if ($order['shipping_postal_code']): ?>
                    - <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                    <?php endif; ?>
                </p>
            </div>

            <!-- Payment Info -->
            <div class="card">
                <div class="card-title">Payment Information</div>
                <div class="info-group">
                    <label>Method:</label>
                    <p><?php echo strtoupper($order['payment_method']); ?></p>
                </div>
                <div class="info-group">
                    <label>Status:</label>
                    <p>
                        <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </p>
                </div>
                <?php if ($order['transaction_id']): ?>
                <div class="info-group">
                    <label>Transaction ID:</label>
                    <p><?php echo htmlspecialchars($order['transaction_id']); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.order-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
}

.total-row {
    background: var(--light-color);
    font-weight: bold;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 30px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -23px;
    top: 8px;
    bottom: -30px;
    width: 2px;
    background: var(--border-color);
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-dot {
    position: absolute;
    left: -30px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: var(--primary-color);
    border: 3px solid white;
    box-shadow: 0 0 0 2px var(--primary-color);
}

.timeline-content strong {
    display: block;
    margin-bottom: 8px;
}

.timeline-content p {
    margin: 8px 0;
}

.info-group {
    margin-bottom: 15px;
}

.info-group label {
    font-weight: 600;
    display: block;
    margin-bottom: 5px;
    color: var(--text-color);
}

.info-group p {
    margin: 0;
}

/* Print Styles */
@media print {
    body * {
        visibility: hidden;
    }
    
    .admin-page,
    .admin-page * {
        visibility: visible;
    }
    
    .admin-page {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 20px;
        background: white;
    }
    
    .header-actions,
    .form-group,
    .card-title + form,
    .btn {
        display: none !important;
    }
    
    .page-header {
        border-bottom: 2px solid #333;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    
    .order-layout {
        display: block;
    }
    
    .card {
        break-inside: avoid;
        margin-bottom: 25px;
        border: 1px solid #ddd;
        padding: 20px;
    }
    
    .card-title {
        background: #f5f5f5;
        padding: 10px;
        margin: -20px -20px 20px -20px;
        border-bottom: 1px solid #ddd;
        font-size: 18px;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table th {
        background: #333;
        color: white;
        padding: 10px;
        text-align: left;
    }
    
    .data-table td {
        padding: 8px 10px;
        border-bottom: 1px solid #ddd;
    }
    
    .total-row td {
        border-top: 2px solid #333;
        font-weight: bold;
        background: #f9f9f9;
    }
    
    .text-right {
        text-align: right;
    }
    
    .timeline {
        padding-left: 0;
    }
    
    .timeline-item::before,
    .timeline-dot {
        display: none;
    }
}

@media (max-width: 768px) {
    .order-layout {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
}
</style>

<?php include 'includes/admin_footer.php'; ?>