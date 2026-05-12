<?php
require_once 'config.php';
requireLogin();

$order_id = $_GET['oid'] ?? null;
$transaction_id = $_GET['refId'] ?? $_GET['txn'] ?? null;

if ($order_id && $transaction_id) {
    $db = Database::getInstance()->getConnection();
    
    // Verify order belongs to user
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if ($order) {
        // Update payment status
        $stmt = $db->prepare("UPDATE orders SET payment_status = 'completed', transaction_id = ? WHERE order_id = ?");
        $stmt->execute([$transaction_id, $order_id]);
        
        // Add status history
        $stmt = $db->prepare("INSERT INTO order_status_history (order_id, status, notes) VALUES (?, 'confirmed', 'Payment received successfully')");
        $stmt->execute([$order_id]);
        
        // Update order status
        $stmt = $db->prepare("UPDATE orders SET order_status = 'confirmed' WHERE order_id = ?");
        $stmt->execute([$order_id]);
    }
}

$page_title = 'Payment Successful';
include 'includes/header.php';
?>

<section class="payment-result">
    <div class="container">
        <div class="result-card success">
            <i class="fas fa-check-circle"></i>
            <h1>Payment Successful!</h1>
            <p>Your payment has been received and your order is confirmed.</p>
            <?php if ($transaction_id): ?>
            <p class="transaction-id">Transaction ID: <strong><?php echo htmlspecialchars($transaction_id); ?></strong></p>
            <?php endif; ?>
            <div class="result-actions">
                <a href="orders.php" class="btn btn-primary">View My Orders</a>
                <a href="products.php" class="btn btn-outline">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<style>
.payment-result {
    padding: 80px 0;
    min-height: 60vh;
}

.result-card {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 60px 40px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.result-card i {
    font-size: 5rem;
    margin-bottom: 20px;
}

.result-card.success i {
    color: var(--success);
}

.result-card.error i {
    color: var(--error);
}

.result-card h1 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.result-card p {
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.transaction-id {
    background: var(--light-color);
    padding: 15px;
    border-radius: 8px;
    margin: 20px 0;
}

.result-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .result-actions {
        flex-direction: column;
    }
}
</style>

<?php include 'includes/footer.php'; ?>