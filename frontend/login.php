<?php
session_start();
$error = "";

// Agar user pehle se login hai, toh usay home page par bhej do
if (isset($_SESSION['token'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $postData = [
        'email' => $email,
        'password' => $password
    ];

    // FastAPI ke login endpoint par request bhejna
    $api_url = "http://api:8000/auth/login";
    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($postData),
            'ignore_errors' => true // Taake 400 Bad Request ka error catch ho sakay
        ]
    ];

    $context  = stream_context_create($options);
    $result = @file_get_contents($api_url, false, $context);

    if ($result === FALSE) {
        $error = "❌ API Server se connect nahi ho saka!";
    } else {
        $response = json_decode($result, true);
        
        // Agar API ne successfully token de diya
        if (isset($response['access_token'])) {
            $_SESSION['token'] = $response['access_token'];
            $_SESSION['user_name'] = $response['user_name'];
            
            header("Location: index.php");
            exit();
        } else {
            // Agar API ne koi error message diya (e.g. Incorrect password)
            $error = $response['detail'] ?? "Ghalat Email ya Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — FoodDash</title>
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

        .login-card {
            background: white; border-radius: 16px; border: 1px solid #e8e8e4;
            padding: 32px 24px; width: 100%; max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }

        .brand-logo { font-size: 28px; font-weight: 700; color: #D85A30; text-align: center; margin-bottom: 8px; }
        .brand-logo span { color: #1a1a1a; }
        .subtitle { font-size: 14px; color: #888; text-align: center; margin-bottom: 28px; }

        .error-box {
            background: #FCE8E6; color: #A8201A; font-size: 13px; font-weight: 500;
            padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;
        }

        .field-group { margin-bottom: 18px; }
        .field-group label { display: block; font-size: 13px; color: #666; margin-bottom: 6px; font-weight: 500; }
        
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i { position: absolute; left: 14px; color: #aaa; font-size: 18px; }
        .input-wrapper input {
            width: 100%; padding: 12px 14px 12px 42px;
            border: 1px solid #e8e8e4; border-radius: 10px;
            background: #f9f9f7; color: #1a1a1a; font-size: 14px;
            outline: none; transition: all 0.2s;
        }
        .input-wrapper input:focus { border-color: #D85A30; background: white; }

        .login-btn {
            width: 100%; background: #D85A30; color: white;
            padding: 14px; border-radius: 12px; font-size: 16px; font-weight: 700;
            border: none; cursor: pointer; font-family: 'Urbanist', sans-serif;
            transition: background 0.2s; margin-top: 10px;
        }
        .login-btn:hover { background: #993C1D; }

        .footer-text { text-align: center; font-size: 13px; color: #888; margin-top: 24px; }
        .footer-text a { color: #D85A30; text-decoration: none; font-weight: 700; }
        .footer-text a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">Food<span>Dash</span></div>
    <div class="subtitle">Login into your account</div>

    <?php if(!empty($error)): ?>
        <div class="error-box"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="field-group">
            <label>Email Address</label>
            <div class="input-wrapper">
                <i class="ti ti-mail"></i>
                <input type="email" name="email" required placeholder="name@email.com">
            </div>
        </div>

        <div class="field-group">
            <label>Password</label>
            <div class="input-wrapper">
                <i class="ti ti-lock"></i>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="footer-text">
        Don't have account? <a href="signup.php">Create account</a>
    </div>
</div>

</body>
</html>