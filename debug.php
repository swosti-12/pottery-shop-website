<?php
require_once 'config.php';
$db = Database::getInstance()->getConnection();

// Check for data
$banners_count = $db->query("SELECT COUNT(*) as count FROM banners WHERE is_active = 1")->fetch()['count'];
$categories_count = $db->query("SELECT COUNT(*) as count FROM categories WHERE is_active = 1")->fetch()['count'];
$products_count = $db->query("SELECT COUNT(*) as count FROM products WHERE is_active = 1")->fetch()['count'];
$featured_count = $db->query("SELECT COUNT(*) as count FROM products WHERE is_featured = 1 AND is_active = 1")->fetch()['count'];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug - Pottery Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        .debug-box {
            background: white;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        h2 { color: #A0522D; }
        .code {
            background: #f9f9f9;
            padding: 10px;
            border-left: 3px solid #A0522D;
            margin: 10px 0;
            font-family: monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        table td:first-child {
            font-weight: bold;
            width: 200px;
        }
    </style>
</head>
<body>
    <h1>🔧 Pottery Shop - Debug Information</h1>
    
    <div class="debug-box">
        <h2>📊 Database Content Check</h2>
        <table>
            <tr>
                <td>Active Banners:</td>
                <td class="<?php echo $banners_count > 0 ? 'success' : 'error'; ?>">
                    <?php echo $banners_count; ?> 
                    <?php echo $banners_count > 0 ? '✓' : '✗ (Add banners in admin panel)'; ?>
                </td>
            </tr>
            <tr>
                <td>Active Categories:</td>
                <td class="<?php echo $categories_count > 0 ? 'success' : 'error'; ?>">
                    <?php echo $categories_count; ?> 
                    <?php echo $categories_count > 0 ? '✓' : '✗ (Add categories in admin panel)'; ?>
                </td>
            </tr>
            <tr>
                <td>Active Products:</td>
                <td class="<?php echo $products_count > 0 ? 'success' : 'error'; ?>">
                    <?php echo $products_count; ?> 
                    <?php echo $products_count > 0 ? '✓' : '✗ (Add products in admin panel)'; ?>
                </td>
            </tr>
            <tr>
                <td>Featured Products:</td>
                <td class="<?php echo $featured_count > 0 ? 'success' : 'warning'; ?>">
                    <?php echo $featured_count; ?> 
                    <?php echo $featured_count > 0 ? '✓' : '⚠ (Mark some products as featured)'; ?>
                </td>
            </tr>
        </table>
    </div>

    <div class="debug-box">
        <h2>📂 File Structure Check</h2>
        <table>
            <tr>
                <td>config.php:</td>
                <td class="<?php echo file_exists('config.php') ? 'success' : 'error'; ?>">
                    <?php echo file_exists('config.php') ? '✓ Exists' : '✗ Missing'; ?>
                </td>
            </tr>
            <tr>
                <td>index.php:</td>
                <td class="<?php echo file_exists('index.php') ? 'success' : 'error'; ?>">
                    <?php echo file_exists('index.php') ? '✓ Exists' : '✗ Missing'; ?>
                </td>
            </tr>
            <tr>
                <td>includes/header.php:</td>
                <td class="<?php echo file_exists('includes/header.php') ? 'success' : 'error'; ?>">
                    <?php echo file_exists('includes/header.php') ? '✓ Exists' : '✗ Missing'; ?>
                </td>
            </tr>
            <tr>
                <td>includes/footer.php:</td>
                <td class="<?php echo file_exists('includes/footer.php') ? 'success' : 'error'; ?>">
                    <?php echo file_exists('includes/footer.php') ? '✓ Exists' : '✗ Missing'; ?>
                </td>
            </tr>
            <tr>
                <td>assets/css/style.css:</td>
                <td class="<?php echo file_exists('assets/css/style.css') ? 'success' : 'error'; ?>">
                    <?php echo file_exists('assets/css/style.css') ? '✓ Exists' : '✗ Missing'; ?>
                </td>
            </tr>
        </table>
    </div>

    <div class="debug-box">
        <h2>🔍 Category Data</h2>
        <?php
        $categories = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order")->fetchAll();
        if (empty($categories)):
        ?>
            <p class="error">✗ No categories found in database!</p>
            <div class="code">
-- Run this SQL to add sample categories:<br><br>
INSERT INTO categories (category_name, category_slug, description, is_active, display_order) VALUES<br>
('Vases', 'vases', 'Handcrafted pottery vases', 1, 1),<br>
('Bowls', 'bowls', 'Traditional and modern bowls', 1, 2),<br>
('Planters', 'planters', 'Beautiful planters', 1, 3),<br>
('Dinnerware', 'dinnerware', 'Plates and serving dishes', 1, 4),<br>
('Decorative', 'decorative', 'Decorative pottery items', 1, 5);
            </div>
        <?php else: ?>
            <p class="success">✓ Found <?php echo count($categories); ?> categories</p>
            <ul>
                <?php foreach ($categories as $cat): ?>
                <li><?php echo htmlspecialchars($cat['category_name']); ?> (slug: <?php echo $cat['category_slug']; ?>)</li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="debug-box">
        <h2>⚙️ Quick Fixes</h2>
        
        <h3>Fix 1: Add CSS to Remove White Space</h3>
        <p>Add this to the TOP of your assets/css/style.css file:</p>
        <div class="code">
* { margin: 0; padding: 0; box-sizing: border-box; }<br>
body { margin: 0; padding: 0; }<br>
.main-content { margin: 0; padding: 0; min-height: 50vh; }<br>
.main-header { margin-bottom: 0; }<br>
.main-nav { margin: 0; padding: 0; }<br>
section { margin: 0; }<br>
.hero-slider { margin: 0; padding: 0; }
        </div>

        <h3>Fix 2: Check Browser Console</h3>
        <p>Press F12 in your browser and check for:</p>
        <ul>
            <li>JavaScript errors (Console tab)</li>
            <li>Failed CSS loading (Network tab)</li>
            <li>Missing image files</li>
        </ul>

        <h3>Fix 3: Clear Cache</h3>
        <p>Press <strong>Ctrl + Shift + R</strong> (Windows) or <strong>Cmd + Shift + R</strong> (Mac)</p>
    </div>

    <div class="debug-box">
        <h2>🎯 Next Steps</h2>
        <ol>
            <li>If categories = 0, add categories using the SQL above OR via admin panel</li>
            <li>If banners = 0, add at least one banner in admin panel</li>
            <li>If products = 0, add some products in admin panel</li>
            <li>Replace your style.css with the updated version that includes white space fixes</li>
            <li>Clear your browser cache (Ctrl + Shift + R)</li>
            <li>Check that CSS file is loading (view page source, click on style.css link)</li>
        </ol>
    </div>

    <div class="debug-box">
        <h2>🔗 Quick Links</h2>
        <p>
            <a href="index.php" style="margin-right: 15px;">View Homepage</a>
            <a href="admin/dashboard.php" style="margin-right: 15px;">Admin Dashboard</a>
            <a href="products.php">View Products</a>
        </p>
    </div>

    <hr>
    <p style="text-align: center; color: #999; margin-top: 30px;">
        Delete this file (debug.php) after fixing issues
    </p>
</body>
</html>