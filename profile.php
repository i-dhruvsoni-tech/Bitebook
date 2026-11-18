<?php
// profile.php - User Profile & Culinary Dashboard
$pageTitle = 'My Chef Profile';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$userId = (int)$_SESSION['user_id'];
$activeTab = trim($_GET['tab'] ?? 'my-recipes');

// Fetch user data
$uStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$uStmt->execute([$userId]);
$user = $uStmt->fetch();

// Handle Profile Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $newPass = $_POST['new_password'] ?? '';

    if (!empty($name)) {
        if (!empty($newPass)) {
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET name = ?, bio = ?, password = ? WHERE id = ?");
            $upd->execute([$name, $bio, $hashed, $userId]);
        } else {
            $upd = $pdo->prepare("UPDATE users SET name = ?, bio = ? WHERE id = ?");
            $upd->execute([$name, $bio, $userId]);
        }
        $_SESSION['user_name'] = $name;
        setFlash('success', 'Profile updated successfully!');
        redirect(SITE_URL . '/profile.php?tab=settings');
    }
}

// 1. My Recipes
$myRecipesStmt = $pdo->prepare("
    SELECT r.*, c.name as category_name,
           COALESCE(AVG(rt.rating), 0) as avg_rating,
           COUNT(DISTINCT rt.id) as rating_count
    FROM recipes r
    JOIN categories c ON r.category_id = c.id
    LEFT JOIN ratings rt ON rt.recipe_id = r.id
    WHERE r.user_id = ?
    GROUP BY r.id
    ORDER BY r.created_at DESC
");
$myRecipesStmt->execute([$userId]);
$myRecipes = $myRecipesStmt->fetchAll();

// 2. Saved Bookmarks
$savedStmt = $pdo->prepare("
    SELECT r.*, c.name as category_name, u.name as author_name,
           COALESCE(AVG(rt.rating), 0) as avg_rating,
           COUNT(DISTINCT rt.id) as rating_count
    FROM saved_recipes sr
    JOIN recipes r ON sr.recipe_id = r.id
    JOIN categories c ON r.category_id = c.id
    JOIN users u ON r.user_id = u.id
    LEFT JOIN ratings rt ON rt.recipe_id = r.id
    WHERE sr.user_id = ? AND r.status = 'approved'
    GROUP BY r.id
    ORDER BY sr.created_at DESC
");
$savedStmt->execute([$userId]);
$savedRecipes = $savedStmt->fetchAll();

// 3. Liked Recipes
$likedStmt = $pdo->prepare("
    SELECT r.*, c.name as category_name, u.name as author_name,
           COALESCE(AVG(rt.rating), 0) as avg_rating,
           COUNT(DISTINCT rt.id) as rating_count
    FROM likes lk
    JOIN recipes r ON lk.recipe_id = r.id
    JOIN categories c ON r.category_id = c.id
    JOIN users u ON r.user_id = u.id
    LEFT JOIN ratings rt ON rt.recipe_id = r.id
    WHERE lk.user_id = ? AND r.status = 'approved'
    GROUP BY r.id
    ORDER BY lk.created_at DESC
");
$likedStmt->execute([$userId]);
$likedRecipes = $likedStmt->fetchAll();
?>

<div class="container" style="padding-top: 30px;">
    <!-- Profile Header Card -->
    <div class="auth-card" style="max-width: 100%; margin-bottom: 36px; padding: 32px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div class="user-avatar-sm" style="width: 72px; height: 72px; font-size: 2rem; border-radius: var(--radius-md);">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 style="font-size: 1.8rem; margin: 0;"><?= e($user['name']) ?></h1>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge badge-primary">Admin Chef</span>
                    <?php else: ?>
                        <span class="badge badge-easy">Verified Foodie</span>
                    <?php endif; ?>
                </div>
                <div style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;"><?= e($user['email']) ?> &bull; Joined <?= date('M Y', strtotime($user['created_at'])) ?></div>
                <p style="color: var(--text-secondary); font-size: 0.95rem; margin-top: 8px; max-width: 600px;">
                    <?= e($user['bio'] ?: 'Passionate about culinary arts and sharing great food with the world.') ?>
                </p>
            </div>
        </div>

        <div>
            <a href="<?= SITE_URL ?>/submit-recipe.php" class="btn btn-primary">+ Create New Recipe</a>
        </div>
    </div>

    <!-- Profile Tabs -->
    <div style="display: flex; gap: 12px; border-bottom: 1px solid var(--border-color); margin-bottom: 30px; overflow-x: auto; padding-bottom: 2px;">
        <a href="?tab=my-recipes" class="btn <?= $activeTab === 'my-recipes' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
            My Recipes (<?= count($myRecipes) ?>)
        </a>
        <a href="?tab=saved" class="btn <?= $activeTab === 'saved' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
            Saved Bookmarks (<?= count($savedRecipes) ?>)
        </a>
        <a href="?tab=liked" class="btn <?= $activeTab === 'liked' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
            Liked Dishes (<?= count($likedRecipes) ?>)
        </a>
        <a href="?tab=settings" class="btn <?= $activeTab === 'settings' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
            Account Settings
        </a>
    </div>

    <!-- Tab 1: My Recipes -->
    <?php if ($activeTab === 'my-recipes'): ?>
        <?php if (empty($myRecipes)): ?>
            <div style="text-align: center; padding: 60px 20px; background: var(--bg-surface); border-radius: var(--radius-lg); border: 1px dashed var(--border-color); margin-bottom: 40px;">
                <div style="width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 50%; background: var(--bg-subtle, #F1F5F9); display: flex; align-items: center; justify-content: center; color: var(--text-muted);"><?= getSvgIcon('chef-hat') ?></div>
                <h3>You haven't submitted any recipes yet</h3>
                <p style="color: var(--text-muted); margin: 10px 0 20px;">Share your secret family recipes or weeknight favorites with the community.</p>
                <a href="<?= SITE_URL ?>/submit-recipe.php" class="btn btn-primary">Submit First Recipe</a>
            </div>
        <?php else: ?>
            <div class="recipe-grid">
                <?php foreach ($myRecipes as $recipe): ?>
                    <div class="recipe-card">
                        <div class="recipe-card-media">
                            <div class="recipe-card-badges">
                                <span class="badge badge-<?= strtolower($recipe['difficulty']) ?>"><?= e($recipe['difficulty']) ?></span>
                                <span class="badge" style="background: <?= $recipe['status'] === 'approved' ? '#10B981' : '#FFB703' ?>; color: #FFF;">
                                    <?= ucfirst($recipe['status']) ?>
                                </span>
                            </div>
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>">
                                <img src="<?= str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>" class="recipe-card-img">
                            </a>
                        </div>
                        <div class="recipe-card-body">
                            <div class="recipe-card-category"><?= e($recipe['category_name']) ?></div>
                            <h3 class="recipe-card-title">
                                <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>"><?= e($recipe['title']) ?></a>
                            </h3>
                            <div class="recipe-card-footer">
                                <span style="display: inline-flex; align-items: center; gap: 4px;"><?= getSvgIcon('eye') ?> <?= $recipe['views'] ?> views</span>
                                <div><?= renderStars((float)$recipe['avg_rating']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <!-- Tab 2: Saved Bookmarks -->
    <?php elseif ($activeTab === 'saved'): ?>
        <?php if (empty($savedRecipes)): ?>
            <div style="text-align: center; padding: 60px 20px; background: var(--bg-surface); border-radius: var(--radius-lg); border: 1px dashed var(--border-color); margin-bottom: 40px;">
                <div style="width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 50%; background: var(--bg-subtle, #F1F5F9); display: flex; align-items: center; justify-content: center; color: var(--text-muted);"><?= getSvgIcon('bookmark') ?></div>
                <h3>Your saved cookbook is empty</h3>
                <p style="color: var(--text-muted); margin: 10px 0 20px;">Click the bookmark icon on any recipe card to save it for easy access later.</p>
                <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-secondary">Browse Recipes</a>
            </div>
        <?php else: ?>
            <div class="recipe-grid">
                <?php foreach ($savedRecipes as $recipe): ?>
                    <div class="recipe-card">
                        <div class="recipe-card-media">
                            <button class="recipe-bookmark-btn btn-bookmark-ajax saved" data-recipe-id="<?= $recipe['id'] ?>"><?= getSvgIcon('bookmark-fill') ?></button>
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>">
                                <img src="<?= str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>" class="recipe-card-img">
                            </a>
                        </div>
                        <div class="recipe-card-body">
                            <div class="recipe-card-category"><?= e($recipe['category_name']) ?></div>
                            <h3 class="recipe-card-title">
                                <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>"><?= e($recipe['title']) ?></a>
                            </h3>
                            <div class="recipe-card-footer">
                                <span>by <?= e($recipe['author_name']) ?></span>
                                <div><?= renderStars((float)$recipe['avg_rating']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <!-- Tab 3: Liked Recipes -->
    <?php elseif ($activeTab === 'liked'): ?>
        <?php if (empty($likedRecipes)): ?>
            <div style="text-align: center; padding: 60px 20px; background: var(--bg-surface); border-radius: var(--radius-lg); border: 1px dashed var(--border-color); margin-bottom: 40px;">
                <div style="width: 56px; height: 56px; margin: 0 auto 12px; border-radius: 50%; background: var(--bg-subtle, #F1F5F9); display: flex; align-items: center; justify-content: center; color: var(--text-muted);"><?= getSvgIcon('heart') ?></div>
                <h3>No liked recipes yet</h3>
                <p style="color: var(--text-muted); margin: 10px 0 20px;">Give a heart to recipes you love to see them grouped here.</p>
                <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-secondary">Discover Food</a>
            </div>
        <?php else: ?>
            <div class="recipe-grid">
                <?php foreach ($likedRecipes as $recipe): ?>
                    <div class="recipe-card">
                        <div class="recipe-card-media">
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>">
                                <img src="<?= str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>" class="recipe-card-img">
                            </a>
                        </div>
                        <div class="recipe-card-body">
                            <div class="recipe-card-category"><?= e($recipe['category_name']) ?></div>
                            <h3 class="recipe-card-title">
                                <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>"><?= e($recipe['title']) ?></a>
                            </h3>
                            <div class="recipe-card-footer">
                                <span>by <?= e($recipe['author_name']) ?></span>
                                <div><?= renderStars((float)$recipe['avg_rating']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <!-- Tab 4: Account Settings -->
    <?php elseif ($activeTab === 'settings'): ?>
        <div class="auth-card" style="max-width: 600px; margin: 0 auto 40px; padding: 36px;">
            <h3 style="font-size: 1.3rem; margin-bottom: 20px;">Edit Chef Profile</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="<?= e($user['name']) ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address (Read-only)</label>
                    <input type="email" value="<?= e($user['email']) ?>" class="form-control" disabled style="opacity: 0.7;">
                </div>

                <div class="form-group">
                    <label class="form-label">Biography &amp; Cooking Philosophy</label>
                    <textarea name="bio" class="form-control" rows="3"><?= e($user['bio']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Change Password (leave blank to keep current)</label>
                    <input type="password" name="new_password" placeholder="New password" class="form-control">
                </div>

                <button type="submit" name="update_profile" class="btn btn-primary" style="width: 100%;">
                    Save Profile Changes
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
