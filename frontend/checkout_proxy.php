<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['cart_session'])) {
    echo json_encode(['success' => false, 'error' => 'Cart session not found']);
    exit;
}

$session_id = $_SESSION['cart_session'];
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$fullname = trim($input['fullname'] ?? '');
$phone = trim($input['phone'] ?? '');
$address = trim($input['address'] ?? '');

if ($fullname === '' || $phone === '' || $address === '') {
    echo json_encode(['success' => false, 'error' => 'Please fill all delivery details']);
    exit;
}

function api_call($url, $method = 'GET', $data = null) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

$cart_data = json_decode(api_call('http://api:8000/cart/' . urlencode($session_id)), true);
$cart_items = $cart_data['items'] ?? [];
$subtotal = $cart_data['total'] ?? 0;
$restaurant_ids = [];
foreach ($cart_items as $item) {
    $restaurant_ids[(int)$item['RestaurantID']] = true;
}
$restaurant_count = count($restaurant_ids);
$delivery_fee = $restaurant_count > 0 ? 60 * $restaurant_count : 0;

if (empty($cart_items)) {
    echo json_encode(['success' => false, 'error' => 'Your cart is empty']);
    exit;
}

$items = [];
foreach ($cart_items as $item) {
    $items[] = [
        'item_id' => (int)$item['ItemID'],
        'rest_id' => (int)$item['RestaurantID'],
        'price' => (float)$item['Price'],
        'quantity' => (int)$item['Quantity'],
    ];
}

$result = api_call('http://api:8000/orders/cart-checkout', 'POST', [
    'items' => $items,
    'fullname' => $fullname,
    'phone' => $phone,
    'address' => $address,
]);

$response = json_decode($result, true);
if (!isset($response['success']) || !$response['success']) {
    echo json_encode([
        'success' => false,
        'error' => $response['detail'] ?? 'Order could not be placed'
    ]);
    exit;
}

api_call('http://api:8000/cart/clear/' . urlencode($session_id), 'DELETE');

$response['subtotal'] = $subtotal;
$response['delivery_fee'] = $delivery_fee;
$response['grand_total'] = $subtotal + $delivery_fee;
$response['restaurant_count'] = $restaurant_count;
echo json_encode($response);
