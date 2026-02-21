<?php
// Guest-only access
include 'includes/auth.php';

// Existing DB connection
include '../config/db.php';

$user_id = $_SESSION['user_id'];

// Latest booking
$stmt = $pdo->prepare("
    SELECT 
        b.booking_id,
        r.room_name,
        r.room_type,
        b.check_in,
        b.check_out,
        b.status
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ?
    ORDER BY b.booking_id DESC
    LIMIT 1
");
$stmt->execute([$user_id]);
$booking = $stmt->fetch();

// Booking count
$countStmt = $pdo->prepare("
    SELECT COUNT(*) AS total_bookings
    FROM bookings
    WHERE user_id = ?
");
$countStmt->execute([$user_id]);
$totalBookings = $countStmt->fetch()['total_bookings'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Guest Dashboard</title>

    <!-- Reuse existing assets -->
    <link rel="stylesheet" href="../guest/assets/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main">
        <?php include 'includes/header.php'; ?>

        <h2>Dashboard Overview</h2>

        <div class="cards">

            <!-- Welcome Card -->
            <div class="card">
                <h3>Welcome</h3>
                <p><?= htmlspecialchars($_SESSION['name']); ?></p>
                <small>We’re glad to have you with us</small>
            </div>

            <!-- Current Booking -->
            <div class="card">
                <h3>Current Room</h3>
                <p><?= $booking['room_name'] ?? 'No active booking'; ?></p>
                <small><?= $booking['room_type'] ?? '' ?></small>
            </div>

            <!-- Stay Dates -->
            <div class="card">
                <h3>Stay Duration</h3>
                <?php if ($booking): ?>
                    <p><?= $booking['check_in']; ?> → <?= $booking['check_out']; ?></p>
                <?php else: ?>
                    <p>-</p>
                <?php endif; ?>
            </div>

            <!-- Booking Status -->
            <div class="card">
                <h3>Status</h3>
                <span class="status-badge status-<?= strtolower($booking['status'] ?? 'none'); ?>">
                    <?= $booking['status'] ?? 'No Booking'; ?>
                </span>
            </div>

            <!-- Total Bookings -->
            <div class="card">
                <h3>Total Bookings</h3>
                <p><?= $totalBookings; ?></p>
                <a href="booking.php" class="btn btn-primary">View All</a>
            </div>

        </div>

    </div>

    <script src="../public/assets/script.js"></script>
</body>

</html>