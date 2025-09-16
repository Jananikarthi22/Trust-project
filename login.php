<?php
session_start();
include 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        // Hash password using MD5
        $password_md5 = md5($password);

        // Hash password using SHA256
        $password_sha256 = hash('sha256', $password);

        // Hash password using SHA2 (MySQL's SHA2, 256)
        // Note: PHP's hash('sha256', $password) is equivalent to MySQL's SHA2 with 256
        $password_sha2 = hash('sha256', $password);

        // You can check all hash types in your admin table depending on how you stored passwords:
        // This example checks MD5, SHA256, SHA2(256)

        $stmt = $conn->prepare("
            SELECT id, username, name 
            FROM admin 
            WHERE username=? 
              AND (password=? OR password=? OR password=?)
            LIMIT 1
        ");
        $stmt->bind_param("ssss", $username, $password_md5, $password_sha256, $password_sha2);
        $stmt->execute();
        $stmt->bind_result($id, $uname, $name);
        if ($stmt->fetch()) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_username'] = $uname;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    } else {
        $error = "Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #94ace0 0%, #002f99 100%);
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }
        .login-container {
            max-width: 400px;
            margin: 80px auto 0 auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 36px rgba(0,47,153,0.15);
            padding: 38px 32px;
        }
        .login-title {
            text-align: center;
            font-size: 2.1em;
            font-weight: 800;
            color: #002f99;
            margin-bottom: 28px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            font-weight: 600;
            color: #002f99;
            margin-bottom: 6px;
            display: block;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1.5px solid #94ace0;
            font-size: 1em;
        }
        .btn-login {
            background: linear-gradient(90deg, #002f99 60%, #94ace0 120%);
            color: #fff;
            font-weight: 700;
            border-radius: 8px;
            padding: 13px 0;
            font-size: 1.1em;
            border: none;
            width: 100%;
            margin-top: 8px;
            box-shadow: 0 2px 12px rgba(0,47,153,0.09);
            cursor: pointer;
            transition: background .2s, box-shadow .18s;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #003bb3 80%, #94ace0 100%);
            color: #fff;
            box-shadow: 0 6px 22px rgba(0,47,153,0.13);
        }
        .login-error {
            color: #dc3545;
            font-weight: 600;
            margin-bottom: 7px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-title"><i class="fa-solid fa-user-lock"></i> Admin Login</div>
        <?php if($error): ?><div class="login-error"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <form method="post">
            <div class="input-group">
                <label for="username"><i class="fa-solid fa-user"></i> Username</label>
                <input type="text" name="username" id="username" autocomplete="username" required>
            </div>
            <div class="input-group">
                <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
                <input type="password" name="password" id="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
        </form>
    </div>
</body>
</html>