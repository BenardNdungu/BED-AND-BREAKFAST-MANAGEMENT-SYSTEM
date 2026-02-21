<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $booking_id = $_POST['booking_id'] ?? null;
    $amount = $_POST['amount'] ?? null;
    
    if (!$booking_id || !$amount) {
        header("Location: ../public/dashboard_guest.php?error=payment_missing_data");
        exit;
    }

    $payment_successful = true; // MOCK SUCCESS

    if ($payment_successful) {
        try {
            // 1. Record the Payment
            $sql_payment = "INSERT INTO payments (booking_id, amount, payment_method, payment_status) 
                            VALUES (?, ?, 'Credit Card', 'completed')";
            $stmt_payment = $pdo->prepare($sql_payment);
            $stmt_payment->execute([$booking_id, $amount]);

            // 2. Update the Booking Status
            $sql_booking = "UPDATE bookings SET status = 'confirmed' WHERE booking_id = ?";
            $stmt_booking = $pdo->prepare($sql_booking);
            $stmt_booking->execute([$booking_id]);

            header("Location: ../public/dashboard_guest.php?msg=payment_confirmed");
            exit;

        } catch (PDOException $e) {
            header("Location: ../public/dashboard_guest.php?error=payment_database_fail");
            exit;
        }
    } else {
        header("Location: ../public/dashboard_guest.php?error=payment_failed");
        exit;
    }
}
?>
