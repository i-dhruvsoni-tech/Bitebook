<?php
require_once __DIR__ . '/includes/header.php';

// Pagination settings
$limit = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Filter and Search parameters
$q = trim($_GET['q'] ?? '');
$categorySlug = trim($_GET['category'] ?? '');
$sort = trim($_GET['sort'] ?? 'newest');
$difficulty = trim($_GET['difficulty'] ?? '');

$whereClauses = ["r.status = 'approved'"];
$params = [];

// Search keyword
if ($q !== '') {
    $whereClauses[] = "(r.title LIKE :q_title OR r.description LIKE :q_desc OR r.tags LIKE :q_tags)";
    $params[':q_title'] = "%$q%";
    $params[':q_desc']  = "%$q%";
    $params[':q_tags']  = "%$q%";
}

// Category filter
if ($categorySlug !== '') {
    $whereClauses[] = "c.slug = :category_slug";
    $params[':category_slug'] = $categorySlug;
}

// Difficulty filter
if ($difficulty !== '' && in_array($difficulty, ['Easy', 'Medium', 'Hard'], true)) {
    $whereClauses[] = "r.difficulty = :difficulty";
    $params[':difficulty'] = $difficulty;
}

// Quick filter
if ($sort === 'quick') {
    $whereClauses[] = "(r.prep_time + r.cook_time) > 0 AND (r.prep_time + r.cook_time) <= 30";
}

$whereSql = implode(' AND ', $whereClauses);

// Count total matching recipes
$countStmt = $pdo->prepare("
    SELECT COUNT(DISTINCT r.id) 
    FROM recipes r 
    JOIN categories c ON r.category_id = c.id 
    WHERE $whereSql
");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Sorting order
$orderBy = "r.created_at DESC";
if ($sort === 'popular') {
    $orderBy = "r.views DESC, r.created_at DESC";
} elseif ($sort === 'rated') {
    $orderBy = "avg_rating DESC, rating_count DESC, r.created_at DESC";
} elseif ($sort === 'quick') {
    $orderBy = "(r.prep_time + r.cook_time) ASC";
}

// Fetch recipes with rating aggregates
$query = "
    SELECT r.id, r.slug, r.title, r.image, r.difficulty, r.prep_time, r.cook_time, r.calories, r.views,
           c.name AS category, c.slug AS category_slug,
           COALESCE(AVG(rt.rating), 0) AS avg_rating,
           COUNT(DISTINCT rt.id) AS rating_count
    FROM recipes r
    JOIN categories c ON r.category_id = c.id
    LEFT JOIN ratings rt ON rt.recipe_id = r.id
    WHERE $whereSql
    GROUP BY r.id
    ORDER BY $orderBy
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->execute();
$recipes = $stmt->fetchAll();

// Fetch all categories for filter dropdown
$categories = getCategories($pdo);

// Helper for pagination query string
function buildFilterUrl(array $overrides = []): string {
    $current = $_GET;
    foreach ($overrides as $k => $v) {
        if ($v === null || $v === '') {
            unset($current[$k]);
        } else {
            $current[$k] = $v;
        }
    }
    $query = http_build_query($current);
    return $query ? '?' . $query : 'recipes.php';
}
?>

<div class="container" style="padding-top: 36px; padding-bottom: 70px;">
    <!-- Catalog Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 2.3rem; margin-bottom: 6px;"><?= t('catalog_title') ?></h1>
            <p style="color: var(--text-muted); font-size: 1rem;">
                <?= t('showing_recipes') ?> <?= number_format($total) ?> <?= t('authentic_recipes') ?>
                <?php if ($categorySlug): ?> in <strong style="color: var(--primary);"><?= e(tCategory($categorySlug)) ?></strong><?php endif; ?>
                <?php if ($q): ?> matching "<strong><?= e($q) ?></strong>"<?php endif; ?>
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="<?= SITE_URL ?>/meal-planner.php" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;"><?= getSvgIcon('calendar') ?> <?= t('nav_planner') ?></a>
            <a href="<?= SITE_URL ?>/shopping-list.php" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;"><?= getSvgIcon('cart') ?> <?= t('nav_shopping_list') ?></a>
        </div>
    </div>

    <!-- Smart Multi-Filter Toolbar -->
    <div class="filter-toolbar-card">
        <form method="GET" action="recipes.php" class="filter-form">
            <!-- Search Keyword -->
            <div class="filter-col-search">
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('hero_search_placeholder')) ?>" class="form-control filter-input">
            </div>

            <!-- Category Dropdown -->
            <div class="filter-col-select">
                <select name="category" class="form-control filter-select">
                    <option value=""><?= t('all_categories') ?></option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat['slug']) ?>" <?= $categorySlug === $cat['slug'] ? 'selected' : '' ?>>
                            <?= e(tCategory($cat['slug'], $cat['name'])) ?> (<?= $cat['recipe_count'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Sort By Dropdown -->
            <div class="filter-col-select">
                <select name="sort" class="form-control filter-select">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>><?= t('sort_newest') ?></option>
                    <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>><?= t('sort_popular') ?></option>
                    <option value="rated" <?= $sort === 'rated' ? 'selected' : '' ?>><?= t('sort_rated') ?></option>
                    <option value="quick" <?= $sort === 'quick' ? 'selected' : '' ?>><?= t('sort_quick') ?></option>
                </select>
            </div>

            <!-- Difficulty Dropdown -->
            <div class="filter-col-select">
                <select name="difficulty" class="form-control filter-select">
                    <option value=""><?= t('all_difficulties') ?></option>
                    <option value="Easy" <?= $difficulty === 'Easy' ? 'selected' : '' ?>><?= t('easy') ?></option>
                    <option value="Medium" <?= $difficulty === 'Medium' ? 'selected' : '' ?>><?= t('medium') ?></option>
                    <option value="Hard" <?= $difficulty === 'Hard' ? 'selected' : '' ?>><?= t('hard') ?></option>
                </select>
            </div>

            <!-- Submit & Reset -->
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm"><?= t('filter_btn') ?></button>
                <?php if ($q !== '' || $categorySlug !== '' || $sort !== 'newest' || $difficulty !== ''): ?>
                    <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-secondary btn-sm" title="Clear All Filters"><?= t('reset_btn') ?></a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Quick Filter Pills -->
        <div class="quick-filter-pills">
            <span class="quick-pill-label"><?= t('filter_btn') ?>:</span>
            <a href="<?= buildFilterUrl(['sort' => 'newest', 'difficulty' => '', 'page' => 1]) ?>" class="quick-pill <?= ($sort === 'newest' && empty($difficulty)) ? 'active' : '' ?>"><?= t('all_categories') ?></a>
            <a href="<?= buildFilterUrl(['sort' => 'quick', 'page' => 1]) ?>" class="quick-pill <?= $sort === 'quick' ? 'active' : '' ?>"><?= t('sort_quick') ?></a>
            <a href="<?= buildFilterUrl(['sort' => 'rated', 'page' => 1]) ?>" class="quick-pill <?= $sort === 'rated' ? 'active' : '' ?>"><?= t('sort_rated') ?></a>
            <a href="<?= buildFilterUrl(['sort' => 'popular', 'page' => 1]) ?>" class="quick-pill <?= $sort === 'popular' ? 'active' : '' ?>"><?= t('sort_popular') ?></a>
            <a href="<?= buildFilterUrl(['difficulty' => 'Easy', 'page' => 1]) ?>" class="quick-pill <?= $difficulty === 'Easy' ? 'active' : '' ?>"><?= t('easy') ?></a>
        </div>
    </div>

    <!-- Recipes Grid -->
    <?php if (empty($recipes)): ?>
        <div class="empty-state-card" style="text-align: center; padding: 60px 20px; background: var(--surface-card, #fff); border-radius: var(--radius-md, 14px); border: 1px solid var(--border-color, #E2E8F0); margin-top: 20px;">
            <div style="width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 50%; background: var(--bg-subtle, #F1F5F9); display: flex; align-items: center; justify-content: center; color: var(--text-muted);"><?= getSvgIcon('search') ?></div>
            <h3 style="font-size: 1.4rem; margin-bottom: 8px;"><?= t('no_recipes_found') ?></h3>
            <p style="color: var(--text-muted); margin-bottom: 24px; max-width: 440px; margin-inline: auto;">
                <?= t('no_recipes_found') ?>
            </p>
            <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-primary"><?= t('clear_filters') ?></a>
        </div>
    <?php else: ?>
        <div class="recipe-grid" style="margin-top: 28px;">
            <?php foreach ($recipes as $recipe): ?>
                <?php 
                $imgSrc = str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']);
                $recipeUrl = !empty($recipe['slug']) ? SITE_URL . '/recipe.php?slug=' . e($recipe['slug']) : SITE_URL . '/recipe.php?id=' . $recipe['id'];
                $isSaved = isSaved($pdo, (int)$recipe['id'], getCurrentUserId());
                $totalTime = (int)$recipe['prep_time'] + (int)$recipe['cook_time'];
                ?>
                <article class="recipe-card">
                    <div class="recipe-card-media">
                        <!-- Difficulty & Video Badges -->
                        <div class="recipe-card-badges">
                            <?php if (!empty($recipe['difficulty'])): ?>
                                <span class="badge badge-<?= strtolower($recipe['difficulty']) ?>"><?= t(strtolower($recipe['difficulty'])) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($recipe['video_url'])): ?>
                                <?php $platform = getVideoPlatformInfo($recipe['video_url']); ?>
                                <span class="badge" style="background: <?= ($platform && $platform['platform'] === 'instagram') ? 'linear-gradient(45deg, #f09433 0%, #dc2743 50%, #bc1888 100%)' : (($platform && $platform['platform'] === 'facebook') ? '#1877F2' : 'rgba(239, 68, 68, 0.95)') ?>; color: #fff; display: inline-flex; align-items: center; gap: 3px;" title="Includes <?= e($platform['name'] ?? 'Video') ?> Tutorial">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> <?= e($platform['name'] ?? 'Video') ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- 1-Click Card Bookmark Button -->
                        <button type="button" class="recipe-bookmark-btn btn-bookmark-ajax <?= $isSaved ? 'saved' : '' ?>" data-recipe-id="<?= $recipe['id'] ?>" title="<?= $isSaved ? 'Remove Bookmark' : 'Save Recipe' ?>">
                            <?= $isSaved ? getSvgIcon('bookmark-fill') : getSvgIcon('bookmark') ?>
                        </button>

                        <a href="<?= $recipeUrl ?>">
                            <img src="<?= $imgSrc ?>" alt="<?= e($recipe['title']) ?>" class="recipe-card-img" loading="lazy">
                        </a>
                    </div>

                    <div class="recipe-card-body">
                        <div class="recipe-card-category"><?= e(tCategory($recipe['category_slug'] ?? '', $recipe['category'])) ?></div>
                        <h3 class="recipe-title">
                            <a href="<?= $recipeUrl ?>"><?= e(tRecipeTitle($recipe)) ?></a>
                        </h3>

                        <!-- Rating Stars -->
                        <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 12px; font-size: 0.88rem;">
                            <?= renderStars((float)$recipe['avg_rating']) ?>
                            <span style="font-weight: 700; color: var(--text-primary);"><?= number_format((float)$recipe['avg_rating'], 1) ?></span>
                            <span style="color: var(--text-muted); font-size: 0.78rem;">(<?= (int)$recipe['rating_count'] ?>)</span>
                        </div>

                        <!-- Card Metrics Footer -->
                        <div class="recipe-card-footer">
                            <?php if ($totalTime > 0): ?>
                                <span class="card-metric" title="Total cooking time">
                                    <?= getSvgIcon('clock') ?> <?= formatTime($totalTime) ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($recipe['calories'])): ?>
                                <span class="card-metric" title="Estimated calories">
                                    <?= getSvgIcon('flame') ?> <?= (int)$recipe['calories'] ?> kcal
                                </span>
                            <?php endif; ?>
                            <span class="card-metric" style="margin-left: auto;" title="Total views">
                                <?= getSvgIcon('eye') ?> <?= number_format($recipe['views']) ?> <?= t('views') ?>
                            </span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav class="pagination" style="margin-top: 48px;">
                <?php if ($page > 1): ?>
                    <a href="<?= buildFilterUrl(['page' => $page - 1]) ?>" class="btn btn-outline" style="min-width: auto; padding: 8px 16px;">&laquo; <?= t('previous') ?></a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                        <a href="<?= buildFilterUrl(['page' => $i]) ?>" class="btn <?= $i === $page ? 'active' : 'btn-outline' ?>"><?= $i ?></a>
                    <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                        <span style="padding: 8px; color: var(--text-muted);">&hellip;</span>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= buildFilterUrl(['page' => $page + 1]) ?>" class="btn btn-outline" style="min-width: auto; padding: 8px 16px;"><?= t('next') ?> &raquo;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
