<?php
include '../config/db_connection.php';
include '../config/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isUserLoggedIn()) {
    $user_id = getCurrentUserID();
    $cart_id = intval($_POST['cart_id']);

    $sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
    }
}
?>
