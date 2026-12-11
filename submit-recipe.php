<?php
// submit-recipe.php - Interactive Recipe Creator Form
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/i18n.php';
requireLogin();

$categories = getCategories($pdo);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $prepTime = (int)($_POST['prep_time'] ?? 0);
    $cookTime = (int)($_POST['cook_time'] ?? 0);
    $servings = (int)($_POST['servings'] ?? 4);
    $difficulty = in_array($_POST['difficulty'] ?? '', ['Easy', 'Medium', 'Hard']) ? $_POST['difficulty'] : 'Medium';
    $calories = (int)($_POST['calories'] ?? 0);
    $tags = trim($_POST['tags'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $videoUrl = trim($_POST['video_url'] ?? '');

    // Process Ingredients array
    $rawIngredients = $_POST['ingredients'] ?? [];
    $ingredients = array_values(array_filter(array_map('trim', (array)$rawIngredients)));

    // Process Steps array
    $rawSteps = $_POST['steps'] ?? [];
    $steps = array_values(array_filter(array_map('trim', (array)$rawSteps)));

    // Validation
    if (empty($title)) $errors[] = 'Recipe title is required.';
    if ($categoryId <= 0) $errors[] = 'Please select a valid cuisine category.';
    if (empty($description)) $errors[] = 'Please provide a short description.';
    if (empty($ingredients)) $errors[] = 'Please add at least one ingredient.';
    if (empty($steps)) $errors[] = 'Please add at least one cooking step.';

    // Image Upload Handling
    $imagePath = 'default-recipe.jpg';
    if (!empty($imageUrl)) {
        $imagePath = $imageUrl;
    } elseif (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadImage($_FILES['image_file'], 'recipe');
        if ($uploaded) {
            $imagePath = $uploaded;
        } else {
            $errors[] = 'Image upload failed. Allowed formats: JPG, PNG, WEBP (Max 6MB).';
        }
    }

    if (empty($errors)) {
        $slug = uniqueSlug($pdo, $title, 'recipes');
        $status = isAdmin() ? 'approved' : 'approved'; // Set to approved for seamless college testing
        $userId = getCurrentUserId();

        $stmt = $pdo->prepare("
            INSERT INTO recipes (user_id, category_id, title, slug, description, image, video_url, prep_time, cook_time, servings, difficulty, calories, ingredients, steps, tags, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $userId,
            $categoryId,
            $title,
            $slug,
            $description,
            $imagePath,
            $videoUrl ?: null,
            $prepTime,
            $cookTime,
            $servings,
            $difficulty,
            $calories,
            json_encode($ingredients, JSON_UNESCAPED_UNICODE),
            json_encode($steps, JSON_UNESCAPED_UNICODE),
            $tags,
            $status
        ]);

        setFlash('success', 'Your recipe has been published successfully!');
        redirect(SITE_URL . '/recipe.php?slug=' . $slug);
    }
}

$pageTitle = t('submit_page_title');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 30px; padding-bottom: 60px; max-width: 920px;">
    <div style="margin-bottom: 30px; text-align: center;">
        <div class="section-subtitle"><?= t('creator_studio') ?></div>
        <h1 class="section-title serif-heading"><?= t('share_your_recipe') ?></h1>
        <p style="color: var(--text-secondary); margin-top: 6px;"><?= t('share_recipe_sub') ?></p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="toast-notification toast-error" style="margin-bottom: 24px;">
            <span><?= getSvgIcon('alert') ?></span>
            <div>
                <strong><?= t('fix_errors_heading') ?></strong>
                <ul style="margin-top: 6px; padding-left: 20px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" class="auth-card" style="padding: 36px 40px; max-width: 100%; width: 100%; margin: 0 auto;">
        <!-- General Information -->
        <h3 style="font-size: 1.25rem; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?= t('sec_basic_details') ?></h3>
        
        <div class="form-group">
            <label class="form-label"><?= t('recipe_title_label') ?></label>
            <input type="text" name="title" value="<?= e($_POST['title'] ?? '') ?>" placeholder="<?= e(t('recipe_title_ph')) ?>" class="form-control" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label"><?= t('category_cuisine_label') ?></label>
                <select name="category_id" class="form-control" required>
                    <option value=""><?= t('select_cuisine') ?></option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= e($cat['icon']) ?> <?= e(tCategory($cat['slug'] ?? '', $cat['name'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label"><?= t('difficulty_label') ?></label>
                <select name="difficulty" class="form-control" required>
                    <option value="Easy" <?= (isset($_POST['difficulty']) && $_POST['difficulty'] === 'Easy') ? 'selected' : '' ?>><?= t('easy') ?></option>
                    <option value="Medium" <?= (!isset($_POST['difficulty']) || $_POST['difficulty'] === 'Medium') ? 'selected' : '' ?>><?= t('medium') ?></option>
                    <option value="Hard" <?= (isset($_POST['difficulty']) && $_POST['difficulty'] === 'Hard') ? 'selected' : '' ?>><?= t('hard') ?></option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label"><?= t('short_desc_label') ?></label>
            <textarea name="description" class="form-control" placeholder="<?= e(t('short_desc_ph')) ?>" rows="3" required><?= e($_POST['description'] ?? '') ?></textarea>
        </div>

        <!-- Recipe Photography & Video -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?= t('sec_photo_video') ?></h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label"><?= t('upload_image_file') ?></label>
                <input type="file" name="image_file" accept="image/*" class="form-control">
                <small style="color: var(--text-muted); font-size: 0.8rem;"><?= t('max_6mb_hint') ?></small>
            </div>

            <div class="form-group">
                <label class="form-label"><?= t('or_paste_image_url') ?></label>
                <input type="url" name="image_url" value="<?= e($_POST['image_url'] ?? '') ?>" placeholder="https://images.unsplash.com/..." class="form-control">
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label class="form-label" style="display: flex; align-items: center; gap: 8px;">
                <span style="display: inline-flex; gap: 4px; align-items: center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="#EF4444"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#E1306C" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </span>
                <?= t('video_link_label') ?>
            </label>
            <input type="url" name="video_url" value="<?= e($_POST['video_url'] ?? '') ?>" placeholder="<?= e(t('video_link_ph')) ?>" class="form-control">
            <small style="color: var(--text-muted); font-size: 0.82rem;"><?= t('video_link_hint') ?></small>
        </div>

        <!-- Cooking Metrics -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?= t('sec_cooking_metrics') ?></h3>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;">
            <div class="form-group">
                <label class="form-label"><?= t('prep_time_mins') ?></label>
                <input type="number" name="prep_time" value="<?= e($_POST['prep_time'] ?? '15') ?>" min="0" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label"><?= t('cook_time_mins') ?></label>
                <input type="number" name="cook_time" value="<?= e($_POST['cook_time'] ?? '25') ?>" min="0" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label"><?= t('servings') ?></label>
                <input type="number" name="servings" value="<?= e($_POST['servings'] ?? '4') ?>" min="1" max="50" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label"><?= t('calories_kcal') ?></label>
                <input type="number" name="calories" value="<?= e($_POST['calories'] ?? '450') ?>" min="0" class="form-control">
            </div>
        </div>

        <!-- Dynamic Ingredients Builder -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?= t('sec_ingredients_list') ?></h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 14px;"><?= t('ingredients_hint') ?></p>

        <div id="ingredientsListContainer">
            <div class="ingredient-input-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <input type="text" name="ingredients[]" placeholder="<?= e(t('ingredient_ph_1')) ?>" class="form-control" required>
                <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
            </div>
            <div class="ingredient-input-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <input type="text" name="ingredients[]" placeholder="<?= e(t('ingredient_ph_2')) ?>" class="form-control">
                <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
            </div>
        </div>
        <button type="button" id="addIngredientRowBtn" class="btn btn-secondary btn-sm" style="margin-bottom: 24px;"><?= t('add_another_ingredient') ?></button>

        <!-- Dynamic Step Instructions Builder -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;"><?= t('sec_cooking_steps') ?></h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 14px;"><?= t('steps_hint') ?></p>

        <div id="stepsListContainer">
            <div class="step-input-row" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: flex-start;">
                <textarea name="steps[]" placeholder="<?= e(t('step_ph_1')) ?>" class="form-control" rows="2" required></textarea>
                <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
            </div>
        </div>
        <button type="button" id="addStepRowBtn" class="btn btn-secondary btn-sm" style="margin-bottom: 24px;"><?= t('add_another_step') ?></button>

        <!-- Tags -->
        <div class="form-group" style="margin-top: 20px;">
            <label class="form-label"><?= t('tags_label') ?></label>
            <input type="text" name="tags" value="<?= e($_POST['tags'] ?? '') ?>" placeholder="<?= e(t('tags_ph')) ?>" class="form-control">
        </div>

        <div style="margin-top: 36px;">
            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                <?= t('publish_recipe') ?>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const phExtra = <?= json_encode(t('ingredient_ph_extra')) ?>;
    const phStepNext = <?= json_encode(t('step_ph_next')) ?>;
    const msgAtLeastOne = <?= json_encode(t('at_least_one_entry')) ?>;

    // Dynamic Ingredients row adder
    const ingContainer = document.getElementById('ingredientsListContainer');
    const addIngBtn = document.getElementById('addIngredientRowBtn');

    addIngBtn.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'ingredient-input-row';
        row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
        row.innerHTML = `
            <input type="text" name="ingredients[]" placeholder="${phExtra}" class="form-control" required>
            <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
        `;
        ingContainer.appendChild(row);
    });

    // Dynamic Steps row adder
    const stepsContainer = document.getElementById('stepsListContainer');
    const addStepBtn = document.getElementById('addStepRowBtn');

    addStepBtn.addEventListener('click', () => {
        const stepNum = stepsContainer.querySelectorAll('.step-input-row').length + 1;
        const row = document.createElement('div');
        row.className = 'step-input-row';
        row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px; align-items: flex-start;';
        row.innerHTML = `
            <textarea name="steps[]" placeholder="${stepNum}. ${phStepNext}" class="form-control" rows="2" required></textarea>
            <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
        `;
        stepsContainer.appendChild(row);
    });

    // Remove row delegation
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row-btn')) {
            const row = e.target.closest('.ingredient-input-row, .step-input-row');
            if (row) {
                // Ensure at least 1 row remains
                const parent = row.parentElement;
                if (parent.children.length > 1) {
                    row.remove();
                } else {
                    showToast(msgAtLeastOne, 'warning');
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
