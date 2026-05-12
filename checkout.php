<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Get cart items
$stmt = $db->prepare("
    SELECT c.*, p.product_name, p.price, p.discount_price, p.stock_quantity
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = ? AND p.is_active = 1
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    redirect('cart.php');
}

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
}
$shipping = $subtotal >= 5000 ? 0 : 150;
$total = $subtotal + $shipping;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitize($_POST['address']);
    $shipping_city = sanitize($_POST['city']);
    $shipping_postal = sanitize($_POST['postal_code']);
    $shipping_phone = sanitize($_POST['phone']);
    $payment_method = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Validate stock
    $stock_error = false;
    foreach ($cart_items as $item) {
        if ($item['quantity'] > $item['stock_quantity']) {
            $stock_error = true;
            break;
        }
    }
    
    if ($stock_error) {
        setFlashMessage('Some items are out of stock', 'error');
    } else {
        try {
            $db->beginTransaction();
            
            // Create order
            $order_number = generateOrderNumber();
            $stmt = $db->prepare("
                INSERT INTO orders (user_id, order_number, total_amount, payment_method, 
                                    shipping_address, shipping_city, shipping_postal_code, 
                                    shipping_phone, notes, order_status, payment_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')
            ");
            $stmt->execute([
                $_SESSION['user_id'], $order_number, $total, $payment_method,
                $shipping_address, $shipping_city, $shipping_postal, $shipping_phone, $notes
            ]);
            $order_id = $db->lastInsertId();
            
            // Add order items and update stock
            foreach ($cart_items as $item) {
                $price = $item['discount_price'] ?: $item['price'];
                $subtotal_item = $price * $item['quantity'];
                
                $stmt = $db->prepare("
                    INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, subtotal)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $order_id, $item['product_id'], $item['product_name'],
                    $item['quantity'], $price, $subtotal_item
                ]);
                
                // Update stock
                $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Clear cart
            $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            
            // Add status history
            $stmt = $db->prepare("INSERT INTO order_status_history (order_id, status, notes) VALUES (?, 'pending', 'Order placed')");
            $stmt->execute([$order_id]);
            
            $db->commit();
            
            // Redirect based on payment method
            if ($payment_method === 'cod') {
                setFlashMessage('Order placed successfully!', 'success');
                redirect('orders.php');
            } elseif ($payment_method === 'esewa') {
                // Redirect to eSewa
                $esewa_url = "https://esewa.com.np/epay/main";
                echo "<form id='esewaForm' action='$esewa_url' method='POST'>
                    <input type='hidden' name='amt' value='$total'>
                    <input type='hidden' name='psc' value='0'>
                    <input type='hidden' name='pdc' value='0'>
                    <input type='hidden' name='txAmt' value='0'>
                    <input type='hidden' name='tAmt' value='$total'>
                    <input type='hidden' name='pid' value='$order_number'>
                    <input type='hidden' name='scd' value='" . ESEWA_MERCHANT_ID . "'>
                    <input type='hidden' name='su' value='" . ESEWA_SUCCESS_URL . "?oid=$order_id'>
                    <input type='hidden' name='fu' value='" . ESEWA_FAILURE_URL . "?oid=$order_id'>
                </form>
                <script>document.getElementById('esewaForm').submit();</script>";
                exit;
            } elseif ($payment_method === 'khalti') {
                $_SESSION['pending_order_id'] = $order_id;
                $_SESSION['pending_order_amount'] = $total;
                redirect('khalti_payment.php');
            }
            
        } catch (Exception $e) {
            $db->rollBack();
            setFlashMessage('Order failed. Please try again.', 'error');
        }
    }
}

// Get user info
$stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$page_title = 'Checkout';
include 'includes/header.php';
?>

<section class="checkout-page">
    <div class="container">
        <h1>Checkout</h1>
        
        <form method="POST" class="checkout-form">
            <div class="checkout-layout">
                <div class="checkout-main">
                    <div class="checkout-section">
                        <h2>Shipping Information</h2>
                        <div class="form-grid">
                            <div class="form-group full">
                                <label>Full Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                            </div>
                            <div class="form-group full">
                                <label>Phone Number *</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>
                            <div class="form-group full">
                                <label>Address *</label>
                                <textarea name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Postal Code</label>
                                <input type="text" name="postal_code" value="<?php echo htmlspecialchars($user['postal_code']); ?>">
                            </div>
                            <div class="form-group full">
                                <label>Order Notes (Optional)</label>
                                <textarea name="notes" rows="3" placeholder="Special instructions for delivery"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="checkout-section">
                        <h2>Payment Method</h2>
                        <div class="payment-methods">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="cod" checked>
                                <div class="payment-card">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Cash on Delivery</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="esewa">
                                <div class="payment-card">
                                    <i class="fas fa-wallet"></i>
                                    <span>eSewa</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="khalti">
                                <div class="payment-card">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Khalti</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="checkout-sidebar">
                    <div class="order-summary">
                        <h2>Order Summary</h2>
                        <div class="summary-items">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="summary-item">
                                <span><?php echo htmlspecialchars($item['product_name']); ?> x<?php echo $item['quantity']; ?></span>
                                <span><?php echo formatPrice(($item['discount_price'] ?: $item['price']) * $item['quantity']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="summary-totals">
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span><?php echo formatPrice($total); ?></span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Place Order</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<style>
.checkout-page {
    padding: 40px 0;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
    margin-top: 30px;
}

.checkout-section {
    background: white;
    padding: 25px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.checkout-section h2 {
    color: var(--primary-color);
    margin-bottom: 20px;
    font-size: 1.3rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 5px;
    font-weight: 600;
    color: var(--text-color);
}

.form-group input,
.form-group textarea {
    padding: 10px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    font-family: inherit;
    font-size: 1rem;
}

.payment-methods {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.payment-option {
    cursor: pointer;
}

.payment-option input {
    display: none;
}

.payment-card {
    border: 2px solid var(--border-color);
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    transition: all 0.3s;
}

.payment-card i {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 10px;
    display: block;
}

.payment-option input:checked + .payment-card {
    border-color: var(--primary-color);
    background-color: var(--light-color);
}

.order-summary {
    background: white;
    padding: 25px;
    border-radius: 8px;
    position: sticky;
    top: 100px;
}

.summary-items {
    margin: 20px 0;
    max-height: 300px;
    overflow-y: auto;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--border-color);
    font-size: 0.9rem;
}

.summary-totals {
    margin-top: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.summary-row.total {
    border-top: 2px solid var(--border-color);
    padding-top: 15px;
    margin-top: 15px;
    font-size: 1.3rem;
    font-weight: bold;
    color: var(--primary-color);
}

@media (max-width: 768px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
    .payment-methods {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>