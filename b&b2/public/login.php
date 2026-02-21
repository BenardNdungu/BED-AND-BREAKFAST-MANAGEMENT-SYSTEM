<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        // OWNER APPROVAL CHECK
        if ($user['role'] === 'owner') {

            if ($user['role'] === 'owner' && $user['status'] === 'pending') {
                header("Location: pending_approval.php");
                exit;
            }

            if ($user['status'] === 'denied') {
                $_SESSION['denied_reason'] = $user['denial_reason'];
                header("Location: index.php?denied=1");
                exit;
            }
        }

        // LOGIN SUCCESS
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if ($user['role'] === 'admin') header("Location: ../admin/dashboard.php");
        elseif ($user['role'] === 'owner') header("Location: ../owner/dashboard.php");
        else header("Location: ../guest/dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
    // Update last login time
    $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
    $stmt->execute([$user['user_id']]);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | B&B System</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ===== AUTHENTICATION PAGES STYLES ===== */
        :root {
            --primary: #1a2a6c;
            --accent: #f39c12;
            --bg-gradient: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            --white: #ffffff;
            --text-muted: #636e72;
            --error-red: #d63031;
            --shadow-lg: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .auth-page {
            background: var(--bg-gradient);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Auth Card */
        .auth-container {
            width: 100%;
            max-width: 420px;
        }

        .auth-card {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            text-align: center;
        }

        .animate-card {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .auth-header {
            margin-bottom: 30px;
        }

        .auth-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .auth-header h2 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Alerts */
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert.error {
            background: #ffeaa7;
            color: #d35400;
            border: 1px solid #fab1a0;
        }

        /* Input Groups */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i:not(.toggle-password) {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .input-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid #dfe6e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(26, 42, 108, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-muted);
        }

        /* Helpers */
        .forgot {
            text-align: right;
            margin-bottom: 25px;
        }

        .forgot a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Buttons */
        .btn {
            padding: 14px 20px;
            border-radius: 10px;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            text-decoration: none;
        }

        .full-width {
            width: 100%;
        }

        .btn.primary {
            background: var(--primary);
            color: white;
        }

        .btn.primary:hover {
            background: #000;
        }

        .btn.google {
            background: white;
            color: #444;
            border: 1px solid #dfe6e9;
        }

        .btn.google:hover {
            background: #f1f2f6;
        }

        /* Footer */
        .auth-footer {
            margin-top: 25px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: bold;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card animate-card">

            <!-- HEADER -->
            <div class="auth-header">
                <i class="fa-solid fa-hotel auth-icon"></i>
                <h2>Welcome Back</h2>
                <p>Login to manage your bookings</p>
            </div>

            <!-- ERROR -->
            <?php if (isset($error)): ?>
                <div class="alert error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form method="POST">

                <!-- EMAIL -->
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email address" required>
                </div>

                <!-- PASSWORD -->
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>

                <!-- FORGOT PASSWORD -->
                <div class="forgot">
                    <a href="forgot_password.php">
                        <i class="fa-solid fa-unlock-keyhole"></i> Forgot password?
                    </a>
                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit" class="btn primary full-width">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </button>
            </form>

            <!-- FOOTER -->
            <div class="auth-footer">
                <p>
                    <i class="fa-solid fa-user-plus"></i>
                    No account? <a href="register.php">Create one</a>
                </p>
            </div>

        </div>
    </div>

    <!-- PASSWORD TOGGLE -->
    <script>
        function togglePassword() {
            const pass = document.getElementById("password");
            const icon = document.querySelector(".toggle-password");

            if (pass.type === "password") {
                pass.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                pass.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>

</body>

</html>