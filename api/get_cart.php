<?php
include '../config/db_connection.php';
include '../config/session.php';

if (isUserLoggedIn()) {
    $user_id = getCurrentUserID();
    
    $sql = "SELECT c.id, c.product_id, c.quantity, p.name, p.price, p.image_url 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = $user_id";
    
    $result = $conn->query($sql);
    $cart_items = [];
    $total = 0;

    while ($row = $result->fetch_assoc()) {
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
        $cart_items[] = array_merge($row, ['subtotal' => $subtotal]);
    }

    echo json_encode(['items' => $cart_items, 'total' => $total]);
} else {
    echo json_encode(['items' => [], 'total' => 0]);
}
?>
