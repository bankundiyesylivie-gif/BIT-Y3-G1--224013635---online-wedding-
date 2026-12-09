<?php
$pageTitle = 'Home';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <p class="eyebrow">Wedding planning, made calm</p>
        <h1>Bring every detail together.</h1>
        <p>Plan the people, partners, budget, and moments that make your wedding yours.</p>
        <?php if (empty($_SESSION['user'])): ?>
            <a class="button" href="register.php">Start planning</a>
        <?php else: ?>
            <a class="button" href="dashboard.php">Open dashboard</a>
        <?php endif; ?>
    </div>
</section>
<section class="feature-grid">
    <article><span>01</span><h2>Plan your couple profile</h2><p>Keep wedding dates and budgets organized.</p></article>
    <article><span>02</span><h2>Discover vendors</h2><p>Compare services and prices in one place.</p></article>
    <article><span>03</span><h2>Track bookings</h2><p>Monitor confirmed and pending reservations.</p></article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>