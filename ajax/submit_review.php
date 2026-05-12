<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to submit a review']);
    exit;
}

$product_id = $_POST['product_id'] ?? 0;
$rating = $_POST['rating'] ?? 0;
$review_text = $_POST['review_text'] ?? '';

// Validation
if ($rating < 1 || $rating > 5 || empty($review_text)) {
    echo json_encode(['success' => false, 'message' => 'Please provide both rating and review text']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("
        INSERT INTO reviews (product_id, user_id, rating, review_text, is_approved, created_at)
        VALUES (?, ?, ?, ?, 0, NOW())
    ");
    $stmt->execute([$product_id, $_SESSION['user_id'], $rating, $review_text]);
    
    echo json_encode(['success' => true, 'message' => 'Review submitted successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error submitting review']);
}
?>