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

if ($action === 'add_bulk' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $items = (array)($data['items'] ?? []);
    if (!empty($items)) {
        $stmt = $pdo->prepare("INSERT INTO shopping_list (user_id, ingredient) VALUES (?, ?)");
        foreach ($items as $item) {
            $item = trim((string)$item);
            if ($item !== '') {
                $stmt->execute([$userId, $item]);
            }
        }
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    $checked = !empty($data['checked']) ? 1 : 0;
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE shopping_list SET is_checked = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$checked, $id, $userId]);
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM shopping_list WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'clear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM shopping_list WHERE user_id = ?");
    $stmt->execute([$userId]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
