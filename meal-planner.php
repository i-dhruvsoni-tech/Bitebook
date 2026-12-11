<?php
require_once __DIR__ . '/includes/header.php';

$userId = getCurrentUserId();
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$meals = [
    'breakfast' => ['name' => 'Breakfast'],
    'lunch' => ['name' => 'Lunch'],
    'dinner' => ['name' => 'Dinner']
];

// Fetch all approved recipes for quick slot assigning
$recipesStmt = $pdo->query("
    SELECT r.id, r.title, r.slug, r.image, r.prep_time, r.cook_time, r.ingredients, c.name as category_name
    FROM recipes r
    JOIN categories c ON r.category_id = c.id
    WHERE r.status = 'approved'
    ORDER BY r.title ASC
");
$allRecipes = $recipesStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing meal plan if logged in
$userMealPlans = [];
if ($userId) {
    $planStmt = $pdo->prepare("
        SELECT mp.day_of_week, mp.meal_type, mp.recipe_id,
               r.title, r.slug, r.image, r.ingredients, r.prep_time, r.cook_time
        FROM meal_plans mp
        JOIN recipes r ON mp.recipe_id = r.id
        WHERE mp.user_id = ?
    ");
    $planStmt->execute([$userId]);
    while ($row = $planStmt->fetch(PDO::FETCH_ASSOC)) {
        $userMealPlans[$row['day_of_week']][$row['meal_type']] = $row;
    }
}
?>

<div class="container" style="padding-top: 36px; padding-bottom: 70px;">
    <!-- Meal Planner Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                <h1 style="font-size: 2.3rem; margin: 0;"><?= t('meal_planner_title') ?></h1>
            </div>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                <?= t('meal_planner_sub') ?>
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" id="openAiPlannerModalBtn" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #FF6B35, #E11D48); border: none; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.25);">
                <?= getSvgIcon('sparkles') ?> <span>AI Weekly Planner</span>
            </button>
            <button type="button" id="exportPlanToShoppingBtn" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <?= getSvgIcon('cart') ?> <?= t('add_to_shopping_list') ?>
            </button>
            <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
                <?= getSvgIcon('printer') ?> <?= t('print_plan') ?>
            </button>
            <button type="button" id="clearWeekBtn" class="btn btn-secondary btn-sm" style="color: #EF4444;">
                <?= t('clear_week') ?>
            </button>
        </div>
    </div>

    <!-- 7-Day Planner Grid -->
    <div class="meal-planner-grid">
        <?php foreach ($days as $day): ?>
            <div class="meal-day-card" data-day="<?= $day ?>">
                <div class="meal-day-header">
                    <span class="day-name"><?= t(strtolower($day)) ?></span>
                </div>
                
                <div class="meal-slots-container">
                    <?php foreach ($meals as $mKey => $mInfo): ?>
                        <?php 
                        $slotPlan = $userMealPlans[$day][$mKey] ?? null; 
                        ?>
                        <div class="meal-slot" data-day="<?= $day ?>" data-meal="<?= $mKey ?>">
                            <div class="meal-slot-label">
                                <span><?= t($mKey) ?></span>
                            </div>

                            <div class="meal-slot-content">
                                <?php if ($slotPlan): ?>
                                    <?php 
                                    $imgSrc = str_starts_with($slotPlan['image'], 'http') ? e($slotPlan['image']) : UPLOAD_URL . e($slotPlan['image']);
                                    ?>
                                    <div class="planned-recipe-item" data-recipe-id="<?= $slotPlan['recipe_id'] ?>">
                                        <img src="<?= $imgSrc ?>" alt="<?= e($slotPlan['title']) ?>" class="planned-thumb">
                                        <div class="planned-info">
                                            <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($slotPlan['slug']) ?>" class="planned-title" target="_blank"><?= e(tRecipeTitle($slotPlan)) ?></a>
                                            <span class="planned-meta" style="display: inline-flex; align-items: center; gap: 4px;"><?= getSvgIcon('clock') ?> <?= formatTime((int)$slotPlan['prep_time'] + (int)$slotPlan['cook_time']) ?></span>
                                        </div>
                                        <button type="button" class="btn-clear-slot" title="Remove Dish">&times;</button>
                                    </div>
                                <?php else: ?>
                                    <button type="button" class="btn-assign-slot" data-day="<?= $day ?>" data-meal="<?= $mKey ?>">
                                        + <?= t($mKey) ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Assign Dish Modal -->
<div id="assignDishModal" class="cook-mode-modal" style="display: none;">
    <div class="cook-mode-content" style="max-width: 580px; padding: 26px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 1.3rem;"><?= t('empty_slot') ?></h3>
            <button type="button" id="closeAssignModalBtn" class="btn btn-secondary btn-sm">✕</button>
        </div>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 14px;">
            <span id="modalSlotTarget" style="color: var(--primary); font-weight: 700;"></span>:
        </p>

        <div style="margin-bottom: 16px;">
            <input type="text" id="recipeSearchModalInput" class="form-control" placeholder="<?= e(t('hero_search_placeholder')) ?>">
        </div>

        <div class="modal-recipe-list" id="modalRecipePickerList" style="max-height: 340px; overflow-y: auto;">
            <?php foreach ($allRecipes as $r): ?>
                <?php 
                $rImg = str_starts_with($r['image'], 'http') ? e($r['image']) : UPLOAD_URL . e($r['image']);
                ?>
                <div class="recipe-picker-item" 
                     data-id="<?= $r['id'] ?>" 
                     data-title="<?= e(tRecipeTitle($r)) ?>" 
                     data-slug="<?= e($r['slug']) ?>" 
                     data-image="<?= $rImg ?>" 
                     data-time="<?= formatTime((int)$r['prep_time'] + (int)$r['cook_time']) ?>"
                     data-ingredients='<?= e($r['ingredients']) ?>'>
                    <img src="<?= $rImg ?>" alt="<?= e($r['title']) ?>" style="width: 44px; height: 44px; border-radius: 6px; object-fit: cover;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.95rem; color: var(--text-primary);"><?= e(tRecipeTitle($r)) ?></div>
                        <div style="font-size: 0.78rem; color: var(--text-muted);"><?= e(tCategory($r['category_slug'] ?? '', $r['category_name'])) ?> &bull; <?= formatTime((int)$r['prep_time'] + (int)$r['cook_time']) ?></div>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm select-dish-btn"><?= t('empty_slot') ?></button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- AI Weekly Planner Interactive Quiz Modal -->
<div id="aiPlannerModal" class="cook-mode-modal" style="display: none;" role="dialog" aria-modal="true">
    <div class="cook-mode-content" style="max-width: 600px; padding: 28px; border-radius: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.4rem;">✨</span>
                <h3 style="margin: 0; font-size: 1.35rem; color: var(--text-primary);">AI Weekly Planner</h3>
            </div>
            <button type="button" id="closeAiPlannerModalBtn" class="btn btn-secondary btn-sm">✕</button>
        </div>

        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px;">
            Answer a few quick questions about your dietary needs and weekly routine. AI will automatically design a complete 7-day breakfast, lunch, and dinner schedule for you!
        </p>

        <form id="aiPlannerForm">
            <!-- Question 1: Diet Preference -->
            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label" style="font-weight: 600; font-size: 0.92rem; margin-bottom: 6px; display: block;">
                    1. What is your diet preference?
                </label>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_diet" value="vegetarian" checked> Vegetarian
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_diet" value="jain"> Pure Jain (No Root Veg)
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_diet" value="all"> All Diets
                    </label>
                </div>
            </div>

            <!-- Question 2: Weekly Goal -->
            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label" style="font-weight: 600; font-size: 0.92rem; margin-bottom: 6px; display: block;">
                    2. What is your primary meal goal this week?
                </label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_goal" value="balanced" checked> 🥗 Nutritious &amp; Balanced
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_goal" value="quick-easy"> ⚡ Quick &amp; Under 30 Mins
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_goal" value="authentic-traditional"> 🍲 Traditional Authentic
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer; background: var(--bg-card); font-size: 0.88rem;">
                        <input type="radio" name="ai_goal" value="weight-loss"> 🏃 Calorie-Smart &amp; Light
                    </label>
                </div>
            </div>

            <!-- Question 3 & 4: Family Size and Spice Level -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 22px;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; font-size: 0.92rem; margin-bottom: 6px; display: block;">
                        3. How many people?
                    </label>
                    <select name="ai_family_size" class="form-control">
                        <option value="1">1 Person (Solo)</option>
                        <option value="2">2 People (Couple)</option>
                        <option value="4" selected>4 People (Standard Family)</option>
                        <option value="6">6+ People (Large Family)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; font-size: 0.92rem; margin-bottom: 6px; display: block;">
                        4. Preferred spice level?
                    </label>
                    <select name="ai_spice" class="form-control">
                        <option value="mild">Mild &amp; Sweet</option>
                        <option value="medium" selected>Medium Spice (Standard)</option>
                        <option value="spicy">Zesty Kathiyawadi Spicy 🔥</option>
                    </select>
                </div>
            </div>

            <!-- Generate Action -->
            <button type="submit" id="generateAiPlanBtn" class="btn btn-primary btn-lg" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; background: linear-gradient(135deg, #FF6B35, #E11D48); border: none;">
                <span>✨ Generate &amp; Apply My Weekly Plan</span>
            </button>
        </form>

        <div id="aiPlannerLoading" style="display: none; text-align: center; padding: 24px 0;">
            <div class="ai-spark-dot" style="width: 24px; height: 24px; margin: 0 auto 12px; display: inline-block; animation: pulse 1s infinite alternate;"></div>
            <p style="font-weight: 600; color: var(--text-primary); margin: 0;">AI Chef is tailoring your 7-day schedule...</p>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Balancing nutrients, flavors, and prep times...</span>
        </div>
    </div>
</div>

<script>
window.ALL_BITBOOK_RECIPES = <?= json_encode($allRecipes) ?>;
window.DB_USER_MEAL_PLANS = <?= json_encode($userMealPlans) ?>;
window.SITE_URL = <?= json_encode(SITE_URL) ?>;
</script>
<script src="<?= SITE_URL ?>/assets/js/meal-planner.js?v=<?= time() ?>"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
