<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'] ?? null;
    $category_name = sanitize($_POST['category_name']);
    $description = sanitize($_POST['description']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $category_slug = generateSlug($category_name);
    $image_url = null;
    
    if (!empty($_FILES['image']['name'])) {
        $image_url = uploadImage($_FILES['image'], 'categories');
    }
    
    if ($category_id) {
        // Update
        if ($image_url) {
            $stmt = $db->prepare("UPDATE categories SET category_name = ?, category_slug = ?, description = ?, image_url = ?, display_order = ?, is_active = ? WHERE category_id = ?");
            $stmt->execute([$category_name, $category_slug, $description, $image_url, $display_order, $is_active, $category_id]);
        } else {
            $stmt = $db->prepare("UPDATE categories SET category_name = ?, category_slug = ?, description = ?, display_order = ?, is_active = ? WHERE category_id = ?");
            $stmt->execute([$category_name, $category_slug, $description, $display_order, $is_active, $category_id]);
        }
        setFlashMessage('Category updated successfully', 'success');
    } else {
        // Insert
        $stmt = $db->prepare("INSERT INTO categories (category_name, category_slug, description, image_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$category_name, $category_slug, $description, $image_url, $display_order, $is_active]);
        setFlashMessage('Category added successfully', 'success');
    }
    redirect('categories.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $category_id = intval($_GET['delete']);
    try {
        $stmt = $db->prepare("DELETE FROM categories WHERE category_id = ?");
        $stmt->execute([$category_id]);
        setFlashMessage('Category deleted successfully', 'success');
    } catch (Exception $e) {
        setFlashMessage('Cannot delete category with products', 'error');
    }
    redirect('categories.php');
}

// Get categories
$categories = $db->query("SELECT * FROM categories ORDER BY display_order, category_name")->fetchAll();

// Check URL parameters to determine if form should be shown
$show_form = false;
$edit_category = null;

if (isset($_GET['new'])) {
    $show_form = true;
} elseif (isset($_GET['edit'])) {
    $show_form = true;
    $stmt = $db->prepare("SELECT * FROM categories WHERE category_id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_category = $stmt->fetch();
}

$page_title = 'Categories Management';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h2>Categories</h2>
    </div>

    <!-- Categories List (Always shown) -->
    <div class="card">
        <div class="card-title">All Categories</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <?php
                $stmt = $db->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
                $stmt->execute([$cat['category_id']]);
                $product_count = $stmt->fetch()['count'];
                ?>
                <tr>
                    <td>
                        <?php if ($cat['image_url']): ?>
                        <img src="<?php echo UPLOAD_URL . $cat['image_url']; ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        <?php else: ?>
                        <div style="width: 50px; height: 50px; background: var(--light-color); border-radius: 5px;"></div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo htmlspecialchars($cat['category_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($cat['category_slug']); ?></td>
                    <td><?php echo $product_count; ?></td>
                    <td><?php echo $cat['display_order']; ?></td>
                    <td>
                        <?php if ($cat['is_active']): ?>
                        <span class="status-badge status-delivered">Active</span>
                        <?php else: ?>
                        <span class="status-badge status-cancelled">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-10">
                            <a href="?edit=<?php echo $cat['category_id']; ?>" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $cat['category_id']; ?>" class="btn-icon" title="Delete"
                               onclick="return confirm('Delete this category?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Create New Category Button -->
        <div class="form-actions" style="margin-top: 20px; text-align: center;">
            <a href="?new=1" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Category
            </a>
        </div>
    </div>

    <!-- Add/Edit Form (ONLY shown when specifically requested) -->
    <?php if ($show_form): ?>
    <div class="card" style="margin-top: 20px;">
        <div class="card-title"><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></div>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_category): ?>
            <input type="hidden" name="category_id" value="<?php echo $edit_category['category_id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Category Name *</label>
                <input type="text" name="category_name" required 
                       value="<?php echo htmlspecialchars($edit_category['category_name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"><?php echo htmlspecialchars($edit_category['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label>Image</label>
                <input type="file" name="image" accept="image/*">
                <?php if ($edit_category && $edit_category['image_url']): ?>
                <img src="<?php echo UPLOAD_URL . $edit_category['image_url']; ?>" 
                     style="max-width: 100px; margin-top: 10px;">
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Display Order</label>
                <input type="number" name="display_order" 
                       value="<?php echo $edit_category['display_order'] ?? 0; ?>">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?php echo ($edit_category['is_active'] ?? 1) ? 'checked' : ''; ?>>
                    Active
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">
                    <?php echo $edit_category ? 'Update' : 'Add'; ?> Category
                </button>
                <a href="categories.php" class="btn btn-sm btn-block">Cancel</a>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

<style>
.admin-page {
    max-width: 1200px;
    margin: 0 auto;
}

.page-header {
    margin-bottom: 30px;
}

.page-header h2 {
    color: var(--primary-color);
    margin: 0;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #eee;
}

.card-title {
    font-size: 1.3rem;
    color: var(--primary-color);
    margin-bottom: 20px;
    font-weight: 600;
}

/* Table Styles */
.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: var(--sidebar-bg);
    color: white;
    padding: 12px;
    text-align: left;
    font-weight: 600;
}

.data-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

.data-table tr:hover {
    background: #f9f9f9;
}

/* Status Badges */
.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

/* Actions */
.d-flex {
    display: flex;
}

.gap-10 {
    gap: 10px;
}

.btn-icon {
    padding: 6px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    color: #666;
}

.btn-icon:hover {
    background: #f5f5f5;
}

/* Form Styles */
.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
}

input, textarea {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
}

input:focus, textarea:focus {
    border-color: var(--primary-color);
    outline: none;
}

.form-actions {
    margin-top: 20px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-sm {
    padding: 8px 16px;
    font-size: 0.9rem;
}

.btn-block {
    width: 100%;
    margin-bottom: 10px;
}

.btn:hover {
    opacity: 0.9;
}

/* Responsive */
@media (max-width: 768px) {
    .card {
        padding: 15px;
    }
    
    .data-table {
        font-size: 0.9rem;
    }
    
    .data-table th,
    .data-table td {
        padding: 8px;
    }
}
</style>

<?php include 'includes/admin_footer.php'; ?>