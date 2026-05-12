<?php
require_once 'config.php';
requireLogin();

$order_id = $_GET['oid'] ?? null;

if ($order_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("UPDATE orders SET payment_status = 'failed' WHERE order_id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
}

$page_title = 'Payment Failed';
include 'includes/header.php';
?>

<section class="payment-result">
    <div class="container">
        <div class="result-card error">
            <i class="fas fa-times-circle"></i>
            <h1>Payment Failed</h1>
            <p>Unfortunately, your payment could not be processed.</p>
            <p>Please try again or use a different payment method.</p>
            <div class="result-actions">
                <?php if ($order_id): ?>
                <a href="checkout.php?retry=<?php echo $order_id; ?>" class="btn btn-primary">Try Again</a>
                <?php endif; ?>
                <a href="cart.php" class="btn btn-outline">Back to Cart</a>
                <a href="contact.php" class="btn btn-outline">Contact Support</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>