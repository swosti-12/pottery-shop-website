<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Handle toggle active
if (isset($_GET['toggle'])) {
    $stmt = $db->prepare("UPDATE users SET is_active = NOT is_active WHERE user_id = ?");
    $stmt->execute([$_GET['toggle']]);
    redirect('users.php');
}

// Get users
$users = $db->query("
    SELECT u.*, COUNT(DISTINCT o.order_id) as order_count, COALESCE(SUM(o.total_amount), 0) as total_spent
    FROM users u
    LEFT JOIN orders o ON u.user_id = o.user_id
    GROUP BY u.user_id
    ORDER BY u.created_at DESC
")->fetchAll();

$page_title = 'Users Management';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h2>Users</h2>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Type</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Joined</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td><?php echo ucfirst($user['user_type']); ?></td>
                    <td><?php echo $user['order_count']; ?></td>
                    <td><?php echo formatPrice($user['total_spent']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <?php if ($user['is_active']): ?>
                        <span class="status-badge status-delivered">Active</span>
                        <?php else: ?>
                        <span class="status-badge status-cancelled">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?toggle=<?php echo $user['user_id']; ?>" class="btn-icon" title="Toggle Status">
                            <i class="fas fa-toggle-on"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>