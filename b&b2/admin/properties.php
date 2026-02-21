<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = "";

/* ===============================
   APPROVE / SUSPEND PROPERTY
================================ */
if (isset($_GET['action'], $_GET['property_id'])) {
    $property_id = intval($_GET['property_id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $pdo->prepare("
            UPDATE properties 
            SET status = 'approved' 
            WHERE property_id = ?
        ");
        $stmt->execute([$property_id]);
        $success = "Property approved successfully.";
    }

    if ($action === 'suspend') {
        $stmt = $pdo->prepare("
            UPDATE properties 
            SET status = 'suspended' 
            WHERE property_id = ?
        ");
        $stmt->execute([$property_id]);
        $success = "Property suspended successfully.";
    }
}

/* ===============================
   FETCH ALL PROPERTIES
================================ */
$stmt = $pdo->query("
    SELECT 
        p.property_id,
        p.name,
        p.location,
        p.created_at,
        u.name AS owner_name,
        u.email AS owner_email
    FROM properties p
    JOIN users u ON p.owner_id = u.user_id
    ORDER BY p.created_at DESC
");
$properties = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Property Oversight</title>

    <link rel="stylesheet" href="../admin/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<br>

<?php if ($success): ?>
    <div class="alert success"><?= $success; ?></div>
<?php endif; ?>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Property</th>
                <th>Owner</th>
                <th>Location</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($properties as $property): ?>
            <tr>
                <td><?= htmlspecialchars($property['property_name']); ?></td>

                <td>
                    <?= htmlspecialchars($property['owner_name']); ?><br>
                    <small><?= htmlspecialchars($property['owner_email']); ?></small>
                </td>

                <td><?= htmlspecialchars($property['location']); ?></td>

                <td>
                    <span class="status-badge status-<?= $property['status']; ?>">
                        <?= ucfirst($property['status']); ?>
                    </span>
                </td>

                <td><?= date('Y-m-d', strtotime($property['created_at'])); ?></td>

                <td>
                    <?php if ($property['status'] !== 'approved'): ?>
                        <a href="properties.php?action=approve&property_id=<?= $property['property_id']; ?>"
                           class="btn btn-success"
                           onclick="return confirm('Approve this property?')">
                            Approve
                        </a>
                    <?php endif; ?>

                    <?php if ($property['status'] === 'approved'): ?>
                        <a href="properties.php?action=suspend&property_id=<?= $property['property_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Suspend this property?')">
                            Suspend
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
