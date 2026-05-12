<?php
require_once '../config.php';
requireAdmin();

if (isset($_GET['image_id']) && isset($_GET['product_id'])) {
    $image_id = intval($_GET['image_id']);
    $product_id = intval($_GET['product_id']);
    
    $db = Database::getInstance()->getConnection();
    
    // Get image info
    $stmt = $db->prepare("SELECT * FROM product_images WHERE image_id = ?");
    $stmt->execute([$image_id]);
    $image = $stmt->fetch();
    
    if ($image) {
        // Delete file
        $file_path = '../uploads/' . $image['image_url'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        $stmt = $db->prepare("DELETE FROM product_images WHERE image_id = ?");
        $stmt->execute([$image_id]);
        
        setFlashMessage('Image deleted successfully', 'success');
    }
}

redirect('product_form.php?id=' . $product_id);
?>