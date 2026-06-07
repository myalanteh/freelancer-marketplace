<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Freelancer Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a href="index.php" class="logo">Freelance<span>Hub</span></a>
        <nav>
            <a href="jobs.php">Browse Jobs</a>
            <a href="post-job.php">Post Job</a>
            <a href="dashboard.php">Dashboard</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn small">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn small">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
