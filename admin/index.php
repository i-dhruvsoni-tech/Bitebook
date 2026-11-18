<?php
// admin/index.php - Administration Dashboard & Analytics
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/i18n.php';
requireAdmin();

$stats = getAdminStats($pdo);

// Fetch recent recipes
$recentRecipes = $pdo->query("
    SELECT r.*, u.name as author_name, c.name as category_name 
    FROM recipes r 
    JOIN users u ON r.user_id = u.id 
    JOIN categories c ON r.category_id = c.id 
    ORDER BY r.created_at DESC 
    LIMIT 6
")->fetchAll();

// Fetch pending recipes
$pendingRecipes = $pdo->query("
    SELECT r.*, u.name as author_name, c.name as category_name 
    FROM recipes r 
    JOIN users u ON r.user_id = u.id 
    JOIN categories c ON r.category_id = c.id 
    WHERE r.status = 'pending'
    ORDER BY r.created_at DESC
")->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">

<div class="admin-layout">
    <!-- Admin Navigation Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-heading">Admin Portal</div>
        <a href="<?= SITE_URL ?>/admin/index.php" class="admin-nav-item active">Overview &amp; KPIs</a>
        <a href="<?= SITE_URL ?>/admin/recipes.php" class="admin-nav-item">Manage Recipes</a>
        <a href="<?= SITE_URL ?>/admin/users.php" class="admin-nav-item">Manage Users</a>
        <div class="admin-sidebar-heading" style="margin-top: 20px;">Quick Shortcuts</div>
        <a href="<?= SITE_URL ?>/submit-recipe.php" class="admin-nav-item">Submit New Recipe</a>
        <a href="<?= SITE_URL ?>/" class="admin-nav-item">View Live Website</a>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main">
        <div class="section-header" style="margin-bottom: 24px;">
            <div>
                <div class="section-subtitle">Administration</div>
                <h1 class="section-title">Platform Performance</h1>
            </div>
            <span class="badge badge-primary">Admin Mode Active</span>
        </div>

        <!-- KPI Cards Grid -->
        <div class="admin-stats-grid">
            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-icon-recipes"><?= getSvgIcon('chef-hat') ?></div>
                <div class="admin-stat-info">
                    <h4>Total Recipes</h4>
                    <div class="stat-number"><?= number_format($stats['total_recipes']) ?></div>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-icon-pending"><?= getSvgIcon('clock') ?></div>
                <div class="admin-stat-info">
                    <h4>Pending Approval</h4>
                    <div class="stat-number"><?= number_format($stats['pending_recipes']) ?></div>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-icon-users"><?= getSvgIcon('users') ?></div>
                <div class="admin-stat-info">
                    <h4>Registered Foodies</h4>
                    <div class="stat-number"><?= number_format($stats['total_users']) ?></div>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon stat-icon-views"><?= getSvgIcon('eye') ?></div>
                <div class="admin-stat-info">
                    <h4>Total Recipe Views</h4>
                    <div class="stat-number"><?= number_format($stats['total_views'] ?? 0) ?></div>
                </div>
            </div>
        </div>

        <!-- Pending Moderation Table -->
        <?php if (!empty($pendingRecipes)): ?>
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 1.4rem; margin-bottom: 16px; color: #EAB308;">Recipes Awaiting Review (<?= count($pendingRecipes) ?>)</h2>
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Recipe Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingRecipes as $pr): ?>
                                <tr>
                                    <td><strong><?= e($pr['title']) ?></strong></td>
                                    <td><?= e($pr['author_name']) ?></td>
                                    <td><?= e($pr['category_name']) ?></td>
                                    <td><?= timeAgo($pr['created_at']) ?></td>
                                    <td class="admin-actions">
                                        <a href="<?= SITE_URL ?>/admin/recipes.php?action=approve&id=<?= $pr['id'] ?>" class="btn btn-primary btn-sm">Approve</a>
                                        <a href="<?= SITE_URL ?>/admin/recipes.php?action=reject&id=<?= $pr['id'] ?>" class="btn btn-secondary btn-sm" style="color:#EF4444;">Reject</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Recent Recipes -->
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="font-size: 1.4rem;">Recent Submissions</h2>
                <a href="<?= SITE_URL ?>/admin/recipes.php" class="btn btn-secondary btn-sm">View All →</a>
            </div>

            <div class="admin-table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Recipe</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Difficulty</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentRecipes as $r): ?>
                            <tr>
                                <td>
                                    <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($r['slug']) ?>" target="_blank" style="font-weight: 700; color: var(--text-primary);">
                                        <?= e($r['title']) ?> ↗
                                    </a>
                                </td>
                                <td><?= e($r['author_name']) ?></td>
                                <td><?= e($r['category_name']) ?></td>
                                <td><span class="badge badge-<?= strtolower($r['difficulty']) ?>"><?= e($r['difficulty']) ?></span></td>
                                <td><?= $r['views'] ?></td>
                                <td>
                                    <span class="badge" style="background: <?= $r['status'] === 'approved' ? '#10B981' : '#FFB703' ?>; color: #FFF;">
                                        <?= ucfirst($r['status']) ?>
                                    </span>
                                </td>
                                <td class="admin-actions">
                                    <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($r['slug']) ?>" class="btn btn-secondary btn-sm">View</a>
                                    <a href="<?= SITE_URL ?>/admin/recipes.php?action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Delete this recipe?');" class="btn btn-secondary btn-sm" style="color: #EF4444;">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
