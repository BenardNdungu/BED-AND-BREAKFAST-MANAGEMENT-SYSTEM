<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

// Occupancy Data (Rooms booked per month)
$occupancyStmt = $pdo->prepare("
    SELECT MONTH(b.check_in) AS month, COUNT(*) AS bookings_count
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE r.owner_id = ? AND YEAR(b.check_in) = YEAR(CURDATE())
    GROUP BY MONTH(b.check_in)
");
$occupancyStmt->execute([$user_id]);
$occupancyData = $occupancyStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Revenue Data (Payments per month)
$revenueStmt = $pdo->prepare("
    SELECT MONTH(p.paid_at) AS month, IFNULL(SUM(p.amount),0) AS total
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    JOIN rooms r ON b.room_id = r.room_id
    WHERE r.owner_id = ? AND YEAR(p.paid_at) = YEAR(CURDATE())
    GROUP BY MONTH(p.paid_at)
");
$revenueStmt->execute([$user_id]);
$revenueData = $revenueStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Generate arrays for 12 months
$months = [];
$occupancy = [];
$revenue = [];
for ($i = 1; $i <= 12; $i++) {
    $months[] = date("F", mktime(0, 0, 0, $i, 10));
    $occupancy[] = isset($occupancyData[$i]) ? $occupancyData[$i] : 0;
    $revenue[] = isset($revenueData[$i]) ? $revenueData[$i] : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports & Analytics</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Reports & Analytics</h2>

    <div class="cards">

        <!-- Occupancy Chart -->
        <div class="card">
            <h3>Monthly Occupancy</h3>
            <canvas id="occupancyChart" height="200"></canvas>
        </div>

        <!-- Revenue Chart -->
        <div class="card">
            <h3>Monthly Revenue</h3>
            <canvas id="revenueChart" height="200"></canvas>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>
</div>


<script>
    const months = <?= json_encode($months); ?>;
    const occupancyData = <?= json_encode($occupancy); ?>;
    const revenueData = <?= json_encode($revenue); ?>;

    // Occupancy Chart
    const ctx1 = document.getElementById('occupancyChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Bookings',
                data: occupancyData,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Monthly Occupancy' }
            },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Revenue Chart
    const ctx2 = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Revenue ($)',
                data: revenueData,
                fill: true,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Monthly Revenue' }
            },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>

<script src="../public/assets/script.js"></script>
</body>
</html>
