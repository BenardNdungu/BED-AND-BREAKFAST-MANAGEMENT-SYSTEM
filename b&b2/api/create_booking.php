<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $room_id = $_POST['room_id'];
    $check_in_str = $_POST['check_in'];
    $check_out_str = $_POST['check_out'];

    $check_in = strtotime($check_in_str);
    $check_out = strtotime($check_out_str);
    $today = strtotime(date('Y-m-d'));
    
    // DATE INTEGRITY AND FUTURE CHECK
    if ($check_in >= $check_out) {
        header("Location: ../public/book.php?room_id={$room_id}&error=invalid_dates");
        exit;
    }
    if ($check_in < $today) {
        header("Location: ../public/book.php?room_id={$room_id}&error=past_dates");
        exit;
    }

    // AVAILABILITY OVERLAP CHECK
    $overlap_sql = "
        SELECT COUNT(*) 
        FROM bookings 
        WHERE room_id = ? 
        AND status IN ('pending', 'confirmed') 
        AND (
            (check_in < ? AND check_out > ?) OR 
            (? BETWEEN check_in AND check_out)
        )
    ";
    
    $stmt_overlap = $pdo->prepare($overlap_sql);
    $stmt_overlap->execute([$room_id, $check_out_str, $check_in_str, $check_in_str]);
    $overlap_count = $stmt_overlap->fetchColumn();

    if ($overlap_count > 0) {
        header("Location: ../public/book.php?room_id={$room_id}&error=unavailable");
        exit;
    }

    // PRICE CALCULATION AND BOOKING INSERT
    $stmt = $pdo->prepare("SELECT price_per_night FROM rooms WHERE room_id = ?");
    $stmt->execute([$room_id]);
    $price = $stmt->fetchColumn();

    $days = ($check_out - $check_in) / (60 * 60 * 24);
    $total = $days * $price;
    
    $sql = "INSERT INTO bookings (user_id, room_id, check_in, check_out, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$user_id, $room_id, $check_in_str, $check_out_str, $total])) {
        $new_booking_id = $pdo->lastInsertId();
        
        header("Location: ../public/checkout.php?booking_id={$new_booking_id}&amount={$total}");
        exit;
    } else {
        header("Location: ../public/book.php?room_id={$room_id}&error=db_insert_failed");
        exit;
    }

} else {
    header("Location: ../public/index.php");
    exit;
}
?>
