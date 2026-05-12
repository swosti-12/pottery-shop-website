<?php
require_once '../config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get the raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$cart_id = $data['cart_id'] ?? 0;
$change = $data['change'] ?? 0;

if (!$cart_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Get current quantity and product info
    $stmt = $db->prepare("
        SELECT c.quantity, p.price, p.discount_price, p.stock_quantity 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.cart_id = ? AND c.user_id = ?
    ");
    $stmt->execute([$cart_id, $_SESSION['user_id']]);
    $item = $stmt->fetch();
    
    if (!$item) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    $new_quantity = $item['quantity'] + $change;
    
    // Validate quantity
    if ($new_quantity < 1) {
        echo json_encode(['success' => false, 'message' => 'Quantity cannot be less than 1']);
        exit;
    }
    
    if ($new_quantity > $item['stock_quantity']) {
        echo json_encode(['success' => false, 'message' => 'Only ' . $item['stock_quantity'] . ' items available in stock']);
        exit;
    }
    
    // Update quantity
    $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?");
    $stmt->execute([$new_quantity, $cart_id, $_SESSION['user_id']]);
    
    // Calculate new prices
    $price = $item['discount_price'] ?: $item['price'];
    $item_total = $price * $new_quantity;
    
    // Recalculate cart totals
    $stmt = $db->prepare("
        SELECT SUM(COALESCE(p.discount_price, p.price) * c.quantity) as subtotal
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_total = $stmt->fetch();
    
    $subtotal = $cart_total['subtotal'] ?? 0;
    $shipping_fee = $subtotal >= 5000 ? 0 : 150;
    $total = $subtotal + $shipping_fee;
    
    echo json_encode([
        'success' => true,
        'new_quantity' => $new_quantity,
        'item_total' => '₹' . number_format($item_total, 2),
        'subtotal' => '₹' . number_format($subtotal, 2),
        'subtotal_value' => $subtotal,
        'shipping_fee' => $shipping_fee,
        'shipping_fee_formatted' => '₹' . number_format($shipping_fee, 2),
        'total' => '₹' . number_format($total, 2),
        'max_quantity' => $item['stock_quantity']
    ]);
    
} catch (PDOException $e) {
    error_log("Update cart error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>