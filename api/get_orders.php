<?php
include '../config/db_connection.php';
include '../config/session.php';

if (isUserLoggedIn()) {
    $user_id = getCurrentUserID();
    
    $sql = "SELECT o.id, o.order_date, o.status, o.total_amount, o.delivery_fee, o.address 
            FROM orders o 
            WHERE o.user_id = $user_id 
            ORDER BY o.order_date DESC";
    
    $result = $conn->query($sql);
    $orders = [];

    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    echo json_encode(['orders' => $orders]);
}
?>
