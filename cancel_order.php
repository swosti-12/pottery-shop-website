<?php
require_once 'config.php';
requireLogin();

$order_id = $_GET['id'] ?? null;

if ($order_id) {
    $db = Database::getInstance()->getConnection();
    
    // Verify ownership and status
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ? AND order_status = 'pending'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if ($order) {
        // Update order status
        $stmt = $db->prepare("UPDATE orders SET order_status = 'cancelled' WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Restore stock
        $stmt = $db->prepare("
            SELECT oi.product_id, oi.quantity 
            FROM order_items oi 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll();
        
        foreach ($items as $item) {
            $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }
        
        // Add to history
        $stmt = $db->prepare("INSERT INTO order_status_history (order_id, status, notes) VALUES (?, 'cancelled', 'Order cancelled by customer')");
        $stmt->execute([$order_id]);
        
        setFlashMessage('Order cancelled successfully', 'success');
    }
}

redirect('orders.php');
?>