<?php
// admin/contact_view.php
require_once 'auth.php';
requireAdmin();
require_once(__DIR__ . '/includes/admin_header.php');$page_title = 'Dashboard';

$db = Database::getInstance()->getConnection();

if (!isset($_GET['id'])) {
    setFlashMessage('Invalid message ID', 'error');
    redirect('contact_messages.php');
}
$id = (int)$_GET['id'];

// mark read
$stmt = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
$stmt->execute([$id]);

// fetch message
$stmt = $db->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$m = $stmt->fetch();
if (!$m) {
    setFlashMessage('Message not found', 'error');
    redirect('contact_messages.php');
}

// handle reply form submission (simple mail)
$replyErr = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
    $to = $m['email'];
    $subject = sanitize($_POST['reply_subject'] ?? 'Re: Your message to ' . SITE_NAME);
    $body = sanitize($_POST['reply_message']);
    $headers = "From: " . (defined('SMTP_USER') ? SMTP_USER : 'no-reply@' . $_SERVER['SERVER_NAME']) . "\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

    // Try to send using mail(); you may want to use SMTP/PHPMailer if needed.
    if (mail($to, $subject, $body, $headers)) {
        setFlashMessage('Reply sent to user', 'success');
        redirect("contact_view.php?id=$id");
    } else {
        $replyErr = 'Failed to send reply. Make sure mail() is configured or use SMTP/PHPMailer.';
    }
}
?>

<h1>View Message</h1>

<div class="card">
  <p><strong>Name:</strong> <?= htmlspecialchars($m['first_name'].' '.$m['last_name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($m['email']) ?></p>
  <p><strong>Issue:</strong> <?= htmlspecialchars($m['issue_type']) ?></p>
  <p><strong>Received:</strong> <?= $m['created_at'] ?></p>
  <hr>
  <p><?= nl2br(htmlspecialchars($m['message'])) ?></p>
  <hr>
  <p>
    <a href="contact_messages.php" class="btn">Back</a>
    <a href="contact_messages.php?action=delete&id=<?= $m['id'] ?>" class="btn" style="background:#c0392b" onclick="return confirm('Delete message?')">Delete</a>
  </p>
</div>

<div class="card">
  <h3>Reply to User</h3>
  <?php if ($replyErr): ?><div style="color:#c0392b"><?= htmlspecialchars($replyErr) ?></div><?php endif; ?>
  <form method="post">
    <label>To</label>
    <input type="email" value="<?= htmlspecialchars($m['email']) ?>" disabled style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e0da">
    <label>Subject</label>
    <input type="text" name="reply_subject" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e0da" value="Re: <?= htmlspecialchars($m['issue_type']) ?>">
    <label>Message</label>
    <textarea name="reply_message" rows="6" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #e6e0da"></textarea>
    <button class="btn" type="submit">Send Reply</button>
  </form>
  <p style="font-size:13px;color:#666;margin-top:8px">Note: This uses PHP <code>mail()</code>. If your server is not configured, replies may not send; for reliable delivery use SMTP/PHPMailer.</p>
</div>

<?php 
require_once(__DIR__ . '/includes/admin_footer.php');
?>
