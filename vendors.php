<?php
$pageTitle = 'Vendors';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';
requireLogin();
$db = getDatabase();
$isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdmin();
    verifyCsrf();
    $action = postString('action', 20);
    $name = postString('name', 100);
    $service = postString('service_type', 80);
    $email = strtolower(postString('contact_email', 191));
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $id = filter_var($_POST['vendor_id'] ?? null, FILTER_VALIDATE_INT);

    if (!$name || !$service || !filter_var($email, FILTER_VALIDATE_EMAIL) || $price === false || $price < 0) {
        setFlash('Enter valid vendor details.', 'error');
    } elseif ($action === 'create') {
        $stmt = $db->prepare('INSERT INTO vendors (name, service_type, price, contact_email) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $service, $price, $email]);
        setFlash('Vendor created.');
    } elseif ($action === 'update' && $id) {
        $stmt = $db->prepare('UPDATE vendors SET name=?, service_type=?, price=?, contact_email=? WHERE vendor_id=?');
        $stmt->execute([$name, $service, $price, $email, $id]);
        setFlash('Vendor updated.');
    } elseif ($action === 'delete' && $id) {
        $stmt = $db->prepare('DELETE FROM vendors WHERE vendor_id=?');
        $stmt->execute([$id]);
        setFlash('Vendor deleted.');
    }
    redirect('vendors.php');
}

$edit = null;
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
if ($editId) {
    requireAdmin();
    $stmt = $db->prepare('SELECT * FROM vendors WHERE vendor_id=?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}
$query = trim((string) ($_GET['q'] ?? ''));
if ($query !== '') {
    $stmt = $db->prepare("SELECT * FROM vendors WHERE name LIKE ? OR service_type LIKE ? ORDER BY name");
    $like = '%' . $query . '%';
    $stmt->execute([$like, $like]);
} else {
    $stmt = $db->query('SELECT * FROM vendors ORDER BY name');
}
$vendors = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">Marketplace</p><h1>Wedding vendors</h1></div></section>
<div class="search-row"><input id="vendor-search" type="search" placeholder="Search vendors or services..." value="<?= e($query) ?>"><span id="search-status"></span></div>
<?php if ($isAdmin): ?>
<section class="panel">
    <h2><?= $edit ? 'Edit vendor' : 'Add vendor' ?></h2>
    <form method="post" class="form-grid" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
        <?php if ($edit): ?><input type="hidden" name="vendor_id" value="<?= (int)$edit['vendor_id'] ?>"><?php endif; ?>
        <label>Name<input name="name" required maxlength="100" value="<?= e($edit['name'] ?? '') ?>"></label>
        <label>Service type<input name="service_type" required maxlength="80" value="<?= e($edit['service_type'] ?? '') ?>"></label>
        <label>Price<input type="number" name="price" min="0" step="0.01" required value="<?= e($edit['price'] ?? '') ?>"></label>
        <label>Contact email<input type="email" name="contact_email" required maxlength="191" value="<?= e($edit['contact_email'] ?? '') ?>"></label>
        <button class="button" type="submit"><?= $edit ? 'Save changes' : 'Add vendor' ?></button>
    </form>
</section>
<?php endif; ?>
<section id="vendor-results" class="vendor-grid">
<?php foreach ($vendors as $vendor): ?>
<article><p class="vendor-category"><?= e($vendor['service_type']) ?></p><h2><?= e($vendor['name']) ?></h2><p><?= e($vendor['contact_email']) ?></p><strong>$<?= e(number_format((float)$vendor['price'], 2)) ?></strong>
<?php if ($isAdmin): ?><div class="actions"><a href="vendors.php?edit=<?= (int)$vendor['vendor_id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this vendor?');"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="vendor_id" value="<?= (int)$vendor['vendor_id'] ?>"><button type="submit">Delete</button></form></div><?php endif; ?>
</article>
<?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>