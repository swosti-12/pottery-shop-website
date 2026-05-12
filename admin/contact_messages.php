<?php
// admin/contact_messages.php
require_once 'auth.php';
requireAdmin();
require_once(__DIR__ . '/includes/admin_header.php');$page_title = 'Dashboard';

$db = Database::getInstance()->getConnection();

// Ensure is_read column exists (safe to run repeatedly)
try {
    $db->exec("ALTER TABLE contact_messages ADD COLUMN IF NOT EXISTS is_read TINYINT(1) NOT NULL DEFAULT 0");
} catch (Exception $e) {
    // Some MySQL versions don't support IF NOT EXISTS for ADD COLUMN;
    // ignore errors here (column probably exists) — it's safe.
}

// Handle actions: delete, mark read/unread
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'delete') {
        $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        setFlashMessage("Message deleted", "success");
        redirect('contact_messages.php');
    }

    if ($action === 'mark_read') {
        $stmt = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
        setFlashMessage("Marked as read", "success");
        redirect('contact_messages.php');
    }

    if ($action === 'mark_unread') {
        $stmt = $db->prepare("UPDATE contact_messages SET is_read = 0 WHERE id = ?");
        $stmt->execute([$id]);
        setFlashMessage("Marked as unread", "success");
        redirect('contact_messages.php');
    }
}

// Search & pagination
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$where = "1=1";
$params = [];

if ($q !== '') {
    $where = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR issue_type LIKE ? OR message LIKE ?)";
    $like = "%$q%";
    $params = [$like, $like, $like, $like, $like];
}

// Total count
$countStmt = $db->prepare("SELECT COUNT(*) FROM contact_messages WHERE $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = (int)ceil($total / $limit);

// Fetch page
$fetchSql = "SELECT * FROM contact_messages WHERE $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$fetchStmt = $db->prepare($fetchSql);
$fetchStmt->execute($params);
$messages = $fetchStmt->fetchAll();

?>
<h1>Contact Messages</h1>

<style>
.btn {
    display: inline-block;
    padding: 8px 16px;
    background: #2c3e50;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.2s ease;
    text-align: center;
}

.btn:hover {
    background: #34495e;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.btn:active {
    transform: translateY(0);
}

.btn-view {
    background: #3498db;
}

.btn-view:hover {
    background: #2980b9;
}

.btn-mark-read {
    background: #27ae60;
}

.btn-mark-read:hover {
    background: #219a52;
}

.btn-mark-unread {
    background: #f39c12;
}

.btn-mark-unread:hover {
    background: #e67e22;
}

.btn-delete {
    background: #e74c3c;
}

.btn-delete:hover {
    background: #c0392b;
}

.btn-reset {
    background: #7f8c8d;
}

.btn-reset:hover {
    background: #636e72;
}

.btn-pagination {
    background: #95a5a6;
    min-width: 36px;
}

.btn-pagination:hover {
    background: #7f8c8d;
}

.search-form {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

.search-input {
    flex: 1;
    min-width: 250px;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #e6e0da;
    font-size: 14px;
    transition: border-color 0.2s ease;
}

.search-input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

.action-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.action-buttons .btn {
    padding: 6px 12px;
    font-size: 13px;
}
</style>

<div class="card">
  <form method="get" class="search-form">
    <input type="text" name="q" placeholder="Search by name, email, issue or message" value="<?= htmlspecialchars($q) ?>" class="search-input">
    <button class="btn" type="submit">Search</button>
    <a class="btn btn-reset" href="contact_messages.php">Reset</a>
  </form>
</div>

<div class="card">
  <table class="admin-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Issue</th>
        <th>Excerpt</th>
        <th>Received</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$messages): ?>
        <tr><td colspan="8">No messages found.</td></tr>
      <?php else: foreach($messages as $m): ?>
      <tr>
        <td><?= $m['id'] ?></td>
        <td><?= htmlspecialchars($m['first_name'].' '.$m['last_name']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['issue_type']) ?></td>
        <td><?= htmlspecialchars(mb_strimwidth($m['message'], 0, 70, '...')) ?></td>
        <td><?= $m['created_at'] ?></td>
        <td><?= $m['is_read'] ? '<span style="color:green">Read</span>' : '<strong>New</strong>' ?></td>
        <td>
          <div class="action-buttons">
            <a href="contact_view.php?id=<?= $m['id'] ?>" class="btn btn-view">View</a>
            <?php if ($m['is_read']): ?>
              <a href="?action=mark_unread&id=<?= $m['id'] ?>" class="btn btn-mark-unread">Mark Unread</a>
            <?php else: ?>
              <a href="?action=mark_read&id=<?= $m['id'] ?>" class="btn btn-mark-read">Mark Read</a>
            <?php endif; ?>
            <a href="?action=delete&id=<?= $m['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete message?')">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>

  <!-- pagination -->
  <div style="margin-top:12px;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
    <?php if ($pages > 1): 
        $baseUrl = 'contact_messages.php?q=' . urlencode($q) . '&page=';
        for ($p = 1; $p <= $pages; $p++): ?>
          <a class="btn btn-pagination" href="<?= $baseUrl . $p ?>" style="<?= $p == $page ? 'opacity:0.8; background:#2c3e50' : '' ?>"><?= $p ?></a>
    <?php endfor; endif; ?>
  </div>
</div>

<?php 
require_once(__DIR__ . '/includes/admin_footer.php');
?>
