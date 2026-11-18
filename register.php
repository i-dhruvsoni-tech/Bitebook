<?php
// register.php - User Registration
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/i18n.php';

if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $bio = trim($_POST['bio'] ?? '');

    if (empty($name)) $errors[] = 'Please enter your full name.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // Check duplicate email
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $errors[] = 'An account with this email address already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, bio, role) VALUES (?, ?, ?, ?, 'user')");
            $stmt->execute([$name, $email, $hashed, $bio]);
            $newId = (int)$pdo->lastInsertId();

            // Auto-login
            $_SESSION['user_id'] = $newId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['role'] = 'user';

            setFlash('success', 'Welcome to Bitebook, ' . $name . '! Your culinary journey starts now.');
            redirect(SITE_URL . '/index.php');
        }
    }
}

$pageTitle = 'Join Bitebook Community';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div style="text-align: center; margin-bottom: 28px;">
                <div class="logo-badge" style="margin: 0 auto 12px; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; background: var(--primary-light, #FFF4EE); color: var(--primary, #FF6B35); border-radius: 50%;">
                    <?= getSvgIcon('chef-hat') ?>
                </div>
                <h1 style="font-size: 2rem;" class="serif-heading">Create Free Account</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 4px;">Join food lovers and master chefs around the world</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="toast-notification toast-error" style="margin-bottom: 20px; display: flex; align-items: flex-start; gap: 8px;">
                    <?= getSvgIcon('alert') ?>
                    <div>
                        <ul style="padding-left: 16px; margin: 0;">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" placeholder="e.g. Ananya Patel" class="form-control" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="name@example.com" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password (min 6 characters) *</label>
                    <input type="password" name="password" placeholder="••••••••" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Short Bio / Cooking Specialty</label>
                    <textarea name="bio" class="form-control" placeholder="What are your favorite cuisines or cooking passions?" rows="2"><?= e($_POST['bio'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; font-size: 1rem;">
                    Create Bitebook Account
                </button>
            </form>

            <div style="text-align: center; margin-top: 24px; font-size: 0.92rem; color: var(--text-secondary);">
                Already have an account? <a href="<?= SITE_URL ?>/login.php" style="font-weight: 700; color: var(--primary);">Sign In</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
