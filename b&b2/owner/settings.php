<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

$success = $error = "";

// Fetch current owner info
$stmt = $pdo->prepare("SELECT name, email FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$owner = $stmt->fetch();

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $full_name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($full_name) || empty($email)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
        if ($stmt->execute([$full_name, $email, $user_id])) {
            $success = "Profile updated successfully.";
            $_SESSION['name'] = $full_name; // update session name
        } else {
            $error = "Failed to update profile.";
        }
    }
}

// Handle Password Change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $hashed_password = $stmt->fetchColumn();

    if (!password_verify($current_password, $hashed_password)) {
        $error = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and confirm password do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        if ($stmt->execute([$new_hashed, $user_id])) {
            $success = "Password changed successfully.";
        } else {
            $error = "Failed to change password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Settings</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Profile Update -->
    <div class="card">
        <h3><i class="fa fa-user-edit"></i> Update Profile</h3>
        <form method="post">
            <label>Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($owner['name']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($owner['email']); ?>" required>

            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
        </form>
    </div>

    <!-- Password Change -->
    <div class="card">
        <h3><i class="fa fa-key"></i> Change Password</h3>
        <form method="post">
            <label>Current Password</label>
            <input type="password" name="current_password" required>

            <label>New Password</label>
            <input type="password" name="new_password" required>
            <small style="display:block; margin-top:-15px; margin-bottom:15px; color:#636e72;">
                Must be at least 8 characters.
            </small>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>

    <!-- Logout -->
    <div class="card">
        <a href="../public/logout.php" 
            class="btn btn-danger" 
            onclick="return confirm('Are you sure you want to log out?');">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
