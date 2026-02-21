<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

/* ===============================
   FILTER LOGS
================================ */
$where = "1=1";
$params = [];

if (!empty($_GET['level'])) {
    $where .= " AND level = ?";
    $params[] = $_GET['level'];
}

if (!empty($_GET['user_id'])) {
    $where .= " AND user_id = ?";
    $params[] = intval($_GET['user_id']);
}

/* ===============================
   FETCH LOGS
================================ */
$stmt = $pdo->prepare("
    SELECT 
        l.log_id,
        l.level,
        l.action,
        l.ip_address,
        l.created_at,
        u.name,
        u.role
    FROM system_logs l
    LEFT JOIN users u ON l.user_id = u.user_id
    WHERE $where
    ORDER BY l.created_at DESC
    LIMIT 300
");
$stmt->execute($params);
$logs = $stmt->fetchAll();

/* ===============================
   USERS FOR FILTER
================================ */
$userList = $pdo->query("
    SELECT user_id, name 
    FROM users 
    ORDER BY name
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Logs</title>

    <link rel="stylesheet" href="../admin/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<br>

<!-- FILTERS -->
<div class="card">
    <form method="get" class="filter-form">
        <select name="level">
            <option value="">All Levels</option>
            <option value="info">Info</option>
            <option value="warning">Warning</option>
            <option value="error">Error</option>
            <option value="security">Security</option>
        </select>

        <select name="user_id">
            <option value="">All Users</option>
            <?php foreach ($userList as $u): ?>
                <option value="<?= $u['user_id']; ?>">
                    <?= htmlspecialchars($u['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-primary">Filter</button>
    </form>
</div>

<!-- LOG TABLE -->
<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Level</th>
                <th>User</th>
                <th>Role</th>
                <th>Action</th>
                <th>IP</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($logs as $log): ?>
            <tr>
                <td>#<?= $log['log_id']; ?></td>
                <td>
                    <span class="status-badge status-<?= $log['level']; ?>">
                        <?= strtoupper($log['level']); ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($log['full_name'] ?? 'System'); ?></td>
                <td><?= ucfirst($log['role'] ?? 'system'); ?></td>
                <td><?= htmlspecialchars($log['action']); ?></td>
                <td><?= $log['ip_address']; ?></td>
                <td><?= date('Y-m-d H:i', strtotime($log['created_at'])); ?></td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>

</div>

<?php include 'includes/footer.php'; ?>
<script src="../public/assets/script.js"></script>
</body>
</html>
