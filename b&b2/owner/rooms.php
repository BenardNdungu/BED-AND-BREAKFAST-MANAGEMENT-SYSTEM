<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

$success = $error = "";

// Handle Add Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_room'])) {
    $property_id = $_POST['property_id'];
    $room_name = trim($_POST['room_name']);
    $room_type = trim($_POST['room_type']);
    $capacity = intval($_POST['capacity']);
    $price = floatval($_POST['price']);
    $availability = isset($_POST['availability']) ? 1 : 0;

    if (empty($room_name) || empty($room_type) || $capacity <= 0 || $price <= 0) {
        $error = "All fields are required and must be valid.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO rooms (owner_id, property_id, room_name, room_type, capacity, price, availability)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        if ($stmt->execute([$user_id, $property_id, $room_name, $room_type, $capacity, $price, $availability])) {
            $success = "Room added successfully.";
        } else {
            $error = "Failed to add room.";
        }
    }
}

// Fetch properties for dropdown
$propStmt = $pdo->prepare("
    SELECT property_id, name
    FROM properties
    WHERE owner_id = ?
");
$propStmt->execute([$user_id]);
$properties = $propStmt->fetchAll();

// Fetch rooms
$roomStmt = $pdo->prepare("
    SELECT r.room_id, r.room_name, r.room_type, r.capacity, r.price_per_night, r.status, p.name
    FROM rooms r
    JOIN properties p ON r.property_id = p.property_id
    WHERE r.owner_id = ?
    ORDER BY r.room_id DESC
");
$roomStmt->execute([$user_id]);
$rooms = $roomStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rooms & Inventory</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Rooms & Inventory</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Add Room Form -->
    <div class="card">
        <h3>Add New Room</h3>
        <form method="post">
            <label>Property</label>
            <select name="property_id" required>
                <option value="">Select Property</option>
                <?php foreach ($properties as $prop): ?>
                    <option value="<?= $prop['property_id']; ?>"><?= htmlspecialchars($prop['property_name']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Room Name</label>
            <input type="text" name="room_name" required>

            <label>Room Type</label>
            <input type="text" name="room_type" placeholder="Single, Double, Suite" required>

            <label>Capacity</label>
            <input type="number" name="capacity" min="1" required>

            <label>Price</label>
            <input type="number" name="price" min="0" step="0.01" required>

            <label>
                <input type="checkbox" name="availability" checked> Available
            </label>

            <button type="submit" name="add_room" class="btn btn-primary">
                Add Room
            </button>
        </form>
    </div>

    <!-- Rooms List -->
    <div class="cards">
        <?php if ($rooms): ?>
            <?php foreach ($rooms as $room): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($room['room_name']); ?></h3>
                    <p><strong>Property:</strong> <?= htmlspecialchars($room['property_name']); ?></p>
                    <p><strong>Type:</strong> <?= htmlspecialchars($room['room_type']); ?></p>
                    <p><strong>Capacity:</strong> <?= $room['capacity']; ?></p>
                    <p><strong>Price:</strong> $<?= number_format($room['price'],2); ?></p>
                    <p><strong>Status:</strong> <?= $room['availability'] ? 'Available' : 'Unavailable'; ?></p>
                    <a href="rooms.php?edit=<?= $room['room_id']; ?>" class="btn btn-secondary">Edit</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No rooms added yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>


<script src="../public/assets/script.js"></script>
</body>
</html>
