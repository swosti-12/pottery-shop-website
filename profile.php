<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $postal_code = sanitize($_POST['postal_code']);
    
    $stmt = $db->prepare("UPDATE users SET full_name = ?, phone = ?, address = ?, city = ?, postal_code = ? WHERE user_id = ?");
    $stmt->execute([$full_name, $phone, $address, $city, $postal_code, $_SESSION['user_id']]);
    
    $_SESSION['full_name'] = $full_name;
    setFlashMessage('Profile updated successfully', 'success');
    redirect('profile.php');
}

$stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$page_title = 'My Profile';
include 'includes/header.php';
?>

<section class="profile-page">
    <div class="container">
        <h1>My Profile</h1>
        
        <div class="profile-layout">
            <div class="profile-sidebar">
                <div class="profile-card">
                    <i class="fas fa-user-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                    <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <nav class="profile-nav">
                    <a href="profile.php" class="active">Profile Settings</a>
                    <a href="orders.php">My Orders</a>
                    <a href="change_password.php">Change Password</a>
                    <a href="logout.php">Logout</a>
                </nav>
            </div>

            <div class="profile-main">
                <div class="card">
                    <h2>Profile Information</h2>
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="full_name" required 
                                       value="<?php echo htmlspecialchars($user['full_name']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                <small>Email cannot be changed</small>
                            </div>
                            <div class="form-group">
                                <label>Phone *</label>
                                <input type="tel" name="phone" required 
                                       value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            <div class="form-group full">
                                <label>Address</label>
                                <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" 
                                       value="<?php echo htmlspecialchars($user['city']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Postal Code</label>
                                <input type="text" name="postal_code" 
                                       value="<?php echo htmlspecialchars($user['postal_code']); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.profile-page {
    padding: 40px 0;
    min-height: 60vh;
}

.profile-layout {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 30px;
    margin-top: 30px;
}

.profile-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.profile-nav {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.profile-nav a {
    display: block;
    padding: 15px 20px;
    color: var(--text-color);
    text-decoration: none;
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s;
}

.profile-nav a:last-child {
    border-bottom: none;
}

.profile-nav a:hover,
.profile-nav a.active {
    background: var(--light-color);
    color: var(--primary-color);
    padding-left: 30px;
}

.profile-main .card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>