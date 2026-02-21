<?php
session_start();
header('Content-Type: application/json');
include '../../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id']) || empty($data['message'])) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];
$message = trim($data['message']);

$stmt = $pdo->prepare("
    INSERT INTO messages (sender_role, sender_id, receiver_role, receiver_id, message, is_read, created_at)
    VALUES ('guest', ?, 'admin', 1, ?, 0, NOW())
");
$success = $stmt->execute([$user_id, $message]);

echo json_encode(['success' => $success]);
