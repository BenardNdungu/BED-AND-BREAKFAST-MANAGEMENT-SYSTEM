<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

// Handle status update
if (isset($_GET['action'], $_GET['booking_id'])) {
    $booking_id = intval($_GET['booking_id']);
    $action = $_GET['action'];

    if (in_array($action, ['approve', 'reject', 'checkin', 'checkout'])) {
        $statusMap = [
            'approve'  => 'Confirmed',
            'reject'   => 'Rejected',
            'checkin'  => 'Checked-In',
            'checkout' => 'Checked-Out'
        ];
        $stmt = $pdo->prepare("
            UPDATE bookings b
            JOIN rooms r ON b.room_id = r.room_id
            SET b.status = ?
            WHERE b.booking_id = ? AND r.owner_id = ?
        ");
        $stmt->execute([$statusMap[$action], $booking_id, $user_id]);
    }
}

// Fetch all bookings for this owner's rooms
$stmt = $pdo->prepare("
    SELECT b.booking_id, b.check_in, b.check_out, b.status,
           r.room_name, r.room_type,
           u.name AS guest_name, u.email AS guest_email
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    JOIN users u ON b.user_id = u.user_id
    WHERE r.owner_id = ?
    ORDER BY b.booking_id DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookings Management</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Bookings Management</h2>

    <div class="cards">
        <?php if ($bookings): ?>
            <?php foreach ($bookings as $booking): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($booking['room_name']); ?> (<?= htmlspecialchars($booking['room_type']); ?>)</h3>
                    <p><strong>Guest:</strong> <?= htmlspecialchars($booking['guest_name']); ?> (<?= htmlspecialchars($booking['guest_email']); ?>)</p>
                    <p><strong>Check-in:</strong> <?= $booking['check_in']; ?> | <strong>Check-out:</strong> <?= $booking['check_out']; ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $booking['status'])); ?>">
                            <?= $booking['status']; ?>
                        </span>
                    </p>

                    <div class="btn-group">
                        <?php if ($booking['status'] === 'Pending'): ?>
                            <a href="?action=approve&booking_id=<?= $booking['booking_id']; ?>" class="btn btn-primary">Approve</a>
                            <a href="?action=reject&booking_id=<?= $booking['booking_id']; ?>" class="btn btn-danger">Reject</a>
                        <?php elseif ($booking['status'] === 'Confirmed'): ?>
                            <a href="?action=checkin&booking_id=<?= $booking['booking_id']; ?>" class="btn btn-success">Check-In</a>
                        <?php elseif ($booking['status'] === 'Checked-In'): ?>
                            <a href="?action=checkout&booking_id=<?= $booking['booking_id']; ?>" class="btn btn-warning">Check-Out</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No bookings available yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>


<script src="../public/assets/script.js"></script>
</body>
</html>
