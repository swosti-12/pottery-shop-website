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

if (!$cart_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Verify the cart item belongs to the current user
    $stmt = $db->prepare("SELECT * FROM cart WHERE cart_id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $_SESSION['user_id']]);
    $cart_item = $stmt->fetch();
    
    if (!$cart_item) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    // Remove item from cart
    $stmt = $db->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $_SESSION['user_id']]);
    
    // Get remaining cart count and recalculate totals
    $stmt = $db->prepare("SELECT COUNT(*) as cart_count FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetch()['cart_count'];
    
    // Calculate new totals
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
        'cart_count' => $cart_count,
        'subtotal' => '₹' . number_format($subtotal, 2),
        'subtotal_value' => $subtotal,
        'shipping_fee' => $shipping_fee,
        'shipping_fee_formatted' => '₹' . number_format($shipping_fee, 2),
        'total' => '₹' . number_format($total, 2)
    ]);
    
} catch (PDOException $e) {
    error_log("Remove from cart error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>