<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

/* ===============================
   SYSTEM METRICS
================================ */
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalPayments = $pdo->query("SELECT COUNT(*) FROM payments")->fetchColumn();
$errors = $pdo->query("
    SELECT level, action, ip_address, created_at AS time
    FROM system_logs
    WHERE level = 'ERROR'
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll();


/* ===============================
   SYSTEM LOAD DATA (SAMPLE)
================================ */
$loadLabels = [];
$loadValues = [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Monitoring</title>

    <link rel="stylesheet" href="../admin/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<br>

<!-- SYSTEM STATUS CARDS -->
<div class="cards">

    <div class="card">
        <h3>Active Users</h3>
        <p><?= $totalUsers; ?></p>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <p><?= $totalBookings; ?></p>
    </div>

    <div class="card">
        <h3>Transactions</h3>
        <p><?= $totalPayments; ?></p>
    </div>

    <div class="card">
        <h3>System Status</h3>
        <span class="status-badge status-approved">Operational</span>
    </div>

</div>

<!-- SYSTEM LOAD CHART -->
<div class="card">
    <h3>Weekly System Load</h3>
    <canvas id="systemLoadChart"></canvas>
</div>

<!-- RECENT SYSTEM ALERTS -->
<div class="card">
    <h3>Recent System Alerts</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th>Message</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($errors as $error): ?>
            <tr>
                <td>
                    <span class="status-badge status-<?= strtolower($error['type']); ?>">
                        <?= $error['type']; ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($error['message']); ?></td>
                <td><?= $error['time']; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
</div>

<script>
new Chart(document.getElementById('systemLoadChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($loadLabels); ?>,
        datasets: [{
            label: 'System Load (%)',
            data: <?= json_encode($loadValues); ?>,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, max: 100 }
        }
    }
});
</script>

<script src="../public/assets/script.js"></script>
</body>
</html>
