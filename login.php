<?php
$pageTitle = 'Login';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/header.php';

if (!empty($_SESSION['user'])) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $login = postString('login', 191);
    $password = $_POST['password'] ?? '';
    $stmt = getDatabase()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if (!$user || !is_string($password) || !password_verify($password, $user['password_hash'])) {
        $error = 'Invalid username/email or password.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => (int) $user['user_id'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
        redirect('dashboard.php');
    }
}
?>
<section class="auth-page" aria-labelledby="login-title">
    <div class="auth-story">
        <p class="eyebrow">EverPlan Weddings</p>
        <h2>Plan every detail,<br><em>beautifully.</em></h2>
        <p>Bring your venue, vendors, guests, and wedding day together in one calm place.</p>
        <div class="auth-features" aria-label="Planning features">
            <span>Couple profiles</span>
            <span>Vendor discovery</span>
            <span>Booking tracking</span>
        </div>
    </div>
    <div class="auth-card">
        <p class="eyebrow">Welcome back</p>
        <h1 id="login-title">Sign in</h1>
        <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="auth-form" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <label>Username or email
                <input type="text" name="login" autocomplete="username" required maxlength="191" value="<?= e($_POST['login'] ?? '') ?>">
            </label>
            <label>Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button class="button" type="submit">Sign in</button>
        </form>
        <p class="auth-switch">New to EverPlan? <a href="register.php">Create an account</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>