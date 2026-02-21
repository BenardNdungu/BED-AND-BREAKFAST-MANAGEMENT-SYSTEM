<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$user_id = $_SESSION['user_id'];

$guest_id = isset($_GET['guest_id']) ? intval($_GET['guest_id']) : 0;
$success = $error = "";

// Handle sending a new message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $message = trim($_POST['message']);
    if (empty($message)) {
        $error = "Message cannot be empty.";
    } elseif ($guest_id > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO messages (sender_id, receiver_id, message, sender_role, created_at)
            VALUES (?, ?, ?, 'owner', NOW())
        ");
        if ($stmt->execute([$user_id, $guest_id, $message])) {
            $success = "Message sent successfully.";
        } else {
            $error = "Failed to send message.";
        }
    }
}

// Fetch messages with this guest
$messages = [];
if ($guest_id > 0) {
    $stmt = $pdo->prepare("
        SELECT sender_role, message, created_at
        FROM messages
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
        ORDER BY created_at ASC
    ");
    $stmt->execute([$user_id, $guest_id, $guest_id, $user_id]);
    $messages = $stmt->fetchAll();
}

// Fetch all guests for messaging
$guestStmt = $pdo->prepare("
    SELECT DISTINCT u.user_id, u.name
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    JOIN users u ON b.user_id = u.user_id
    WHERE r.owner_id = ?
    ORDER BY u.name ASC
");
$guestStmt->execute([$user_id]);
$guests = $guestStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages & Notifications</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Messages & Notifications</h2>

    <div class="cards">

        <!-- Select Guest -->
        <div class="card">
            <h3>Select Guest</h3>
            <form method="get">
                <select name="guest_id" onchange="this.form.submit()">
                    <option value="">-- Choose Guest --</option>
                    <?php foreach ($guests as $g): ?>
                        <option value="<?= $g['user_id']; ?>" <?= $g['user_id'] == $guest_id ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($g['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <!-- Conversation -->
        <?php if ($guest_id > 0): ?>
            <div class="card">
                <h3>Conversation</h3>

                <?php if ($messages): ?>
                    <div class="messages-container">
                        <?php foreach ($messages as $msg): ?>
                            <div class="message <?= $msg['sender_role'] === 'owner' ? 'sent' : 'received'; ?>">
                                <p><?= htmlspecialchars($msg['message']); ?></p>
                                <small><?= $msg['created_at']; ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>No messages yet.</p>
                <?php endif; ?>

                <!-- Send New Message -->
                <form method="post" class="send-message-form">
                    <textarea name="message" rows="2" placeholder="Type your message..." required></textarea>
                    <button type="submit" name="send_message" class="btn btn-primary">Send</button>
                </form>

                <?php if ($success): ?>
                    <div class="alert success"><?= $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert error"><?= $error; ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="../public/assets/script.js"></script>
</body>
</html>
