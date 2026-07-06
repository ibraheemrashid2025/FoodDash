<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['cart_session'])) {
    $_SESSION['cart_session'] = uniqid('sess_', true);
}
$session_id = $_SESSION['cart_session'];

$input  = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

function api_call($url, $method = 'GET', $data = null) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    } elseif ($method === 'PUT') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

function cart_count($session_id) {
    $data = json_decode(api_call('http://api:8000/cart/' . urlencode($session_id)), true);
    return $data['count'] ?? 0;
}

switch ($action) {
    case 'add':
        $result = api_call('http://api:8000/cart/add', 'POST', [
            'session_id' => $session_id,
            'item_id'    => $input['item_id'],
            'rest_id'    => $input['rest_id'],
            'quantity'   => $input['quantity'] ?? 1,
        ]);
        $data = json_decode($result, true);
        if (isset($data['success']) && $data['success']) {
            $data['count'] = cart_count($session_id);
        }
        echo json_encode($data ?: ['success' => false, 'error' => 'Cart API error']);
        break;

    case 'update':
        $result = api_call('http://api:8000/cart/update', 'PUT', [
            'cart_id'  => $input['cart_id'],
            'quantity' => $input['quantity'],
        ]);
        $data = json_decode($result, true);
        if (isset($data['success']) && $data['success']) {
            $data['count'] = cart_count($session_id);
        }
        echo json_encode($data ?: ['success' => false, 'error' => 'Cart API error']);
        break;

    case 'remove':
        $result = api_call('http://api:8000/cart/remove/' . $input['cart_id'], 'DELETE');
        $data = json_decode($result, true);
        if (isset($data['success']) && $data['success']) {
            $data['count'] = cart_count($session_id);
        }
        echo json_encode($data ?: ['success' => false, 'error' => 'Cart API error']);
        break;

    case 'clear':
        $result = api_call('http://api:8000/cart/clear/' . urlencode($session_id), 'DELETE');
        echo $result ?: json_encode(['success' => false, 'error' => 'Cart API error']);
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
