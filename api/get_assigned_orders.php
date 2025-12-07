<?php
session_start();
include '../config/db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['rider_id'])) {
    echo json_encode(['success' => false, 'message' => 'Rider not logged in']);
    exit;
}

$rider_id = $_SESSION['rider_id'];

$query = "SELECT o.*, u.name as customer_name, u.phone, dt.rider_id
          FROM orders o
          JOIN users u ON o.user_id = u.id
          LEFT JOIN delivery_tracking dt ON o.id = dt.order_id
          WHERE dt.rider_id = $rider_id AND o.status IN ('ready', 'out_for_delivery')
          ORDER BY o.order_date ASC";

$result = mysqli_query($conn, $query);
$orders = [];

if ($result) {
    while ($order = mysqli_fetch_assoc($result)) {
        $orders[] = $order;
    }
}

echo json_encode(['success' => true, 'orders' => $orders]);

mysqli_close($conn);
?>
