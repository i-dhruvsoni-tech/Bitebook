<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/i18n.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON payload.']);
    exit;
}

$userId = getCurrentUserId();
$customerName = trim((string)($data['customer_name'] ?? ''));
$phone = preg_replace('/\D+/', '', (string)($data['phone'] ?? ''));
$address = trim((string)($data['address'] ?? ''));
$city = trim((string)($data['city'] ?? ''));
$pincode = trim((string)($data['pincode'] ?? ''));
$deliveryNote = trim((string)($data['delivery_note'] ?? ''));
$paymentMethod = trim((string)($data['payment_method'] ?? 'cod'));
$paymentDetail = trim((string)($data['payment_detail'] ?? ''));
$rawItems = (array)($data['items'] ?? []);

if ($customerName === '') {
    echo json_encode(['success' => false, 'error' => t('qs_err_name')]);
    exit;
}
if (strlen($phone) < 10 || strlen($phone) > 15) {
    echo json_encode(['success' => false, 'error' => t('qs_err_phone')]);
    exit;
}
if ($address === '' || $city === '' || $pincode === '') {
    echo json_encode(['success' => false, 'error' => t('qs_err_address')]);
    exit;
}
if (!in_array($paymentMethod, ['cod', 'upi', 'card'], true)) {
    $paymentMethod = 'cod';
}
if ($paymentMethod === 'upi' && $paymentDetail === '') {
    echo json_encode(['success' => false, 'error' => t('qs_err_upi')]);
    exit;
}
if ($paymentMethod === 'card') {
    $digits = preg_replace('/\D+/', '', $paymentDetail);
    if (strlen($digits) < 12) {
        echo json_encode(['success' => false, 'error' => t('qs_err_card')]);
        exit;
    }
    $paymentDetail = '**** **** **** ' . substr($digits, -4);
}
if (empty($rawItems)) {
    echo json_encode(['success' => false, 'error' => t('qs_err_items')]);
    exit;
}

// Deterministic server-side item pricing based on ingredient keywords
function estimateItemPrice(string $name): float {
    $lower = strtolower($name);
    if (preg_match('/(ghee|saffron|kesar|pistachio|almond|cashew|kaju|badam|pista|oil|paneer|cheese|butter)/', $lower)) {
        return 95.0;
    }
    if (preg_match('/(besan|flour|atta|rice|dal|lentil|moong|toovar|papdi|undhiyu|yam|coconut)/', $lower)) {
        return 65.0;
    }
    if (preg_match('/(tomato|potato|onion|brinjal|methi|coriander|garlic|ginger|chili|lemon|papaya|curd|yogurt|milk|sev)/', $lower)) {
        return 40.0;
    }
    if (preg_match('/(salt|turmeric|cumin|mustard|ajwain|hing|sugar|jaggery|sesame|spice|masala|baking|eno|water)/', $lower)) {
        return 25.0;
    }
    return 45.0;
}

$pricedItems = [];
$subtotal = 0.0;
$dbIdsToCheck = [];

foreach ($rawItems as $entry) {
    $name = is_array($entry) ? trim((string)($entry['name'] ?? '')) : trim((string)$entry);
    if ($name === '') continue;
    $price = estimateItemPrice($name);
    $subtotal += $price;
    $pricedItems[] = ['name' => $name, 'price' => $price];
    if (is_array($entry) && !empty($entry['dbId'])) {
        $dbIdsToCheck[] = (int)$entry['dbId'];
    }
}

if (empty($pricedItems)) {
    echo json_encode(['success' => false, 'error' => t('qs_err_items')]);
    exit;
}

$deliveryFee = ($subtotal >= 499) ? 0.0 : 29.0;
$totalAmount = $subtotal + $deliveryFee;
$orderCode = 'BB-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

$stmt = $pdo->prepare("
    INSERT INTO grocery_orders (
        order_code, user_id, customer_name, phone, address, city, pincode,
        delivery_note, payment_method, payment_detail, items, subtotal, delivery_fee, total_amount, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
");

$stmt->execute([
    $orderCode,
    $userId,
    $customerName,
    $phone,
    $address,
    $city,
    $pincode,
    $deliveryNote ?: null,
    $paymentMethod,
    $paymentDetail ?: null,
    json_encode($pricedItems, JSON_UNESCAPED_UNICODE),
    $subtotal,
    $deliveryFee,
    $totalAmount
]);

// Mark ordered items as checked in shopping_list if logged in
if ($userId && !empty($dbIdsToCheck)) {
    $placeholders = implode(',', array_fill(0, count($dbIdsToCheck), '?'));
    $params = array_merge([$userId], $dbIdsToCheck);
    $upd = $pdo->prepare("UPDATE shopping_list SET is_checked = 1 WHERE user_id = ? AND id IN ($placeholders)");
    $upd->execute($params);
}

echo json_encode([
    'success' => true,
    'order' => [
        'order_code' => $orderCode,
        'customer_name' => $customerName,
        'phone' => $phone,
        'address' => $address,
        'city' => $city,
        'pincode' => $pincode,
        'payment_method' => $paymentMethod,
        'payment_detail' => $paymentDetail,
        'items' => $pricedItems,
        'subtotal' => $subtotal,
        'delivery_fee' => $deliveryFee,
        'total_amount' => $totalAmount,
        'eta' => '15–25 mins',
        'created_at' => date('Y-m-d H:i:s')
    ]
], JSON_UNESCAPED_UNICODE);
