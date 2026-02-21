<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';

$success = "";

/* ===============================
   UPDATE TICKET STATUS
================================ */
if (isset($_GET['action'], $_GET['ticket_id'])) {
    $ticket_id = intval($_GET['ticket_id']);
    $action = $_GET['action'];

    if ($action === 'resolve') {
        $stmt = $pdo->prepare("UPDATE support_tickets SET status='resolved' WHERE ticket_id=?");
        $stmt->execute([$ticket_id]);
        $success = "Ticket marked as resolved.";
    }

    if ($action === 'close') {
        $stmt = $pdo->prepare("UPDATE support_tickets SET status='closed' WHERE ticket_id=?");
        $stmt->execute([$ticket_id]);
        $success = "Ticket closed.";
    }
}

/* ===============================
   FETCH ALL SUPPORT TICKETS
================================ */
$stmt = $pdo->query("
    SELECT 
        t.ticket_id,
        t.subject,
        t.message,
        t.status,
        t.created_at,
        u.name,
        u.email,
        u.role
    FROM support_tickets t
    JOIN users u ON t.user_id = u.user_id
    ORDER BY t.created_at DESC
");
$tickets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support & Issue Resolution</title>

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
    <h3>All Support Tickets</h3>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Role</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td>#<?= $ticket['ticket_id']; ?></td>
                <td>
                    <?= htmlspecialchars($ticket['full_name']); ?><br>
                    <small><?= htmlspecialchars($ticket['email']); ?></small>
                </td>
                <td><?= ucfirst($ticket['role']); ?></td>
                <td><?= htmlspecialchars($ticket['subject']); ?></td>
                <td>
                    <span class="status-badge status-<?= $ticket['status']; ?>">
                        <?= ucfirst($ticket['status']); ?>
                    </span>
                </td>
                <td><?= date('Y-m-d', strtotime($ticket['created_at'])); ?></td>
                <td>
                    <?php if ($ticket['status'] === 'open'): ?>
                        <a href="support.php?action=resolve&ticket_id=<?= $ticket['ticket_id']; ?>"
                           class="btn btn-success"
                           onclick="return confirm('Resolve this ticket?')">
                            Resolve
                        </a>
                    <?php endif; ?>

                    <?php if ($ticket['status'] !== 'closed'): ?>
                        <a href="support.php?action=close&ticket_id=<?= $ticket['ticket_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Close this ticket?')">
                            Close
                        </a>
                    <?php endif; ?>
                </td>
            </tr>

            <!-- EXPANDABLE MESSAGE ROW -->
            <tr class="sub-row">
                <td colspan="7">
                    <strong>Message:</strong><br>
                    <?= nl2br(htmlspecialchars($ticket['message'])); ?>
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
