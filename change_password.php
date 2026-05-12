<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current password hash
    $stmt = $db->prepare("SELECT password_hash FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!password_verify($current_password, $user['password_hash'])) {
        setFlashMessage('Current password is incorrect', 'error');
    } elseif ($new_password !== $confirm_password) {
        setFlashMessage('New passwords do not match', 'error');
    } elseif (strlen($new_password) < 6) {
        setFlashMessage('Password must be at least 6 characters', 'error');
    } else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
        $stmt->execute([$new_hash, $_SESSION['user_id']]);
        
        setFlashMessage('Password changed successfully', 'success');
        redirect('profile.php');
    }
}

$page_title = 'Change Password';
include 'includes/header.php';
?>

<section class="profile-page">
    <div class="container">
        <h1>Change Password</h1>
        
        <div class="profile-layout">
            <div class="profile-sidebar">
                <div class="profile-card">
                    <i class="fas fa-user-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                    <h3><?php echo htmlspecialchars($_SESSION['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                </div>
                <nav class="profile-nav">
                    <a href="profile.php">Profile Settings</a>
                    <a href="orders.php">My Orders</a>
                    <a href="change_password.php" class="active">Change Password</a>
                    <a href="logout.php">Logout</a>
                </nav>
            </div>

            <div class="profile-main">
                <div class="card">
                    <h2>Change Your Password</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Current Password *</label>
                            <input type="password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label>New Password *</label>
                            <input type="password" name="new_password" required minlength="6">
                            <small>Minimum 6 characters</small>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password *</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                        <a href="profile.php" class="btn btn-sm">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>