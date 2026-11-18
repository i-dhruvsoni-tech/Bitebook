<?php
// search.php - Full Text Recipe & Ingredient Search
$pageTitle = 'Search Archive';
require_once __DIR__ . '/includes/header.php';

$query = trim($_GET['q'] ?? '');
$recipes = [];

if (!empty($query)) {
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as author_name, c.name as category_name, c.slug as category_slug,
               COALESCE(AVG(rt.rating), 0) as avg_rating,
               COUNT(DISTINCT rt.id) as rating_count,
               COUNT(DISTINCT l.id) as like_count
        FROM recipes r
        JOIN categories c ON r.category_id = c.id
        JOIN users u ON r.user_id = u.id
        LEFT JOIN ratings rt ON rt.recipe_id = r.id
        LEFT JOIN likes l ON l.recipe_id = r.id
        WHERE r.status = 'approved' AND (
            r.title LIKE :q_title OR
            r.description LIKE :q_desc OR
            r.tags LIKE :q_tags OR
            c.name LIKE :q_cat OR
            r.ingredients LIKE :q_ing
        )
        GROUP BY r.id
        ORDER BY r.views DESC, r.created_at DESC
    ");
    $searchTerm = '%' . $query . '%';
    $stmt->execute([
        ':q_title' => $searchTerm,
        ':q_desc'  => $searchTerm,
        ':q_tags'  => $searchTerm,
        ':q_cat'   => $searchTerm,
        ':q_ing'   => $searchTerm,
    ]);
    $recipes = $stmt->fetchAll();
}
?>

<div class="container" style="padding-top: 24px;">
    <!-- Search Bar -->
    <div style="max-width: 620px; margin: 0 auto 36px; text-align: center;">
        <h1 style="font-size: 2.4rem; margin-bottom: 14px;">Recipe Search</h1>
        <form action="<?= SITE_URL ?>/search.php" method="GET" class="hero-search-card" style="box-shadow: var(--shadow-sm);">
            <div class="hero-search-icon">
                <?= getSvgIcon('search') ?>
            </div>
            <input type="text" name="q" value="<?= e($query) ?>" placeholder="Search by name, tags, or ingredients..." required>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>

    <!-- Search Results Header -->
    <?php if (!empty($query)): ?>
        <div class="section-header">
            <div>
                <div class="section-kicker">Results for</div>
                <h2 class="section-title">"<?= e($query) ?>" (<?= count($recipes) ?> found)</h2>
            </div>
        </div>

        <?php if (empty($recipes)): ?>
            <div style="text-align: center; padding: 50px 20px; background: var(--bg-surface); border-radius: var(--radius-md); border: 1px dashed var(--border-color); margin-bottom: 40px;">
                <h3 style="font-size: 1.3rem; margin-bottom: 8px;">No matching recipes located</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 18px;">Try broader terms like "pasta", "curry", or use our Pantry Matcher.</p>
                <div style="display: flex; gap: 10px; justify-content: center;">
                    <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-secondary btn-sm">Full Catalog</a>
                    <a href="<?= SITE_URL ?>/fridge-matcher.php" class="btn btn-primary btn-sm">Pantry Matcher</a>
                </div>
            </div>
        <?php else: ?>
            <div class="recipe-grid">
                <?php foreach ($recipes as $recipe): ?>
                    <?php $isSaved = isSaved($pdo, (int)$recipe['id'], getCurrentUserId()); ?>
                    <div class="recipe-card">
                        <div class="recipe-card-media">
                            <div class="recipe-card-badges">
                                <span class="badge badge-<?= strtolower($recipe['difficulty']) ?>"><?= e($recipe['difficulty']) ?></span>
                            </div>
                            <button class="recipe-bookmark-btn btn-bookmark-ajax <?= $isSaved ? 'saved' : '' ?>" data-recipe-id="<?= $recipe['id'] ?>" title="Save to Bookmarks">
                                <?= $isSaved ? getSvgIcon('bookmark-fill') : getSvgIcon('bookmark') ?>
                            </button>
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>">
                                <img src="<?= str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>" class="recipe-card-img" loading="lazy">
                            </a>
                        </div>
                        <div class="recipe-card-body">
                            <div class="recipe-card-category"><?= e($recipe['category_name']) ?></div>
                            <h3 class="recipe-card-title">
                                <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>"><?= e($recipe['title']) ?></a>
                            </h3>
                            <p class="recipe-card-desc"><?= e($recipe['description']) ?></p>
                            <div class="recipe-card-footer">
                                <div class="recipe-meta-pill">
                                    <?= getSvgIcon('clock') ?> <?= formatTime((int)$recipe['prep_time'] + (int)$recipe['cook_time']) ?>
                                </div>
                                <div>
                                    <?= renderStars((float)$recipe['avg_rating']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
