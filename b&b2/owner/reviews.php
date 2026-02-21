<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php';
$owner_id = $_SESSION['user_id'];

$success = $error = "";

// Handle response to review
if (isset($_POST['respond'])) {
    $review_id = intval($_POST['review_id']);
    $response = trim($_POST['response']);

    if (empty($response)) {
        $error = "Response cannot be empty.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE reviews
            SET owner_response = ?, responded_at = NOW()
            WHERE review_id = ?
        ");
        if ($stmt->execute([$response, $review_id])) {
            $success = "Response submitted successfully.";
        } else {
            $error = "Failed to submit response.";
        }
    }
}

// Handle flag review
if (isset($_GET['flag'])) {
    $review_id = intval($_GET['flag']);
    $stmt = $pdo->prepare("UPDATE reviews SET flagged = 1 WHERE review_id = ?");
    if ($stmt->execute([$review_id])) {
        $success = "Review flagged for moderation.";
    }
}

// Fetch reviews for owner's rooms
$stmt = $pdo->prepare("
    SELECT 
        r.review_id,
        r.rating,
        r.comment,
        r.submitted_at,
        r.owner_response,
        r.flagged,
        u.name AS guest_name,
        rm.room_name
    FROM reviews r
    JOIN bookings b ON r.booking_id = b.booking_id
    JOIN rooms rm ON b.room_id = rm.room_id
    JOIN users u ON b.user_id = u.user_id
    WHERE rm.owner_id = ?
    ORDER BY r.submitted_at DESC
");
$stmt->execute([$owner_id]);
$reviews = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews & Feedback</title>

    <link rel="stylesheet" href="../owner/assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main">
    <?php include 'includes/header.php'; ?>

    <h2>Reviews & Feedback</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= $error; ?></div>
    <?php endif; ?>

    <div class="cards">
        <?php if ($reviews): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($review['room_name']); ?></h3>

                    <p>
                        <strong>Guest:</strong> <?= htmlspecialchars($review['guest_name']); ?><br>
                        <strong>Rating:</strong>
                        <?= str_repeat('⭐', (int)$review['rating']); ?>
                    </p>

                    <p><?= htmlspecialchars($review['comment']); ?></p>
                    <small>Posted on <?= $review['created_at']; ?></small>

                    <?php if ($review['owner_response']): ?>
                        <hr>
                        <p><strong>Your Response:</strong></p>
                        <p><?= htmlspecialchars($review['owner_response']); ?></p>
                    <?php else: ?>
                        <form method="post">
                            <input type="hidden" name="review_id" value="<?= $review['review_id']; ?>">
                            <textarea name="response" rows="2" placeholder="Write a response..." required></textarea>
                            <button type="submit" name="respond" class="btn btn-primary">
                                Respond
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if (!$review['flagged']): ?>
                        <a href="reviews.php?flag=<?= $review['review_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Flag this review as inappropriate?')">
                            Flag Review
                        </a>
                    <?php else: ?>
                        <span class="status-badge status-warning">Flagged</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No reviews received yet.</p>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>


<script src="../public/assets/script.js"></script>
</body>
</html>
