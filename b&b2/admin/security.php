<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = "";

/* ===============================
   SUSPEND / ACTIVATE USER
================================ */
if (isset($_GET['action'], $_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
    $action = $_GET['action'];

    if ($action === 'suspend') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'suspended' WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $success = "User account suspended.";
    }

    if ($action === 'activate') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'approved' WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $success = "User account approved.";
    }
}

/* ===============================
   FETCH USERS & SECURITY STATUS
================================ */
$stmt = $pdo->query("
    SELECT 
        user_id,
        name,
        email,
        role,
        status,
        last_login
    FROM users
    ORDER BY last_login DESC
");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Security & Access Control</title>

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

<div class="card">
    <h3>User Access Monitoring</h3>

    <table class="table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['name']); ?></td>
                <td><?= htmlspecialchars($user['email']); ?></td>
                <td><?= ucfirst($user['role']); ?></td>
                <td>
                    <span class="status-badge status-<?= $user['status']; ?>">
                        <?= ucfirst($user['status']); ?>
                    </span>
                </td>
                <td>
                    <?= $user['last_login'] 
                        ? date('Y-m-d H:i', strtotime($user['last_login'])) 
                        : 'Never'; ?>
                </td>
                <td>
                    <?php if ($user['status'] === 'active'): ?>
                        <a href="security.php?action=suspend&user_id=<?= $user['user_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Suspend this user?')">
                            Suspend
                        </a>
                    <?php else: ?>
                        <a href="security.php?action=activate&user_id=<?= $user['user_id']; ?>"
                           class="btn btn-success"
                           onclick="return confirm('Activate this user?')">
                            Activate
                        </a>
                    <?php endif; ?>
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
