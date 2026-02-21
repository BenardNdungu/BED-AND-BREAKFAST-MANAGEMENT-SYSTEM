<?php
// Guest-only access
include 'includes/auth.php';

// Existing DB connection
include '../config/db.php';

$user_id = $_SESSION['user_id'];
$success = $error = "";

// Fetch current user details
$stmt = $pdo->prepare("
    SELECT name, email, phone
    FROM users
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } else {
        $update = $conn->prepare("
            UPDATE users
            SET name = ?, email = ?, phone = ?
            WHERE id = ?
        ");
        $update->bind_param("sssi", $name, $email, $phone, $user_id);

        if ($update->execute()) {
            $_SESSION['name'] = $name;
            $success = "Profile updated successfully.";
        } else {
            $error = "Failed to update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Profile</title>

    <!-- Existing assets -->
    <link rel="stylesheet" href="../guest/assets/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main">
        <?php include 'includes/header.php'; ?>

        <h2>Profile Settings</h2>

        <div class="card">

            <?php if ($success): ?>
                <div class="alert success"><?= $success; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert error"><?= $error; ?></div>
            <?php endif; ?>

            <form method="post">

                <label>Full Name</label>
                <input type="text" name="name"
                    value="<?= htmlspecialchars($user['name']); ?>" required>

                <label>Email</label>
                <input type="email" name="email"
                    value="<?= htmlspecialchars($user['email']); ?>" required>

                <label>Phone</label>
                <input type="text" name="phone"
                    value="<?= htmlspecialchars($user['phone']); ?>">

                <br>
                <button type="submit" class="btn btn-primary">
                    Update Profile
                </button>
            </form>
        </div>

        <!-- Password Change -->
        <h2>Change Password</h2>
        <div class="card">

            <form method="post" action="change_password.php">
                <label>Current Password</label>
                <input type="password" name="current_password" required>

                <label>New Password</label>
                <input type="password" name="new_password" required>

                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>

                <br>
                <button type="submit" class="btn btn-warning">
                    Change Password
                </button>
        </div>

    </div>

    <script src="../public/assets/script.js"></script>
</body>

</html>