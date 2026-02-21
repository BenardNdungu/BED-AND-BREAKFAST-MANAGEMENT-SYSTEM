<?php
session_start();

// Redirect if not logged in or not an owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$user_id = $_SESSION['user_id'];

// Function to safely fetch single value
function fetchSingleValue($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? array_values($result)[0] : 0;
}

// Total Properties
$totalProperties = fetchSingleValue($pdo, "
    SELECT COUNT(*) AS total_properties
    FROM properties
    WHERE owner_id = ?
", [$user_id]);

// Total Rooms
$totalRooms = fetchSingleValue($pdo, "
    SELECT COUNT(*) AS total_rooms
    FROM rooms
    WHERE owner_id = ?
", [$user_id]);

// Total Bookings
$totalBookings = fetchSingleValue($pdo, "
    SELECT COUNT(*) AS total_bookings
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE r.owner_id = ?
", [$user_id]);

// Today’s Check-ins
$todayCheckins = fetchSingleValue($pdo, "
    SELECT COUNT(*) AS today_checkins
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE r.owner_id = ?
      AND b.check_in = CURDATE()
", [$user_id]);

// Monthly Revenue
$monthlyRevenue = fetchSingleValue($pdo, "
    SELECT IFNULL(SUM(p.amount), 0) AS monthly_revenue
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    JOIN rooms r ON b.room_id = r.room_id
    WHERE r.owner_id = ?
      AND MONTH(p.paid_at) = MONTH(CURDATE())
      AND YEAR(p.paid_at) = YEAR(CURDATE())
", [$user_id]);

// Unread Messages
$unreadMessages = fetchSingleValue($pdo, "
    SELECT COUNT(*) AS unread_messages
    FROM messages
    WHERE receiver_role = 'owner' AND receiver_id = ? AND is_read = 0
", [$user_id]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Property Owner Dashboard</title>

    <!-- Existing assets -->
    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <div class="cards">

        <!-- Total Properties -->
        <div class="card">
            <h3>Total Properties</h3>
            <p><?= $totalProperties; ?></p>
            <a href="properties.php" class="btn btn-primary">View Properties</a>
        </div>

        <!-- Total Rooms -->
        <div class="card">
            <h3>Total Rooms</h3>
            <p><?= $totalRooms; ?></p>
            <a href="rooms.php" class="btn btn-primary">View Rooms</a>
        </div>

        <!-- Total Bookings -->
        <div class="card">
            <h3>Total Bookings</h3>
            <p><?= $totalBookings; ?></p>
            <a href="bookings.php" class="btn btn-primary">View Bookings</a>
        </div>

        <!-- Today’s Check-ins -->
        <div class="card">
            <h3>Today’s Check-ins</h3>
            <p><?= $todayCheckins; ?></p>
            <a href="bookings.php" class="btn btn-primary">View</a>
        </div>

        <!-- Monthly Revenue -->
        <div class="card">
            <h3>Monthly Revenue</h3>
            <p>$<?= number_format($monthlyRevenue, 2); ?></p>
            <a href="payments.php" class="btn btn-primary">View Payments</a>
        </div>

        <!-- Unread Messages -->
        <div class="card">
            <h3>Unread Messages</h3>
            <p><?= $unreadMessages; ?></p>
            <a href="messages.php" class="btn btn-primary">View Messages</a>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
