<?php
// ajax/toggle-like.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Please login to like recipes.']);
    exit;
}

$recipeId = (int)($_POST['recipe_id'] ?? 0);
$userId = (int)$_SESSION['user_id'];

if (!$recipeId) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid recipe ID.']);
    exit;
}

// Check if already liked
$stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND recipe_id = ?");
$stmt->execute([$userId, $recipeId]);
$exists = $stmt->fetch();

if ($exists) {
    // Unlike
    $del = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND recipe_id = ?");
    $del->execute([$userId, $recipeId]);
    $liked = false;
    $msg = 'Recipe unliked';
} else {
    // Like
    $ins = $pdo->prepare("INSERT INTO likes (user_id, recipe_id) VALUES (?, ?)");
    $ins->execute([$userId, $recipeId]);
    $liked = true;
    $msg = 'Added to your liked recipes!';
}

$totalLikes = getLikeCount($pdo, $recipeId);

echo json_encode([
    'status' => 'success',
    'liked' => $liked,
    'total_likes' => $totalLikes,
    'message' => $msg
]);
