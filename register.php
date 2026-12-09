<?php
$pageTitle = 'Create account';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/header.php';

if (!empty($_SESSION['user'])) {
    redirect('dashboard.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = postString('username', 50);
    $email = strtolower(postString('email', 191));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors[] = 'Username must be 3-50 letters, numbers, or underscores.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!is_string($password) || strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    if (!hash_equals((string) $password, (string) $confirm)) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        try {
            $stmt = getDatabase()->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $email, password_hash((string) $password, PASSWORD_DEFAULT), 'couple']);
            setFlash('Account created. Please log in.');
            redirect('login.php');
        } catch (PDOException $e) {
            $errors[] = 'That username or email is already registered.';
        }
    }
}
?>
<section class="auth-card">
    <h1>Create account</h1>
    <?php if ($errors): ?>
        <div class="alert error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="post" class="form-grid" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Username<input name="username" required minlength="3" maxlength="50" value="<?= e($_POST['username'] ?? '') ?>"></label>
        <label>Email<input type="email" name="email" required maxlength="191" value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label>Password<input type="password" name="password" required minlength="8"></label>
        <label>Confirm password<input type="password" name="confirm_password" required minlength="8"></label>
        <button class="button" type="submit">Register</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>