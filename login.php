<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        
        setFlashMessage('Welcome back, ' . $user['full_name'] . '!', 'success');
        redirect(isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php');
    } else {
        setFlashMessage('Invalid email or password', 'error');
    }
}

$page_title = 'Login';
include 'includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>Login</h1>
            </div>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required autocomplete="email">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                </div>
                
                <button type="submit" class="btn-auth-submit">
                    <span>Login</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            
            <div class="auth-footer">
                <a href="register.php" class="auth-footer-link">
                    <i class="fas fa-user-plus"></i>
                    <span>Create an Account</span>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.auth-page {
    padding: 80px 0;
    min-height: calc(100vh - 200px);
    background: var(--background);
}

.auth-box {
    max-width: 450px;
    margin: 0 auto;
    background: white;
    padding: 50px 45px;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
}

.auth-header {
    text-align: center;
    margin-bottom: 35px;
}

.auth-header h1 {
    color: var(--primary-color);
    font-size: 2rem;
    margin-bottom: 0;
    font-weight: 600;
}

.auth-form {
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--dark-color);
    font-weight: 600;
    font-size: 0.95rem;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 16px;
    color: var(--text-color);
    opacity: 0.5;
    font-size: 1rem;
    z-index: 1;
}

.input-wrapper input {
    width: 100%;
    padding: 14px 16px 14px 45px;
    border: 1.5px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s;
    outline: none;
}

.input-wrapper input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(160, 82, 45, 0.1);
}

.password-toggle {
    position: absolute;
    right: 16px;
    color: var(--text-color);
    opacity: 0.5;
    cursor: pointer;
    font-size: 1rem;
    z-index: 1;
    transition: opacity 0.2s;
}

.password-toggle:hover {
    opacity: 0.8;
}

.btn-auth-submit {
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s;
    margin-top: 10px;
}

.btn-auth-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(160, 82, 45, 0.3);
}

.btn-auth-submit i {
    transition: transform 0.3s;
}

.btn-auth-submit:hover i {
    transform: translateX(4px);
}

.auth-footer {
    text-align: center;
    padding-top: 25px;
    border-top: 1px solid var(--border-color);
}

.auth-footer-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    transition: color 0.2s;
}

.auth-footer-link:hover {
    color: var(--secondary-color);
}

@media (max-width: 768px) {
    .auth-page {
        padding: 40px 20px;
    }
    
    .auth-box {
        padding: 40px 30px;
    }
    
    .auth-header h1 {
        font-size: 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>