<?php
session_start();
if (!isset($_SESSION['cart_session'])) {
    $_SESSION['cart_session'] = uniqid('sess_', true);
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
$restaurant_ids = [];
foreach ($cart_items as $item) {
    $restaurant_ids[(int)$item['RestaurantID']] = true;
}
$restaurant_count = count($restaurant_ids);
$delivery_fee = $restaurant_count > 0 ? 60 * $restaurant_count : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - FoodDash</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f0; font-family: 'Urbanist', sans-serif; color: #1a1a1a; }
        .navbar { background: white; border-bottom: 1px solid #e8e8e4; padding: 0 20px; height: 56px; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 100; }
        .back-btn { color: #D85A30; text-decoration: none; font-size: 20px; display: flex; align-items: center; }
        .navbar-title { font-size: 16px; font-weight: 700; flex: 1; }
        .cart-count { color: #888; font-size: 12px; font-weight: 700; }
        .cart-body { padding: 16px; }
        .cart-item { background: white; border-radius: 12px; border: 1px solid #e8e8e4; padding: 14px 16px; margin-bottom: 10px; display: flex; align-items: center; gap: 12px; }
        .item-emoji { font-size: 28px; width: 52px; height: 52px; border-radius: 10px; background: #f5f5f0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .item-details { flex: 1; min-width: 0; }
        .item-name { font-size: 14px; font-weight: 700; margin-bottom: 2px; }
        .item-rest { font-size: 11px; color: #aaa; margin-bottom: 6px; }
        .item-price { font-size: 12px; color: #888; margin-bottom: 2px; }
        .item-subtotal { font-size: 14px; font-weight: 700; color: #D85A30; }
        .qty-controls { display: flex; align-items: center; gap: 8px; }
        .qty-btn { width: 28px; height: 28px; border-radius: 50%; border: 1.5px solid #D85A30; background: transparent; color: #D85A30; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .qty-val { font-size: 14px; font-weight: 700; min-width: 20px; text-align: center; }
        .remove-btn { color: #ccc; background: none; border: none; font-size: 18px; cursor: pointer; padding: 4px; }
        .remove-btn:hover { color: #e53e3e; }
        .summary-card { background: white; border-radius: 14px; border: 1px solid #e8e8e4; padding: 18px; margin: 16px 0; }
        .summary-title { font-size: 14px; font-weight: 700; margin-bottom: 14px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 13px; color: #888; padding: 5px 0; }
        .summary-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding: 12px 0 0; border-top: 1px solid #f0f0ec; margin-top: 8px; }
        .summary-total span:last-child { color: #D85A30; }
        .checkout-btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background: #D85A30; color: white; padding: 16px; border-radius: 12px; font-size: 16px; font-weight: 700; border: none; cursor: pointer; font-family: 'Urbanist', sans-serif; text-decoration: none; margin-bottom: 32px; }
        .checkout-btn:hover { background: #993C1D; }
        .empty-cart { text-align: center; padding: 80px 20px; color: #aaa; }
        .empty-cart i { font-size: 56px; display: block; margin-bottom: 16px; }
        .empty-cart p { font-size: 16px; margin-bottom: 20px; }
        .browse-btn { display: inline-flex; align-items: center; gap: 8px; background: #D85A30; color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="javascript:history.back()" class="back-btn"><i class="ti ti-arrow-left"></i></a>
    <span class="navbar-title">Your Cart</span>
    <span class="cart-count" id="cart-count"><?php echo (int)$cart_count; ?> items</span>
</nav>

<div class="cart-body">
    <?php if (!empty($cart_items)): ?>

        <?php foreach($cart_items as $item): ?>
        <div class="cart-item" id="cart-item-<?php echo $item['CartID']; ?>" data-price="<?php echo (float)$item['Price']; ?>" data-restaurant="<?php echo (int)$item['RestaurantID']; ?>">
            <div class="item-emoji"><i class="ti ti-tools-kitchen-2"></i></div>
            <div class="item-details">
                <div class="item-name"><?php echo htmlspecialchars($item['ItemName']); ?></div>
                <div class="item-rest"><?php echo htmlspecialchars($item['RestaurantName']); ?></div>
                <div class="item-price">Rs. <?php echo number_format($item['Price']); ?> each</div>
                <div class="item-subtotal" id="subtotal-item-<?php echo $item['CartID']; ?>">Rs. <?php echo number_format($item['Price'] * $item['Quantity']); ?></div>
            </div>
            <div class="qty-controls">
                <button class="qty-btn" onclick="changeQty(<?php echo $item['CartID']; ?>, -1)">-</button>
                <span class="qty-val" id="qty-<?php echo $item['CartID']; ?>"><?php echo $item['Quantity']; ?></span>
                <button class="qty-btn" onclick="changeQty(<?php echo $item['CartID']; ?>, 1)">+</button>
            </div>
            <button class="remove-btn" onclick="removeItem(<?php echo $item['CartID']; ?>)">
                <i class="ti ti-trash"></i>
            </button>
        </div>
        <?php endforeach; ?>

        <div class="summary-card">
            <div class="summary-title">Order Summary</div>
            <div class="summary-row"><span>Total items</span><span id="total-items"><?php echo (int)$cart_count; ?></span></div>
            <div class="summary-row"><span>Restaurants</span><span id="restaurant-count"><?php echo (int)$restaurant_count; ?></span></div>
            <div class="summary-row"><span>Subtotal</span><span id="subtotal">Rs. <?php echo number_format($cart_total); ?></span></div>
            <div class="summary-row"><span>Delivery fee</span><span id="delivery-fee">Rs. <?php echo number_format($delivery_fee); ?></span></div>
            <div class="summary-total"><span>Grand total</span><span id="grand-total">Rs. <?php echo number_format($cart_total + $delivery_fee); ?></span></div>
        </div>

        <a href="cart_checkout.php" class="checkout-btn">
            <i class="ti ti-credit-card"></i> Proceed to Checkout
        </a>

    <?php else: ?>
        <div class="empty-cart">
            <i class="ti ti-shopping-cart-off"></i>
            <p>Your cart is empty</p>
            <a href="index.php" class="browse-btn"><i class="ti ti-arrow-left"></i> Browse Restaurants</a>
        </div>
    <?php endif; ?>
</div>

<script>
async function changeQty(cartId, delta) {
    const qtyEl = document.getElementById('qty-' + cartId);
    const currentQty = parseInt(qtyEl.textContent, 10);
    const newQty = currentQty + delta;

    const res = await fetch('cart_proxy.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'update', cart_id: cartId, quantity: newQty })
    });
    const data = await res.json();
    if (data.success) {
        if (newQty <= 0) {
            document.getElementById('cart-item-' + cartId).remove();
        } else {
            qtyEl.textContent = newQty;
            updateItemSubtotal(cartId);
        }
        updateTotals();
    }
}

async function removeItem(cartId) {
    const res = await fetch('cart_proxy.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'remove', cart_id: cartId })
    });
    const data = await res.json();
    if (data.success) {
        document.getElementById('cart-item-' + cartId).remove();
        updateTotals();
    }
}

function updateItemSubtotal(cartId) {
    const item = document.getElementById('cart-item-' + cartId);
    const price = parseFloat(item.dataset.price);
    const qty = parseInt(document.getElementById('qty-' + cartId).textContent, 10);
    document.getElementById('subtotal-item-' + cartId).textContent = 'Rs. ' + (price * qty).toLocaleString();
}

function updateTotals() {
    let subtotal = 0;
    let totalItems = 0;
    const restaurants = new Set();
    document.querySelectorAll('.cart-item').forEach(item => {
        const price = parseFloat(item.dataset.price);
        const qty = parseInt(item.querySelector('.qty-val').textContent, 10);
        subtotal += price * qty;
        totalItems += qty;
        restaurants.add(item.dataset.restaurant);
    });

    if (totalItems === 0) {
        location.reload();
        return;
    }

    document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toLocaleString();
    const deliveryFee = restaurants.size * 60;
    document.getElementById('delivery-fee').textContent = 'Rs. ' + deliveryFee.toLocaleString();
    document.getElementById('grand-total').textContent = 'Rs. ' + (subtotal + deliveryFee).toLocaleString();
    document.getElementById('total-items').textContent = totalItems;
    document.getElementById('restaurant-count').textContent = restaurants.size;
    document.getElementById('cart-count').textContent = totalItems + ' items';
}
</script>

</body>
</html>
