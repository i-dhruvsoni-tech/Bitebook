<?php
// fridge-matcher.php - Smart Pantry & Fridge Ingredient Matcher
$pageTitle = 'Pantry Ingredient Matcher';
require_once __DIR__ . '/includes/header.php';

$popularPantry = [
    'Besan', 'Wheat Flour', 'Fenugreek (Methi)', 'Curd / Yogurt', 
    'Mustard Seeds', 'Sesame Seeds', 'Peanuts', 'Jaggery (Gud)', 
    'Tomatoes', 'Green Chilies', 'Rice', 'Moong Dal', 'Toor Dal', 
    'Desi Ghee', 'Curry Leaves', 'Cumin Seeds', 'Ajwain', 'Ginger', 'Tamarind'
];

$selectedIngredients = [];
if (isset($_GET['ingredients']) && is_array($_GET['ingredients'])) {
    $selectedIngredients = array_filter(array_map('trim', $_GET['ingredients']));
} elseif (isset($_GET['raw']) && !empty($_GET['raw'])) {
    $selectedIngredients = array_filter(array_map('trim', explode(',', $_GET['raw'])));
}

$matchedRecipes = [];
if (!empty($selectedIngredients)) {
    $matchedRecipes = findRecipesByIngredients($pdo, $selectedIngredients);
}
?>

<div class="container" style="padding-top: 24px;">
    <!-- Page Header -->
    <div style="text-align: center; max-width: 680px; margin: 0 auto 36px;">
        <div class="hero-kicker" style="margin-bottom: 8px;">Kitchen Assistant</div>
        <h1 style="font-size: 2.6rem; margin-bottom: 10px;">Pantry Ingredient Matcher</h1>
        <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.6;">
            Select what you currently have on hand. Our system calculates recipes you can prepare right now with minimal or no grocery shopping.
        </p>
    </div>

    <!-- Ingredient Selector Card -->
    <div class="auth-card" style="max-width: 820px; margin: 0 auto 40px; padding: 28px 32px;">
        <form method="GET" action="<?= SITE_URL ?>/fridge-matcher.php" id="fridgeForm">
            <h3 style="font-size: 1.1rem; margin-bottom: 12px;">1. Select Common Pantry Staples</h3>
            
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px;" id="pantryChips">
                <?php foreach ($popularPantry as $item): ?>
                    <?php $isActive = in_array(strtolower($item), array_map('strtolower', $selectedIngredients)); ?>
                    <button type="button" class="btn btn-sm <?= $isActive ? 'btn-primary' : 'btn-secondary' ?> pantry-chip" data-name="<?= e($item) ?>">
                        <?= $isActive ? '✓ ' : '+ ' ?><?= e($item) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <h3 style="font-size: 1.1rem; margin-bottom: 10px;">2. Or Add Specific Ingredient</h3>
            <div style="display: flex; gap: 10px; margin-bottom: 22px;">
                <input type="text" id="customIngredientInput" placeholder="e.g. olive oil, soy sauce, mushrooms, cream..." class="form-control">
                <button type="button" id="addCustomIngredientBtn" class="btn btn-secondary" style="white-space: nowrap;">+ Add Item</button>
            </div>

            <!-- Active Selected Items -->
            <div style="background: var(--bg-subtle); padding: 16px 18px; border-radius: var(--radius-md); border: 1px solid var(--border-color); margin-bottom: 22px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-weight: 700; font-size: 0.78rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.04em;">
                        Selected Items (<span id="selectedCount"><?= count($selectedIngredients) ?></span>)
                    </span>
                    <button type="button" id="clearAllBtn" style="background:none; border:none; color:var(--primary); font-size:0.8rem; cursor:pointer; font-weight:600;">Clear All</button>
                </div>
                
                <div id="activeTagsContainer" style="display: flex; flex-wrap: wrap; gap: 6px;">
                    <?php if (empty($selectedIngredients)): ?>
                        <span id="emptyTagNotice" style="color: var(--text-muted); font-size: 0.88rem; font-style: italic;">No ingredients selected yet. Tap above or type to add.</span>
                    <?php endif; ?>
                    <?php foreach ($selectedIngredients as $ing): ?>
                        <span class="badge badge-primary active-ing-tag" data-val="<?= e($ing) ?>" style="font-size: 0.85rem; padding: 5px 12px; text-transform: none; display: inline-flex; align-items: center; gap: 6px;">
                            <?= e($ing) ?>
                            <span class="remove-tag" style="cursor: pointer; font-weight: 700;">&times;</span>
                        </span>
                    <?php endforeach; ?>
                </div>
                
                <div id="hiddenInputsContainer">
                    <?php foreach ($selectedIngredients as $ing): ?>
                        <input type="hidden" name="ingredients[]" value="<?= e($ing) ?>">
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                <?= getSvgIcon('search') ?> Search Matching Recipes
            </button>
        </form>
    </div>

    <!-- Match Results -->
    <?php if (!empty($selectedIngredients)): ?>
        <section style="margin-bottom: 60px;">
            <div class="section-header">
                <div>
                    <div class="section-kicker">Results</div>
                    <h2 class="section-title">Matched Recipes (<?= count($matchedRecipes) ?>)</h2>
                </div>
            </div>

            <?php if (empty($matchedRecipes)): ?>
                <div style="text-align: center; padding: 50px 20px; background: var(--bg-surface); border-radius: var(--radius-md); border: 1px dashed var(--border-color);">
                    <h3 style="font-size: 1.3rem; margin-bottom: 6px;">No exact recipe matches</h3>
                    <p style="color: var(--text-muted); margin-bottom: 18px; font-size: 0.95rem;">Try adding staples like eggs, flour, butter, or garlic to find matches.</p>
                    <a href="<?= SITE_URL ?>/recipes.php" class="btn btn-secondary btn-sm">Browse Full Catalog</a>
                </div>
            <?php else: ?>
                <div class="recipe-grid">
                    <?php foreach ($matchedRecipes as $match): ?>
                        <div class="recipe-card" style="border: 1px solid <?= $match['match_percentage'] >= 75 ? 'var(--accent)' : 'var(--border-color)' ?>;">
                            <div class="recipe-card-media">
                                <div class="recipe-card-badges">
                                    <span class="badge" style="background: <?= $match['match_percentage'] >= 75 ? 'var(--accent)' : 'var(--primary)' ?>; color: #FFF; font-weight: 700;">
                                        <?= $match['match_percentage'] ?>% Match
                                    </span>
                                </div>
                                <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($match['slug']) ?>">
                                    <img src="<?= str_starts_with($match['image'], 'http') ? e($match['image']) : UPLOAD_URL . e($match['image']) ?>" alt="<?= e($match['title']) ?>" class="recipe-card-img" loading="lazy">
                                </a>
                            </div>
                            <div class="recipe-card-body">
                                <div class="recipe-card-category"><?= e($match['category_name']) ?></div>
                                <h3 class="recipe-card-title">
                                    <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($match['slug']) ?>"><?= e($match['title']) ?></a>
                                </h3>
                                
                                <div style="margin-bottom: 12px; font-size: 0.82rem;">
                                    <?php 
                                    $matchedArr = (array)($match['matched_list'] ?? $match['matched_ingredients'] ?? []);
                                    $missingArr = (array)($match['missing_list'] ?? $match['missing_ingredients'] ?? []);
                                    ?>
                                    <div style="color: var(--accent); font-weight: 600; margin-bottom: 2px;">
                                        ✓ In pantry (<?= $match['matched_count'] ?> of <?= $match['total_ingredients'] ?>):
                                    </div>
                                    <div style="color: var(--text-secondary); line-height: 1.4;">
                                        <?= e(implode(', ', array_slice($matchedArr, 0, 3))) ?><?= count($matchedArr) > 3 ? '...' : '' ?>
                                    </div>

                                    <?php if (!empty($missingArr)): ?>
                                        <div style="color: var(--text-muted); font-weight: 600; margin-top: 6px; margin-bottom: 2px;">
                                            Missing items (<?= count($missingArr) ?>):
                                        </div>
                                        <div style="color: var(--text-muted); line-height: 1.4;">
                                            <?= e(implode(', ', array_slice($missingArr, 0, 2))) ?><?= count($missingArr) > 2 ? '...' : '' ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="recipe-card-footer">
                                    <div class="recipe-meta-pill">
                                        <?= getSvgIcon('clock') ?> <?= formatTime((int)$match['prep_time'] + (int)$match['cook_time']) ?>
                                    </div>
                                    <a href="<?= SITE_URL ?>/recipe.php?slug=<?= e($match['slug']) ?>" class="btn btn-primary btn-sm">View Dish <?= getSvgIcon('arrow-right') ?></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('activeTagsContainer');
    const hiddenInputs = document.getElementById('hiddenInputsContainer');
    const emptyNotice = document.getElementById('emptyTagNotice');
    const selectedCount = document.getElementById('selectedCount');
    const customInput = document.getElementById('customIngredientInput');
    const addCustomBtn = document.getElementById('addCustomIngredientBtn');
    const clearAllBtn = document.getElementById('clearAllBtn');
    const pantryChips = document.querySelectorAll('.pantry-chip');

    function getActiveIngredients() {
        return Array.from(hiddenInputs.querySelectorAll('input')).map(i => i.value.toLowerCase());
    }

    function addIngredient(name) {
        name = name.trim();
        if (!name) return;
        const current = getActiveIngredients();
        if (current.includes(name.toLowerCase())) return;

        if (emptyNotice) emptyNotice.style.display = 'none';

        const badge = document.createElement('span');
        badge.className = 'badge badge-primary active-ing-tag';
        badge.dataset.val = name;
        badge.style.cssText = 'font-size: 0.85rem; padding: 5px 12px; text-transform: none; display: inline-flex; align-items: center; gap: 6px;';
        badge.innerHTML = `${name} <span class="remove-tag" style="cursor: pointer; font-weight: 700;">&times;</span>`;
        container.appendChild(badge);

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ingredients[]';
        input.value = name;
        hiddenInputs.appendChild(input);

        pantryChips.forEach(chip => {
            if (chip.dataset.name.toLowerCase() === name.toLowerCase()) {
                chip.classList.remove('btn-secondary');
                chip.classList.add('btn-primary');
                chip.textContent = `✓ ${chip.dataset.name}`;
            }
        });

        updateCount();
    }

    function removeIngredient(name) {
        const badge = container.querySelector(`[data-val="${name}"]`);
        if (badge) badge.remove();

        const input = Array.from(hiddenInputs.querySelectorAll('input')).find(i => i.value.toLowerCase() === name.toLowerCase());
        if (input) input.remove();

        pantryChips.forEach(chip => {
            if (chip.dataset.name.toLowerCase() === name.toLowerCase()) {
                chip.classList.remove('btn-primary');
                chip.classList.add('btn-secondary');
                chip.textContent = `+ ${chip.dataset.name}`;
            }
        });

        if (hiddenInputs.querySelectorAll('input').length === 0 && emptyNotice) {
            emptyNotice.style.display = 'inline';
        }

        updateCount();
    }

    function updateCount() {
        if (selectedCount) {
            selectedCount.textContent = hiddenInputs.querySelectorAll('input').length;
        }
    }

    pantryChips.forEach(chip => {
        chip.addEventListener('click', () => {
            const name = chip.dataset.name;
            const current = getActiveIngredients();
            if (current.includes(name.toLowerCase())) {
                removeIngredient(name);
            } else {
                addIngredient(name);
            }
        });
    });

    container.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-tag')) {
            const tag = e.target.closest('.active-ing-tag');
            if (tag) removeIngredient(tag.dataset.val);
        }
    });

    if (addCustomBtn && customInput) {
        addCustomBtn.addEventListener('click', () => {
            addIngredient(customInput.value);
            customInput.value = '';
        });
        customInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                addIngredient(customInput.value);
                customInput.value = '';
            }
        });
    }

    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', () => {
            container.innerHTML = '<span id="emptyTagNotice" style="color: var(--text-muted); font-size: 0.88rem; font-style: italic;">No ingredients selected yet. Tap above or type to add.</span>';
            hiddenInputs.innerHTML = '';
            pantryChips.forEach(chip => {
                chip.classList.remove('btn-primary');
                chip.classList.add('btn-secondary');
                chip.textContent = `+ ${chip.dataset.name}`;
            });
            updateCount();
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
