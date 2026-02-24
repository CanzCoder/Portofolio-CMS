<?php
// admin/includes/header.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Portfolio CMS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">

<div class="sidebar">
    <h2><i class="fas fa-code"></i> <span>Admin</span></h2>
    <ul>
        <li><a href="dashboard.php" class="<?= $page == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
        <li><a href="about.php" class="<?= $page == 'about.php' ? 'active' : '' ?>"><i class="fas fa-user"></i> <span>About Me</span></a></li>
        <li><a href="skills.php" class="<?= $page == 'skills.php' ? 'active' : '' ?>"><i class="fas fa-shapes"></i> <span>Skills</span></a></li>
        <li><a href="portfolio.php" class="<?= $page == 'portfolio.php' ? 'active' : '' ?>"><i class="fas fa-images"></i> <span>Portfolio</span></a></li>
        <li><a href="messages.php" class="<?= $page == 'messages.php' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> <span>Messages</span></a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
    </ul>
</div>

<div class="admin-content">
