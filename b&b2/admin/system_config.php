<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = "";

/* ============================
   UPDATE SYSTEM CONFIG
============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['config'] as $key => $value) {
        $stmt = $pdo->prepare("
            UPDATE system_settings 
            SET value = ?, updated_at = NOW()
            WHERE `key` = ?
        ");
        $stmt->execute([trim($value), $key]);
    }
    $success = "System configuration updated successfully.";
}

/* ============================
   FETCH CONFIG VALUES
============================ */
$stmt = $pdo->query("SELECT `key`, value FROM system_settings");
$config = [];

while ($row = $stmt->fetch()) {
    $config[$row['key']] = $row['value'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Configuration</title>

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

<form method="post">

<!-- PLATFORM RULES -->
<div class="card">
    <h3>Platform Rules</h3>

    <label>Minimum Booking Nights</label>
    <input type="number" name="config[min_stay]"
           value="<?= $config['min_stay'] ?? 1; ?>">

    <label>Maximum Booking Nights</label>
    <input type="number" name="config[max_stay]"
           value="<?= $config['max_stay'] ?? 30; ?>">
</div>

<!-- CANCELLATION & REFUNDS -->
<div class="card">
    <h3>Cancellation & Refund Policy</h3>

    <label>Cancellation Allowed (hours before check-in)</label>
    <input type="number" name="config[cancellation_hours]"
           value="<?= $config['cancellation_hours'] ?? 24; ?>">

    <label>Refund Percentage (%)</label>
    <input type="number" step="0.01" name="config[refund_percentage]"
           value="<?= $config['refund_percentage'] ?? 100; ?>">
</div>

<!-- COMMISSIONS & FEES -->
<div class="card">
    <h3>Commissions & Fees</h3>

    <label>Platform Commission (%)</label>
    <input type="number" step="0.01" name="config[commission_rate]"
           value="<?= $config['commission_rate'] ?? 10; ?>">

    <label>Service Fee (%)</label>
    <input type="number" step="0.01" name="config[service_fee]"
           value="<?= $config['service_fee'] ?? 0; ?>">
</div>

<!-- PAYMENT GATEWAYS -->
<div class="card">
    <h3>Payment Gateway</h3>

    <label>Enable Online Payments</label>
    <select name="config[payments_enabled]">
        <option value="yes" <?= ($config['payments_enabled'] ?? '') === 'yes' ? 'selected' : ''; ?>>Yes</option>
        <option value="no" <?= ($config['payments_enabled'] ?? '') === 'no' ? 'selected' : ''; ?>>No</option>
    </select>

    <label>Default Currency</label>
    <input type="text" name="config[currency]"
           value="<?= $config['currency'] ?? 'USD'; ?>">
</div>

<!-- OWNER & PROPERTY CONTROLS -->
<div class="card">
    <h3>Owner & Property Controls</h3>

    <label>Require Admin Approval for Owners</label>
    <select name="config[owner_approval]">
        <option value="yes" <?= ($config['owner_approval'] ?? '') === 'yes' ? 'selected' : ''; ?>>Yes</option>
        <option value="no" <?= ($config['owner_approval'] ?? '') === 'no' ? 'selected' : ''; ?>>No</option>
    </select>

    <label>Auto-Approve Properties</label>
    <select name="config[property_auto_approve]">
        <option value="yes" <?= ($config['property_auto_approve'] ?? '') === 'yes' ? 'selected' : ''; ?>>Yes</option>
        <option value="no" <?= ($config['property_auto_approve'] ?? '') === 'no' ? 'selected' : ''; ?>>No</option>
    </select>
</div>

<button class="btn btn-primary">
    <i class="fa fa-save"></i> Save Configuration
</button>

</form>

<?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
