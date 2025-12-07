<?php
session_start();
include '../config/db_connection.php';

header('Content-Type: application/json');

if (!isset($_POST['order_id'])) {
    echo json_encode(['success' => false, 'message' => 'Order ID required']);
    exit;
}

$order_id = (int)$_POST['order_id'];

// Get order details
$orderQuery = "SELECT o.*, u.name as customer_name, u.phone, u.address as default_address 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.id = $order_id";
$orderResult = mysqli_query($conn, $orderQuery);

if (!$orderResult || mysqli_num_rows($orderResult) == 0) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

$order = mysqli_fetch_assoc($orderResult);

// Get delivery tracking info
$trackingQuery = "SELECT dt.*, r.name as rider_name, r.phone as rider_phone, r.bike_plate 
                 FROM delivery_tracking dt 
                 LEFT JOIN riders r ON dt.rider_id = r.id 
                 WHERE dt.order_id = $order_id";
$trackingResult = mysqli_query($conn, $trackingQuery);
$tracking = mysqli_fetch_assoc($trackingResult);

// Get order items
$itemsQuery = "SELECT oi.*, p.name FROM order_items oi 
              JOIN products p ON oi.product_id = p.id 
              WHERE oi.order_id = $order_id";
$itemsResult = mysqli_query($conn, $itemsQuery);
$items = [];
while ($item = mysqli_fetch_assoc($itemsResult)) {
    $items[] = $item;
}

// FIXED TIMELINE
$status = strtolower(trim($order['status']));

$response = [
    'success' => true,
    'order' => $order,
    'tracking' => $tracking,
    'items' => $items,
    'status_timeline' => [
        'pending' => ($status === 'pending'),
        'confirmed' => ($status === 'confirmed'),
        'preparing' => ($status === 'preparing'),
        'ready' => ($status === 'ready'),
        'out_for_delivery' => ($status === 'out_for_delivery'),
        'delivered' => ($status === 'delivered')
    ]
];

echo json_encode($response);
mysqli_close($conn);
?>
