<?php
session_start();
include 'includes/db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Di produksi: gunakan password_hash() dan password_verify()

    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Hongkong Pools</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary: #1e90ff;
            --dark: #0f172a;
            --accent: #f1c40f;
            --error: #ff6b6b;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            animation: bgFlow 10s ease infinite;
        }

        @keyframes bgFlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .login-box {
        background: rgba(30, 41, 59, 0.8);
        padding: 40px 30px;
        border-radius: 16px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .login-box::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        z-index: 0;
        background: linear-gradient(135deg, var(--primary), var(--accent), var(--primary));
        opacity: 0;
        border-radius: inherit;
        transition: opacity 0.3s ease;
        filter: blur(8px);
    }

    .login-box:hover::before {
        opacity: 0.4;
    }

    .login-box form,
    .login-box h2 {
        position: relative;
        z-index: 1;
    }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
        }

        input {
            width: 100%;
            padding: 14px 18px 14px 44px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            transition: 0.3s;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: var(--accent);
            color: #1e293b;
            font-weight: bold;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(241, 196, 15, 0.4);
        }

        button:hover {
            background-color: #d4ac0d;
            box-shadow: 0 6px 20px rgba(241, 196, 15, 0.6);
            transform: translateY(-2px);
        }

        .error {
            background: rgba(255, 107, 107, 0.15);
            border-left: 4px solid var(--error);
            color: var(--error);
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-box {
                margin: 0 15px;
                padding: 30px 20px;
            }

            .login-box h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>
    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="post">
        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required autofocus>
        </div>
        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button name="login">Login</button>
    </form>
    <p style="text-align:center; font-size: 12px; color: rgba(255,255,255,0.4); margin-top: 20px;">
    &copy; <?= date("Y") ?> Hongkong Pools Admin Panel
</p>
</div>

</body>
</html>
