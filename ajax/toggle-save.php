<?php
// ajax/toggle-save.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Please login to save recipes.']);
    exit;
}

$recipeId = (int)($_POST['recipe_id'] ?? 0);
$userId = (int)$_SESSION['user_id'];

if (!$recipeId) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid recipe ID.']);
    exit;
}

// Check if already saved
$stmt = $pdo->prepare("SELECT id FROM saved_recipes WHERE user_id = ? AND recipe_id = ?");
$stmt->execute([$userId, $recipeId]);
$exists = $stmt->fetch();

if ($exists) {
    // Unsave
    $del = $pdo->prepare("DELETE FROM saved_recipes WHERE user_id = ? AND recipe_id = ?");
    $del->execute([$userId, $recipeId]);
    echo json_encode(['status' => 'success', 'saved' => false, 'message' => 'Removed from saved recipes']);
} else {
    // Save
    $ins = $pdo->prepare("INSERT INTO saved_recipes (user_id, recipe_id) VALUES (?, ?)");
    $ins->execute([$userId, $recipeId]);
    echo json_encode(['status' => 'success', 'saved' => true, 'message' => 'Saved to your recipe book!']);
}
