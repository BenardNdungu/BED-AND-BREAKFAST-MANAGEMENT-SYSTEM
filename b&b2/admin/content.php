<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = "";

/* ===============================
   UPDATE CONTENT
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $content = trim($_POST['content']);

    $stmt = $pdo->prepare("
        UPDATE system_content 
        SET content = ?, updated_at = NOW() 
        WHERE type = ?
    ");
    $stmt->execute([$content, $type]);

    $success = ucfirst($type) . " updated successfully.";
}

/* ===============================
   FETCH SYSTEM CONTENT
================================ */
$stmt = $pdo->query("
    SELECT type, content 
    FROM system_content
");
$contents = [];
while ($row = $stmt->fetch()) {
    $contents[$row['type']] = $row['content'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Content & Policy Management</title>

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

<!-- TERMS & CONDITIONS -->
<div class="card">
    <h3>Terms & Conditions</h3>
    <form method="post">
        <input type="hidden" name="type" value="terms">
        <textarea name="content" rows="8" required><?= htmlspecialchars($contents['terms'] ?? ''); ?></textarea>
        <button class="btn btn-primary">Save</button>
    </form>
</div>

<!-- PRIVACY POLICY -->
<div class="card">
    <h3>Privacy Policy</h3>
    <form method="post">
        <input type="hidden" name="type" value="privacy">
        <textarea name="content" rows="8" required><?= htmlspecialchars($contents['privacy'] ?? ''); ?></textarea>
        <button class="btn btn-primary">Save</button>
    </form>
</div>

<!-- FAQ -->
<div class="card">
    <h3>FAQ</h3>
    <form method="post">
        <input type="hidden" name="type" value="faq">
        <textarea name="content" rows="8" required><?= htmlspecialchars($contents['faq'] ?? ''); ?></textarea>
        <button class="btn btn-primary">Save</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
