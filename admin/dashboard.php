<?php
require_once 'auth.php';
requireAdmin();
require_once(__DIR__ . '/includes/admin_header.php');$page_title = 'Dashboard';

// DB
$db = Database::getInstance()->getConnection();

// Total sales (from orders.total_amount)
$totalSales = $db->query("SELECT COALESCE(SUM(total_amount),0) as total FROM orders")->fetchColumn();

// Orders by status
$statusStmt = $db->query("SELECT order_status, COUNT(*) as cnt FROM orders GROUP BY order_status");
$statusRows = $statusStmt->fetchAll();

// Active products count
$activeProducts = $db->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();

// Low stock (stock_quantity <=5)
$lowStock = $db->query("SELECT product_id, product_name, stock_quantity FROM products WHERE stock_quantity <= 5 ORDER BY stock_quantity ASC LIMIT 10")->fetchAll();

// Top selling products
$topSelling = $db->query("SELECT oi.product_id, oi.product_name, SUM(oi.quantity) as sold FROM order_items oi GROUP BY oi.product_id ORDER BY sold DESC LIMIT 6")->fetchAll();
?>
<h1>Admin Dashboard</h1>

<div class="grid">
  <div class="card stat">
    <h4>Total Sales</h4>
    <div class="stat-value"><?= CURRENCY . number_format($totalSales,2) ?></div>
  </div>

  <div class="card stat">
    <h4>Active Products</h4>
    <div class="stat-value"><?= (int)$activeProducts ?></div>
  </div>

  <div class="card stat">
    <h4>Low Stock Items</h4>
    <div class="stat-value"><?= count($lowStock) ?></div>
  </div>

  <div class="card stat">
    <h4>Orders by Status</h4>
    <ul>
      <?php foreach($statusRows as $s): ?>
        <li><?= htmlspecialchars($s['order_status']) ?> : <?= (int)$s['cnt'] ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<div class="card">
  <h3>Top Selling Products</h3>
  <?php if($topSelling): ?>
    <ol>
    <?php foreach($topSelling as $t): ?>
      <li><?= htmlspecialchars($t['product_name']) ?> — <?= (int)$t['sold'] ?> sold</li>
    <?php endforeach; ?>
    </ol>
  <?php else: ?>
    <p>No sales yet.</p>
  <?php endif; ?>
</div>
<br>
<div class="card">
  <h3>Low Stock Items</h3>
  <?php if($lowStock): ?>
  <table class="admin-table">
    <tr><th>ID</th><th>Name</th><th>Stock</th></tr>
    <?php foreach($lowStock as $p): ?>
      <tr><td><?= $p['product_id'] ?></td><td><?= htmlspecialchars($p['product_name']) ?></td><td><?= (int)$p['stock_quantity'] ?></td></tr>
    <?php endforeach; ?>
  </table>
  <?php else: ?><p>No low stock warnings.</p><?php endif; ?>
</div>

<?php
require_once(__DIR__ . '/includes/admin_footer.php');$page_title = 'Dashboard';
?>
