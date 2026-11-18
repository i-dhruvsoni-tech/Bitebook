<?php
// login.php - User Authentication
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/i18n.php';

if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$error = '';
$redirect = trim($_GET['redirect'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both your email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['avatar'] = $user['avatar'];

            setFlash('success', 'Welcome back, ' . $user['name'] . '!');

            if (!empty($redirect) && !str_contains($redirect, 'login.php')) {
                redirect($redirect);
            } else {
                redirect(SITE_URL . '/index.php');
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

$pageTitle = 'Sign In';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div style="text-align: center; margin-bottom: 28px;">
                <div class="logo-badge" style="margin: 0 auto 12px; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; background: var(--primary-light, #FFF4EE); color: var(--primary, #FF6B35); border-radius: 50%;">
                    <?= getSvgIcon('user') ?>
                </div>
                <h1 style="font-size: 2rem;" class="serif-heading">Welcome Back</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 4px;">Sign in to save, rate, and create recipes</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="toast-notification toast-error" style="margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    <?= getSvgIcon('alert') ?>
                    <div><?= e($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="name@example.com" class="form-control" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="loginPass">Password</label>
                    <input type="password" id="loginPass" name="password" placeholder="••••••••" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; font-size: 1rem;">
                    Sign In to Bitebook
                </button>
            </form>

            <div style="text-align: center; margin-top: 24px; font-size: 0.92rem; color: var(--text-secondary);">
                Don't have an account yet? <a href="<?= SITE_URL ?>/register.php" style="font-weight: 700; color: var(--primary);">Sign Up Free</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
