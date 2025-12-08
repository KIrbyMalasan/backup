<?php
include '../../config/db_connection.php';
include '../../config/session.php';

header("Content-Type: application/json");

if (!isAdminLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

if (!isset($_POST['order_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing order ID']);
    exit();
}

$order_id = intval($_POST['order_id']);
$rider_id = $_POST['rider_id'] === "" ? null : intval($_POST['rider_id']);

if ($rider_id === null) {
    // Remove rider assignment
    $sql = "UPDATE orders SET assigned_rider = NULL WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
} else {
    // Assign new rider
    $sql = "UPDATE orders SET assigned_rider = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $rider_id, $order_id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Rider assigned successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
}
?>
