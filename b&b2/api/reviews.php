<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $booking_id = $_POST['booking_id'] ?? null;
    $rating = $_POST['rating'] ?? null;
    $comment = $_POST['comment'] ?? '';

    if (!$booking_id || !$rating || $rating < 1 || $rating > 5) {
        header("Location: ../public/dashboard_guest.php?error=review_invalid_data");
        exit;
    }

    try {
        $check_sql = $pdo->prepare("SELECT user_id FROM bookings WHERE booking_id = ? AND user_id = ?");
        $check_sql->execute([$booking_id, $user_id]);
        
        if ($check_sql->rowCount() > 0) {
            // Check for duplicate review
            $dup_check = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE booking_id = ?");
            $dup_check->execute([$booking_id]);
            if ($dup_check->fetchColumn() > 0) {
                header("Location: ../public/dashboard_guest.php?error=review_already_submitted");
                exit;
            }

            $insert_sql = "INSERT INTO reviews (booking_id, rating, comment) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($insert_sql);
            $stmt->execute([$booking_id, $rating, $comment]);
            
            header("Location: ../public/dashboard_guest.php?msg=review_submitted");
            exit;
        } else {
            header("Location: ../public/dashboard_guest.php?error=review_unauthorized");
            exit;
        }

    } catch (PDOException $e) {
        header("Location: ../public/dashboard_guest.php?error=review_database_fail");
        exit;
    }
}
?>
