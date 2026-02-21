<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

$success = $error = "";

// Handle Add Service
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $service_name = trim($_POST['service_name']);
    $price = floatval($_POST['price']);
    $availability = isset($_POST['availability']) ? 1 : 0;

    if (empty($service_name) || $price <= 0) {
        $error = "Service name and price are required.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO services (owner_id, service_name, price, availability)
            VALUES (?, ?, ?, ?)
        ");
        if ($stmt->execute([$user_id, $service_name, $price, $availability])) {
            $success = "Service added successfully.";
        } else {
            $error = "Failed to add service.";
        }
    }
}

// Fetch services
$stmt = $pdo->prepare("
    SELECT 
        s.service_id,
        s.service_name,
        s.price,
        s.description,
        p.name AS property_name
    FROM services s
    JOIN properties p ON s.property_id = p.property_id
    WHERE p.owner_id = ?
");
$stmt->execute([$user_id]);

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services & Amenities</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Services & Amenities</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Add Service Form -->
    <div class="card">
        <h3>Add New Service</h3>
        <form method="post">
            <label>Service Name</label>
            <input type="text" name="service_name" required>

            <label>Price </label>
            <input type="number" name="price" min="0" step="0.01" required>

            <label>
                <input type="checkbox" name="availability" checked> Available
            </label>

            <button type="submit" name="add_service" class="btn btn-primary">
                Add Service
            </button>
        </form>
    </div>

    <!-- Services List -->
    <div class="cards">
        <?php if ($services): ?>
            <?php foreach ($services as $service): ?>
                <div class="card">
    <h3>
        <i class="fa fa-concierge-bell"></i> 
        <?= htmlspecialchars($service['service_name']); ?>
    </h3>
    
    <p>
        <strong>Price:</strong> 
        <span class="service-price">$<?= number_format($service['price'], 2); ?></span>
    </p>
    
    <p>
        <strong>Status:</strong> 
        <span class="status-badge <?= $service['availability'] ? 'status-available' : 'status-unavailable'; ?>">
            <?= $service['availability'] ? 'Available' : 'Unavailable'; ?>
        </span>
    </p>
    
    <a href="services.php?edit=<?= $service['service_id']; ?>" class="btn btn-secondary">
        <i class="fa fa-edit"></i> Edit Service
    </a>
</div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No services added yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
