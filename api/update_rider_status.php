<?php
session_start();
include '../config/db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['rider_id'])) {
    echo json_encode(['success' => false, 'message' => 'Rider not logged in']);
    exit;
}

$rider_id = $_SESSION['rider_id'];
$status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');

if (!in_array($status, ['available', 'busy', 'offline'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

$query = "UPDATE riders SET status = '$status' WHERE id = $rider_id";

if (mysqli_query($conn, $query)) {
    echo json_encode(['success' => true, 'message' => 'Status updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}

mysqli_close($conn);
?>
