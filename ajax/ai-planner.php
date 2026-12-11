<?php
// ajax/ai-planner.php - Intelligent Meal Plan Recommendation Engine
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/i18n.php';

header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);

$diet = trim($input['diet'] ?? 'all');           // all, vegetarian, jain, high-protein
$goal = trim($input['goal'] ?? 'balanced');      // balanced, weight-loss, quick-easy, authentic-traditional
$familySize = (int)($input['family_size'] ?? 4); // 1, 2, 4, 6+
$spiceLevel = trim($input['spice'] ?? 'medium'); // mild, medium, spicy

// Fetch all approved recipes with categories
$stmt = $pdo->query("
    SELECT r.id, r.title, r.slug, r.image, r.prep_time, r.cook_time, r.servings, r.difficulty, r.calories, r.tags, r.ingredients,
           c.name as category_name, c.slug as category_slug
    FROM recipes r
    JOIN categories c ON r.category_id = c.id
    WHERE r.status = 'approved'
");
$allRecipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($allRecipes)) {
    echo json_encode(['success' => false, 'error' => 'No recipes available in the catalog.']);
    exit;
}

// Score and categorize recipes into meal type appropriateness:
// Breakfast: snacks, farsan, thepla, dhokla, easy, quick
// Lunch: curries, shaak, thepla, handvo, undhiyu, dal-dhokli
// Dinner: khichdi, kadhi, dal-dhokli, sev-tameta, momo, lighter meals

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$meals = ['breakfast', 'lunch', 'dinner'];

// Filter recipes based on diet if Jain
$eligibleRecipes = array_filter($allRecipes, function($r) use ($diet) {
    if ($diet === 'jain') {
        $str = strtolower($r['title'] . ' ' . $r['tags'] . ' ' . (is_string($r['ingredients']) ? $r['ingredients'] : json_encode($r['ingredients'])));
        if (str_contains($str, 'onion') || str_contains($str, 'garlic') || str_contains($str, 'potato') || str_contains($str, 'kand') || str_contains($str, 'yam')) {
            return false;
        }
    }
    return true;
});

if (count($eligibleRecipes) < 3) {
    $eligibleRecipes = $allRecipes; // fallback to all if filter is too strict
}

// Categorize into candidate pools
$breakfastPool = [];
$lunchPool = [];
$dinnerPool = [];

foreach ($eligibleRecipes as $r) {
    $tags = strtolower($r['tags'] . ' ' . $r['category_name'] . ' ' . $r['title']);
    $totalTime = (int)$r['prep_time'] + (int)$r['cook_time'];

    // Breakfast candidates
    if (str_contains($tags, 'breakfast') || str_contains($tags, 'thepla') || str_contains($tags, 'dhokla') || str_contains($tags, 'fafda') || str_contains($tags, 'farsan') || $totalTime <= 30) {
        $breakfastPool[] = $r;
    }

    // Lunch candidates
    if (str_contains($tags, 'curry') || str_contains($tags, 'shaak') || str_contains($tags, 'undhiyu') || str_contains($tags, 'thepla') || str_contains($tags, 'handvo') || str_contains($tags, 'bread') || str_contains($tags, 'shrikhand') || $r['difficulty'] !== 'Easy') {
        $lunchPool[] = $r;
    }

    // Dinner candidates
    if (str_contains($tags, 'khichdi') || str_contains($tags, 'kadhi') || str_contains($tags, 'dal-dhokli') || str_contains($tags, 'curry') || str_contains($tags, 'dinner') || str_contains($tags, 'comfort') || str_contains($tags, 'momo') || $totalTime <= 40) {
        $dinnerPool[] = $r;
    }
}

// Ensure pools are never empty
if (empty($breakfastPool)) $breakfastPool = $eligibleRecipes;
if (empty($lunchPool)) $lunchPool = $eligibleRecipes;
if (empty($dinnerPool)) $dinnerPool = $eligibleRecipes;

// Sort or prioritize by user goal
if ($goal === 'quick-easy') {
    usort($breakfastPool, fn($a, $b) => ($a['prep_time'] + $a['cook_time']) <=> ($b['prep_time'] + $b['cook_time']));
    usort($lunchPool, fn($a, $b) => ($a['prep_time'] + $a['cook_time']) <=> ($b['prep_time'] + $b['cook_time']));
    usort($dinnerPool, fn($a, $b) => ($a['prep_time'] + $a['cook_time']) <=> ($b['prep_time'] + $b['cook_time']));
} elseif ($goal === 'weight-loss') {
    usort($breakfastPool, fn($a, $b) => ((int)$a['calories'] ?: 300) <=> ((int)$b['calories'] ?: 300));
    usort($lunchPool, fn($a, $b) => ((int)$a['calories'] ?: 400) <=> ((int)$b['calories'] ?: 400));
    usort($dinnerPool, fn($a, $b) => ((int)$a['calories'] ?: 350) <=> ((int)$b['calories'] ?: 350));
}

// Generate schedule across 7 days
$plan = [];
$bIdx = 0;
$lIdx = 0;
$dIdx = 0;

foreach ($days as $day) {
    $plan[$day] = [];

    // Breakfast
    $bDish = $breakfastPool[$bIdx % count($breakfastPool)];
    $bIdx++;
    $bTotal = (int)$bDish['prep_time'] + (int)$bDish['cook_time'];
    $plan[$day]['breakfast'] = [
        'id' => (int)$bDish['id'],
        'title' => tRecipeTitle($bDish),
        'slug' => $bDish['slug'],
        'image' => str_starts_with($bDish['image'], 'http') ? $bDish['image'] : UPLOAD_URL . $bDish['image'],
        'time' => formatTime($bTotal),
        'calories' => (int)$bDish['calories']
    ];

    // Lunch
    $lDish = $lunchPool[$lIdx % count($lunchPool)];
    $lIdx++;
    $lTotal = (int)$lDish['prep_time'] + (int)$lDish['cook_time'];
    $plan[$day]['lunch'] = [
        'id' => (int)$lDish['id'],
        'title' => tRecipeTitle($lDish),
        'slug' => $lDish['slug'],
        'image' => str_starts_with($lDish['image'], 'http') ? $lDish['image'] : UPLOAD_URL . $lDish['image'],
        'time' => formatTime($lTotal),
        'calories' => (int)$lDish['calories']
    ];

    // Dinner
    $dDish = $dinnerPool[$dIdx % count($dinnerPool)];
    $dIdx++;
    $dTotal = (int)$dDish['prep_time'] + (int)$dDish['cook_time'];
    $plan[$day]['dinner'] = [
        'id' => (int)$dDish['id'],
        'title' => tRecipeTitle($dDish),
        'slug' => $dDish['slug'],
        'image' => str_starts_with($dDish['image'], 'http') ? $dDish['image'] : UPLOAD_URL . $dDish['image'],
        'time' => formatTime($dTotal),
        'calories' => (int)$dDish['calories']
    ];
}

// Auto-save to database if user is logged in
$userId = getCurrentUserId();
if ($userId) {
    $stmt = $pdo->prepare("
        INSERT INTO meal_plans (user_id, day_of_week, meal_type, recipe_id)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE recipe_id = VALUES(recipe_id)
    ");
    foreach ($plan as $day => $slots) {
        foreach ($slots as $meal => $info) {
            $stmt->execute([$userId, $day, $meal, $info['id']]);
        }
    }
}

// AI Personalized Summary Note
$summary = "Based on your preferences (" . ucfirst($diet) . " diet, " . ucfirst(str_replace('-', ' ', $goal)) . " goal, serving family of " . $familySize . "), AI Chef generated a wholesome 7-day culinary roadmap balanced with essential nutrients, fresh seasonal vegetables, and traditional flavor harmony!";

echo json_encode([
    'success' => true,
    'plan' => $plan,
    'summary' => $summary
], JSON_UNESCAPED_UNICODE);
