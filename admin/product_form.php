<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Define the missing functions
function setPrimaryImage($product_id, $image_id) {
    $db = Database::getInstance()->getConnection();
    
    // Remove primary from all images of this product
    $stmt = $db->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?");
    $stmt->execute([$product_id]);
    
    // Set the selected image as primary
    $stmt = $db->prepare("UPDATE product_images SET is_primary = 1 WHERE image_id = ? AND product_id = ?");
    $stmt->execute([$image_id, $product_id]);
}

function createSlug($text) {
    // Replace non-letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // Transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // Trim
    $text = trim($text, '-');
    // Remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // Lowercase
    $text = strtolower($text);
    
    if (empty($text)) {
        return 'n-a';
    }
    
    return $text;
}

$product = null;
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$images = [];

if ($product_id) {
    // Get product data
    $stmt = $db->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        setFlashMessage('Product not found', 'error');
        redirect('products.php');
    }
    
    // Get existing images
    $stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, display_order ASC");
    $stmt->execute([$product_id]);
    $images = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = sanitize($_POST['product_name']);
    $sku = sanitize($_POST['sku']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $discount_price = !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null;
    $stock_quantity = intval($_POST['stock_quantity']);
    $category_id = intval($_POST['category_id']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    try {
        $db->beginTransaction();
        
        if ($product_id) {
            // Update existing product
            $stmt = $db->prepare("UPDATE products SET product_name = ?, sku = ?, description = ?, price = ?, discount_price = ?, stock_quantity = ?, category_id = ?, is_active = ?, is_featured = ?, updated_at = NOW() WHERE product_id = ?");
            $stmt->execute([$product_name, $sku, $description, $price, $discount_price, $stock_quantity, $category_id, $is_active, $is_featured, $product_id]);
        } else {
            // Insert new product
            $slug = createSlug($product_name);
            $stmt = $db->prepare("INSERT INTO products (product_name, product_slug, sku, description, price, discount_price, stock_quantity, category_id, is_active, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$product_name, $slug, $sku, $description, $price, $discount_price, $stock_quantity, $category_id, $is_active, $is_featured]);
            $product_id = $db->lastInsertId();
        }
        
        // Handle primary image selection
        if (isset($_POST['primary_image'])) {
            setPrimaryImage($product_id, intval($_POST['primary_image']));
        }
        
        $db->commit();
        setFlashMessage('Product ' . ($product_id ? 'updated' : 'created') . ' successfully', 'success');
        redirect('products.php');
        
    } catch (Exception $e) {
        $db->rollBack();
        setFlashMessage('Error saving product: ' . $e->getMessage(), 'error');
    }
}

// Get categories
$categories = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY category_name")->fetchAll();

$page_title = $product_id ? 'Edit Product' : 'Add New Product';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h2><?php echo $product_id ? 'Edit Product' : 'Add New Product'; ?></h2>
        <a href="products.php" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="card">
        <div class="form-grid">
            <!-- Basic Information -->
            <div class="form-section">
                <h3>Basic Information</h3>
                
                <div class="form-group">
                    <label for="product_name">Product Name *</label>
                    <input type="text" id="product_name" name="product_name" 
                           value="<?php echo $product ? htmlspecialchars($product['product_name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="sku">SKU *</label>
                    <input type="text" id="sku" name="sku" 
                           value="<?php echo $product ? htmlspecialchars($product['sku']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5"><?php echo $product ? htmlspecialchars($product['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['category_id']; ?>" 
                                <?php echo ($product && $product['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Pricing & Stock -->
            <div class="form-section">
                <h3>Pricing & Stock</h3>
                
                <div class="form-group">
                    <label for="price">Price *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0"
                           value="<?php echo $product ? $product['price'] : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="discount_price">Discount Price</label>
                    <input type="number" id="discount_price" name="discount_price" step="0.01" min="0"
                           value="<?php echo $product ? $product['discount_price'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="stock_quantity">Stock Quantity *</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" min="0"
                           value="<?php echo $product ? $product['stock_quantity'] : '0'; ?>" required>
                </div>
            </div>

            <!-- Images -->
            <div class="form-section">
                <h3>Product Images</h3>
                
                <!-- Image Upload Area -->
                <div class="form-group">
                    <label for="images">Upload Images</label>
                    <div class="upload-area" id="uploadArea">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Drag & drop images here or click to browse</p>
                        <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
                        <button type="button" class="btn btn-outline" onclick="document.getElementById('images').click()">
                            Select Images
                        </button>
                    </div>
                    <small class="help-text">Maximum 5MB per image. Allowed formats: JPEG, PNG, GIF, WebP</small>
                    <div id="uploadProgress" style="display: none; margin-top: 10px;">
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                        <span class="progress-text">Uploading...</span>
                    </div>
                </div>
                
                <!-- Existing Images -->
                <?php if (!empty($images)): ?>
                <div class="existing-images">
                    <h4>Existing Images</h4>
                    <div class="image-grid" id="imageGrid">
                        <?php foreach ($images as $image): ?>
                        <div class="image-item" data-image-id="<?php echo $image['image_id']; ?>">
                            <img src="<?php echo UPLOAD_URL . $image['image_url']; ?>" 
                                 alt="Product Image" 
                                 onerror="this.src='../assets/images/placeholder.jpg'">
                            <div class="image-actions">
                                <label class="radio-label">
                                    <input type="radio" name="primary_image" value="<?php echo $image['image_id']; ?>" 
                                           <?php echo $image['is_primary'] ? 'checked' : ''; ?>>
                                    <span>Primary</span>
                                </label>
                                <a href="delete_image.php?image_id=<?php echo $image['image_id']; ?>&product_id=<?php echo $product_id; ?>" 
                                   class="btn-icon btn-danger" 
                                   onclick="return confirm('Delete this image?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Status -->
            <div class="form-section">
                <h3>Status</h3>
                
                <div class="form-group checkbox-group">
                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" 
                               <?php echo (!$product || $product['is_active']) ? 'checked' : ''; ?>>
                        <span>Active</span>
                    </label>
                </div>
                
                <div class="form-group checkbox-group">
                    <label class="checkbox">
                        <input type="checkbox" name="is_featured" value="1" 
                               <?php echo ($product && $product['is_featured']) ? 'checked' : ''; ?>>
                        <span>Featured Product</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i>
                <?php echo $product_id ? 'Update Product' : 'Create Product'; ?>
            </button>
            <a href="products.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<style>
.admin-page {
    max-width: 1400px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin: 0 0 5px 0;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.form-section {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #eee;
}

.form-section h3 {
    margin-bottom: 20px;
    color: var(--primary-color);
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--dark-color);
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--primary-color);
    outline: none;
}

.checkbox-group {
    margin-bottom: 15px;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.checkbox input {
    width: auto;
}

.upload-area {
    border: 2px dashed #ddd;
    border-radius: 8px;
    padding: 40px 20px;
    text-align: center;
    background: #fafafa;
    cursor: pointer;
    transition: all 0.3s;
}

.upload-area:hover,
.upload-area.drag-over {
    border-color: var(--primary-color);
    background: #f0f8ff;
}

.upload-area i {
    font-size: 2rem;
    color: #999;
    margin-bottom: 10px;
}

.upload-area p {
    color: #666;
    margin-bottom: 15px;
}

.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.image-item {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    text-align: center;
    background: white;
}

.image-item img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 5px;
}

.image-actions {
    margin-top: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.radio-label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.85rem;
}

.btn-icon {
    padding: 5px;
    border: none;
    background: none;
    cursor: pointer;
    border-radius: 3px;
    color: #666;
    text-decoration: none;
}

.btn-danger {
    color: #dc3545;
}

.btn-danger:hover {
    color: #c82333;
}

.help-text {
    color: #666;
    font-size: 0.85rem;
    margin-top: 5px;
    display: block;
}

.progress-bar {
    width: 100%;
    height: 6px;
    background: #f0f0f0;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--primary-color);
    width: 0%;
    transition: width 0.3s;
}

.progress-text {
    font-size: 0.85rem;
    color: #666;
    margin-top: 5px;
    display: block;
}

.form-actions {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
    text-align: right;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
}

.btn-outline {
    background: transparent;
    color: var(--primary-color);
    border: 1px solid var(--primary-color);
}

.btn-outline:hover {
    background: var(--primary-color);
    color: white;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('images');
    const uploadArea = document.getElementById('uploadArea');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressFill = document.querySelector('.progress-fill');
    const progressText = document.querySelector('.progress-text');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    if (imageInput && uploadArea) {
        // Click to select files
        uploadArea.addEventListener('click', function(e) {
            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'BUTTON') {
                imageInput.click();
            }
        });
        
        // File selection
        imageInput.addEventListener('change', function(e) {
            if (this.files.length > 0) {
                uploadImages(this.files);
            }
        });
        
        // Drag and drop
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('drag-over');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                uploadImages(files);
            }
        });
    }
    
    function uploadImages(files) {
        const productId = <?php echo $product_id ?: 'null'; ?>;
        if (!productId) {
            alert('Please save the product first before uploading images.');
            imageInput.value = '';
            return;
        }
        
        const formData = new FormData();
        formData.append('product_id', productId);
        
        for (let i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }
        
        // Show progress and disable form submission
        uploadProgress.style.display = 'block';
        progressFill.style.width = '0%';
        progressText.textContent = 'Uploading...';
        if (submitBtn) submitBtn.disabled = true;
        
        fetch('upload_image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                progressFill.style.width = '100%';
                progressText.textContent = 'Upload complete! Reloading...';
                
                // Reload page after short delay to show new images
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                uploadProgress.style.display = 'none';
                alert('Upload failed: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            uploadProgress.style.display = 'none';
            alert('Upload failed. Please try again.');
        })
        .finally(() => {
            // Clear file input and re-enable form submission
            imageInput.value = '';
            if (submitBtn) submitBtn.disabled = false;
        });
    }
    
    // Auto-generate SKU if empty when product name changes
    const productNameInput = document.getElementById('product_name');
    const skuInput = document.getElementById('sku');
    
    if (productNameInput && skuInput) {
        productNameInput.addEventListener('blur', function() {
            if (!skuInput.value && this.value) {
                // Generate simple SKU from product name
                const sku = this.value
                    .toUpperCase()
                    .replace(/[^A-Z0-9]/g, '')
                    .substring(0, 10) + '-' + Math.random().toString(36).substring(2, 6).toUpperCase();
                skuInput.value = sku;
            }
        });
    }
});
</script>

<?php include 'includes/admin_footer.php'; ?>