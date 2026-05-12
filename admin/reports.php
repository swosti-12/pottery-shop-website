<?php
// admin/reports.php
require_once 'auth.php';
requireAdmin();
require_once(__DIR__ . '/includes/admin_header.php');$page_title = 'Dashboard';

$db = Database::getInstance()->getConnection();

// Daily sales - last 14 days
$dailyStmt = $db->prepare("
    SELECT DATE(created_at) as day, COALESCE(SUM(total_amount),0) as total
    FROM orders
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY)
    GROUP BY DATE(created_at)
    ORDER BY day ASC
");
$dailyStmt->execute();
$daily = $dailyStmt->fetchAll();

// Monthly sales - last 12 months
$monthlyStmt = $db->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COALESCE(SUM(total_amount),0) as total
    FROM orders
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
");
$monthlyStmt->execute();
$monthly = $monthlyStmt->fetchAll();

// Top selling products (by quantity) last 90 days
$topSellingStmt = $db->prepare("
    SELECT oi.product_id, oi.product_name, SUM(oi.quantity) as sold
    FROM order_items oi
    JOIN orders o ON o.order_id = oi.order_id
    WHERE o.created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY)
    GROUP BY oi.product_id
    ORDER BY sold DESC
    LIMIT 10
");
$topSellingStmt->execute();
$topSelling = $topSellingStmt->fetchAll();

// Most viewed products (from products_with_ratings)
$mostViewed = $db->query("SELECT product_id, product_name, views_count FROM products_with_ratings ORDER BY views_count DESC LIMIT 10")->fetchAll();

?>
<h1>Reports & Analytics</h1>

<div class="card">
  <h3>Daily Sales (Last 14 days)</h3>
  <canvas id="chartDaily" height="120"></canvas>
</div>

<div class="card">
  <h3>Monthly Sales (Last 12 months)</h3>
  <canvas id="chartMonthly" height="120"></canvas>
</div>

<div class="card">
  <h3>Top Selling Products (90 days)</h3>
  <?php if ($topSelling): ?>
    <table class="admin-table"><tr><th>Product</th><th>Sold</th></tr>
    <?php foreach($topSelling as $t): ?>
      <tr><td><?= htmlspecialchars($t['product_name']) ?></td><td><?= (int)$t['sold'] ?></td></tr>
    <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p>No sales data.</p>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Most Viewed Products</h3>
  <?php if ($mostViewed): ?>
    <table class="admin-table"><tr><th>Product</th><th>Views</th></tr>
    <?php foreach($mostViewed as $m): ?>
      <tr><td><?= htmlspecialchars($m['product_name']) ?></td><td><?= (int)$m['views_count'] ?></td></tr>
    <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p>No view data.</p>
  <?php endif; ?>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // prepare data from PHP
  const dailyLabels = <?= json_encode(array_column($daily, 'day')) ?>;
  const dailyData = <?= json_encode(array_map(function($r){return (float)$r['total'];}, $daily)) ?>;

  const monthlyLabels = <?= json_encode(array_column($monthly, 'month')) ?>;
  const monthlyData = <?= json_encode(array_map(function($r){return (float)$r['total'];}, $monthly)) ?>;

  // Daily chart
  new Chart(document.getElementById('chartDaily'), {
    type: 'line',
    data: {
      labels: dailyLabels,
      datasets: [{
        label: 'Daily Sales (<?= CURRENCY ?>)',
        data: dailyData,
        fill: true,
        borderColor: '<?= '#A0522D' ?>',
        backgroundColor: 'rgba(160,82,45,0.08)',
        tension: 0.2
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: true } }
    }
  });

  // Monthly chart
  new Chart(document.getElementById('chartMonthly'), {
    type: 'bar',
    data: {
      labels: monthlyLabels,
      datasets: [{
        label: 'Monthly Sales (<?= CURRENCY ?>)',
        data: monthlyData,
        backgroundColor: '<?= '#A0522D' ?>'
      }]
    },
    options: { responsive: true }
  });
</script>

<?php 
require_once(__DIR__ . '/includes/admin_footer.php');
 ?>
