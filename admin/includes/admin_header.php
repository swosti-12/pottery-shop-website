<?php
// admin/header.php
require_once '../config.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    // allow pages to include header without forcing redirect here
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= SITE_NAME ?> — Admin <?php if(isset($page_title)) echo ' - '.htmlspecialchars($page_title); ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="<?= SITE_URL ?>/admin/assets/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="<?= SITE_URL ?>/admin/assets/admin.js" defer></script>
</head>
<body class="admin-body">
 <header class="admin-topbar homepage-header">
  <div class="container header-container">

    <!-- LEFT: Logo -->
    <div class="header-left">
      <a href="<?= SITE_URL ?>/admin/dashboard.php" class="logo-link">
        <i class="fas fa-fire"></i>
        <span class="logo-text"><?php echo SITE_NAME; ?> <strong style="font-size:14px;"></strong></span>
      </a>
    </div>

    <!-- RIGHT: Admin user -->
    <div class="header-right">

      <div class="header-user">
        <i class="fas fa-user-circle"></i>
        <span><?= htmlspecialchars($_SESSION['full_name'] ?? 'Admin') ?></span>
        <a class="logout-btn" href="<?= SITE_URL ?>/admin/logout.php">
          Logout
        </a>
      </div>

    </div>

  </div>
</header>

  <div class="admin-wrapper">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main">