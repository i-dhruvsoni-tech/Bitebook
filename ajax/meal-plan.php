<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$userId = getCurrentUserId();
$action = $_GET['action'] ?? '';

if (!$userId) {
    echo json_encode(['success' => true, 'guest' => true]);
    exit;
}

if ($action === 'set_slot' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $day = $data['day'] ?? '';
    $meal = $data['meal'] ?? '';
    $recipeId = (int)($data['recipe_id'] ?? 0);

    $validDays = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
    $validMeals = ['breakfast','lunch','dinner'];

    if (in_array($day, $validDays) && in_array($meal, $validMeals) && $recipeId > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO meal_plans (user_id, day_of_week, meal_type, recipe_id)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE recipe_id = VALUES(recipe_id)
        ");
        $stmt->execute([$userId, $day, $meal, $recipeId]);
        echo json_encode(['success' => true]);
        exit;
    }
}

if ($action === 'clear_slot' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $day = $data['day'] ?? '';
    $meal = $data['meal'] ?? '';

    $stmt = $pdo->prepare("DELETE FROM meal_plans WHERE user_id = ? AND day_of_week = ? AND meal_type = ?");
    $stmt->execute([$userId, $day, $meal]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'clear_week' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM meal_plans WHERE user_id = ?");
    $stmt->execute([$userId]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
