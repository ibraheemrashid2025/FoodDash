<?php
session_start();
$error = "";
$success = "";

if (isset($_SESSION['token'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = trim($_POST['password']);

    // FastAPI Signup Schema ke mutabiq data map karna
    $postData = [
        'fullname' => $fullname,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'password' => $password
    ];

    $api_url = "http://api:8000/auth/signup";
    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($postData),
            'ignore_errors' => true
        ]
    ];

    $context  = stream_context_create($options);
    $result = @file_get_contents($api_url, false, $context);

    if ($result === FALSE) {
        $error = "❌ API Server se connect nahi ho saka!";
    } else {
        $response = json_decode($result, true);
        
        if (isset($response['success']) && $response['success'] == true) {
            $success = "🎉 account created successfully...";
            header("refresh:3;url=login.php");
        } else {
            $error = $response['detail'] ?? "account creation failed";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — FoodDash</title>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            background: #f5f5f0; 
            font-family: 'Urbanist', sans-serif; 
            color: #1a1a1a;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; padding: 20px;
        }

        .signup-card {
            background: white; border-radius: 16px; border: 1px solid #e8e8e4;
            padding: 32px 24px; width: 100%; max-width: 450px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }

        .brand-logo { font-size: 28px; font-weight: 700; color: #D85A30; text-align: center; margin-bottom: 8px; }
        .brand-logo span { color: #1a1a1a; }
        .subtitle { font-size: 14px; color: #888; text-align: center; margin-bottom: 24px; }

        .error-box {
            background: #FCE8E6; color: #A8201A; font-size: 13px; font-weight: 500;
            padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;
        }

        .success-box {
            background: #E6F4EA; color: #137333; font-size: 13px; font-weight: 500;
            padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;
        }

        .field-group { margin-bottom: 16px; }
        .field-group label { display: block; font-size: 13px; color: #666; margin-bottom: 6px; font-weight: 500; }
        
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i { position: absolute; left: 14px; color: #aaa; font-size: 18px; }
        .input-wrapper input, .input-wrapper textarea {
            width: 100%; padding: 12px 14px 12px 42px;
            border: 1px solid #e8e8e4; border-radius: 10px;
            background: #f9f9f7; color: #1a1a1a; font-size: 14px;
            outline: none; transition: all 0.2s; font-family: 'Urbanist', sans-serif;
        }
        .input-wrapper input:focus, .input-wrapper textarea:focus { border-color: #D85A30; background: white; }
        .input-wrapper textarea { resize: none; line-height: 1.4; }

        .signup-btn {
            width: 100%; background: #D85A30; color: white;
            padding: 14px; border-radius: 12px; font-size: 16px; font-weight: 700;
            border: none; cursor: pointer; font-family: 'Urbanist', sans-serif;
            transition: background 0.2s; margin-top: 10px;
        }
        .signup-btn:hover { background: #993C1D; }

        .footer-text { text-align: center; font-size: 13px; color: #888; margin-top: 24px; }
        .footer-text a { color: #D85A30; text-decoration: none; font-weight: 700; }
        .footer-text a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="signup-card">
    <div class="brand-logo">Food<span>Dash</span></div>
    <div class="subtitle">Create an account and order food</div>

    <?php if(!empty($error)): ?>
        <div class="error-box"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
        <div class="success-box"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="signup.php" method="POST">
        <div class="field-group">
            <label>Full Name</label>
            <div class="input-wrapper">
                <i class="ti ti-user"></i>
                <input type="text" name="fullname" required placeholder="Ibrahim Rashid">
            </div>
        </div>

        <div class="field-group">
            <label>Email Address</label>
            <div class="input-wrapper">
                <i class="ti ti-mail"></i>
                <input type="email" name="email" required placeholder="ibbi@example.com">
            </div>
        </div>

        <div class="field-group">
            <label>Phone Number</label>
            <div class="input-wrapper">
                <i class="ti ti-phone"></i>
                <input type="tel" name="phone" required placeholder="03XXXXXXXXX">
            </div>
        </div>

        <div class="field-group">
            <label>Password</label>
            <div class="input-wrapper">
                <i class="ti ti-lock"></i>
                <input type="password" name="password" required placeholder="At least 6 characters">
            </div>
        </div>

        <div class="field-group">
            <label>Default Delivery Address</label>
            <div class="input-wrapper">
                <i class="ti ti-map-pin" style="top: 14px;"></i>
                <textarea name="address" required placeholder="House #, Street, Area, City" rows="2"></textarea>
            </div>
        </div>

        <button type="submit" class="signup-btn">Create Account</button>
    </form>

    <div class="footer-text">
        Already have account? <a href="login.php">Then login</a>
    </div>
</div>

</body>
</html>