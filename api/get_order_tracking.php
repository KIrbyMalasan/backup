<?php
include '../config/db_connection.php';
include '../config/session.php';

if (isUserLoggedIn() && isset($_GET['order_id'])) {
    $user_id = getCurrentUserID();
    $order_id = intval($_GET['order_id']);

    // Verify order belongs to user
    $verify_sql = "SELECT id FROM orders WHERE id = $order_id AND user_id = $user_id";
    $verify_result = $conn->query($verify_sql);

    if ($verify_result->num_rows > 0) {
        $sql = "SELECT dt.*, r.name as rider_name, r.phone as rider_phone, r.bike_plate, o.status 
                FROM delivery_tracking dt 
                LEFT JOIN riders r ON dt.rider_id = r.id 
                JOIN orders o ON dt.order_id = o.id 
                WHERE dt.order_id = $order_id";
        
        $result = $conn->query($sql);
        $tracking = $result->fetch_assoc();

        echo json_encode(['success' => true, 'tracking' => $tracking]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }
}
?>
