<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$activePage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>College Website</title>
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<header class="site-header">
    <div class="container nav-container">
        <div class="logo">College Website</div>
        <nav class="main-nav">
            <a href="index.php" class="<?= $activePage == 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="departments.php" class="<?= $activePage == 'departments.php' ? 'active' : '' ?>">Departments</a>
            <a href="admissions.php" class="<?= $activePage == 'admissions.php' ? 'active' : '' ?>">Admissions</a>
            <a href="faculty.php" class="<?= $activePage == 'faculty.php' ? 'active' : '' ?>">Faculty</a>
            <a href="contact.php" class="<?= $activePage == 'contact.php' ? 'active' : '' ?>">Contact</a>
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <a href="admin/dashboard.php" class="admin-link">Dashboard</a>
                <a href="admin/logout.php" class="admin-link">Logout</a>
            <?php else: ?>
                <a href="admin/login.php" class="admin-link">Admin</a>
            <?php endif; ?>
        </nav>
        <button class="mobile-toggle" id="mobileToggle">☰</button>
    </div>
</header>
<div class="main-content container">