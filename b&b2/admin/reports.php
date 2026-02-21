<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

/* ===============================
   SUMMARY METRICS
================================ */
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProperties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalRevenue = $pdo->query("
    SELECT IFNULL(SUM(amount),0) FROM payments WHERE payment_status='paid'
")->fetchColumn();

/* ===============================
   BOOKINGS BY MONTH (CHART)
================================ */
$bookingStmt = $pdo->query("
    SELECT DATE_FORMAT(booked_at, '%Y-%m') AS month, COUNT(*) AS total
    FROM bookings
    GROUP BY month
    ORDER BY month
");
$bookingMonths = [];
$bookingCounts = [];
while ($row = $bookingStmt->fetch()) {
    $bookingMonths[] = $row['month'];
    $bookingCounts[] = $row['total'];
}

/* ===============================
   REVENUE BY MONTH (CHART)
================================ */
$revenueStmt = $pdo->query("
    SELECT DATE_FORMAT(paid_at, '%Y-%m') AS month, SUM(amount) AS revenue
    FROM payments
    WHERE payment_status='paid'
    GROUP BY month
    ORDER BY month
");
$revenueMonths = [];
$revenues = [];
while ($row = $revenueStmt->fetch()) {
    $revenueMonths[] = $row['month'];
    $revenues[] = $row['revenue'];
}

/* ===============================
   TOP PROPERTIES BY BOOKINGS
================================ */
$topProperties = $pdo->query("
    SELECT pr.name, COUNT(b.booking_id) AS total_bookings
    FROM bookings b
    JOIN properties pr ON b.property_id = pr.property_id
    GROUP BY b.property_id
    ORDER BY total_bookings DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports & Analytics</title>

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
        <h3>Total Users</h3>
        <p><?= $totalUsers; ?></p>
    </div>

    <div class="card">
        <h3>Total Properties</h3>
        <p><?= $totalProperties; ?></p>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <p><?= $totalBookings; ?></p>
    </div>

    <div class="card">
        <h3>Total Revenue</h3>
        <p>$<?= number_format($totalRevenue, 2); ?></p>
    </div>
</div>

<!-- CHARTS -->
<div class="analytics-grid">
    <div class="card">
        <h3><i class="fa fa-calendar-check"></i> Bookings Per Month</h3>
        <canvas id="bookingsChart"></canvas>
    </div>
    <div class="card">
        <h3><i class="fa fa-chart-line"></i> Revenue Per Month</h3>
        <canvas id="revenueChart"></canvas>
    </div>
</div>
<!-- TOP PROPERTIES -->
<div class="card">
    <h3>Top Properties by Bookings</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Property</th>
                <th>Total Bookings</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topProperties as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['property_name']); ?></td>
                    <td><?= $p['total_bookings']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
</div>


<script>
/* BOOKINGS CHART */
new Chart(document.getElementById('bookingsChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($bookingMonths); ?>,
        datasets: [{
            label: 'Bookings',
            data: <?= json_encode($bookingCounts); ?>
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});

/* REVENUE CHART */
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($revenueMonths); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?= json_encode($revenues); ?>,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>

<script src="../public/assets/script.js"></script>
</body>
</html>
