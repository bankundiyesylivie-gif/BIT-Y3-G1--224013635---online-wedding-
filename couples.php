<?php
$pageTitle = 'Couple profiles';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';
requireLogin();
$db = getDatabase();
$userId = (int) $_SESSION['user']['user_id'];
$isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = postString('action', 20);
    $groom = postString('groom_name', 100);
    $bride = postString('bride_name', 100);
    $date = postString('wedding_date', 10);
    $budget = filter_var($_POST['budget'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($action === 'create') {
        $check = $db->prepare('SELECT couple_id FROM couples WHERE user_id=?');
        $check->execute([$userId]);
        if ($check->fetch()) {
            setFlash('You already have a couple profile.', 'error');
        } elseif (!$groom || !$bride || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $budget === false || $budget < 0) {
            setFlash('Please complete every field with valid values.', 'error');
        } else {
            $stmt = $db->prepare('INSERT INTO couples (groom_name, bride_name, wedding_date, budget, user_id) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$groom, $bride, $date, $budget, $userId]);
            setFlash('Couple profile created.');
        }
    } elseif ($action === 'update') {
        $id = filter_var($_POST['couple_id'] ?? null, FILTER_VALIDATE_INT);
        $allowed = $isAdmin ? 'SELECT couple_id FROM couples WHERE couple_id=?' : 'SELECT couple_id FROM couples WHERE couple_id=? AND user_id=?';
        $check = $db->prepare($allowed);
        $isAdmin ? $check->execute([$id]) : $check->execute([$id, $userId]);
        if (!$check->fetch()) {
            setFlash('Profile not found or access denied.', 'error');
        } elseif (!$groom || !$bride || $budget === false || $budget < 0) {
            setFlash('Please enter valid profile values.', 'error');
        } else {
            $stmt = $db->prepare('UPDATE couples SET groom_name=?, bride_name=?, wedding_date=?, budget=? WHERE couple_id=?');
            $stmt->execute([$groom, $bride, $date, $budget, $id]);
            setFlash('Couple profile updated.');
        }
    } elseif ($action === 'delete') {
        $id = filter_var($_POST['couple_id'] ?? null, FILTER_VALIDATE_INT);
        $stmt = $isAdmin
            ? $db->prepare('DELETE FROM couples WHERE couple_id=?')
            : $db->prepare('DELETE FROM couples WHERE couple_id=? AND user_id=?');
        $isAdmin ? $stmt->execute([$id]) : $stmt->execute([$id, $userId]);
        setFlash('Couple profile deleted.');
    }
    redirect('couples.php');
}

$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$edit = null;
if ($editId) {
    $stmt = $isAdmin ? $db->prepare('SELECT * FROM couples WHERE couple_id=?') : $db->prepare('SELECT * FROM couples WHERE couple_id=? AND user_id=?');
    $isAdmin ? $stmt->execute([$editId]) : $stmt->execute([$editId, $userId]);
    $edit = $stmt->fetch();
}
$creating = isset($_GET['action']) && $_GET['action'] === 'create';
$sql = $isAdmin ? 'SELECT c.*, u.username FROM couples c JOIN users u ON u.user_id=c.user_id ORDER BY c.wedding_date' : 'SELECT c.*, u.username FROM couples c JOIN users u ON u.user_id=c.user_id WHERE c.user_id=? ORDER BY c.wedding_date';
$stmt = $db->prepare($sql);
$isAdmin ? $stmt->execute() : $stmt->execute([$userId]);
$couples = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">Profiles</p><h1>Couple profiles</h1></div><a class="button secondary" href="couples.php?action=create">Add profile</a></section>
<?php if ($edit || $creating): ?>
<section class="panel">
    <h2><?= $edit ? 'Edit profile' : 'Create profile' ?></h2>
    <form method="post" class="form-grid" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
        <?php if ($edit): ?><input type="hidden" name="couple_id" value="<?= (int) $edit['couple_id'] ?>"><?php endif; ?>
        <label>Groom name<input name="groom_name" required maxlength="100" value="<?= e($edit['groom_name'] ?? '') ?>"></label>
        <label>Bride name<input name="bride_name" required maxlength="100" value="<?= e($edit['bride_name'] ?? '') ?>"></label>
        <label>Wedding date<input type="date" name="wedding_date" required value="<?= e($edit['wedding_date'] ?? '') ?>"></label>
        <label>Budget (USD)<input type="number" name="budget" min="0" step="0.01" required value="<?= e($edit['budget'] ?? '') ?>"></label>
        <button class="button" type="submit"><?= $edit ? 'Save changes' : 'Create profile' ?></button>
    </form>
</section>
<?php endif; ?>
<section class="table-wrap">
<table><thead><tr><th>Couple</th><th>Date</th><th>Budget</th><th>Owner</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($couples as $couple): ?>
<tr><td><?= e($couple['groom_name']) ?> &amp; <?= e($couple['bride_name']) ?></td><td><?= e($couple['wedding_date']) ?></td><td><?= e(number_format((float)$couple['budget'], 2)) ?></td><td><?= e($couple['username']) ?></td>
<td class="actions">
    <?php if ($isAdmin || (int)$couple['user_id'] === $userId): ?>
    <a href="couples.php?edit=<?= (int)$couple['couple_id'] ?>">Edit</a>
    <form method="post" onsubmit="return confirm('Delete this profile?');"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="couple_id" value="<?= (int)$couple['couple_id'] ?>"><button type="submit">Delete</button></form>
    <?php endif; ?>
</td></tr>
<?php endforeach; ?>
</tbody></table>
<?php if (!$couples): ?><p class="empty">No couple profiles yet.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>