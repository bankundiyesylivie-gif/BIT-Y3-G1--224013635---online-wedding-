<?php
$pageTitle = 'My account';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';
requireLogin();
$db = getDatabase();
$userId = (int) $_SESSION['user']['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = postString('action', 20);
    if ($action === 'update') {
        $username = postString('username', 50);
        $email = strtolower(postString('email', 191));
        $password = $_POST['password'] ?? '';
        $errors = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors[] = 'Invalid username.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
        if ($password !== '' && (!is_string($password) || strlen($password) < 8)) $errors[] = 'Password must contain at least 8 characters.';
        if (!$errors) {
            try {
                if ($password !== '') {
                    $stmt = $db->prepare('UPDATE users SET username=?, email=?, password_hash=? WHERE user_id=?');
                    $stmt->execute([$username, $email, password_hash((string) $password, PASSWORD_DEFAULT), $userId]);
                } else {
                    $stmt = $db->prepare('UPDATE users SET username=?, email=? WHERE user_id=?');
                    $stmt->execute([$username, $email, $userId]);
                }
                $_SESSION['user']['username'] = $username;
                setFlash('Account updated.');
            } catch (PDOException $e) {
                setFlash('That username or email is already in use.', 'error');
            }
        } else {
            setFlash(implode(' ', $errors), 'error');
        }
    } elseif ($action === 'delete') {
        $stmt = $db->prepare('DELETE FROM users WHERE user_id=?');
        $stmt->execute([$userId]);
        $_SESSION = [];
        session_destroy();
        redirect('index.php');
    }
    redirect('account.php');
}
$stmt = $db->prepare('SELECT username, email, role, created_at FROM users WHERE user_id=?');
$stmt->execute([$userId]);
$account = $stmt->fetch();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">Account</p><h1>Profile settings</h1></div></section>
<section class="panel">
    <form method="post" class="form-grid" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="update">
        <label>Username<input name="username" required minlength="3" maxlength="50" value="<?= e($account['username']) ?>"></label>
        <label>Email<input type="email" name="email" required maxlength="191" value="<?= e($account['email']) ?>"></label>
        <label>New password <small>(leave blank to keep current)</small><input type="password" name="password" minlength="8"></label>
        <button class="button" type="submit">Save account</button>
    </form>
</section>
<section class="panel danger-panel">
    <h2>Delete account</h2>
    <p>This also deletes your couple profile and bookings.</p>
    <form method="post" onsubmit="return confirm('Delete your account permanently?');">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="delete">
        <button class="button danger" type="submit">Delete account</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
