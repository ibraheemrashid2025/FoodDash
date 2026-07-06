<?php
$order_ids_param = $_GET['order_ids'] ?? ($_GET['order_id'] ?? '');
$order_ids = array_filter(array_map('intval', explode(',', $order_ids_param)));
if (empty($order_ids)) {
    $order_ids = [0];
}
$name = $_GET['name'] ?? '';
$phone = $_GET['phone'] ?? '';
$total = isset($_GET['total']) ? (float)$_GET['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - FoodDash</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f5f5f0; font-family: 'Urbanist', sans-serif; color: #1a1a1a; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px; text-align: center; }
        .success-icon { width: 88px; height: 88px; border-radius: 50%; background: #EAF3DE; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .success-icon i { font-size: 44px; color: #3B6D11; }
        h1 { font-size: 26px; font-weight: 700; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #888; line-height: 1.6; margin-bottom: 28px; }
        .order-card { background: white; border-radius: 14px; border: 1px solid #e8e8e4; padding: 20px 24px; width: 100%; max-width: 360px; margin-bottom: 28px; }
        .order-id-label { font-size: 11px; color: #aaa; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 6px; }
        .order-id-val { font-size: 28px; font-weight: 700; color: #D85A30; margin-bottom: 16px; }
        .order-detail-row { display: flex; justify-content: space-between; gap: 12px; font-size: 13px; padding: 6px 0; border-bottom: 1px solid #f0f0ec; color: #666; }
        .order-detail-row:last-child { border-bottom: none; }
        .order-detail-row strong { color: #1a1a1a; font-weight: 500; text-align: right; }
        .status-badge { display: inline-flex; align-items: center; gap: 6px; background: #fff8e1; color: #856404; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 20px; margin-bottom: 28px; }
        .btn-primary { display: inline-flex; align-items: center; gap: 8px; background: #D85A30; color: white; padding: 14px 32px; border-radius: 12px; font-size: 15px; font-weight: 700; text-decoration: none; margin-bottom: 12px; }
        .btn-primary:hover { background: #993C1D; }
        .btn-ghost { display: block; color: #888; font-size: 13px; text-decoration: none; }
        .btn-ghost:hover { color: #D85A30; }
    </style>
</head>
<body>
    <div class="success-icon">
        <i class="ti ti-circle-check"></i>
    </div>

    <h1>Order confirmed!</h1>
    <p class="subtitle">Your order is being prepared.<br>Estimated delivery: 30-45 minutes.</p>

    <div class="order-card">
        <div class="order-id-label"><?php echo count($order_ids) > 1 ? 'Order IDs' : 'Order ID'; ?></div>
        <div class="order-id-val">
            <?php
            $formatted_ids = array_map(function($order_id) {
                return '#' . str_pad($order_id, 4, '0', STR_PAD_LEFT);
            }, $order_ids);
            echo htmlspecialchars(implode(', ', $formatted_ids));
            ?>
        </div>
        <div class="order-detail-row"><span>Name</span><strong><?php echo htmlspecialchars($name); ?></strong></div>
        <div class="order-detail-row"><span>Phone</span><strong><?php echo htmlspecialchars($phone); ?></strong></div>
        <div class="order-detail-row"><span>Payment</span><strong>Cash on Delivery</strong></div>
        <div class="order-detail-row"><span>Amount</span><strong style="color:#D85A30">Rs. <?php echo number_format($total); ?></strong></div>
    </div>

    <div class="status-badge">
        <i class="ti ti-clock"></i> Status: Pending
    </div>

    <a href="index.php" class="btn-primary"><i class="ti ti-home"></i> Back to home</a>
    <a href="index.php" class="btn-ghost">Order something else</a>
</body>
</html>
