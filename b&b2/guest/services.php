<?php
// Guest-only access
include 'includes/auth.php';

// Existing DB connection
include '../config/db.php';

$user_id = $_SESSION['user_id'];

/*
Assumptions:
- services table exists OR requests table used for services
- services are requested per booking or per user
*/

// Fetch guest service requests
$stmt = $pdo->prepare("
    SELECT 
        s.service_id,
        s.service_name,
        s.description,
        s.status,
        s.request_date
    FROM services s
    WHERE s.user_id = ?
    ORDER BY s.request_date DESC
");
$stmt->execute([$user_id]);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services & Amenities</title>

    <!-- Existing assets -->
    <link rel="stylesheet" href="../guest/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<h2>Services & Amenities</h2>

<!-- Available Services -->
<div class="services-grid">
    <div class="service-card card-room-service">
        <i class="fa fa-utensils"></i>
        <h3>Room Service</h3>
        <p>Gourmet meals delivered straight to your door.</p>
        <button class="btn btn-primary full-width">Request Service</button>
    </div>

    <div class="service-card card-housekeeping">
        <i class="fa fa-broom"></i>
        <h3>Housekeeping</h3>
        <p>Daily cleaning or fresh linen on demand.</p>
        <button class="btn btn-primary full-width">Request Cleaning</button>
    </div>

    <div class="service-card card-laundry">
        <i class="fa fa-shirt"></i>
        <h3>Laundry</h3>
        <p>Professional washing and ironing services.</p>
        <button class="btn btn-primary full-width">Request Pickup</button>
    </div>

    <div class="service-card card-transport">
        <i class="fa fa-car"></i>
        <h3>Transport</h3>
        <p>Safe and reliable airport transfers.</p>
        <button class="btn btn-primary full-width">Book Transfer</button>
    </div>
</div>

<!-- Service Requests History -->
<div class="card">
    <h3>My Service Requests</h3>

    <?php if (count($services) > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Requested On</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($services as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['service_name']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td>
                        <span class="status-badge status-<?= strtolower($row['status']); ?>">
                            <?= $row['status']; ?>
                        </span>
                    </td>
                    <td><?= $row['request_date']; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No service requests yet.</p>
    <?php endif; ?>
</div>

</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
