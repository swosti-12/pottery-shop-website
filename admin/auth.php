<?php
// admin/auth.php
require_once __DIR__ . '/../config.php';

function require_admin() {
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
        setFlashMessage('Please login as admin to access admin area', 'error');
        redirect('login.php');
    }
}
