<?php
session_start();
if (!isset($_SESSION['cart_session'])) {
    header('Location: index.php');
    exit;
}
$session_id = $_SESSION['cart_session'];

function api_get($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

$cart_data = json_decode(api_get("http://api:8000/cart/" . urlencode($session_id)), true);
$cart_items = $cart_data['items'] ?? [];
$cart_total = $cart_data['total'] ?? 0;
$cart_count = $cart_data['count'] ?? 0;
$items_by_restaurant = [];
foreach ($cart_items as $item) {
    $restaurant_id = (int)$item['RestaurantID'];
    if (!isset($items_by_restaurant[$restaurant_id])) {
        $items_by_restaurant[$restaurant_id] = [
            'name' => $item['RestaurantName'],
            'items' => [],
            'subtotal' => 0,
        ];
    }
    $items_by_restaurant[$restaurant_id]['items'][] = $item;
    $items_by_restaurant[$restaurant_id]['subtotal'] += (float)$item['Price'] * (int)$item['Quantity'];
}
$restaurant_count = count($items_by_restaurant);
$delivery_fee = $restaurant_count > 0 ? 60 * $restaurant_count : 0;

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - FoodDash</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f0; font-family: 'Urbanist', sans-serif; color: #1a1a1a; }
        .navbar { background: white; border-bottom: 1px solid #e8e8e4; padding: 0 20px; height: 56px; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 100; }
        .back-btn { color: #D85A30; text-decoration: none; font-size: 20px; display: flex; align-items: center; }
        .navbar-title { font-size: 16px; font-weight: 700; }
        .section-card { background: white; border-radius: 14px; border: 1px solid #e8e8e4; margin: 16px; padding: 16px 18px; }
        .section-label { font-size: 11px; font-weight: 700; color: #aaa; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 14px; }
        .order-item-row { display: flex; justify-content: space-between; gap: 12px; font-size: 13px; padding: 7px 0; border-bottom: 1px solid #f0f0ec; }
        .order-item-row:last-child { border-bottom: none; }
        .order-item-row span:first-child { color: #444; }
        .order-item-row span:last-child { font-weight: 700; color: #D85A30; white-space: nowrap; }
        .restaurant-group { padding: 8px 0 12px; border-bottom: 1px solid #f0f0ec; }
        .restaurant-group:last-of-type { border-bottom: none; }
        .restaurant-name { font-size: 13px; font-weight: 700; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
        .restaurant-subtotal { display: flex; justify-content: space-between; font-size: 12px; color: #888; padding-top: 6px; }
        .bill-row { display: flex; justify-content: space-between; font-size: 13px; color: #888; padding: 5px 0; }
        .bill-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding: 12px 0 0; border-top: 1px solid #f0f0ec; margin-top: 8px; }
        .bill-total span:last-child { color: #D85A30; }
        .field-group { margin-bottom: 14px; }
        .field-group label { display: block; font-size: 12px; color: #888; margin-bottom: 6px; font-weight: 500; }
        .field-group input, .field-group textarea { width: 100%; padding: 11px 13px; border: 1px solid #e8e8e4; border-radius: 10px; background: #f9f9f7; color: #1a1a1a; font-size: 14px; font-family: 'Urbanist', sans-serif; outline: none; }
        .field-group input:focus, .field-group textarea:focus { border-color: #D85A30; background: white; }
        .field-group textarea { resize: none; line-height: 1.5; }
        .pay-opt { display: flex; align-items: center; gap: 12px; padding: 13px 14px; border-radius: 10px; border: 1.5px solid #D85A30; background: #fff8f6; }
        .pay-opt i { font-size: 22px; color: #D85A30; }
        .pay-opt-name { font-size: 14px; font-weight: 700; }
        .pay-opt-desc { font-size: 11px; color: #aaa; }
        .place-wrap { padding: 0 16px 32px; }
        .place-btn { width: 100%; background: #D85A30; color: white; padding: 16px; border-radius: 12px; font-size: 16px; font-weight: 700; border: none; cursor: pointer; font-family: 'Urbanist', sans-serif; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .place-btn:disabled { opacity: 0.7; cursor: wait; }
        .place-btn:hover:not(:disabled) { background: #993C1D; }
        .error-msg { display: none; color: #993C1D; background: #fff0ec; border: 1px solid #f1c6b8; padding: 12px 14px; border-radius: 10px; margin: 0 16px 16px; font-size: 13px; font-weight: 700; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="cart.php" class="back-btn"><i class="ti ti-arrow-left"></i></a>
    <span class="navbar-title">Checkout</span>
</nav>

<div class="section-card">
    <div class="section-label">Your order (<?php echo (int)$cart_count; ?> items)</div>
    <?php foreach($items_by_restaurant as $group): ?>
        <div class="restaurant-group">
            <div class="restaurant-name"><i class="ti ti-building-store"></i> <?php echo htmlspecialchars($group['name']); ?></div>
            <?php foreach($group['items'] as $item): ?>
                <div class="order-item-row">
                    <span><?php echo htmlspecialchars($item['ItemName']); ?> x <?php echo (int)$item['Quantity']; ?></span>
                    <span>Rs. <?php echo number_format($item['Price'] * $item['Quantity']); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="restaurant-subtotal">
                <span>Restaurant subtotal</span>
                <span>Rs. <?php echo number_format($group['subtotal']); ?></span>
            </div>
        </div>
    <?php endforeach; ?>
    <div style="margin-top:12px; padding-top:4px;">
        <div class="bill-row"><span>Restaurants</span><span><?php echo (int)$restaurant_count; ?></span></div>
        <div class="bill-row"><span>Subtotal</span><span>Rs. <?php echo number_format($cart_total); ?></span></div>
        <div class="bill-row"><span>Delivery fee</span><span>Rs. <?php echo number_format($delivery_fee); ?></span></div>
        <div class="bill-total"><span>Grand total</span><span>Rs. <?php echo number_format($cart_total + $delivery_fee); ?></span></div>
    </div>
</div>

<div class="section-card">
    <div class="section-label">Delivery details</div>
    <div class="field-group"><label>Full name</label><input type="text" id="fullname" required placeholder="Ahmed Khan"></div>
    <div class="field-group"><label>Phone number</label><input type="tel" id="phone" required placeholder="03XXXXXXXXX"></div>
    <div class="field-group"><label>Delivery address</label><textarea id="address" required placeholder="House #, Street, Area, City" rows="3"></textarea></div>
</div>

<div class="section-card">
    <div class="section-label">Payment method</div>
    <div class="pay-opt">
        <i class="ti ti-cash"></i>
        <div>
            <div class="pay-opt-name">Cash on Delivery</div>
            <div class="pay-opt-desc">Pay when your order arrives</div>
        </div>
    </div>
</div>

<div class="error-msg" id="error-msg"></div>

<div class="place-wrap">
    <button class="place-btn" id="place-btn" onclick="placeOrder()">
        <i class="ti ti-shopping-bag"></i>
        Place order - Rs. <?php echo number_format($cart_total + $delivery_fee); ?>
    </button>
</div>

<script>
async function placeOrder() {
    const fullname = document.getElementById('fullname').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const address = document.getElementById('address').value.trim();
    const errorEl = document.getElementById('error-msg');
    const btn = document.getElementById('place-btn');

    if (!fullname || !phone || !address) {
        errorEl.textContent = 'Please fill all delivery details.';
        errorEl.style.display = 'block';
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="ti ti-loader-2"></i> Placing order...';
    errorEl.style.display = 'none';

    try {
        const res = await fetch('checkout_proxy.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ fullname, phone, address })
        });
        const data = await res.json();

        if (!data.success) {
            throw new Error(data.error || data.detail || 'Order could not be placed.');
        }

        window.location.href = 'order_success.php?order_ids=' + encodeURIComponent((data.order_ids || [data.order_id]).join(',')) +
            '&name=' + encodeURIComponent(fullname) +
            '&phone=' + encodeURIComponent(phone) +
            '&total=' + encodeURIComponent(data.grand_total);
    } catch (error) {
        errorEl.textContent = error.message;
        errorEl.style.display = 'block';
        btn.disabled = false;
        btn.innerHTML = '<i class="ti ti-shopping-bag"></i> Place order - Rs. <?php echo number_format($cart_total + $delivery_fee); ?>';
    }
}
</script>

</body>
</html>
