<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Handle form submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_banner'])) {
    $banner_id = $_POST['banner_id'] ?? null;
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $link_url = sanitize($_POST['link_url']);
    $button_text = sanitize($_POST['button_text']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $image_url = null;
    
    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $image_url = uploadImage($_FILES['image'], 'banners');
        if (!$image_url) {
            setFlashMessage('Failed to upload image', 'error');
        }
    }
    
    try {
        if ($banner_id) {
            // Update existing banner
            if ($image_url) {
                $stmt = $db->prepare("UPDATE banners SET title = ?, subtitle = ?, image_url = ?, link_url = ?, button_text = ?, display_order = ?, is_active = ? WHERE banner_id = ?");
                $stmt->execute([$title, $subtitle, $image_url, $link_url, $button_text, $display_order, $is_active, $banner_id]);
            } else {
                $stmt = $db->prepare("UPDATE banners SET title = ?, subtitle = ?, link_url = ?, button_text = ?, display_order = ?, is_active = ? WHERE banner_id = ?");
                $stmt->execute([$title, $subtitle, $link_url, $button_text, $display_order, $is_active, $banner_id]);
            }
            setFlashMessage('Banner updated successfully', 'success');
        } else {
            // Insert new banner
            if (!$image_url) {
                setFlashMessage('Image is required for new banner', 'error');
            } else {
                $stmt = $db->prepare("INSERT INTO banners (title, subtitle, image_url, link_url, button_text, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $subtitle, $image_url, $link_url, $button_text, $display_order, $is_active]);
                setFlashMessage('Banner added successfully', 'success');
            }
        }
        redirect('banners.php');
    } catch (Exception $e) {
        setFlashMessage('Error: ' . $e->getMessage(), 'error');
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $banner_id = intval($_GET['delete']);
    try {
        // Get image path to delete file
        $stmt = $db->prepare("SELECT image_url FROM banners WHERE banner_id = ?");
        $stmt->execute([$banner_id]);
        $banner = $stmt->fetch();
        
        if ($banner && $banner['image_url']) {
            $file_path = '../uploads/' . $banner['image_url'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        $stmt = $db->prepare("DELETE FROM banners WHERE banner_id = ?");
        $stmt->execute([$banner_id]);
        setFlashMessage('Banner deleted successfully', 'success');
    } catch (Exception $e) {
        setFlashMessage('Error deleting banner', 'error');
    }
    redirect('banners.php');
}

// Handle toggle active
if (isset($_GET['toggle'])) {
    $banner_id = intval($_GET['toggle']);
    $stmt = $db->prepare("UPDATE banners SET is_active = NOT is_active WHERE banner_id = ?");
    $stmt->execute([$banner_id]);
    redirect('banners.php');
}

// Get all banners
$banners = $db->query("SELECT * FROM banners ORDER BY display_order, banner_id DESC")->fetchAll();

// Get banner for editing
$edit_banner = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM banners WHERE banner_id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_banner = $stmt->fetch();
}

$page_title = 'Banner Management';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h1>Homepage Banners</h1>
        <p>Manage homepage banner slideshow</p>
    </div>

    <div class="grid-layout">
        <!-- Add/Edit Form -->
        <div class="card form-section">
            <div class="card-header">
                <h3><?php echo $edit_banner ? 'Edit Banner' : 'Add New Banner'; ?></h3>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="banner-form">
                    <?php if ($edit_banner): ?>
                    <input type="hidden" name="banner_id" value="<?php echo $edit_banner['banner_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-input" required 
                               value="<?php echo htmlspecialchars($edit_banner['title'] ?? ''); ?>"
                               placeholder="e.g., Handcrafted Pottery Collection">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Subtitle</label>
                        <textarea name="subtitle" class="form-textarea" rows="2" 
                                  placeholder="Short description..."><?php echo htmlspecialchars($edit_banner['subtitle'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Banner Image *</label>
                        <div class="file-upload">
                            <input type="file" name="image" class="form-input" accept="image/*" <?php echo !$edit_banner ? 'required' : ''; ?>>
                            <small class="form-hint">1920x600px recommended • JPG, PNG, WEBP</small>
                        </div>
                        <?php if ($edit_banner && $edit_banner['image_url']): ?>
                        <div class="current-image">
                            <img src="<?php echo UPLOAD_URL . $banner['image_url']; ?>" 
                                 alt="Current banner image">
                            <span class="image-note">Current image</span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Link URL</label>
                            <input type="text" name="link_url" class="form-input"
                                   value="<?php echo htmlspecialchars($edit_banner['link_url'] ?? 'products.php'); ?>"
                                   placeholder="products.php">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Button Text</label>
                            <input type="text" name="button_text" class="form-input"
                                   value="<?php echo htmlspecialchars($edit_banner['button_text'] ?? 'Shop Now'); ?>"
                                   placeholder="Shop Now">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Display Order</label>
                            <input type="number" name="display_order" class="form-input"
                                   value="<?php echo $edit_banner['display_order'] ?? 0; ?>" min="0">
                            <small class="form-hint">Lower numbers appear first</small>
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" 
                                       <?php echo ($edit_banner['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                <span class="checkmark"></span>
                                Active (Show on homepage)
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_banner" class="btn btn-primary btn-large">
                            <i class="fas fa-save"></i> 
                            <?php echo $edit_banner ? 'Update Banner' : 'Add Banner'; ?>
                        </button>
                        <?php if ($edit_banner): ?>
                        <a href="banners.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Banners List -->
        <div class="card list-section">
            <div class="card-header">
                <h3>All Banners</h3>
                <span class="badge"><?php echo count($banners); ?></span>
            </div>
            <div class="card-body">
                <?php if (empty($banners)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <h4>No banners yet</h4>
                        <p>Add your first banner to display on homepage</p>
                    </div>
                <?php else: ?>
                    <div class="banners-list">
                        <?php foreach ($banners as $banner): ?>
                        <div class="banner-card <?php echo !$banner['is_active'] ? 'inactive' : ''; ?>">
                            <div class="banner-preview">
                                <img src="<?php echo UPLOAD_URL . $banner['image_url']; ?>" 
                                     alt="<?php echo htmlspecialchars($banner['title']); ?>">
                                <?php if (!$banner['is_active']): ?>
                                <div class="status-badge inactive">Inactive</div>
                                <?php else: ?>
                                <div class="status-badge active">Active</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="banner-content">
                                <h4 class="banner-title"><?php echo htmlspecialchars($banner['title']); ?></h4>
                                <p class="banner-subtitle"><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                                
                                <div class="banner-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-sort-numeric-down"></i>
                                        Order: <?php echo $banner['display_order']; ?>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-link"></i>
                                        <?php echo $banner['link_url'] ?: 'No link'; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="banner-actions">
                                <div class="action-group">
                                    <a href="?edit=<?php echo $banner['banner_id']; ?>" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?toggle=<?php echo $banner['banner_id']; ?>" class="btn-action btn-toggle" title="Toggle Active">
                                        <i class="fas fa-power-off"></i>
                                    </a>
                                    <a href="?delete=<?php echo $banner['banner_id']; ?>" class="btn-action btn-delete" 
                                       title="Delete" onclick="return confirm('Delete this banner?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.grid-layout {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 2rem;
    align-items: start;
}

@media (max-width: 1200px) {
    .grid-layout {
        grid-template-columns: 1fr;
    }
}

/* Form Styles */
.form-section .card-body {
    padding: 2rem;
}

.banner-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.form-input, .form-textarea {
    padding: 0.75rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    background: #fff;
}

.form-input:focus, .form-textarea:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 80px;
}

.form-hint {
    color: #6c757d;
    font-size: 0.8rem;
    margin-top: 0.25rem;
}

.file-upload {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.current-image {
    margin-top: 1rem;
    text-align: center;
}

.current-image img {
    max-width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e9ecef;
}

.image-note {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.8rem;
    color: #6c757d;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    padding: 1rem 0;
    font-weight: 500;
}

.checkbox-label input[type="checkbox"] {
    display: none;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 4px;
    position: relative;
    transition: all 0.2s ease;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark {
    background: #27ae60;
    border-color: #27ae60;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark::after {
    content: '✓';
    position: absolute;
    color: white;
    font-size: 14px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover {
    background: #2980b9;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1rem;
}

/* List Styles */
.list-section .card-header {
    display: flex;
    align-items: center;
    justify-content: between;
    gap: 1rem;
}

.badge {
    background: #e9ecef;
    color: #6c757d;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.banners-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.banner-card {
    display: grid;
    grid-template-columns: 120px 1fr auto;
    gap: 1.5rem;
    padding: 1.5rem;
    border: 2px solid #f8f9fa;
    border-radius: 12px;
    background: #fff;
    transition: all 0.2s ease;
    align-items: center;
}

.banner-card:hover {
    border-color: #3498db;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.banner-card.inactive {
    opacity: 0.7;
    background: #f8f9fa;
}

.banner-preview {
    position: relative;
    width: 120px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
}

.banner-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.status-badge {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.active {
    background: #27ae60;
    color: white;
}

.status-badge.inactive {
    background: #e74c3c;
    color: white;
}

.banner-content {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.banner-title {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
}

.banner-subtitle {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
    line-height: 1.4;
}

.banner-meta {
    display: flex;
    gap: 1rem;
    margin-top: 0.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    color: #6c757d;
}

.meta-item i {
    width: 12px;
    color: #95a5a6;
}

.banner-actions {
    display: flex;
    align-items: center;
}

.action-group {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
}

.btn-edit {
    background: #3498db;
}

.btn-edit:hover {
    background: #2980b9;
    transform: translateY(-1px);
}

.btn-toggle {
    background: #f39c12;
}

.btn-toggle:hover {
    background: #e67e22;
    transform: translateY(-1px);
}

.btn-delete {
    background: #e74c3c;
}

.btn-delete:hover {
    background: #c0392b;
    transform: translateY(-1px);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #6c757d;
}

.empty-icon {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 1rem;
}

.empty-state h4 {
    margin: 0 0 0.5rem 0;
    color: #6c757d;
}

.empty-state p {
    margin: 0;
    font-size: 0.9rem;
}
</style>

<?php include 'includes/admin_footer.php'; ?>