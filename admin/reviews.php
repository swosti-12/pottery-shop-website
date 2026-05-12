<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance()->getConnection();

// Handle approve/reject
if (isset($_GET['approve'])) {
    $stmt = $db->prepare("UPDATE reviews SET is_approved = 1 WHERE review_id = ?");
    $stmt->execute([$_GET['approve']]);
    redirect('reviews.php');
}

if (isset($_GET['reject'])) {
    $stmt = $db->prepare("UPDATE reviews SET is_approved = 0 WHERE review_id = ?");
    $stmt->execute([$_GET['reject']]);
    redirect('reviews.php');
}

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM reviews WHERE review_id = ?");
    $stmt->execute([$_GET['delete']]);
    redirect('reviews.php');
}

// Get reviews
$status = $_GET['status'] ?? '';
$where = $status === 'pending' ? 'WHERE is_approved = 0' : ($status === 'approved' ? 'WHERE is_approved = 1' : '');

$reviews = $db->query("
    SELECT r.*, p.product_name, u.full_name 
    FROM reviews r 
    JOIN products p ON r.product_id = p.product_id 
    JOIN users u ON r.user_id = u.user_id 
    $where
    ORDER BY r.created_at DESC
")->fetchAll();

$page_title = 'Reviews Management';
include 'includes/admin_header.php';
?>

<div class="admin-page">
    <div class="page-header">
        <h2>Reviews</h2>
    </div>

    <div class="card">
        <div class="filter-group">
            <a href="reviews.php" class="btn <?php echo !$status ? 'btn-primary' : 'btn-sm'; ?>">All</a>
            <a href="?status=pending" class="btn <?php echo $status === 'pending' ? 'btn-primary' : 'btn-sm'; ?>">Pending</a>
            <a href="?status=approved" class="btn <?php echo $status === 'approved' ? 'btn-primary' : 'btn-sm'; ?>">Approved</a>
        </div>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $review): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($review['product_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($review['full_name']); ?></td>
                    <td>
                        <span style="color: var(--warning);">
                            <?php echo str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars(substr($review['review_text'], 0, 100)); ?>...</td>
                    <td><?php echo date('M j, Y', strtotime($review['created_at'])); ?></td>
                    <td>
                        <?php if ($review['is_approved']): ?>
                        <span class="status-badge status-delivered">Approved</span>
                        <?php else: ?>
                        <span class="status-badge status-pending">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-10">
                            <?php if (!$review['is_approved']): ?>
                            <a href="?approve=<?php echo $review['review_id']; ?>" class="btn-icon" title="Approve">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php else: ?>
                            <a href="?reject=<?php echo $review['review_id']; ?>" class="btn-icon" title="Unapprove">
                                <i class="fas fa-times"></i>
                            </a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $review['review_id']; ?>" 
                               class="btn-icon" title="Delete"
                               onclick="return confirm('Delete this review?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>