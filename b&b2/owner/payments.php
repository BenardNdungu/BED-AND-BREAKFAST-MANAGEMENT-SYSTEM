<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

// Fetch all payments for this owner's rooms
$stmt = $pdo->prepare("
    SELECT p.payment_id, p.amount, p.payment_method, p.paid_at, p.payment_status,
           b.booking_id, b.check_in, b.check_out,
           r.room_name, r.room_type,
           u.name AS guest_name, 
           u.email AS guest_email
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    JOIN rooms r ON b.room_id = r.room_id
    JOIN users u ON b.user_id = u.user_id
    WHERE r.owner_id = ?
    ORDER BY p.paid_at DESC
");
$stmt->execute([$user_id]);
$payments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments & Revenue</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Payments & Revenue</h2>

    <div class="cards">
        <?php if ($payments): ?>
            <?php foreach ($payments as $payment): ?>
<div class="card">
    <h3><i class="fa fa-receipt"></i> Booking #<?= $payment['booking_id']; ?></h3>
    
    <p>
        <strong>Guest</strong>
        <span><?= htmlspecialchars($payment['guest_name']); ?></span>
    </p>

    <p>
        <strong>Room</strong>
        <span><?= htmlspecialchars($payment['room_name']); ?></span>
    </p>

    <span class="payment-amount">
        + $<?= number_format($payment['amount_paid'], 2); ?>
    </span>

    <p>
        <strong>Method</strong>
        <span><i class="fa fa-credit-card"></i> <?= htmlspecialchars($payment['payment_method']); ?></span>
    </p>

    <p>
        <strong>Status</strong>
        <span class="status-badge status-<?= strtolower($payment['status']); ?>">
            <?= htmlspecialchars($payment['status']); ?>
        </span>
    </p>

    <p class="payment-date-footer">
        <i class="fa fa-clock"></i> Paid on <?= date('M d, Y', strtotime($payment['payment_date'])); ?>
    </p>
</div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No payments found yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>


<script src="../public/assets/script.js"></script>
</body>
</html>
