<?php
require_once '../config.php';

$db = Database::getInstance()->getConnection();

$data = json_decode(file_get_contents("php://input"), true);
$product_id = $data['product_id'] ?? 0;
$quantity = $data['quantity'] ?? 1;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Please login to add items to cart", "redirect" => "login.php"]);
    exit;
}

if (!$product_id) {
    echo json_encode(["success" => false, "message" => "Invalid product"]);
    exit;
}

// Check if already in cart
$stmt = $db->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$_SESSION['user_id'], $product_id]);
$existing = $stmt->fetch();

if ($existing) {
    // Update quantity
    $newQty = $existing['quantity'] + $quantity;
    $update = $db->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
    $update->execute([$newQty, $existing['cart_id']]);
} else {
    // Insert new
    $insert = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $insert->execute([$_SESSION['user_id'], $product_id, $quantity]);
}

echo json_encode(["success" => true, "message" => "Added to cart"]);