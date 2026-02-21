<?php
// Guest authentication
include 'includes/auth.php';

// Database connection (existing)
include '../config/db.php';

$user_id = $_SESSION['user_id'];

// Fetch guest bookings
$stmt = $pdo->prepare("
    SELECT 
        b.booking_id,
        r.room_name,
        r.room_type,
        b.check_in,
        b.check_out,
        b.status,
        b.booked_at
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ?
    ORDER BY b.booked_at DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>

    <!-- Existing assets (DO NOT DUPLICATE) -->
    <link rel="stylesheet" href="../guest/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<h2>My Bookings</h2>

<?php if (count($bookings) > 0): ?>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Room</th>
                <th>Type</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($bookings as $row): ?>
            <tr>
                <td>#<?= $row['booking_id']; ?></td>
                <td><?= htmlspecialchars($row['room_name']); ?></td>
                <td><?= htmlspecialchars($row['room_type']); ?></td>
                <td><?= $row['check_in']; ?></td>
                <td><?= $row['check_out']; ?></td>
                <td>
                    <span class="status-badge status-<?= strtolower($row['status']); ?>">
                        <?= $row['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] === 'Confirmed'): ?>
                        <button class="btn btn-warning" disabled>
                            Modify
                        </button>
                        <button class="btn btn-danger" disabled>
                            Cancel
                        </button>
                    <?php else: ?>  
                        <span class="text-muted">N/A</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php else: ?>
    <div class="card">
        <p>You have no bookings yet.</p>
        <a href="../public/rooms.php" class="btn btn-primary">
            Book a Room
        </a>
    </div>
<?php endif; ?>

</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
