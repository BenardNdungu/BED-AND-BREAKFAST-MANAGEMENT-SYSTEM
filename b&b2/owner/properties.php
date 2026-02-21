<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

$success = $error = "";

// Handle Add Property
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_property'])) {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);

    if (empty($name) || empty($location)) {
        $error = "Name and location are required.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO properties (owner_id, name, location, description)
            VALUES (?, ?, ?, ?)
        ");
        if ($stmt->execute([$user_id, $name, $location, $description])) {
            $success = "Property added successfully.";
        } else {
            $error = "Failed to add property.";
        }
    }
}

// Fetch Properties
$stmt = $pdo->prepare("
    SELECT property_id, name, location, description
    FROM properties
    WHERE owner_id = ?
    ORDER BY property_id DESC
");
$stmt->execute([$user_id]);
$properties = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Property Management</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Property Management</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Add Property Form -->
    <div class="card">
        <h3>Add New Property</h3>
        <form method="post">
            <label>Property Name</label>
            <input type="text" name="name" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Description</label>
            <textarea name="description" rows="3"></textarea>

            <button type="submit" name="add_property" class="btn btn-primary">
                Add Property
            </button>
        </form>
    </div>

    <!-- Properties List -->
    <div class="cards">
        <?php if ($properties): ?>
            <?php foreach ($properties as $prop): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($prop['property_name']); ?></h3>
                    <p><strong>Location:</strong> <?= htmlspecialchars($prop['location']); ?></p>
                    <p><?= htmlspecialchars($prop['description']); ?></p>
                    <a href="properties.php?edit=<?= $prop['property_id']; ?>" class="btn btn-secondary">
                        Edit
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No properties added yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>


<script src="../public/assets/script.js"></script>
</body>
</html>
