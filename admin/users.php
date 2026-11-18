<?php
// admin/users.php - User Management
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/i18n.php';
requireAdmin();

$action = trim($_GET['action'] ?? '');
$targetId = (int)($_GET['id'] ?? 0);
$currentAdminId = (int)($_SESSION['user_id'] ?? 0);

if ($targetId > 0 && !empty($action) && $targetId !== $currentAdminId) {
    if ($action === 'make_admin') {
        $upd = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
        $upd->execute([$targetId]);
        setFlash('success', 'User has been promoted to Admin Chef!');
        redirect(SITE_URL . '/admin/users.php');
    } elseif ($action === 'make_user') {
        $upd = $pdo->prepare("UPDATE users SET role = 'user' WHERE id = ?");
        $upd->execute([$targetId]);
        setFlash('warning', 'Admin privileges revoked.');
        redirect(SITE_URL . '/admin/users.php');
    } elseif ($action === 'delete') {
        $del = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $del->execute([$targetId]);
        setFlash('success', 'User account and associated records deleted.');
        redirect(SITE_URL . '/admin/users.php');
    }
}

$users = $pdo->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM recipes r WHERE r.user_id = u.id) as recipe_count,
           (SELECT COUNT(*) FROM comments c WHERE c.user_id = u.id) as comment_count
    FROM users u 
    ORDER BY u.created_at DESC
")->fetchAll();

$pageTitle = 'Manage Users - Admin';
require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-heading">Admin Portal</div>
        <a href="<?= SITE_URL ?>/admin/index.php" class="admin-nav-item">Overview &amp; KPIs</a>
        <a href="<?= SITE_URL ?>/admin/recipes.php" class="admin-nav-item">Manage Recipes</a>
        <a href="<?= SITE_URL ?>/admin/users.php" class="admin-nav-item active">Manage Users</a>
        <div class="admin-sidebar-heading" style="margin-top: 20px;">Quick Shortcuts</div>
        <a href="<?= SITE_URL ?>/submit-recipe.php" class="admin-nav-item">Submit New Recipe</a>
        <a href="<?= SITE_URL ?>/" class="admin-nav-item">View Live Website</a>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <div class="section-header" style="margin-bottom: 24px;">
            <div>
                <div class="section-subtitle">Accounts</div>
                <h1 class="section-title">Registered Users (<?= count($users) ?>)</h1>
            </div>
        </div>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Recipes Created</th>
                        <th>Reviews Posted</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div class="user-avatar-sm"><?= strtoupper(substr($u['name'], 0, 1)) ?></div>
                                    <strong style="color: var(--text-primary);"><?= e($u['name']) ?></strong>
                                </div>
                            </td>
                            <td><?= e($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'badge-primary' : 'badge-easy' ?>">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td><?= $u['recipe_count'] ?> recipes</td>
                            <td><?= $u['comment_count'] ?> reviews</td>
                            <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                            <td class="admin-actions">
                                <?php if ($u['id'] !== $currentAdminId): ?>
                                    <?php if ($u['role'] === 'user'): ?>
                                        <a href="<?= SITE_URL ?>/admin/users.php?action=make_admin&id=<?= $u['id'] ?>" class="btn btn-secondary btn-sm" style="padding: 4px 8px; font-size: 0.78rem;">Make Admin</a>
                                    <?php else: ?>
                                        <a href="<?= SITE_URL ?>/admin/users.php?action=make_user&id=<?= $u['id'] ?>" class="btn btn-secondary btn-sm" style="padding: 4px 8px; font-size: 0.78rem;">Revoke Admin</a>
                                    <?php endif; ?>
                                    <a href="<?= SITE_URL ?>/admin/users.php?action=delete&id=<?= $u['id'] ?>" onclick="return confirm('Delete user account?');" class="btn btn-secondary btn-sm" style="padding: 4px 8px; font-size: 0.78rem; color: #EF4444;">Delete</a>
                                <?php else: ?>
                                    <span style="font-size: 0.8rem; color: var(--text-muted); font-style: italic;">Current Session</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
