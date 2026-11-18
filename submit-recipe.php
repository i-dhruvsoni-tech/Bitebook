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

$pageTitle = 'Submit a Recipe';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 30px; max-width: 860px;">
    <div style="margin-bottom: 30px; text-align: center;">
        <div class="section-subtitle">Creator Studio</div>
        <h1 class="section-title serif-heading">Share Your Recipe</h1>
        <p style="color: var(--text-secondary); margin-top: 6px;">Share your secret techniques, flavors, and culinary creativity with the Bitebook community.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="toast-notification toast-error" style="margin-bottom: 24px;">
            <span><?= getSvgIcon('alert') ?></span>
            <div>
                <strong>Please correct the following errors:</strong>
                <ul style="margin-top: 6px; padding-left: 20px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" class="auth-card" style="padding: 36px;">
        <!-- General Information -->
        <h3 style="font-size: 1.25rem; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">1. Basic Recipe Details</h3>
        
        <div class="form-group">
            <label class="form-label">Recipe Title *</label>
            <input type="text" name="title" value="<?= e($_POST['title'] ?? '') ?>" placeholder="e.g. Creamy Tuscan Garlic Chicken" class="form-control" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Category / Cuisine *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Cuisine</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= e($cat['icon']) ?> <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Difficulty *</label>
                <select name="difficulty" class="form-control" required>
                    <option value="Easy" <?= (isset($_POST['difficulty']) && $_POST['difficulty'] === 'Easy') ? 'selected' : '' ?>>Easy</option>
                    <option value="Medium" <?= (!isset($_POST['difficulty']) || $_POST['difficulty'] === 'Medium') ? 'selected' : '' ?>>Medium</option>
                    <option value="Hard" <?= (isset($_POST['difficulty']) && $_POST['difficulty'] === 'Hard') ? 'selected' : '' ?>>Hard</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Short Description / Story *</label>
            <textarea name="description" class="form-control" placeholder="What makes this dish special? Mention flavor notes or inspiration..." rows="3" required><?= e($_POST['description'] ?? '') ?></textarea>
        </div>

        <!-- Recipe Photography & Video -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">2. Dish Photography & Video</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">Upload Image File</label>
                <input type="file" name="image_file" accept="image/*" class="form-control">
                <small style="color: var(--text-muted); font-size: 0.8rem;">Max 6MB (JPG, PNG, WEBP)</small>
            </div>

            <div class="form-group">
                <label class="form-label">Or Paste Online Image URL</label>
                <input type="url" name="image_url" value="<?= e($_POST['image_url'] ?? '') ?>" placeholder="https://images.unsplash.com/..." class="form-control">
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#EF4444" style="vertical-align: middle;"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                YouTube Video Tutorial (Optional)
            </label>
            <input type="url" name="video_url" value="<?= e($_POST['video_url'] ?? '') ?>" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/..." class="form-control">
            <small style="color: var(--text-muted); font-size: 0.82rem;">Paste any YouTube or YouTube Shorts link. It will automatically be embedded on the recipe page for others to watch!</small>
        </div>

        <!-- Cooking Metrics -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">3. Cooking Metrics</h3>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;">
            <div class="form-group">
                <label class="form-label">Prep Time (mins)</label>
                <input type="number" name="prep_time" value="<?= e($_POST['prep_time'] ?? '15') ?>" min="0" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Cook Time (mins)</label>
                <input type="number" name="cook_time" value="<?= e($_POST['cook_time'] ?? '25') ?>" min="0" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Servings</label>
                <input type="number" name="servings" value="<?= e($_POST['servings'] ?? '4') ?>" min="1" max="50" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Calories (kcal)</label>
                <input type="number" name="calories" value="<?= e($_POST['calories'] ?? '450') ?>" min="0" class="form-control">
            </div>
        </div>

        <!-- Dynamic Ingredients Builder -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">4. Ingredients List</h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 14px;">Include quantities for scaling (e.g. "400g pasta", "2 tbsp olive oil", "3 cloves garlic").</p>

        <div id="ingredientsListContainer">
            <div class="ingredient-input-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <input type="text" name="ingredients[]" placeholder="e.g. 500g Chicken Breast, sliced" class="form-control" required>
                <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
            </div>
            <div class="ingredient-input-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <input type="text" name="ingredients[]" placeholder="e.g. 2 tbsp Extra Virgin Olive Oil" class="form-control">
                <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
            </div>
        </div>
        <button type="button" id="addIngredientRowBtn" class="btn btn-secondary btn-sm" style="margin-bottom: 24px;">+ Add Another Ingredient</button>

        <!-- Dynamic Step Instructions Builder -->
        <h3 style="font-size: 1.25rem; margin: 30px 0 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">5. Cooking Steps</h3>
        <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 14px;">Break into clear numbered steps. Tip: include numbers like "cook for 10 minutes" for automated timers!</p>

        <div id="stepsListContainer">
            <div class="step-input-row" style="display: flex; gap: 10px; margin-bottom: 10px; align-items: flex-start;">
                <textarea name="steps[]" placeholder="Step 1: Prep the ingredients and heat the skillet on medium..." class="form-control" rows="2" required></textarea>
                <button type="button" class="btn btn-secondary btn-sm remove-row-btn" style="color: #EF4444;">✕</button>
            </div>
        </div>
        <button type="button" id="addStepRowBtn" class="btn btn-secondary btn-sm" style="margin-bottom: 24px;">+ Add Another Step</button>

        <!-- Tags -->
        <div class="form-group" style="margin-top: 20px;">
            <label class="form-label">Tags (comma-separated)</label>
            <input type="text" name="tags" value="<?= e($_POST['tags'] ?? '') ?>" placeholder="e.g. pasta, quick-dinner, high-protein, comfort-food" class="form-control">
        </div>

        <div style="margin-top: 36px;">
            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                Publish Recipe
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Dynamic Ingredients row adder
    const ingContainer = document.getElementById('ingredientsListContainer');
    const addIngBtn = document.getElementById('addIngredientRowBtn');

    addIngBtn.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'ingredient-input-row';
        row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
        row.innerHTML = `
            <input type="text" name="ingredients[]" placeholder="e.g. 1 tsp Sea Salt" class="form-control" required>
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
            <textarea name="steps[]" placeholder="Step ${stepNum}: Next instruction..." class="form-control" rows="2" required></textarea>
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
                    showToast('At least one entry is required.', 'warning');
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
