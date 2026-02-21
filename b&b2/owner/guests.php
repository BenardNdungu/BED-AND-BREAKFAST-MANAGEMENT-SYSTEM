<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

// Fetch guests who booked this owner's rooms
$stmt = $pdo->prepare("
    SELECT DISTINCT u.user_id, u.name, u.email, u.phone,
           MAX(b.check_out) AS last_stay, COUNT(b.booking_id) AS total_stays
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    JOIN users u ON b.user_id = u.user_id
    WHERE r.owner_id = ?
    GROUP BY u.user_id
    ORDER BY last_stay DESC
");
$stmt->execute([$user_id]);
$guests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guests Management</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Guests Management</h2>

    <div class="cards">
        <?php if ($guests): ?>
            <?php foreach ($guests as $guest): ?>
                <div class="card">
                    <h3><i class="fa fa-user-circle"></i> <?= htmlspecialchars($guest['full_name']); ?></h3>
    
                    <p>
                        <span><i class="fa fa-envelope" style="width:20px;"></i> Email</span>
                        <strong><?= htmlspecialchars($guest['email']); ?></strong>
                    </p>
    
                    <p>
                        <span><i class="fa fa-phone" style="width:20px;"></i> Phone</span>
                        <strong><?= htmlspecialchars($guest['phone']); ?></strong>
                    </p>
    
                    <p>
                        <span><i class="fa fa-history" style="width:20px;"></i> Total Stays</span>
                        <strong style="color: var(--accent); font-size: 1.1rem;"><?= $guest['total_stays']; ?></strong>
                    </p>
    
                    <p>
                        <span><i class="fa fa-calendar-day" style="width:20px;"></i> Last Stay</span>
                        <strong><?= $guest['last_stay'] ? date('M d, Y', strtotime($guest['last_stay'])) : 'New Guest'; ?></strong>
                    </p>
    
                    <a href="messages.php?guest_id=<?= $guest['user_id']; ?>" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Send Message
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No guests found yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>