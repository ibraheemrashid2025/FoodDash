<?php
// --- SESSION START FOR AUTHENTICATION ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// User ka naam display karne ki logic
$display_name = "";
if (isset($_SESSION['token'])) {
    $display_name = $_SESSION['user_name']; // Proper Registered User
} elseif (isset($_SESSION['is_guest'])) {
    $display_name = "Guest User"; // Guest Mode
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodDash — Order Food Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f0; font-family: 'Urbanist', sans-serif; color: #1a1a1a; min-height: 100vh; }
        .navbar { background: #fff; border-bottom: 1px solid #e8e8e4; padding: 0 24px; height: 60px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; }
        .logo { font-size: 22px; font-weight: 700; color: #D85A30; }
        .logo span { color: #1a1a1a; }
        .nav-loc { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #666; }
        .nav-loc i { color: #D85A30; font-size: 16px; }
        .hero { background: linear-gradient(135deg, #D85A30 0%, #993C1D 100%); padding: 36px 24px 40px; color: white; }
        .hero h1 { font-size: 28px; font-weight: 700; margin-bottom: 6px; line-height: 1.3; }
        .hero p { font-size: 14px; opacity: 0.85; margin-bottom: 20px; }
        .search-bar { display: flex; align-items: center; background: white; border-radius: 12px; padding: 0 16px; gap: 10px; height: 48px; box-shadow: 0 4px 16px rgba(0,0,0,0.15); }
        .search-bar i { color: #D85A30; font-size: 20px; }
        .search-bar input { border: none; outline: none; flex: 1; font-size: 14px; font-family: 'Urbanist', sans-serif; color: #1a1a1a; background: transparent; }
        .search-bar input::placeholder { color: #aaa; }
        .section { padding: 24px 20px 0; }
        .section-title { font-size: 17px; font-weight: 700; color: #1a1a1a; margin-bottom: 14px; }
        .cats { display: flex; gap: 12px; overflow-x: auto; scrollbar-width: none; padding-bottom: 4px; }
        .cats::-webkit-scrollbar { display: none; }
        .cat-pill { display: flex; flex-direction: column; align-items: center; gap: 7px; min-width: 68px; cursor: pointer; user-select: none; }
        .cat-icon { width: 56px; height: 56px; border-radius: 50%; background: white; border: 2px solid #e8e8e4; display: flex; align-items: center; justify-content: center; font-size: 24px; transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s; }
        .cat-pill:hover .cat-icon { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
        .cat-pill.active .cat-icon { border-color: #D85A30; background: #fff8f6; box-shadow: 0 4px 14px rgba(216,90,48,0.25); transform: translateY(-3px); }
        .cat-label { font-size: 11px; font-weight: 500; color: #666; text-align: center; }
        .cat-pill.active .cat-label { color: #D85A30; font-weight: 700; }
        .rest-section { padding: 24px 20px 32px; }
        .rest-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .rest-card { background: white; border-radius: 14px; border: 1px solid #e8e8e4; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
        .rest-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.08); }
        .rest-card.closed { opacity: 0.65; }
        .rest-card.hidden { display: none; }
        .rest-img { height: 96px; background: #F5C4B3; display: flex; align-items: center; justify-content: center; font-size: 38px; position: relative; }
        .badge { position: absolute; top: 8px; left: 8px; font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 20px; letter-spacing: 0.3px; }
        .badge-open   { background: #EAF3DE; color: #3B6D11; }
        .badge-closed { background: #e8e8e4; color: #666; }
        .rest-info { padding: 10px 12px 12px; }
        .rest-name { font-size: 13px; font-weight: 700; color: #1a1a1a; margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rest-meta { font-size: 11px; color: #999; display: flex; align-items: center; gap: 4px; margin-bottom: 4px; }
        .rest-meta i { font-size: 12px; color: #D85A30; }
        .rest-meta-cuisine { font-size: 10px; color: #bbb; margin-bottom: 10px; text-transform: capitalize; }
        .rest-btn { display: block; text-align: center; background: #D85A30; color: white; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; transition: background 0.2s; }
        .rest-btn:hover { background: #993C1D; }
        .rest-btn-disabled { display: block; text-align: center; background: #e8e8e4; color: #aaa; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: not-allowed; }
        .no-results { grid-column: 1 / -1; text-align: center; padding: 48px 20px; color: #aaa; display: none; }
        .no-results i { font-size: 44px; display: block; margin-bottom: 12px; }
        .no-results p { font-size: 14px; line-height: 1.6; }

        /* --- NAVBAR RIGHT SIDE STYLES --- */
        .nav-right-side { display: flex; align-items: center; gap: 18px; }
        .user-welcome { font-size: 13px; font-weight: 600; color: #444; display: flex; align-items: center; gap: 5px; background: #f9f9f7; padding: 6px 12px; border-radius: 20px; border: 1px solid #e8e8e4; }
        .user-welcome i { color: #D85A30; font-size: 16px; }
        .nav-cart-btn { background: #fff; border: 1px solid #D85A30; padding: 6px 14px; border-radius: 10px; display: flex; align-items: center; gap: 6px; color: #D85A30; text-decoration: none; font-weight: 700; font-size: 13px; transition: all 0.2s; }
        .nav-cart-btn:hover { background: #D85A30; color: white; }
        .nav-logout-btn { color: #aaa; font-size: 18px; text-decoration: none; display: flex; align-items: center; transition: color 0.2s; }
        .nav-logout-btn:hover { color: #A8201A; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">Food<span>Dash</span></div>
    
    <div class="nav-right-side">
        <div class="nav-loc"><i class="ti ti-map-pin"></i> Lahore, PK</div>

        <!-- Dynamic User Name Segment -->
        <?php if (!empty($display_name)): ?>
            <div class="user-welcome">
                <i class="ti ti-user-circle"></i>
                <span>Hi, <?php echo htmlspecialchars($display_name); ?></span>
            </div>
        <?php endif; ?>

        <!-- Cart Button without Number -->
        <a href="cart.php" class="nav-cart-btn">
            <i class="ti ti-shopping-cart"></i>
            <span>Cart</span>
        </a>

        <!-- Logout Action Trigger -->
        <?php if (isset($_SESSION['token']) || isset($_SESSION['is_guest'])): ?>
            <a href="logout.php" class="nav-logout-btn" title="Logout">
                <i class="ti ti-logout"></i>
            </a>
        <?php endif; ?>
    </div>
</nav>

<div class="hero">
    <h1>What are you craving today?</h1>
    <p>Order from top restaurants near you</p>
    <div class="search-bar">
        <i class="ti ti-search"></i>
        <input type="text" id="search-input" placeholder="Search restaurants or dishes..." oninput="applyFilters()">
    </div>
</div>

<div class="section">
    <div class="section-title">Browse by category</div>
    <div class="cats">
        <div class="cat-pill active" data-cat="all" onclick="filterCat(this)"><div class="cat-icon">🍽️</div><div class="cat-label">All</div></div>
        <div class="cat-pill" data-cat="pizza" onclick="filterCat(this)"><div class="cat-icon">🍕</div><div class="cat-label">Pizza</div></div>
        <div class="cat-pill" data-cat="burger" onclick="filterCat(this)"><div class="cat-icon">🍔</div><div class="cat-label">Burgers</div></div>
        <div class="cat-pill" data-cat="desi" onclick="filterCat(this)"><div class="cat-icon">🍛</div><div class="cat-label">Desi</div></div>
        <div class="cat-pill" data-cat="fast food" onclick="filterCat(this)"><div class="cat-icon">🌮</div><div class="cat-label">Fast Food</div></div>
        <div class="cat-pill" data-cat="healthy" onclick="filterCat(this)"><div class="cat-icon">🥗</div><div class="cat-label">Healthy</div></div>
        <div class="cat-pill" data-cat="dessert" onclick="filterCat(this)"><div class="cat-icon">🧁</div><div class="cat-label">Desserts</div></div>
        <div class="cat-pill" data-cat="drink" onclick="filterCat(this)"><div class="cat-icon">🥤</div><div class="cat-label">Drinks</div></div>
    </div>
</div>

<div class="rest-section">
    <div class="section-title" id="section-label">Live Restaurants</div>
    <div class="rest-grid" id="rest-grid">

        <?php
        // API se restaurants ka data mangwana (Decoupled Approach)
        $api_url = "http://api:8000/restaurants";
        $response = @file_get_contents($api_url);
        $restaurants_data = $response ? json_decode($response, true) : [];

        $cuisine_emojis = [
            'fast food' => '🌮',
            'burger'    => '🍔',
            'pizza'     => '🍕',
            'desi'      => '🍛',
            'drink'     => '🥤',
            'dessert'   => '🧁',
            'healthy'   => '🥗',
        ];
        $cuisine_colors = [
            'fast food' => '#F5C4B3',
            'burger'    => '#B5D4F4',
            'pizza'     => '#FAC775',
            'desi'      => '#C0DD97',
            'drink'     => '#9FE1CB',
            'dessert'   => '#F4C0D1',
            'healthy'   => '#C0DD97',
        ];

        if (!empty($restaurants_data)) {
            foreach ($restaurants_data as $row) {
                $isOpen         = $row["IsActive"];
                $cuisine        = isset($row["CuisineType"]) ? strtolower(trim($row["CuisineType"])) : 'fast food';
                $emoji          = $cuisine_emojis[$cuisine] ?? '🍽️';
                $color          = $cuisine_colors[$cuisine] ?? '#F5C4B3';
                $name           = htmlspecialchars($row["Name"]);
                $area           = htmlspecialchars($row["CityArea"]);
                $rid            = $row["RestaurantID"];
                $cuisineDisplay = ucwords($cuisine);

                echo "
                <div class='rest-card" . ($isOpen ? "" : " closed") . "'
                     data-name='" . strtolower($row["Name"]) . "'
                     data-cuisine='{$cuisine}'>
                    <div class='rest-img' style='background:{$color};'>
                        {$emoji}
                        <span class='badge " . ($isOpen ? "badge-open" : "badge-closed") . "'>" . ($isOpen ? "Open" : "Closed") . "</span>
                    </div>
                    <div class='rest-info'>
                        <div class='rest-name'>{$name}</div>
                        <div class='rest-meta'><i class='ti ti-map-pin'></i> {$area}</div>
                        <div class='rest-meta-cuisine'>{$cuisineDisplay}</div>
                        " . ($isOpen
                            ? "<a href='menu.php?id={$rid}' class='rest-btn'>View Menu →</a>"
                            : "<span class='rest-btn-disabled'>Currently Closed</span>") . "
                    </div>
                </div>";
            }
        } else {
            echo "<div class='no-results' style='display:block;grid-column:1/-1'>
                    <i class='ti ti-building-store'></i>
                    <p>No restaurants found from API.</p>
                  </div>";
        }
        ?>

        <div class="no-results" id="no-results">
            <i class="ti ti-mood-sad"></i>
            <p>No restaurants found.<br>Try a different category.</p>
        </div>

    </div>
</div>

<script>
let activeCat = 'all';
function filterCat(el) {
    document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    activeCat = el.dataset.cat;
    applyFilters();
}
function applyFilters() {
    const search = document.getElementById('search-input').value.toLowerCase().trim();
    const cards  = document.querySelectorAll('.rest-card');
    let visible  = 0;
    cards.forEach(card => {
        const name    = card.dataset.name    || '';
        const cuisine = card.dataset.cuisine || '';
        const matchCat    = (activeCat === 'all') || cuisine.includes(activeCat);
        const matchSearch = (search === '')        || name.includes(search);
        if (matchCat && matchSearch) { card.classList.remove('hidden'); visible++; }
        else { card.classList.add('hidden'); }
    });
    document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
    const label = document.getElementById('section-label');
    label.textContent = activeCat === 'all' ? 'Live Restaurants' : activeCat.charAt(0).toUpperCase() + activeCat.slice(1) + ' Restaurants';
}
</script>

</body>
</html>