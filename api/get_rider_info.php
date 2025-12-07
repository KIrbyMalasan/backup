<?php
session_start();
include '../config/db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['rider_id'])) {
    echo json_encode(['success' => false, 'message' => 'Rider not logged in']);
    exit;
}

$rider_id = $_SESSION['rider_id'];
$query = "SELECT * FROM riders WHERE id = $rider_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $rider = mysqli_fetch_assoc($result);
    echo json_encode(['success' => true, 'rider' => $rider]);
} else {
    echo json_encode(['success' => false, 'message' => 'Rider not found']);
}

mysqli_close($conn);
?>
