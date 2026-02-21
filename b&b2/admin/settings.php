<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = "";

/* ===============================
   UPDATE SETTINGS
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        if ($key === 'max_login_attempts') {
            $value = (int) $value;
            if ($value < 1) {
                $value = 1;
            }
        } elseif ($key === 'min_stay') {
            $value = (int) $value;
            if ($value < 1) {
                $value = 1;
            }
        } elseif ($key === 'cancellation_window') {
            $value = (int) $value;
            if ($value < 0) {
                $value = 0;
            }
        } elseif ($key === 'commission_rate' || $key === 'tax_rate') {
            $value = (float) $value;
            if ($value < 0) {
                $value = 0;
            }
            $value = round($value, 2);
        }

        $stmt = $pdo->prepare("\n            UPDATE system_settings \n            SET value = ?, updated_at = NOW() \n            WHERE `key` = ?\n        ");
        $stmt->execute([trim((string) $value), $key]);
    }
    $success = "System settings updated successfully.";
}

/* ===============================
   FETCH SETTINGS
================================ */
$stmt = $pdo->query("\n    SELECT `key`, value \n    FROM system_settings\n");
$settings = [];
while ($row = $stmt->fetch()) {
    $settings[$row['key']] = $row['value'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>System Settings</title>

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

            <!-- BOOKING SETTINGS -->
            <div class="card">
                <h3>Booking Rules</h3>

                <label>Minimum Stay (nights) </label>
                <input type="number" name="settings[min_stay]" min="1" value="<?= $settings['min_stay'] ?? 1; ?>">

                <label>Cancellation Window (hours)<i class="fa fa-circle-question" title="Guests can cancel for free within this many hours before check-in."></i></label>
                <input type="number" name="settings[cancellation_window]" min="0" value="<?= $settings['cancellation_window'] ?? 24; ?>">
            </div>

            <!-- FINANCIAL SETTINGS -->
            <div class="card">
                <h3>Financial Configuration</h3>

                <label>Platform Commission (%)</label>
                <input type="number" step="0.01" min="0" name="settings[commission_rate]" value="<?= $settings['commission_rate'] ?? 10; ?>">

                <label>Tax Rate (%)</label>
                <input type="number" step="0.01" min="0" name="settings[tax_rate]" value="<?= $settings['tax_rate'] ?? 0; ?>">
            </div>

            <!-- SECURITY SETTINGS -->
            <div class="card">
                <h3>Security Settings</h3>

                <label>Max Login Attempts</label>
                <input type="number" name="settings[max_login_attempts]" min="1" value="<?= $settings['max_login_attempts'] ?? 5; ?>">

                <label>Require Admin Approval for Owners</label>
                <select name="settings[owner_approval]">
                    <option value="yes" <?= ($settings['owner_approval'] ?? '') === 'yes' ? 'selected' : ''; ?>>Yes</option>
                    <option value="no" <?= ($settings['owner_approval'] ?? '') === 'no' ? 'selected' : ''; ?>>No</option>
                </select>
            </div>

            <!-- NOTIFICATION SETTINGS -->
            <div class="card">
                <h3>Notification Settings</h3>

                <label>Send Email Notifications</label>
                <select name="settings[email_notifications]">
                    <option value="enabled" <?= ($settings['email_notifications'] ?? '') === 'enabled' ? 'selected' : ''; ?>>Enabled</option>
                    <option value="disabled" <?= ($settings['email_notifications'] ?? '') === 'disabled' ? 'selected' : ''; ?>>Disabled</option>
                </select>
            </div>

            <button class="btn btn-primary">Save Settings</button>

        </form>

        <?php include 'includes/footer.php'; ?>
    </div>

    <script src="../public/assets/script.js"></script>
</body>

</html>
