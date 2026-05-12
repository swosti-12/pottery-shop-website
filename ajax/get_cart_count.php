<?php
require_once '../config.php';

if (!isLoggedIn()) {
    echo json_encode(["count" => 0]);
    exit;
}

$db = Database::getInstance()->getConnection();

$stmt = $db->prepare("SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$row = $stmt->fetch();

echo json_encode(["count" => $row['total'] ?? 0]);
