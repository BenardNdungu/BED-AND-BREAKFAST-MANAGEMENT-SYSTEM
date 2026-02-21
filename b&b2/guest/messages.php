<?php
// Guest-only access
include 'includes/auth.php';

// Existing DB connection
include '../config/db.php';

$user_id = $_SESSION['user_id'];

// Fetch messages for this guest
$stmt = $pdo->prepare("
    SELECT 
        m.id,
        m.sender_role,
        m.message,
        m.is_read,
        m.created_at
    FROM messages m
    WHERE m.receiver_role = 'guest'
      AND m.receiver_id = ?
       OR m.sender_role = 'guest'
      AND m.sender_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$user_id, $user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages</title>

    <!-- Existing assets -->
    <link rel="stylesheet" href="../guest/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">
<?php include 'includes/header.php'; ?>

<h2>Messages & Notifications</h2>

<!-- Send Message -->
<div class="card">
    <h3>Send Message to Reception</h3>

    <form id="messageForm">
    <textarea
        name="message"
        id="messageInput"
        rows="4"
        placeholder="Type your message here..."
        required
        style="width:100%; padding:10px;"
    ></textarea>
    <br><br>
     <button type="button" id="sendBtn" class="btn btn-primary">
        Send Message
     </button>
    </form>
<div id="msgStatus"></div>

</div>

<!-- Message History -->
<div class="card">
    <h3>Message History</h3>

    <?php if (count($messages) > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $row): ?>
                <tr>
                    <td>
                        <?= $row['sender_role'] === 'guest'
                            ? 'You'
                            : ucfirst($row['sender_role']); ?>
                    </td>
                    <td><?= htmlspecialchars($row['message']); ?></td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <?php if ($row['is_read']): ?>
                            <span class="status-badge status-confirmed">Read</span>
                        <?php else: ?>
                            <span class="status-badge status-pending">Unread</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No messages yet.</p>
    <?php endif; ?>
</div>

</div>

<script src="../public/assets/script.js"></script>
</body>
</html>

