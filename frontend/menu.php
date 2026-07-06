<?php 
session_start();
if (!isset($_SESSION['cart_session'])) {
    $_SESSION['cart_session'] = uniqid('sess_', true);
}
$session_id = $_SESSION['cart_session'];

$restaurant_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Naye Decoupled Architecture ke mutabiq FastAPI se Menu mangwana
$api_url = "http://api:8000/menu/" . $restaurant_id;
$response = @file_get_contents($api_url);
$data = $response ? json_decode($response, true) : null;
$cart_response = @file_get_contents("http://api:8000/cart/" . urlencode($session_id));
$cart_data = $cart_response ? json_decode($cart_response, true) : null;
$cart_count = $cart_data['count'] ?? 0;

// API se aane wala data variables mein set karna
$restaurant = $data['restaurant'] ?? null;
$menu_items = $data['items'] ?? [];

$restaurant_name = $restaurant ? $restaurant['Name'] : "Unknown";
$restaurant_area = $restaurant ? $restaurant['CityArea'] : "";
$is_active = $restaurant ? $restaurant['IsActive'] : 0;

// Items ko Categories ke hisaab se PHP mein hi group karna (No multiple SQL queries needed)
$categories = [];
$items_by_category = [];

if (!empty($menu_items)) {
    foreach ($menu_items as $item) {
        $cat = $item['Category'] ?? 'Other';
        if (!in_array($cat, $categories)) {
            $categories[] = $cat;
        }
        $items_by_category[$cat][] = $item;
    }
    sort($categories); // Categories ko A to Z arrange karne ke liye
}

$category_emojis = [
    'Shakes'    => '🥤',
    'Smoothies' => '🥤',
    'Juices'    => '🥤',
    'Cakes'     => '🧁',
    'Waffles'   => '🧇',
    'Salads'    => '🥗',
    'Bowls'     => '🥗',
    'Drinks'    => '🥤',
    'Pizza'     => '🍕',
    'Burgers'   => '🍔',
    'Pastas'    => '🍝',
    'Chicken'   => '🍗',
    'Rice'      => '🍚',
    'Karahi'    => '🫕',
    'BBQ'       => '🍖',
    'Sandwiches'=> '🥪',
    'Desserts'  => '🍨',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu — <?php echo htmlspecialchars($restaurant_name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f0; font-family: 'Urbanist', sans-serif; color: #1a1a1a; }
        .navbar { background: white; border-bottom: 1px solid #e8e8e4; padding: 0 20px; height: 56px; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 100; }
        .back-btn { color: #D85A30; text-decoration: none; font-size: 20px; display: flex; align-items: center; }
        .navbar-title { font-size: 16px; font-weight: 700; color: #1a1a1a; flex: 1; }
        .cart-link { color: #1a1a1a; text-decoration: none; font-size: 22px; display: flex; align-items: center; justify-content: center; position: relative; width: 36px; height: 36px; border-radius: 50%; }
        .cart-link:hover { color: #D85A30; background: #fff8f6; }
        .cart-badge { position: absolute; top: -3px; right: -3px; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 9px; background: #D85A30; color: white; border: 2px solid white; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .rest-hero { background: white; border-bottom: 1px solid #e8e8e4; padding: 20px; display: flex; gap: 16px; align-items: center; }
        .rest-avatar { width: 64px; height: 64px; border-radius: 14px; background: #F5C4B3; display: flex; align-items: center; justify-content: center; font-size: 32px; flex-shrink: 0; border: 1px solid #e8e8e4; }
        .rest-hero-info h2 { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
        .rest-hero-meta { font-size: 12px; color: #888; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .rest-hero-meta i { font-size: 13px; color: #D85A30; }
        .status-open { color: #3B6D11; font-weight: 700; }
        .status-closed { color: #993C1D; font-weight: 700; }
        .cat-tabs { background: white; border-bottom: 1px solid #e8e8e4; display: flex; overflow-x: auto; scrollbar-width: none; position: sticky; top: 56px; z-index: 90; }
        .cat-tabs::-webkit-scrollbar { display: none; }
        .cat-tab { padding: 13px 18px; font-size: 13px; font-weight: 500; color: #888; white-space: nowrap; cursor: pointer; border-bottom: 2px solid transparent; transition: color 0.2s, border-color 0.2s; text-decoration: none; display: block; }
        .cat-tab:hover { color: #D85A30; }
        .cat-tab.active { color: #D85A30; border-bottom-color: #D85A30; }
        .menu-body { padding: 0 16px 32px; }
        .cat-section { margin-top: 24px; }
        .cat-heading { font-size: 12px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 10px; }
        .item-card { background: white; border-radius: 12px; border: 1px solid #e8e8e4; padding: 14px 16px; margin-bottom: 10px; display: flex; align-items: center; gap: 14px; }
        .item-info { flex: 1; }
        .item-name { font-size: 15px; font-weight: 700; margin-bottom: 4px; }
        .item-desc { font-size: 12px; color: #999; line-height: 1.5; margin-bottom: 8px; }
        .item-price { font-size: 16px; font-weight: 700; color: #D85A30; }
        .item-thumb { width: 72px; height: 72px; border-radius: 10px; background: #F5C4B3; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 30px; position: relative; }
        .add-btn { position: absolute; bottom: -6px; right: -6px; width: 30px; height: 30px; border-radius: 50%; background: #D85A30; color: white; border: 2px solid white; display: flex; align-items: center; justify-content: center; font-size: 18px; line-height: 1; cursor: pointer; text-decoration: none; font-weight: 700; }
        .toast { position: fixed; left: 16px; right: 16px; bottom: 18px; z-index: 200; background: #1a1a1a; color: white; border-radius: 10px; padding: 13px 16px; font-size: 13px; font-weight: 700; display: none; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 10px 26px rgba(0,0,0,0.18); }
        .toast.show { display: flex; }
        .toast a { color: white; text-decoration: underline; white-space: nowrap; }
        .empty { text-align: center; padding: 60px 20px; color: #aaa; }
        .empty i { font-size: 48px; display: block; margin-bottom: 12px; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="back-btn"><i class="ti ti-arrow-left"></i></a>
    <span class="navbar-title"><?php echo htmlspecialchars($restaurant_name); ?></span>
    <a href="cart.php" class="cart-link" aria-label="View cart">
        <i class="ti ti-shopping-cart"></i>
        <span class="cart-badge" id="cart-badge" style="<?php echo $cart_count > 0 ? '' : 'display:none;'; ?>"><?php echo (int)$cart_count; ?></span>
    </a>
</nav>

<div class="rest-hero">
    <div class="rest-avatar">🍽️</div>
    <div class="rest-hero-info">
        <h2><?php echo htmlspecialchars($restaurant_name); ?></h2>
        <div class="rest-hero-meta">
            <span><i class="ti ti-map-pin"></i> <?php echo htmlspecialchars($restaurant_area); ?></span>
            <span class="<?php echo $is_active ? 'status-open' : 'status-closed'; ?>">
                <?php echo $is_active ? '● Open Now' : '● Closed'; ?>
            </span>
        </div>
    </div>
</div>

<?php if (!empty($categories)): ?>
<div class="cat-tabs">
    <?php foreach($categories as $idx => $cat): ?>
        <a class="cat-tab <?php echo $idx === 0 ? 'active' : ''; ?>" href="#cat-<?php echo urlencode($cat); ?>"><?php echo htmlspecialchars($cat); ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="menu-body">
    <?php
    if (!empty($items_by_category)) {
        foreach($categories as $cat) {
            echo "<div class='cat-section' id='cat-" . urlencode($cat) . "'>";
            echo "<div class='cat-heading'>" . htmlspecialchars($cat) . "</div>";

            foreach($items_by_category[$cat] as $row) {
                $emo = $category_emojis[$row['Category']] ?? '🍽️';
                echo "
                <div class='item-card'>
                    <div class='item-info'>
                        <div class='item-name'>" . htmlspecialchars($row['ItemName']) . "</div>
                        <div class='item-desc'>Freshly prepared with premium ingredients</div>
                        <div class='item-price'>Rs. " . number_format($row['Price']) . "</div>
                    </div>
                    <div class='item-thumb'>
                        {$emo}
                        <button type='button' class='add-btn' onclick='addToCart(" . (int)$row['ItemID'] . ", " . (int)$restaurant_id . ")'>+</button>
                    </div>
                </div>";
            }
            echo "</div>";
        }
    } else {
        echo "<div class='empty'><i class='ti ti-salad'></i><p>Menu not available yet.</p></div>";
    }
?>
</div>

<div class="toast" id="toast">
    <span id="toast-message">Added to cart</span>
    <a href="cart.php">View cart</a>
</div>

<script>
const SESSION_ID = '<?php echo htmlspecialchars($session_id, ENT_QUOTES); ?>';
let toastTimer = null;

function showToast(message) {
    const toast = document.getElementById('toast');
    document.getElementById('toast-message').textContent = message;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
}

function setCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
}

async function addToCart(itemId, restId) {
    try {
        const res = await fetch('cart_proxy.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'add',
                item_id: itemId,
                rest_id: restId,
                quantity: 1
            })
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            showToast(data.detail || data.error || 'Could not add item');
            return;
        }
        setCartBadge(data.count || 1);
        showToast('Added to cart');
    } catch (error) {
        showToast('Cart service is unavailable');
    }
}
</script>

</body>
</html>
