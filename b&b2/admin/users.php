<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = $error = "";

/* ===============================
   HANDLE ROLE UPDATE
================================ */
if (isset($_POST['update_role'])) {
    $user_id = intval($_POST['user_id']);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE user_id = ?");
    if ($stmt->execute([$role, $user_id])) {
        $success = "User role updated successfully.";
    } else {
        $error = "Failed to update role.";
    }
}

/* ===============================
   HANDLE STATUS TOGGLE
================================ */
if (isset($_GET['toggle_status'])) {
    $user_id = intval($_GET['toggle_status']);

    $stmt = $pdo->prepare("
        UPDATE users 
        SET status = IF(status = 1, 0, 1)
        WHERE user_id = ?
    ");
    $stmt->execute([$user_id]);
    $success = "User status updated.";
}

/* ===============================
   HANDLE PASSWORD RESET
================================ */
if (isset($_POST['reset_password'])) {
    $user_id = intval($_POST['user_id']);
    $newPassword = password_hash("Password123", PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    if ($stmt->execute([$newPassword, $user_id])) {
        $success = "Password reset to default (Password123).";
    }
}

/* ===============================
   FETCH ALL USERS
================================ */
$stmt = $pdo->query("
    SELECT user_id, name, email, role, status, created_at
    FROM users
    ORDER BY created_at DESC
");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User & Role Management</title>

    <link rel="stylesheet" href="../admin/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<br>

<?php if ($success): ?>
    <div class="alert success"><?= $success; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert error"><?= $error; ?></div>
<?php endif; ?>

<!-- ===============================
     USERS TABLE
================================ -->
<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['name']); ?></td>
                <td><?= htmlspecialchars($user['email']); ?></td>

                <!-- ROLE UPDATE -->
                <td>
                    <form method="post">
                        <input type="hidden" name="user_id" value="<?= $user['user_id']; ?>">
                        <select name="role" onchange="this.form.submit()">
                            <?php
                            $roles = ['guest','owner','staff','admin'];
                            foreach ($roles as $r):
                            ?>
                                <option value="<?= $r; ?>" <?= $user['role'] === $r ? 'selected' : ''; ?>>
                                    <?= ucfirst($r); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="update_role">
                    </form>
                </td>

                <!-- STATUS -->
                <td>
                    <span class="status-badge <?= $user['status'] ? 'status-active' : 'status-inactive'; ?>">
                        <?= $user['status'] ? 'Active' : 'Suspended'; ?>
                    </span>
                </td>

                <td><?= date('Y-m-d', strtotime($user['created_at'])); ?></td>

                <!-- ACTIONS -->
                <td>
                    <a href="users.php?toggle_status=<?= $user['user_id']; ?>"
                       class="btn btn-warning"
                       onclick="return confirm('Change user status?')">
                        <?= $user['status'] ? 'Suspend' : 'Activate'; ?>
                    </a>

                    <form method="post" style="display:inline;">
                        <input type="hidden" name="user_id" value="<?= $user['user_id']; ?>">
                        <button type="submit"
                                name="reset_password"
                                class="btn btn-danger"
                                onclick="return confirm('Reset password to default?')">
                            Reset Password
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>


<?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
