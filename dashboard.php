<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';
requireLogin();
require __DIR__ . '/includes/header.php';

$db = getDatabase();
$userId = (int) $_SESSION['user']['user_id'];
$counts = [
    'couples' => $db->query('SELECT COUNT(*) FROM couples')->fetchColumn(),
    'vendors' => $db->query('SELECT COUNT(*) FROM vendors')->fetchColumn(),
    'bookings' => $db->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
];
$stmt = $db->prepare('SELECT c.*, u.username FROM couples c JOIN users u ON u.user_id=c.user_id WHERE c.user_id=?');
$stmt->execute([$userId]);
$myCouple = $stmt->fetch();
?>
<section class="page-heading">
    <div><p class="eyebrow">Planning overview</p><h1>Hello, <?= e($_SESSION['user']['username']) ?></h1></div>
    <?php if (!$myCouple): ?><a class="button" href="couples.php?action=create">Create couple profile</a><?php endif; ?>
</section>
<section class="stat-grid">
    <a href="couples.php"><strong><?= e($counts['couples']) ?></strong><span>Couple profiles</span></a>
    <a href="vendors.php"><strong><?= e($counts['vendors']) ?></strong><span>Vendors</span></a>
    <a href="bookings.php"><strong><?= e($counts['bookings']) ?></strong><span>Bookings</span></a>
</section>
<?php if ($myCouple): ?>
<section class="panel">
    <h2>Your wedding</h2>
    <p><strong><?= e($myCouple['groom_name']) ?> &amp; <?= e($myCouple['bride_name']) ?></strong></p>
    <p><?= e(date('F j, Y', strtotime($myCouple['wedding_date']))) ?> · Budget <?= e(number_format((float) $myCouple['budget'], 2)) ?></p>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>