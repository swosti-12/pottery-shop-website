<?php
require_once '../config.php';
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && !empty($_FILES['images'])) {
    $product_id = intval($_POST['product_id']);
    
    try {
        $db = Database::getInstance()->getConnection();
        
        // Verify product exists
        $stmt = $db->prepare("SELECT product_id FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit;
        }
        
        // Handle image upload
        $result = handleImageUpload($product_id, $_FILES['images']);
        
        echo json_encode($result);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

function handleImageUpload($product_id, $files) {
    $db = Database::getInstance()->getConnection();
    $upload_dir = '../uploads/products/';
    $max_file_size = 5 * 1024 * 1024; // 5MB
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    // Create upload directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $uploaded_images = [];
    $errors = [];
    
    // Check if this is the first image for the product
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM product_images WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $image_count = $stmt->fetch()['count'];
    $is_first_image = $image_count == 0;
    
    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] === UPLOAD_ERR_OK) {
            // Validate file type
            $file_type = mime_content_type($files['tmp_name'][$i]);
            if (!in_array($file_type, $allowed_types)) {
                $errors[] = 'Invalid file type: ' . $files['name'][$i] . ' (Allowed: JPEG, PNG, GIF, WebP)';
                continue;
            }
            
            // Validate file size
            if ($files['size'][$i] > $max_file_size) {
                $errors[] = 'File too large: ' . $files['name'][$i] . ' (max 5MB)';
                continue;
            }
            
            // Generate safe filename
            $file_extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
            $file_name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', pathinfo($files['name'][$i], PATHINFO_FILENAME)) . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($files['tmp_name'][$i], $file_path)) {
                // Calculate display order (next available position)
                $display_order = $image_count + $i;
                
                // Insert into database - matches your exact table structure
                $stmt = $db->prepare("INSERT INTO product_images (product_id, image_url, is_primary, display_order) VALUES (?, ?, ?, ?)");
                $is_primary = $is_first_image && $i === 0 ? 1 : 0; // First image becomes primary
                $stmt->execute([$product_id, 'products/' . $file_name, $is_primary, $display_order]);
                $image_id = $db->lastInsertId();
                
                $uploaded_images[] = [
                    'image_id' => $image_id,
                    'image_url' => UPLOAD_URL . 'products/' . $file_name,
                    'is_primary' => $is_primary,
                    'display_order' => $display_order
                ];
            } else {
                $errors[] = 'Failed to upload: ' . $files['name'][$i];
            }
        } elseif ($files['error'][$i] !== UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Upload error for ' . $files['name'][$i] . ': ' . getUploadError($files['error'][$i]);
        }
    }
    
    return [
        'success' => empty($errors) || !empty($uploaded_images),
        'images' => $uploaded_images,
        'message' => empty($errors) ? 'Images uploaded successfully' : 'Upload completed with errors: ' . implode(', ', $errors)
    ];
}

function getUploadError($error_code) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
        UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
        UPLOAD_ERR_PARTIAL => 'File partially uploaded',
        UPLOAD_ERR_NO_FILE => 'No file uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
        UPLOAD_ERR_EXTENSION => 'PHP extension stopped upload'
    ];
    
    return $errors[$error_code] ?? 'Unknown upload error';
}
?>