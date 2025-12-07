<?php
include '../config/db_connection.php';
include '../config/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdminLoggedIn()) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "UPDATE orders SET status='$status' WHERE id=$order_id";
    
    if ($conn->query($sql)) {
        // If status is out_for_delivery, assign a rider
        if ($status === 'out_for_delivery') {
            $assign_sql = "SELECT id FROM riders WHERE status = 'available' LIMIT 1";
            $assign_result = $conn->query($assign_sql);
            
            if ($assign_result->num_rows > 0) {
                $rider = $assign_result->fetch_assoc();
                $rider_id = $rider['id'];
                
                $update_tracking = "UPDATE delivery_tracking SET rider_id=$rider_id WHERE order_id=$order_id";
                $conn->query($update_tracking);
                
                $update_rider = "UPDATE riders SET status='busy', current_order_id=$order_id WHERE id=$rider_id";
                $conn->query($update_rider);
            }
        }
        
        echo json_encode(['success' => true, 'message' => 'Order status updated']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
}
?>
