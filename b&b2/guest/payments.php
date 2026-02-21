<?php
// Guest-only access
include 'includes/auth.php';

// Existing DB connection
include '../config/db.php';

$user_id = $_SESSION['user_id'];

/*
Assumptions (based on your system):
- payments table exists
- bookings table exists
- payments linked by booking_id
*/

$stmt = $pdo->prepare("
    SELECT 
        p.payment_id,
        p.amount,
        p.payment_status,
        p.paid_at,
        b.booking_id,
        r.room_name
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id = ?
    ORDER BY p.paid_at DESC
");
$stmt->execute([$user_id]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$totalStmt = $pdo->prepare("
    SELECT 
        SUM(p.amount) AS total_paid
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    WHERE b.user_id = ? AND p.payment_status = 'Paid'
");
$totalStmt->execute([$user_id]);
$totalPaid = $totalStmt->fetch()['total_paid'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments & Billing</title>

    <!-- Existing assets -->
    <link rel="stylesheet" href="../guest/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<h2>Payments & Billing</h2>

<!-- Summary Cards -->
<div class="cards">

    <div class="card">
        <h3>Total Paid</h3>
        <p>KES <?= number_format($totalPaid, 2); ?></p>
    </div>

    <div class="card">
        <h3>Payment Method</h3>
        <p>Online / On Arrival</p>
    </div>

    <div class="card">
        <h3>Invoices</h3>
        <p>Download available</p>
    </div>

</div>

<!-- Payment History -->
<div class="card">
    <h3>Payment History</h3>

    <?php if (count($payments) > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Room</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $row): ?>
                <tr>
                    <td>#<?= $row['payment_id']; ?></td>
                    <td><?= htmlspecialchars($row['room_name']); ?></td>
                    <td>KES <?= number_format($row['amount'], 2); ?></td>
                    <td>
                        <span class="status-badge status-<?= strtolower($row['payment_status']); ?>">
                            <?= $row['payment_status']; ?>
                        </span>
                    </td>
                    <td><?= $row['payment_date']; ?></td>
                    <td>
                        <button class="btn btn-primary" disabled>
                            Download
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No payment records found.</p>
    <?php endif; ?>
</div>

</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
