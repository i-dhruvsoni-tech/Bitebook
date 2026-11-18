<?php
// categories.php - Cuisines & Cooking Categories Directory
require_once __DIR__ . '/includes/header.php';
$pageTitle = t('browse_by_category');
$categories = getCategories($pdo);
?>

<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <div class="section-heading">
        <h2><?= t('browse_by_category') ?></h2>
        <p style="color: var(--text-muted); margin-top: 10px; max-width: 600px; margin-left: auto; margin-right: auto;">
            <?= t('hero_subtitle') ?>
        </p>
    </div>

    <div class="recipe-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= SITE_URL ?>/recipes.php?category=<?= e($cat['slug']) ?>" class="category-card">
                <div class="cat-icon"><?= $cat['icon'] ?></div>
                <h3 class="category-name"><?= e(tCategory($cat['slug'], $cat['name'])) ?></h3>
                <p class="category-desc"><?= e($cat['description']) ?></p>
                <div class="category-meta">
                    <span class="badge badge-primary"><?= (int)$cat['recipe_count'] ?> <?= t('recipes_count') ?></span>
                    <span class="category-browse"><?= t('view_all_recipes') ?> &rarr;</span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
