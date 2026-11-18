<?php
// admin/recipes.php - Manage & Moderate All Recipes
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/i18n.php';
requireAdmin();

// Handle Actions (Approve, Reject, Delete)
$action = trim($_GET['action'] ?? '');
$targetId = (int)($_GET['id'] ?? 0);

if ($targetId > 0 && !empty($action)) {
    if ($action === 'approve') {
        $upd = $pdo->prepare("UPDATE recipes SET status = 'approved' WHERE id = ?");
        $upd->execute([$targetId]);
        setFlash('success', 'Recipe has been approved and is now live!');
        redirect(SITE_URL . '/admin/recipes.php');
    } elseif ($action === 'reject') {
        $upd = $pdo->prepare("UPDATE recipes SET status = 'rejected' WHERE id = ?");
        $upd->execute([$targetId]);
        setFlash('warning', 'Recipe has been marked as rejected.');
        redirect(SITE_URL . '/admin/recipes.php');
    } elseif ($action === 'delete') {
        $del = $pdo->prepare("DELETE FROM recipes WHERE id = ?");
        $del->execute([$targetId]);
        setFlash('success', 'Recipe has been permanently deleted.');
        redirect(SITE_URL . '/admin/recipes.php');
    }
}

// Filter
$statusFilter = trim($_GET['status'] ?? '');
$where = "1=1";
$params = [];
if (!empty($statusFilter)) {
    $where .= " AND r.status = :status";
    $params[':status'] = $statusFilter;
}

$stmt = $pdo->prepare("
    SELECT r.*, u.name as author_name, c.name as category_name 
    FROM recipes r 
    JOIN users u ON r.user_id = u.id 
    JOIN categories c ON r.category_id = c.id 
    WHERE $where
    ORDER BY r.created_at DESC
");
$stmt->execute($params);
$recipes = $stmt->fetchAll();

$pageTitle = 'Manage Recipes - Admin';
require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-heading">Admin Portal</div>
        <a href="<?= SITE_URL ?>/admin/index.php" class="admin-nav-item">Overview &amp; KPIs</a>
        <a href="<?= SITE_URL ?>/admin/recipes.php" class="admin-nav-item active">Manage Recipes</a>
        <a href="<?= SITE_URL ?>/admin/users.php" class="admin-nav-item">Manage Users</a>
        <div class="admin-sidebar-heading" style="margin-top: 20px;">Quick Shortcuts</div>
        <a href="<?= SITE_URL ?>/submit-recipe.php" class="admin-nav-item">Submit New Recipe</a>
        <a href="<?= SITE_URL ?>/" class="admin-nav-item">View Live Website</a>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <div class="section-header" style="margin-bottom: 24px;">
            <div>
                <div class="section-subtitle">Moderation</div>
                <h1 class="section-title">Manage Recipes (<?= count($recipes) ?>)</h1>
            </div>
            <a href="<?= SITE_URL ?>/submit-recipe.php" class="btn btn-primary btn-sm">+ Create New Recipe</a>
        </div>

        <!-- Filter Status Tabs -->
        <div style="display: flex; gap: 10px; margin-bottom: 20px;">
            <a href="<?= SITE_URL ?>/admin/recipes.php" class="btn <?= empty($statusFilter) ? 'btn-primary' : 'btn-secondary' ?> btn-sm">All Dishes</a>
            <a href="<?= SITE_URL ?>/admin/recipes.php?status=approved" class="btn <?= $statusFilter === 'approved' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Approved</a>
            <a href="<?= SITE_URL ?>/admin/recipes.php?status=pending" class="btn <?= $statusFilter === 'pending' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Pending Approval</a>
            <a href="<?= SITE_URL ?>/admin/recipes.php?status=rejected" class="btn <?= $statusFilter === 'rejected' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">Rejected</a>
        </div>

        <!-- Table -->
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Difficulty</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recipes)): ?>
                        <tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">No recipes match this status.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recipes as $r): ?>
                            <tr>
                                <td>
                                    <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($r['slug']) ?>" target="_blank" style="font-weight: 700; color: var(--text-primary);">
                                        <?= e($r['title']) ?> ↗
                                    </a>
                                </td>
                                <td><?= e($r['author_name']) ?></td>
                                <td><?= e($r['category_name']) ?></td>
                                <td><span class="badge badge-<?= strtolower($r['difficulty']) ?>"><?= e($r['difficulty']) ?></span></td>
                                <td><?= number_format($r['views']) ?></td>
                                <td>
                                    <span class="badge" style="background: <?= $r['status'] === 'approved' ? '#10B981' : ($r['status'] === 'pending' ? '#FFB703' : '#EF4444') ?>; color: #FFF;">
                                        <?= ucfirst($r['status']) ?>
                                    </span>
                                </td>
                                <td class="admin-actions">
                                    <?php if ($r['status'] !== 'approved'): ?>
                                        <a href="<?= SITE_URL ?>/admin/recipes.php?action=approve&id=<?= $r['id'] ?>" class="btn btn-primary btn-sm" style="padding: 4px 10px; font-size: 0.8rem;">Approve</a>
                                    <?php endif; ?>
                                    <?php if ($r['status'] !== 'rejected'): ?>
                                        <a href="<?= SITE_URL ?>/admin/recipes.php?action=reject&id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 0.8rem; color:#EAB308;">Reject</a>
                                    <?php endif; ?>
                                    <a href="<?= SITE_URL ?>/admin/recipes.php?action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Permanently delete recipe?');" class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 0.8rem; color:#EF4444;">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
