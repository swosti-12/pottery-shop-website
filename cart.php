<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Get cart items
$stmt = $db->prepare("
    SELECT c.*, p.product_name, p.product_slug, p.price, p.discount_price, 
           p.stock_quantity, pi.image_url
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

$subtotal = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
}

$shipping = $subtotal >= 5000 ? 0 : 150;
$total = $subtotal + $shipping;

$page_title = 'Shopping Cart';
include 'includes/header.php';
?>

<section class="cart-page">
    <div class="container">
        <h1>Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your cart is empty</h2>
            <p>Add some beautiful pottery to your cart!</p>
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
        </div>
        <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item" id="cart-item-<?php echo $item['cart_id']; ?>">
                    <img src="<?php echo $item['image_url'] ? UPLOAD_URL . htmlspecialchars($item['image_url']) : 'assets/images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                    
                    <div class="item-details">
                        <h3><a href="product.php?slug=<?php echo urlencode($item['product_slug']); ?>"><?php echo htmlspecialchars($item['product_name']); ?></a></h3>
                        <p class="item-price"><?php echo formatPrice($item['discount_price'] ?: $item['price']); ?></p>
                    </div>
                    
                    <div class="item-quantity">
                        <button type="button" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, -1)">-</button>
                        <input type="number" id="quantity-<?php echo $item['cart_id']; ?>" value="<?php echo $item['quantity']; ?>" readonly>
                        <button type="button" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 1)">+</button>
                    </div>
                    
                    <div class="item-total" id="total-<?php echo $item['cart_id']; ?>">
                        <?php echo formatPrice(($item['discount_price'] ?: $item['price']) * $item['quantity']); ?>
                    </div>
                    
                    <button class="remove-btn" onclick="removeItem(<?php echo $item['cart_id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <h2>Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="summary-subtotal"><?php echo formatPrice($subtotal); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span id="summary-shipping"><?php echo $shipping > 0 ? formatPrice($shipping) : 'FREE'; ?></span>
                </div>
                <?php if ($subtotal < 5000): ?>
                <p class="shipping-note">Add <?php echo formatPrice(5000 - $subtotal); ?> more for FREE shipping!</p>
                <?php endif; ?>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span id="summary-total"><?php echo formatPrice($total); ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                <a href="products.php" class="btn btn-outline btn-block">Continue Shopping</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Notification -->
<div id="notification" style="display: none; position: fixed; top: 20px; right: 20px; padding: 15px; border-radius: 5px; color: white; z-index: 1000;"></div>

<style>
.cart-page {
    padding: 40px 0;
    min-height: 60vh;
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
}
.empty-cart i {
    font-size: 5rem;
    color: #ddd;
    margin-bottom: 20px;
}

.cart-layout {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
}

.cart-item {
    display: grid;
    grid-template-columns: 100px 1fr auto auto auto;
    gap: 20px;
    align-items: center;
    background: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.cart-item img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 5px;
}

.item-details h3 {
    margin-bottom: 10px;
}
.item-details a {
    color: #007bff;
    text-decoration: none;
}

.item-quantity {
    display: flex;
    align-items: center;
}
.item-quantity button {
    width: 35px;
    height: 35px;
    border: 1px solid #ddd;
    background: white;
    cursor: pointer;
}
.item-quantity input {
    width: 50px;
    height: 35px;
    text-align: center;
    border: 1px solid #ddd;
    border-left: none;
    border-right: none;
}

.item-total {
    font-size: 1.2rem;
    font-weight: bold;
    color: #28a745;
}

.remove-btn {
    background: none;
    border: none;
    color: #dc3545;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 5px;
}

.cart-summary {
    background: white;
    padding: 25px;
    border-radius: 8px;
    height: fit-content;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    font-size: 1rem;
}

.summary-row.total {
    border-top: 2px solid #ddd;
    padding-top: 15px;
    margin-top: 15px;
    font-size: 1.3rem;
    font-weight: bold;
    color: #28a745;
}

.shipping-note {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    font-size: 0.9rem;
    margin: 15px 0;
    color: #6c757d;
}

.btn-block {
    width: 100%;
    margin-top: 10px;
}

@media (max-width: 768px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }
    .cart-item {
        grid-template-columns: 80px 1fr;
        gap: 10px;
    }
    .item-quantity, .item-total {
        grid-column: 2;
    }
}
</style>

<script>
// Simple notification system
function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    notification.textContent = message;
    notification.style.display = 'block';
    notification.style.background = type === 'success' ? '#28a745' : '#dc3545';
    
    setTimeout(() => {
        notification.style.display = 'none';
    }, 3000);
}

// Update quantity function
function updateQuantity(cartId, change) {
    console.log('Updating quantity for cart item:', cartId, 'change:', change);
    
    fetch('ajax/update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            cart_id: cartId,
            change: change
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Update the UI
            document.getElementById(`quantity-${cartId}`).value = data.new_quantity;
            document.getElementById(`total-${cartId}`).textContent = data.item_total;
            document.getElementById('summary-subtotal').textContent = data.subtotal;
            document.getElementById('summary-shipping').textContent = data.shipping_fee > 0 ? data.shipping_fee_formatted : 'FREE';
            document.getElementById('summary-total').textContent = data.total;
            
            showNotification('Cart updated successfully', 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating cart. Please try again.', 'error');
    });
}

// Remove item function
function removeItem(cartId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    console.log('Removing cart item:', cartId);
    
    fetch('ajax/remove_from_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            cart_id: cartId
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Remove the item from UI
            const cartItem = document.getElementById(`cart-item-${cartId}`);
            cartItem.style.opacity = '0.5';
            
            setTimeout(() => {
                if (data.cart_count === 0) {
                    // If cart is empty, reload the page
                    location.reload();
                } else {
                    // Remove the item and update totals
                    cartItem.remove();
                    document.getElementById('summary-subtotal').textContent = data.subtotal;
                    document.getElementById('summary-shipping').textContent = data.shipping_fee > 0 ? data.shipping_fee_formatted : 'FREE';
                    document.getElementById('summary-total').textContent = data.total;
                }
            }, 500);
            
            showNotification('Item removed from cart', 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing item. Please try again.', 'error');
    });
}

// Debug: Check if AJAX endpoints are accessible
document.addEventListener('DOMContentLoaded', function() {
    console.log('Cart page loaded');
    
    // Test if AJAX endpoints exist
    fetch('ajax/update_cart.php')
        .then(response => console.log('Update cart endpoint status:', response.status))
        .catch(err => console.error('Update cart endpoint not found:', err));
        
    fetch('ajax/remove_from_cart.php')
        .then(response => console.log('Remove from cart endpoint status:', response.status))
        .catch(err => console.error('Remove from cart endpoint not found:', err));
});
</script>

<?php include 'includes/footer.php'; ?>