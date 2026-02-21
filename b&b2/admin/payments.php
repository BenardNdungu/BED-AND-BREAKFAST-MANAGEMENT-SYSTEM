<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

/* ===============================
   SUMMARY STATS
================================ */
$totalRevenue = $pdo->query("
    SELECT SUM(amount) FROM payments WHERE payment_status = 'paid'
")->fetchColumn();

$totalTransactions = $pdo->query("
    SELECT COUNT(*) FROM payments
")->fetchColumn();

$pendingPayments = $pdo->query("
    SELECT COUNT(*) FROM payments WHERE payment_status = 'pending'
")->fetchColumn();

/* ===============================
   MONTHLY REVENUE CHART
================================ */
$chartStmt = $pdo->query("
    SELECT 
        DATE_FORMAT(paid_at, '%Y-%m') AS month,
        SUM(amount) AS revenue
    FROM payments
    WHERE payment_status = 'paid'
    GROUP BY month
    ORDER BY month
");
$months = [];
$revenues = [];

while ($row = $chartStmt->fetch()) {
    $months[] = $row['month'];
    $revenues[] = $row['revenue'];
}

/* ===============================
   PAYMENT RECORDS
================================ */
$paymentsStmt = $pdo->query("
    SELECT 
        p.payment_id,
        p.amount,
        p.payment_method,
        p.payment_status,
        p.paid_at,
        u.name AS guest,
        pr.name
    FROM payments p
    JOIN users u ON p.user_id = u.user_id
    JOIN properties pr ON p.property_id = pr.property_id
    ORDER BY p.paid_at DESC
");
$payments = $paymentsStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments & Financial Oversight</title>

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

<!-- SUMMARY CARDS -->
<div class="cards">

    <div class="card">
        <h3>Total Revenue</h3>
        <p>$<?= number_format($totalRevenue, 2); ?></p>
    </div>

    <div class="card">
        <h3>Total Transactions</h3>
        <p><?= $totalTransactions; ?></p>
    </div>

    <div class="card">
        <h3>Pending Payments</h3>
        <p><?= $pendingPayments; ?></p>
    </div>

</div>

<!-- REVENUE CHART -->
<div class="card">
    <h3>Monthly Revenue</h3>
    <canvas id="revenueChart"></canvas>
</div>

<!-- PAYMENTS TABLE -->
<div class="card">
    <h3>All Transactions</h3>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Guest</th>
                <th>Property</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($payments as $pay): ?>
            <tr>
                <td>#<?= $pay['payment_id']; ?></td>
                <td><?= htmlspecialchars($pay['guest']); ?></td>
                <td><?= htmlspecialchars($pay['property_name']); ?></td>
                <td>$<?= number_format($pay['amount'], 2); ?></td>
                <td><?= ucfirst($pay['method']); ?></td>
                <td>
                    <span class="status-badge status-<?= $pay['status']; ?>">
                        <?= ucfirst($pay['status']); ?>
                    </span>
                </td>
                <td><?= date('Y-m-d', strtotime($pay['created_at'])); ?></td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
</div>


<script>
const ctx = document.getElementById('revenueChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($months); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?= json_encode($revenues); ?>,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

<script src="../public/assets/script.js"></script>
</body>
</html>
