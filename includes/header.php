<?php
require_once __DIR__ . '/helpers.php';
$current = basename($_SERVER['PHP_SELF']);
$flash = getFlash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'EverPlan') ?> | EverPlan Wedding</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">Ever<span>Plan</span></a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
    <nav id="main-nav" class="main-nav">
        <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <a class="<?= $current === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
            <a class="<?= $current === 'couples.php' ? 'active' : '' ?>" href="couples.php">Couples</a>
            <a class="<?= $current === 'vendors.php' ? 'active' : '' ?>" href="vendors.php">Vendors</a>
            <a class="<?= $current === 'bookings.php' ? 'active' : '' ?>" href="bookings.php">Bookings</a>
            <a class="<?= $current === 'account.php' ? 'active' : '' ?>" href="account.php">Account</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a class="<?= $current === 'login.php' ? 'active' : '' ?>" href="login.php">Login</a>
            <a class="nav-button" href="register.php">Create account</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
<?php endif; ?>