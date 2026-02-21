<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

/* ===============================
   PLATFORM STATISTICS
================================ */

// Total users
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Users by role
$rolesStmt = $pdo->query("
    SELECT role, COUNT(*) AS total
    FROM users
    GROUP BY role
");
$rolesData = $rolesStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Total properties
$totalProperties = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();

// Total bookings
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

// Total revenue
$totalRevenue = $pdo->query("
    SELECT IFNULL(SUM(amount),0)
    FROM payments
")->fetchColumn();

/* ===============================
   MONTHLY BOOKINGS
================================ */
$bookingsStmt = $pdo->query("
    SELECT MONTH(check_in) AS month, COUNT(*) AS total
    FROM bookings
    WHERE YEAR(check_in) = YEAR(CURDATE())
    GROUP BY MONTH(check_in)
");
$bookingData = $bookingsStmt->fetchAll(PDO::FETCH_KEY_PAIR);

/* ===============================
   MONTHLY REVENUE
================================ */
$revenueStmt = $pdo->query("
    SELECT MONTH(paid_at) AS month, SUM(amount) AS total
    FROM payments
    WHERE YEAR(paid_at) = YEAR(CURDATE())
    GROUP BY MONTH(paid_at)
");
$revenueData = $revenueStmt->fetchAll(PDO::FETCH_KEY_PAIR);

/* ===============================
   PREPARE CHART DATA
================================ */
$months = [];
$monthlyBookings = [];
$monthlyRevenue = [];

for ($i = 1; $i <= 12; $i++) {
    $months[] = date("F", mktime(0, 0, 0, $i, 10));
    $monthlyBookings[] = $bookingData[$i] ?? 0;
    $monthlyRevenue[] = $revenueData[$i] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Admin Dashboard</title>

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

<!-- ===============================
     STAT CARDS
================================ -->
<div class="cards">

    <div class="card">
        <h3>Total Users</h3>
        <p><?= $totalUsers; ?></p>
        <small>
            Guests: <?= $rolesData['guest'] ?? 0; ?> |
            Owners: <?= $rolesData['owner'] ?? 0; ?> |
            Staff: <?= $rolesData['staff'] ?? 0; ?>
        </small>
    </div>

    <div class="card">
        <h3>Properties</h3>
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

<!-- ===============================
     CHARTS
================================ -->
<div class="cards">

    <div class="card">
        <h3>Monthly Bookings</h3>
        <canvas id="bookingsChart" height="180"></canvas>
    </div>

    <div class="card">
        <h3>Monthly Revenue</h3>
        <canvas id="revenueChart" height="180"></canvas>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
</div>



<script>
const months = <?= json_encode($months); ?>;

// BOOKINGS CHART
new Chart(document.getElementById('bookingsChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Bookings',
            data: <?= json_encode($monthlyBookings); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// REVENUE CHART
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue',
            data: <?= json_encode($monthlyRevenue); ?>,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<script src="../public/assets/script.js"></script>
</body>
</html>
