<?php
// recipe.php - Editorial Recipe View & Interactive Tools
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/i18n.php';

$slug = trim($_GET['slug'] ?? '');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$recipe = null;
if (!empty($slug)) {
    $recipe = getRecipeBySlug($pdo, $slug);
} elseif ($id > 0) {
    $recipe = getRecipeById($pdo, $id);
}

if (!$recipe) {
    $pageTitle = 'Recipe Not Found';
    require_once __DIR__ . '/includes/header.php';
    echo "<div class='container' style='padding:80px 20px; text-align:center;'>
        <h1 style='font-size:2rem; margin-bottom:10px;'>Recipe Not Found</h1>
        <p style='color:var(--text-muted); margin-bottom:20px;'>The requested dish could not be located in our archives.</p>
        <a href='" . SITE_URL . "/recipes.php' class='btn btn-primary'>Browse All Recipes</a>
    </div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Increment view count
incrementRecipeViews($pdo, (int)$recipe['id']);

$currentUserId = getCurrentUserId();
$isLiked = isLiked($pdo, (int)$recipe['id'], $currentUserId);
$isSaved = isSaved($pdo, (int)$recipe['id'], $currentUserId);
$userRating = getUserRating($pdo, (int)$recipe['id'], $currentUserId);
$comments = getRecipeComments($pdo, (int)$recipe['id']);
$likeCount = getLikeCount($pdo, (int)$recipe['id']);

// Handle Actions (Delete Recipe, Delete Comment)
$action = trim($_GET['action'] ?? '');
if ($action === 'delete_recipe') {
    if (isAdmin() || (isLoggedIn() && (int)$recipe['user_id'] === (int)$currentUserId)) {
        $del = $pdo->prepare("DELETE FROM recipes WHERE id = ?");
        $del->execute([$recipe['id']]);
        setFlash('success', 'Recipe "' . $recipe['title'] . '" has been permanently deleted.');
        redirect(SITE_URL . '/recipes.php');
    } else {
        setFlash('error', 'You do not have permission to delete this recipe.');
        redirect(SITE_URL . '/recipe.php?slug=' . e($recipe['slug']));
    }
}

if ($action === 'delete_comment') {
    $commentId = (int)($_GET['comment_id'] ?? 0);
    if ($commentId > 0 && isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
        $stmt->execute([$commentId]);
        $cUserId = (int)$stmt->fetchColumn();
        if (isAdmin() || $cUserId === (int)$currentUserId) {
            $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$commentId]);
            setFlash('success', 'Review deleted successfully.');
        }
    }
    redirect(SITE_URL . '/recipe.php?slug=' . e($recipe['slug']) . '#reviews');
}

// Handle Comment & Rating Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    if (!isLoggedIn()) {
        setFlash('warning', 'Please sign in to leave a comment or review.');
        redirect(SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
    $commentText = trim($_POST['comment'] ?? '');
    $submittedRating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

    $uploadedReviewImage = null;
    if (isset($_FILES['review_image']) && $_FILES['review_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadImage($_FILES['review_image'], 'review');
        if ($uploaded) {
            $uploadedReviewImage = $uploaded;
        }
    }

    if (!empty($commentText)) {
        $ins = $pdo->prepare("INSERT INTO comments (recipe_id, user_id, comment, image) VALUES (?, ?, ?, ?)");
        $ins->execute([$recipe['id'], $currentUserId, $commentText, $uploadedReviewImage]);
    }

    if ($submittedRating >= 1 && $submittedRating <= 5) {
        $rateStmt = $pdo->prepare("INSERT INTO ratings (recipe_id, user_id, rating) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating)");
        $rateStmt->execute([$recipe['id'], $currentUserId, $submittedRating]);
    }

    setFlash('success', 'Your review and culinary notes have been posted!');
    redirect(SITE_URL . '/recipe.php?slug=' . e($recipe['slug']) . '#reviews');
}

$pageTitle = $recipe['title'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 24px;">
    <!-- Recipe Hero Header -->
    <div class="recipe-hero-header">
        <div style="display: flex; gap: 8px; margin-bottom: 12px; align-items: center;">
            <a href="<?= SITE_URL ?>/recipes.php?category=<?= e($recipe['category_slug']) ?>" class="badge badge-primary">
                <?= e(tCategory($recipe['category_slug'] ?? '', $recipe['category_name'])) ?>
            </a>
            <span class="badge badge-<?= strtolower($recipe['difficulty']) ?>"><?= t(strtolower($recipe['difficulty'])) ?></span>
            <span style="font-size: 0.82rem; color: var(--text-muted); margin-left: auto; display: flex; align-items: center; gap: 4px;">
                <?= getSvgIcon('eye') ?> <?= number_format($recipe['views']) ?> <?= t('views') ?>
            </span>
        </div>

        <h1 style="font-size: 2.7rem; margin-bottom: 12px; line-height: 1.15;"><?= e(tRecipeTitle($recipe)) ?></h1>
        <p style="font-size: 1.08rem; color: var(--text-secondary); max-width: 800px; line-height: 1.65;">
            <?= e($recipe['description']) ?>
        </p>

        <!-- Meta Bar with Author -->
        <div class="recipe-meta-bar">
            <div class="author-chip">
                <div class="user-avatar-sm" style="width: 34px; height: 34px; font-size: 0.85rem;">
                    <?= strtoupper(substr($recipe['author_name'], 0, 1)) ?>
                </div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; letter-spacing: 0.04em;"><?= t('recipe_by') ?></div>
                    <div style="font-weight: 600; color: var(--text-primary); font-size: 0.92rem;"><?= e($recipe['author_name']) ?></div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 6px; margin-left: auto;">
                <?= renderStars((float)$recipe['avg_rating']) ?>
                <span style="font-weight: 600; color: var(--text-muted); font-size: 0.85rem;">(<?= $recipe['rating_count'] ?> <?= t('reviews') ?>)</span>
            </div>
        </div>
    </div>

    <!-- Main Content & Sidebar Grid -->
    <div class="recipe-detail-grid">
        <!-- Main Column -->
        <div>
            <!-- Media Image -->
            <div class="recipe-main-media">
                <img src="<?= str_starts_with($recipe['image'], 'http') ? e($recipe['image']) : UPLOAD_URL . e($recipe['image']) ?>" alt="<?= e($recipe['title']) ?>">
            </div>

            <!-- Video Embed (YouTube, Instagram, or Facebook) with Language Synchronization -->
            <?php 
                $activeVideoUrl = tRecipeVideo($recipe);
                $videoInfo = !empty($activeVideoUrl) ? getVideoPlatformInfo($activeVideoUrl) : null;
                if ($videoInfo): 
                    $currentLangName = ['en' => 'English', 'hi' => 'हिन्दी', 'gu' => 'ગુજરાતી'][getCurrentLang()] ?? 'English';
            ?>
                <div class="recipe-video-section" style="margin-bottom: 28px; background: var(--bg-card); border-radius: 16px; padding: 20px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                        <h3 style="font-size: 1.2rem; margin: 0; display: flex; align-items: center; gap: 8px; color: var(--text-primary);">
                            <?= $videoInfo['icon'] ?>
                            <?= e($videoInfo['name']) ?> Video Tutorial
                            <span class="badge" style="background: rgba(var(--primary-rgb, 255, 107, 53), 0.15); color: var(--primary); font-size: 0.75rem; padding: 2px 8px; border-radius: 12px; margin-left: 4px;">
                                🌐 <?= e($currentLangName) ?>
                            </span>
                        </h3>
                        <a href="<?= e($videoInfo['watch_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="font-size: 0.8rem; padding: 4px 10px;">
                            Watch on <?= e($videoInfo['name']) ?> ↗
                        </a>
                    </div>
                    <?php if ($videoInfo['platform'] === 'instagram'): ?>
                        <div style="max-width: 500px; margin: 0 auto; overflow: hidden; border-radius: 12px;">
                            <iframe 
                                src="<?= e($videoInfo['embed_url']) ?>" 
                                title="Instagram Video Tutorial" 
                                frameborder="0" 
                                scrolling="no" 
                                allowtransparency="true" 
                                style="width: 100%; min-height: 520px; border: none; overflow: hidden;">
                            </iframe>
                        </div>
                    <?php else: ?>
                        <div style="position: relative; padding-bottom: <?= $videoInfo['aspect_ratio'] ?>; height: 0; overflow: hidden; border-radius: 12px; background: #000;">
                            <iframe 
                                src="<?= e($videoInfo['embed_url']) ?>" 
                                title="Recipe Video Tutorial" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen 
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;">
                            </iframe>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Quick Metrics -->
            <div class="recipe-quick-metrics">
                <div class="metric-box">
                    <span class="metric-icon"><?= getSvgIcon('clock') ?></span>
                    <span class="metric-title"><?= t('prep_time') ?></span>
                    <span class="metric-value"><?= formatTime((int)$recipe['prep_time']) ?></span>
                </div>
                <div class="metric-box">
                    <span class="metric-icon"><?= getSvgIcon('clock') ?></span>
                    <span class="metric-title"><?= t('cook_time') ?></span>
                    <span class="metric-value"><?= formatTime((int)$recipe['cook_time']) ?></span>
                </div>
                <div class="metric-box">
                    <span class="metric-icon"><?= getSvgIcon('users') ?></span>
                    <span class="metric-title"><?= t('servings') ?></span>
                    <span class="metric-value"><?= $recipe['servings'] ?></span>
                </div>
                <div class="metric-box">
                    <span class="metric-icon"><?= getSvgIcon('flame') ?></span>
                    <span class="metric-title"><?= t('calories') ?></span>
                    <span class="metric-value"><?= $recipe['calories'] > 0 ? $recipe['calories'] . ' kcal' : 'N/A' ?></span>
                </div>
            </div>

            <!-- Nutrition & Macro Breakdown Card -->
            <div class="nutrition-card">
                <div class="nutrition-header">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="display: inline-flex; align-items: center; color: var(--primary);"><?= getSvgIcon('sparkles') ?></span>
                        <div>
                            <h3 style="font-size: 1rem; margin: 0; color: var(--text-primary);"><?= t('nutritional_profile') ?></h3>
                            <span style="font-size: 0.78rem; color: var(--text-muted);"><?= t('estimated_nutrients') ?></span>
                        </div>
                    </div>
                    <div class="nutrition-cal-badge">
                        <span class="cal-val"><?= (int)($recipe['calories'] ?: 320) ?></span>
                        <span class="cal-unit">kcal</span>
                    </div>
                </div>
                
                <div class="macro-bars-grid">
                    <div class="macro-stat">
                        <div class="macro-label"><span><?= t('protein') ?></span> <strong><?= (int)($recipe['protein'] ?: 10) ?>g</strong></div>
                        <div class="macro-progress"><div class="macro-fill macro-protein" style="width: <?= min(100, ((int)($recipe['protein'] ?: 10) / 40) * 100) ?>%;"></div></div>
                    </div>
                    <div class="macro-stat">
                        <div class="macro-label"><span><?= t('carbs') ?></span> <strong><?= (int)($recipe['carbs'] ?: 45) ?>g</strong></div>
                        <div class="macro-progress"><div class="macro-fill macro-carbs" style="width: <?= min(100, ((int)($recipe['carbs'] ?: 45) / 100) * 100) ?>%;"></div></div>
                    </div>
                    <div class="macro-stat">
                        <div class="macro-label"><span><?= t('healthy_fats') ?></span> <strong><?= (int)($recipe['fat'] ?: 14) ?>g</strong></div>
                        <div class="macro-progress"><div class="macro-fill macro-fat" style="width: <?= min(100, ((int)($recipe['fat'] ?: 14) / 50) * 100) ?>%;"></div></div>
                    </div>
                    <div class="macro-stat">
                        <div class="macro-label"><span><?= t('dietary_fiber') ?></span> <strong><?= (int)($recipe['fiber'] ?: 6) ?>g</strong></div>
                        <div class="macro-progress"><div class="macro-fill macro-fiber" style="width: <?= min(100, ((int)($recipe['fiber'] ?: 6) / 25) * 100) ?>%;"></div></div>
                    </div>
                </div>
            </div>

            <!-- Ingredients Section with Interactive Servings Scaler -->
            <div style="margin-bottom: 36px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h2 style="font-size: 1.6rem; margin-bottom: 4px;"><?= t('ingredients') ?></h2>
                        <span style="font-size: 0.82rem; color: var(--text-muted);"><?= t('check_off_prep') ?></span>
                    </div>
                    <button type="button" id="addAllToShoppingListBtn" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                        <?= getSvgIcon('cart') ?> <?= t('add_to_shopping_list') ?>
                    </button>
                </div>

                <!-- Dynamic Scaler Tool -->
                <div class="servings-scaler-card">
                    <div>
                        <div style="font-weight: 700; font-size: 0.88rem; color: var(--text-primary);"><?= t('servings_scaler') ?></div>
                        <div style="font-size: 0.78rem; color: var(--text-muted);"><?= t('scaler_sub') ?></div>
                    </div>
                    <div class="scaler-controls">
                        <button type="button" id="servingsDecrease" class="scaler-btn" aria-label="Decrease Servings">−</button>
                        <span id="servingsCount" class="servings-display"><?= $recipe['servings'] ?></span>
                        <button type="button" id="servingsIncrease" class="scaler-btn" aria-label="Increase Servings">+</button>
                    </div>
                </div>

                <ul class="ingredient-list">
                    <?php foreach ($recipe['ingredients'] as $index => $ingredient): ?>
                        <li class="ingredient-item">
                            <input type="checkbox" id="ing-<?= $index ?>">
                            <label for="ing-<?= $index ?>" class="ingredient-text" style="cursor: pointer; flex: 1;"><?= e($ingredient) ?></label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Cooking Instructions / Steps -->
            <div style="margin-bottom: 44px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
                    <h2 style="font-size: 1.6rem; margin: 0;"><?= t('method_prep') ?></h2>
                    <button type="button" class="btn btn-primary btn-sm btn-start-cook-mode">
                        <?= t('start_cook_mode') ?>
                    </button>
                </div>
                <div class="step-list">
                    <?php foreach ($recipe['steps'] as $idx => $step): ?>
                        <div class="step-card">
                            <div class="step-num"><?= $idx + 1 ?></div>
                            <div class="step-content">
                                <p class="step-text"><?= e($step) ?></p>
                                
                                <!-- Automatic Timer Detection -->
                                <?php if (preg_match('/(\d+)\s*(?:min|minute)/i', $step, $m)): ?>
                                    <div style="margin-top: 12px;">
                                        <button type="button" class="btn btn-secondary btn-sm btn-step-timer" data-minutes="<?= $m[1] ?>">
                                            <?= getSvgIcon('clock') ?> <?= t('start_timer') ?> (<?= $m[1] ?>m)
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tags -->
            <?php if (!empty($recipe['tags'])): ?>
                <div style="margin-bottom: 36px; display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                    <span style="font-weight: 700; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em;">Tags:</span>
                    <?php foreach (explode(',', $recipe['tags']) as $tag): ?>
                        <a href="<?= SITE_URL ?>/recipes.php?q=<?= urlencode(trim($tag)) ?>" class="badge badge-medium" style="text-transform: none; font-size: 0.8rem;">
                            #<?= e(trim($tag)) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Reviews & Comments Section -->
            <section id="reviews" class="comment-section">
                <h2 style="font-size: 1.6rem; margin-bottom: 18px;"><?= t('community_reviews') ?> (<?= count($comments) ?>)</h2>

                <!-- Leave a Review Form -->
                <div class="auth-card" style="max-width: 100%; margin-bottom: 26px; padding: 22px;">
                    <h3 style="font-size: 1.15rem; margin-bottom: 12px;"><?= t('add_your_review') ?></h3>
                    <?php if (isLoggedIn()): ?>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="form-group" style="margin-bottom: 12px;">
                                <label class="form-label">Score</label>
                                <select name="rating" class="form-control" style="max-width: 220px;">
                                    <option value="5" <?= $userRating == 5 ? 'selected' : '' ?>>5 Stars (Outstanding)</option>
                                    <option value="4" <?= $userRating == 4 ? 'selected' : '' ?>>4 Stars (Very Good)</option>
                                    <option value="3" <?= $userRating == 3 ? 'selected' : '' ?>>3 Stars (Average)</option>
                                    <option value="2" <?= $userRating == 2 ? 'selected' : '' ?>>2 Stars (Below Average)</option>
                                    <option value="1" <?= $userRating == 1 ? 'selected' : '' ?>>1 Star (Needs Improvement)</option>
                                </select>
                            </div>
                            <div class="form-group" style="margin-bottom: 12px;">
                                <label class="form-label">Notes &amp; Substitutions</label>
                                <textarea name="comment" class="form-control" placeholder="Share your cooking tips or any modifications you made..." required></textarea>
                            </div>
                            <div class="form-group" style="margin-bottom: 16px;">
                                <label class="form-label" style="display: flex; align-items: center; justify-content: space-between;">
                                    <span>"I Made This!" Photo (Optional)</span>
                                    <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">JPG, PNG, WEBP up to 5MB</span>
                                </label>
                                <input type="file" name="review_image" accept="image/*" class="form-control" style="padding: 8px;">
                            </div>
                            <button type="submit" name="submit_comment" class="btn btn-primary btn-sm"><?= t('post_review') ?></button>
                        </form>
                    <?php else: ?>
                        <p style="color: var(--text-muted); font-size: 0.92rem;">
                            <a href="<?= SITE_URL ?>/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" style="font-weight: 600;">Sign in</a> to leave your rating, review, or culinary notes.
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Existing Comments -->
                <?php if (empty($comments)): ?>
                    <p style="color: var(--text-muted); font-style: italic; font-size: 0.92rem;">No reviews recorded yet. Be the first to prepare and review this recipe.</p>
                <?php else: ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-card">
                            <div class="comment-header">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div class="user-avatar-sm" style="width: 24px; height: 24px; font-size: 0.72rem;">
                                        <?= strtoupper(substr($comment['user_name'], 0, 1)) ?>
                                    </div>
                                    <span style="font-weight: 600; color: var(--text-primary); font-size: 0.9rem;"><?= e($comment['user_name']) ?></span>
                                    <?php if ($comment['user_role'] === 'admin'): ?>
                                        <span class="badge badge-primary" style="font-size: 0.65rem; padding: 2px 6px;">Staff</span>
                                    <?php endif; ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="font-size: 0.78rem; color: var(--text-muted);"><?= timeAgo($comment['created_at']) ?></span>
                                    <?php if (isAdmin() || (isLoggedIn() && (int)$comment['user_id'] === (int)$currentUserId)): ?>
                                        <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>&action=delete_comment&comment_id=<?= $comment['id'] ?>" onclick="return confirm('Delete this review?');" style="color: #EF4444; font-size: 0.75rem; text-decoration: none; margin-left: 4px;" title="Delete Review">✕</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p style="color: var(--text-secondary); font-size: 0.92rem; line-height: 1.55; margin: 0;">
                                <?= nl2br(e($comment['comment'])) ?>
                            </p>
                            <?php if (!empty($comment['image'])): ?>
                                <div style="margin-top: 12px;">
                                    <a href="<?= UPLOAD_URL . e($comment['image']) ?>" target="_blank" title="Click to view full photo">
                                        <img src="<?= UPLOAD_URL . e($comment['image']) ?>" alt="Dish prepared by <?= e($comment['user_name']) ?>" style="max-height: 220px; max-width: 100%; border-radius: 8px; border: 1px solid var(--border-light); object-fit: cover;">
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>

        <!-- Sticky Sidebar Column -->
        <aside class="recipe-sidebar">
            <div class="sticky-action-card">
                <h3 style="font-size: 1.15rem; margin-bottom: 14px;"><?= t('culinary_actions') ?></h3>
                
                <div class="action-buttons-group">
                    <!-- Cook Mode Featured Button -->
                    <button type="button" class="btn btn-primary btn-start-cook-mode" style="background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 100%);">
                        <?= t('start_cook_mode') ?>
                    </button>

                    <!-- Add to Shopping List Button -->
                    <button type="button" id="sidebarAddShoppingListBtn" class="btn btn-secondary">
                        <?= getSvgIcon('cart') ?> <?= t('add_to_shopping_list') ?>
                    </button>

                    <!-- Like Button -->
                    <button type="button" class="btn <?= $isLiked ? 'btn-primary' : 'btn-secondary' ?> btn-like-ajax" data-recipe-id="<?= $recipe['id'] ?>">
                        <?= $isLiked ? getSvgIcon('heart-fill') : getSvgIcon('heart') ?>
                        <span class="like-label"><?= $isLiked ? t('liked') : t('like_dish') ?></span> (<span class="like-count"><?= $likeCount ?></span>)
                    </button>

                    <!-- Bookmark Button -->
                    <button type="button" class="btn <?= $isSaved ? 'btn-primary' : 'btn-secondary' ?> btn-bookmark-ajax <?= $isSaved ? 'saved' : '' ?>" data-recipe-id="<?= $recipe['id'] ?>">
                        <?= $isSaved ? getSvgIcon('bookmark-fill') : getSvgIcon('bookmark') ?>
                        <span class="bookmark-label"><?= $isSaved ? t('bookmark_saved') : t('bookmark_save') ?></span>
                    </button>

                    <!-- Print Card Button -->
                    <button type="button" id="printRecipeBtn" class="btn btn-secondary">
                        <?= getSvgIcon('printer') ?> <?= t('print_recipe') ?>
                    </button>

                    <!-- Share Link -->
                    <button type="button" onclick="navigator.clipboard.writeText(window.location.href); showToast('Recipe link copied to clipboard', 'success');" class="btn btn-secondary">
                        <?= getSvgIcon('link') ?> <?= t('copy_share_link') ?>
                    </button>
                </div>

                <!-- Author Bio Card -->
                <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-subtle);">
                    <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); margin-bottom: 8px; letter-spacing: 0.05em;"><?= t('recipe_by') ?></div>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <div class="user-avatar-sm" style="width: 38px; height: 38px; font-size: 1rem;">
                            <?= strtoupper(substr($recipe['author_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--text-primary); font-size: 0.92rem;"><?= e($recipe['author_name']) ?></div>
                            <div style="font-size: 0.78rem; color: var(--text-muted);"><?= e($recipe['author_bio'] ?: 'Culinary contributor on Bitebook') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Admin & Author Moderation Actions -->
                <?php if (isAdmin() || (isLoggedIn() && (int)$recipe['user_id'] === (int)$currentUserId)): ?>
                    <div style="margin-top: 16px; padding-top: 14px; border-top: 1px dashed var(--border-color);">
                        <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: 700; color: var(--primary); margin-bottom: 8px; letter-spacing: 0.05em;">
                            <?= isAdmin() ? 'Admin Controls' : 'Author Options' ?>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <?php if (isAdmin()): ?>
                                <a href="<?= SITE_URL ?>/admin/recipes.php" class="btn btn-secondary btn-sm" style="width: 100%; text-align: center; font-size: 0.8rem;">
                                    Manage in Admin Panel
                                </a>
                            <?php endif; ?>
                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($recipe['slug']) ?>&action=delete_recipe" onclick="return confirm('Are you sure you want to permanently delete this recipe?');" class="btn btn-secondary btn-sm" style="width: 100%; text-align: center; color: #EF4444; border-color: rgba(239,68,68,0.3); font-size: 0.8rem;">
                                Delete Recipe
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>

<!-- Fullscreen Cook Mode Modal -->
<div id="cookModeModal" class="cook-mode-modal" style="display: none;" role="dialog" aria-modal="true">
    <div class="cook-mode-content">
        <div class="cook-mode-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="cook-badge">Cooking Mode</span>
                <h2 id="cookRecipeTitle" style="font-size: 1.25rem; margin: 0; color: var(--text-primary);"><?= e($recipe['title']) ?></h2>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <button type="button" id="cookSpeechBtn" class="btn btn-secondary btn-sm" title="Read Step Aloud">Speak</button>
                <button type="button" id="cookWakeLockBtn" class="btn btn-secondary btn-sm" title="Keep Screen Awake">Keep Awake</button>
                <button type="button" id="closeCookModeBtn" class="btn btn-secondary btn-sm" title="Exit Cook Mode (Esc)">✕ Close</button>
            </div>
        </div>

        <div class="cook-progress-container">
            <div id="cookProgressFill" class="cook-progress-fill"></div>
        </div>
        <div class="cook-step-counter">
            Step <span id="cookCurrentStepNum">1</span> of <span id="cookTotalStepsNum"><?= count($recipe['steps']) ?></span>
        </div>

        <div class="cook-step-body">
            <div class="cook-step-badge-large" id="cookStepBadge">1</div>
            <div id="cookStepText" class="cook-step-text"></div>
            
            <div id="cookTimerArea" style="margin-top: 24px; display: none;">
                <button type="button" id="cookTimerBtn" class="btn btn-step-timer" style="font-size: 1.1rem; padding: 12px 28px;">
                    <?= getSvgIcon('clock') ?> <span id="cookTimerLabel">Start Timer</span>
                </button>
            </div>
        </div>

        <div class="cook-mode-footer">
            <button type="button" id="cookPrevBtn" class="btn btn-secondary btn-lg" disabled>&larr; Previous</button>
            <div style="font-size: 0.85rem; color: var(--text-muted); display: flex; gap: 14px;">
                <span>&larr; &rarr; Arrow Keys</span>
                <span>Esc to Close</span>
            </div>
            <button type="button" id="cookNextBtn" class="btn btn-primary btn-lg">Next Step &rarr;</button>
        </div>
    </div>
</div>

<script>
window.BITBOOK_RECIPE_DATA = {
    title: <?= json_encode($recipe['title']) ?>,
    ingredients: <?= json_encode($recipe['ingredients']) ?>,
    steps: <?= json_encode($recipe['steps']) ?>
};
</script>
<script src="<?= SITE_URL ?>/assets/js/recipe.js?v=<?= time() ?>"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
