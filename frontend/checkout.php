<?php 
// 1. Purani db.php ki ab zaroorat nahi

$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;
$rest_id = isset($_GET['rest_id']) ? (int)$_GET['rest_id'] : 0;

// 2. FastAPI se Item ki details mangwana
$item_api_url = "http://api:8000/menu/item/" . $item_id;
$item_response = @file_get_contents($item_api_url);
$item = $item_response ? json_decode($item_response, true) : null;

// 3. FastAPI se Restaurant ka naam mangwana
$rest_api_url = "http://api:8000/restaurants/" . $rest_id;
$rest_response = @file_get_contents($rest_api_url);
$rest = $rest_response ? json_decode($rest_response, true) : null;

// Variables set karna taake HTML mein easily use ho sakein
$rest_name = $rest['Name'] ?? 'Restaurant';
$item_name = $item['ItemName'] ?? 'Unknown Item';
$item_price = $item['Price'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f0; font-family: 'Urbanist', sans-serif; color: #1a1a1a; }

        /* NAVBAR */
        .navbar {
            background: white; border-bottom: 1px solid #e8e8e4;
            padding: 0 20px; height: 56px;
            display: flex; align-items: center; gap: 14px;
            position: sticky; top: 0; z-index: 100;
        }
        .back-btn { color: #D85A30; text-decoration: none; font-size: 20px; display: flex; align-items: center; }
        .navbar-title { font-size: 16px; font-weight: 700; }

        /* SECTIONS */
        .section-card {
            background: white; border-radius: 14px;
            border: 1px solid #e8e8e4;
            margin: 16px; padding: 16px 18px;
        }
        .section-label {
            font-size: 11px; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: 0.8px;
            margin-bottom: 14px;
        }

        /* ORDER SUMMARY */
        .order-item {
            display: flex; align-items: center; gap: 14px; padding: 10px 0;
            border-bottom: 1px solid #f0f0ec;
        }
        .order-item-icon {
            width: 52px; height: 52px; border-radius: 10px;
            background: #F5C4B3; display: flex; align-items: center; justify-content: center;
            font-size: 26px; flex-shrink: 0;
        }
        .order-item-info { flex: 1; }
        .order-item-name { font-size: 14px; font-weight: 700; margin-bottom: 2px; }
        .order-item-rest { font-size: 12px; color: #aaa; }
        .order-item-price { font-size: 16px; font-weight: 700; color: #D85A30; }

        /* QUANTITY */
        .qty-row { display: flex; align-items: center; gap: 14px; margin-top: 14px; padding-top: 14px; border-top: 1px solid #f0f0ec; }
        .qty-label { font-size: 13px; color: #666; flex: 1; }
        .qty-controls { display: flex; align-items: center; gap: 12px; }
        .qty-btn {
            width: 32px; height: 32px; border-radius: 50%;
            border: 1.5px solid #D85A30; background: transparent;
            color: #D85A30; font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; line-height: 1;
        }
        .qty-val { font-size: 16px; font-weight: 700; min-width: 20px; text-align: center; }
        .bill-row { display: flex; justify-content: space-between; font-size: 13px; color: #888; padding: 5px 0; }
        .bill-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding: 12px 0 0; border-top: 1px solid #f0f0ec; margin-top: 8px; }
        .bill-total span:last-child { color: #D85A30; }

        /* FORM */
        .field-group { margin-bottom: 14px; }
        .field-group label { display: block; font-size: 12px; color: #888; margin-bottom: 6px; font-weight: 500; }
        .field-group input, .field-group textarea, .field-group select {
            width: 100%; padding: 11px 13px;
            border: 1px solid #e8e8e4; border-radius: 10px;
            background: #f9f9f7; color: #1a1a1a;
            font-size: 14px; font-family: 'Urbanist', sans-serif;
            outline: none; transition: border-color 0.2s;
        }
        .field-group input:focus, .field-group textarea:focus { border-color: #D85A30; background: white; }
        .field-group textarea { resize: none; line-height: 1.5; }

        /* PAYMENT */
        .pay-opt {
            display: flex; align-items: center; gap: 12px;
            padding: 13px 14px; border-radius: 10px;
            border: 1.5px solid #e8e8e4;
            margin-bottom: 8px; cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .pay-opt.selected { border-color: #D85A30; background: #fff8f6; }
        .pay-opt i { font-size: 22px; color: #D85A30; }
        .pay-opt-info { flex: 1; }
        .pay-opt-name { font-size: 14px; font-weight: 700; }
        .pay-opt-desc { font-size: 11px; color: #aaa; }
        .pay-check { width: 18px; height: 18px; border-radius: 50%; border: 2px solid #e8e8e4; display: flex; align-items: center; justify-content: center; }
        .pay-opt.selected .pay-check { background: #D85A30; border-color: #D85A30; }
        .pay-opt.selected .pay-check::after { content: ''; width: 6px; height: 6px; border-radius: 50%; background: white; }

        /* PLACE ORDER */
        .place-wrap { padding: 0 16px 32px; }
        .place-btn {
            width: 100%; background: #D85A30; color: white;
            padding: 16px; border-radius: 12px;
            font-size: 16px; font-weight: 700;
            border: none; cursor: pointer;
            font-family: 'Urbanist', sans-serif;
            transition: background 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .place-btn:hover { background: #993C1D; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="menu.php?id=<?php echo $rest_id; ?>" class="back-btn"><i class="ti ti-arrow-left"></i></a>
    <span class="navbar-title">Checkout</span>
</nav>

<form action="place_order.php" method="POST">
    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
    <input type="hidden" name="rest_id" value="<?php echo $rest_id; ?>">
    <input type="hidden" name="price" value="<?php echo $item_price; ?>">

    <div class="section-card">
        <div class="section-label">Your order</div>
        <div class="order-item">
            <div class="order-item-icon">🍽️</div>
            <div class="order-item-info">
                <div class="order-item-name"><?php echo htmlspecialchars($item_name); ?></div>
                <div class="order-item-rest"><?php echo htmlspecialchars($rest_name); ?></div>
            </div>
            <div class="order-item-price">Rs. <?php echo number_format($item_price); ?></div>
        </div>

        <div class="qty-row">
            <span class="qty-label">Quantity</span>
            <div class="qty-controls">
                <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
                <span class="qty-val" id="qty-display">1</span>
                <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
            </div>
        </div>
        <input type="hidden" name="quantity" id="qty-input" value="1">

        <div style="margin-top: 14px; padding-top: 6px;">
            <div class="bill-row"><span>Subtotal</span><span id="subtotal">Rs. <?php echo number_format($item_price); ?></span></div>
            <div class="bill-row"><span>Delivery fee</span><span>Rs. 60</span></div>
            <div class="bill-total"><span>Total</span><span id="total">Rs. <?php echo number_format($item_price + 60); ?></span></div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-label">Delivery details</div>
        <div class="field-group"><label>Full name</label><input type="text" name="fullname" required placeholder="Ahmed Khan"></div>
        <div class="field-group"><label>Phone number</label><input type="tel" name="phone" required placeholder="03XXXXXXXXX"></div>
        <div class="field-group"><label>Delivery address</label><textarea name="address" required placeholder="House #, Street, Area, City" rows="3"></textarea></div>
    </div>

    <div class="section-card">
        <div class="section-label">Payment method</div>
        <div class="pay-opt selected">
            <i class="ti ti-cash"></i>
            <div class="pay-opt-info">
                <div class="pay-opt-name">Cash on Delivery</div>
                <div class="pay-opt-desc">Pay when your order arrives</div>
            </div>
            <div class="pay-check"></div>
        </div>
        <input type="hidden" name="payment" value="COD">
    </div>

    <div class="place-wrap">
        <button type="submit" class="place-btn">
            <i class="ti ti-shopping-bag"></i>
            <span id="btn-text">Place order — Rs. <?php echo number_format($item_price + 60); ?></span>
        </button>
    </div>
</form>

<script>
const basePrice = <?php echo (int)$item_price; ?>;
let qty = 1;
function changeQty(delta) {
    qty = Math.max(1, qty + delta);
    document.getElementById('qty-input').value = qty;
    document.getElementById('qty-display').textContent = qty;
    const sub = basePrice * qty;
    const total = sub + 60;
    document.getElementById('subtotal').textContent = 'Rs. ' + sub.toLocaleString();
    document.getElementById('total').textContent = 'Rs. ' + total.toLocaleString();
    document.getElementById('btn-text').textContent = 'Place order — Rs. ' + total.toLocaleString();
}
</script>

</body>
</html>