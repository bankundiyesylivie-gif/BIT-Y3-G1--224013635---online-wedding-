<?php
$pageTitle = 'Bookings';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';
requireLogin();
$db = getDatabase();
$userId = (int) $_SESSION['user']['user_id'];
$isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = postString('action', 20);
    $bookingId = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT);
    $coupleId = filter_var($_POST['couple_id'] ?? null, FILTER_VALIDATE_INT);
    $vendorId = filter_var($_POST['vendor_id'] ?? null, FILTER_VALIDATE_INT);
    $date = postString('booking_date', 10);
    $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_FLOAT);
    $status = postString('status', 20);
    $allowedStatuses = ['pending','confirmed','cancelled','completed'];

    $ownsCouple = false;
    if ($coupleId) {
        $check = $db->prepare($isAdmin ? 'SELECT couple_id FROM couples WHERE couple_id=?' : 'SELECT couple_id FROM couples WHERE couple_id=? AND user_id=?');
        $isAdmin ? $check->execute([$coupleId]) : $check->execute([$coupleId, $userId]);
        $ownsCouple = (bool) $check->fetch();
    }

    if ($action === 'create') {
        if (!$ownsCouple || !$vendorId || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $amount === false || $amount < 0) {
            setFlash('Booking details are invalid.', 'error');
        } else {
            try {
                $stmt = $db->prepare('INSERT INTO bookings (couple_id, vendor_id, booking_date, amount, status) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$coupleId, $vendorId, $date, $amount, 'pending']);
                setFlash('Booking created.');
            } catch (PDOException $e) {
                setFlash('This vendor is already booked for that couple and date.', 'error');
            }
        }
    } elseif ($action === 'update' && $bookingId) {
        $check = $db->prepare($isAdmin ? 'SELECT booking_id FROM bookings WHERE booking_id=?' : 'SELECT b.booking_id FROM bookings b JOIN couples c ON c.couple_id=b.couple_id WHERE b.booking_id=? AND c.user_id=?');
        $isAdmin ? $check->execute([$bookingId]) : $check->execute([$bookingId, $userId]);
        if (!$check->fetch()) setFlash('Booking not found or access denied.', 'error');
        elseif (!$ownsCouple || !$vendorId || $amount === false || $amount < 0 || !in_array($status, $allowedStatuses, true)) setFlash('Invalid booking values.', 'error');
        else {
            $stmt = $db->prepare('UPDATE bookings SET couple_id=?, vendor_id=?, booking_date=?, amount=?, status=? WHERE booking_id=?');
            $stmt->execute([$coupleId, $vendorId, $date, $amount, $status, $bookingId]);
            setFlash('Booking updated.');
        }
    } elseif ($action === 'delete' && $bookingId) {
        $stmt = $isAdmin
            ? $db->prepare('DELETE FROM bookings WHERE booking_id=?')
            : $db->prepare('DELETE b FROM bookings b JOIN couples c ON c.couple_id=b.couple_id WHERE b.booking_id=? AND c.user_id=?');
        $isAdmin ? $stmt->execute([$bookingId]) : $stmt->execute([$bookingId, $userId]);
        setFlash('Booking deleted.');
    }
    redirect('bookings.php');
}

$edit = null;
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$coupleSql = $isAdmin ? 'SELECT * FROM couples ORDER BY wedding_date' : 'SELECT * FROM couples WHERE user_id=? ORDER BY wedding_date';
$coupleStmt = $db->prepare($coupleSql);
$isAdmin ? $coupleStmt->execute() : $coupleStmt->execute([$userId]);
$couples = $coupleStmt->fetchAll();
$vendors = $db->query('SELECT * FROM vendors ORDER BY name')->fetchAll();
if ($editId) {
    $stmt = $db->prepare($isAdmin ? 'SELECT * FROM bookings WHERE booking_id=?' : 'SELECT b.* FROM bookings b JOIN couples c ON c.couple_id=b.couple_id WHERE b.booking_id=? AND c.user_id=?');
    $isAdmin ? $stmt->execute([$editId]) : $stmt->execute([$editId, $userId]);
    $edit = $stmt->fetch();
}
$bookingSql = $isAdmin
    ? 'SELECT b.*, CONCAT(c.groom_name," & ",c.bride_name) AS couple_name, v.name AS vendor_name FROM bookings b JOIN couples c ON c.couple_id=b.couple_id JOIN vendors v ON v.vendor_id=b.vendor_id ORDER BY b.booking_date DESC'
    : 'SELECT b.*, CONCAT(c.groom_name," & ",c.bride_name) AS couple_name, v.name AS vendor_name FROM bookings b JOIN couples c ON c.couple_id=b.couple_id JOIN vendors v ON v.vendor_id=b.vendor_id WHERE c.user_id=? ORDER BY b.booking_date DESC';
$bookingStmt = $db->prepare($bookingSql);
$isAdmin ? $bookingStmt->execute() : $bookingStmt->execute([$userId]);
$bookings = $bookingStmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">Reservations</p><h1>Bookings</h1></div></section>
<section class="panel">
    <h2><?= $edit ? 'Edit booking' : 'Create booking' ?></h2>
    <?php if (!$couples): ?><p><a href="couples.php?action=create">Create a couple profile first.</a></p>
    <?php elseif (!$vendors): ?><p><a href="vendors.php">Add or browse vendors first.</a></p>
    <?php else: ?>
    <form method="post" class="form-grid" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
        <?php if ($edit): ?><input type="hidden" name="booking_id" value="<?= (int)$edit['booking_id'] ?>"><?php endif; ?>
        <label>Couple<select name="couple_id" required><option value="">Select</option><?php foreach ($couples as $couple): ?><option value="<?= (int)$couple['couple_id'] ?>" <?= (($edit['couple_id'] ?? '') == $couple['couple_id']) ? 'selected' : '' ?>><?= e($couple['groom_name'].' & '.$couple['bride_name']) ?></option><?php endforeach; ?></select></label>
        <label>Vendor<select name="vendor_id" required><option value="">Select</option><?php foreach ($vendors as $vendor): ?><option value="<?= (int)$vendor['vendor_id'] ?>" <?= (($edit['vendor_id'] ?? '') == $vendor['vendor_id']) ? 'selected' : '' ?>><?= e($vendor['name'].' - '.$vendor['service_type']) ?></option><?php endforeach; ?></select></label>
        <label>Booking date<input type="date" name="booking_date" required value="<?= e($edit['booking_date'] ?? '') ?>"></label>
        <label>Amount<input type="number" name="amount" min="0" step="0.01" required value="<?= e($edit['amount'] ?? '') ?>"></label>
        <?php if ($edit): ?><label>Status<select name="status"><?php foreach (['pending','confirmed','cancelled','completed'] as $status): ?><option <?= ($edit['status'] === $status) ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select></label><?php endif; ?>
        <button class="button" type="submit"><?= $edit ? 'Save changes' : 'Create booking' ?></button>
    </form>
    <?php endif; ?>
</section>
<section class="table-wrap"><table><thead><tr><th>Couple</th><th>Vendor</th><th>Date</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($bookings as $booking): ?><tr><td><?= e($booking['couple_name']) ?></td><td><?= e($booking['vendor_name']) ?></td><td><?= e($booking['booking_date']) ?></td><td>$<?= e(number_format((float)$booking['amount'], 2)) ?></td><td><span class="badge <?= e($booking['status']) ?>"><?= e($booking['status']) ?></span></td><td class="actions"><a href="bookings.php?edit=<?= (int)$booking['booking_id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this booking?');"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="booking_id" value="<?= (int)$booking['booking_id'] ?>"><button type="submit">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table><?php if (!$bookings): ?><p class="empty">No bookings yet.</p><?php endif; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>