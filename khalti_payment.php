<?php
require_once 'config.php';
requireLogin();

if (!isset($_SESSION['pending_order_id'])) {
    redirect('cart.php');
}

$order_id = $_SESSION['pending_order_id'];
$amount = $_SESSION['pending_order_amount'];

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('cart.php');
}

$page_title = 'Khalti Payment';
include 'includes/header.php';
?>

<section class="payment-page">
    <div class="container">
        <div class="payment-container">
            <h1>Complete Payment</h1>
            <div class="payment-info">
                <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                <p><strong>Amount:</strong> <?php echo formatPrice($amount); ?></p>
            </div>
            <button id="payment-button" class="btn btn-primary btn-block">Pay with Khalti</button>
            <a href="cart.php" class="btn btn-outline btn-block">Cancel</a>
        </div>
    </div>
</section>

<script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>
<script>
var config = {
    "publicKey": "<?php echo KHALTI_PUBLIC_KEY; ?>",
    "productIdentity": "<?php echo $order['order_number']; ?>",
    "productName": "Pottery Order",
    "productUrl": "<?php echo SITE_URL; ?>",
    "paymentPreference": ["KHALTI"],
    "eventHandler": {
        onSuccess(payload) {
            console.log(payload);
            window.location.href = 'payment_success.php?oid=<?php echo $order_id; ?>&txn=' + payload.token;
        },
        onError(error) {
            console.log(error);
            window.location.href = 'payment_failure.php?oid=<?php echo $order_id; ?>';
        },
        onClose() {
            console.log('Payment widget closed');
        }
    }
};

var checkout = new KhaltiCheckout(config);
document.getElementById("payment-button").addEventListener("click", function() {
    checkout.show({amount: <?php echo $amount * 100; ?>}); // Amount in paisa
});
</script>

<style>
.payment-page {
    padding: 60px 0;
    min-height: 60vh;
}

.payment-container {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.payment-info {
    background: var(--light-color);
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0;
}

.payment-info p {
    margin-bottom: 10px;
}
</style>

<?php include 'includes/footer.php'; ?>