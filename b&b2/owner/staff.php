<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

$success = $error = "";

// Handle Add Staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $status = isset($_POST['status']) ? 1 : 0;

    if (empty($full_name) || empty($email) || empty($role) || empty($_POST['password'])) {
        $error = "All fields are required.";
    } else {
        // Check if email already exists
        $checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $checkStmt->execute([$email]);
        if ($checkStmt->rowCount() > 0) {
            $error = "Email already exists.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, email, password, role, owner_id, status)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            if ($stmt->execute([$full_name, $email, $password, $role, $user_id, $status])) {
                $success = "Staff account added successfully.";
            } else {
                $error = "Failed to add staff.";
            }
        }
    }
}

// Fetch staff for this owner
$stmt = $pdo->prepare("
    SELECT 
        st.staff_id,
        st.full_name,
        st.role,
        st.phone,
        st.email,
        p.name AS property_name
    FROM staff st
    JOIN properties p ON st.property_id = p.property_id
    WHERE p.owner_id = ?
");
$stmt->execute([$user_id]);

$staffs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Management</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Staff Management</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Add Staff Form -->
    <div class="card">
        <h3>Add New Staff</h3>
        <form method="post">
            <label>Full Name</label>
            <input type="text" name="full_name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Role</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="reception">Reception</option>
                <option value="housekeeping">Housekeeping</option>
                <option value="service">Service</option>
            </select>

            <label>
                <input type="checkbox" name="status" checked> Active
            </label>

            <button type="submit" name="add_staff" class="btn btn-primary">
                Add Staff
            </button>
        </form>
    </div>

    <!-- Staff List -->
    <div class="cards">
        <?php if ($staffs): ?>
            <?php foreach ($staffs as $staff): ?>
<div class="card">
    <span class="role-text">
        <?php 
            $icons = [
                'reception' => 'fa-bell-concierge',
                'housekeeping' => 'fa-broom',
                'service' => 'fa-utensils'
            ];
            $icon = $icons[$staff['role']] ?? 'fa-user-tie';
        ?>
        <i class="fa <?= $icon; ?>"></i> <?= htmlspecialchars($staff['role']); ?>
    </span>
    
    <h3><?= htmlspecialchars($staff['full_name']); ?></h3>
    
    <p><strong><i class="fa fa-envelope"></i></strong> <?= htmlspecialchars($staff['email']); ?></p>
    
    <p>
        <strong>Status:</strong> 
        <span class="<?= $staff['status'] ? 'status-active' : 'status-inactive'; ?>">
            <i class="fa fa-circle" style="font-size: 8px; vertical-align: middle;"></i>
            <?= $staff['status'] ? 'Active' : 'Inactive'; ?>
        </span>
    </p>
    
    <a href="staff.php?edit=<?= $staff['user_id']; ?>" class="btn btn-secondary" style="margin-top: 10px;">
        <i class="fa fa-user-gear"></i> Manage Account
    </a>
</div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No staff accounts found yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
