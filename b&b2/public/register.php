<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role  = $_POST['role'];
    $status = ($role === 'owner') ? 'pending' : 'approved';


    try {
        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, password, role, status)
     VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $email, $pass, $role, $status]);

        header("Location: login.php?msg=registered");
        exit;
    } catch (PDOException $e) {
        $error = "Registration failed. Email may already be in use.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register | B&B System</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ===== AUTH & REGISTRATION STYLES ===== */
        :root {
            --primary: #1a2a6c;
            --accent: #f39c12;
            --bg-gradient: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            --white: #ffffff;
            --text-muted: #171818ff;
            --error-red: #d63031;
            --shadow-lg: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .auth-page {
            background: var(--bg-gradient);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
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

        .auth-container {
            width: 100%;
            max-width: 450px;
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
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Alerts */
        .alert.error {
            background: #ffeaa7;
            color: #d35400;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            border: 1px solid #fab1a0;
        }

        /* Input & Select Styling */
        .input-group {
            position: relative;
            margin-bottom: 18px;
            text-align: left;
        }

        .input-group i:not(.toggle-password) {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid #dfe6e9;
            border-radius: 10px;
            font-size: 1rem;
            background-color: white;
            appearance: none;
            /* Removes default arrow for custom look */
            transition: 0.3s;
        }

        .input-group select {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23636e72' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 10-1.414-1.414z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }

        .input-group input:focus,
        .input-group select:focus {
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
            margin-top: 10px;
        }

        .btn.google:hover {
            background: #f1f2f6;
        }

        /* Divider */
        .divider {
            margin: 25px 0;
            position: relative;
            border-top: 1px solid #dfe6e9;
        }

        .divider span {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 0 15px;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .auth-footer {
            margin-top: 25px;
            font-size: 1.0rem;
            color: var(--text-muted);
            text-align: center;
        }

        .auth-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: bold;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card animate-card">

            <!-- HEADER -->
            <div class="auth-header">
                <i class="fa-solid fa-user-plus auth-icon"></i>
                <h2>Create Account</h2>
                <p>Join us and start booking comfortably</p>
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

                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="name" placeholder="Full name" required>
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email address" required>
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePasswordConfirm()"></i>
                </div>

                <div class="input-group">
                    <i class="fa-solid fa-user-tag"></i>
                    <select name="role" required>
                        <option value="guest">Guest</option>
                        <option value="owner">Property Owner</option>
                    </select>
                </div>

                <button type="submit" class="btn primary full-width">
                    <i class="fa-solid fa-user-check"></i> Create Account
                </button>
            </form>

            <!-- DIVIDER -->
            <div class="divider">
                <span>OR</span>
            </div>

            <!-- GOOGLE SIGNUP -->
            <a href="google_login.php" class="btn google full-width">
                <i class="fa-brands fa-google"></i> Sign up with Google
            </a>

            <!-- FOOTER -->
            <div class="auth-footer">
                <p>
                    Already have an account?
                    <a href="login.php">Log in</a>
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