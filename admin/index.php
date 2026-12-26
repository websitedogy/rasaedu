<?php
/**
 * RASA Admin Login Page
 */
session_start();

// Check if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

// Handle login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $adminUsername = getenv('RASA_ADMIN_USERNAME');
    $adminPassword = getenv('RASA_ADMIN_PASSWORD');
    if ($adminUsername !== false && $adminPassword !== false
        && $adminUsername !== '' && $adminPassword !== ''
        && hash_equals($adminUsername, $username)
        && hash_equals($adminPassword, $password)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RASA Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --navy: #0d1f3c;
            --gold: #c8982a;
            --gold-l: #e8bb5a;
            --cream: #faf7f2;
            --off: #f0ebe1;
            --mid: #7a8899;
            --dark: #07121f;
            --white: #ffffff;
            --radius: 4px;
            --trans: 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            font-family: "DM Sans", sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 20px 60px rgba(13,31,60,0.1);
            width: 100%;
            max-width: 420px;
            padding: 48px;
            text-align: center;
        }
        
        .logo {
            margin-bottom: 32px;
        }
        
        .logo-emblem {
            width: 60px;
            height: 60px;
            background: var(--gold);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Cormorant Garamond", serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin: 0 auto 16px;
        }
        
        .logo-text {
            font-family: "Cormorant Garamond", serif;
            font-size: 20px;
            color: var(--navy);
            font-weight: 600;
        }
        
        .login-title {
            font-family: "Cormorant Garamond", serif;
            font-size: 32px;
            font-weight: 400;
            color: var(--navy);
            margin-bottom: 8px;
        }
        
        .login-subtitle {
            color: var(--mid);
            font-size: 14px;
            margin-bottom: 32px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            background: var(--cream);
            border: 1px solid var(--off);
            border-radius: var(--radius);
            font-family: "DM Sans", sans-serif;
            font-size: 14px;
            color: var(--navy);
            transition: var(--trans);
            outline: none;
        }
        
        .form-group input:focus {
            border-color: var(--gold);
            background: var(--white);
        }
        
        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--gold);
            color: var(--dark);
            border: none;
            border-radius: var(--radius);
            font-family: "DM Sans", sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: var(--trans);
            margin-top: 12px;
        }
        
        .btn-login:hover {
            background: var(--gold-l);
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(200,152,42,.35);
        }
        
        .error {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.2);
            color: #dc2626;
            padding: 12px;
            border-radius: var(--radius);
            font-size: 13px;
            margin-bottom: 20px;
        }
        
        .back-link {
            margin-top: 32px;
            font-size: 13px;
            color: var(--mid);
        }
        
        .back-link a {
            color: var(--gold);
            text-decoration: none;
            transition: var(--trans);
        }
        
        .back-link a:hover {
            color: var(--gold-l);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <div class="logo-emblem">R</div>
            <div class="logo-text">RASA Admin</div>
        </div>
        
        <h1 class="login-title">Admin Login</h1>
        <p class="login-subtitle">Access contact submissions and manage inquiries</p>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">Login to Dashboard</button>
        </form>
        
        <div class="back-link">
            <a href="../index.html">← Back to Website</a>
        </div>
    </div>
</body>
</html>
