<?php
include '../config/db_connection.php';
include '../config/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isUserLoggedIn()) {
    $user_id = getCurrentUserID();
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Check if product exists in cart
    $check_sql = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        // Update existing cart item
        $cart = $check_result->fetch_assoc();
        $new_quantity = $cart['quantity'] + $quantity;
        $update_sql = "UPDATE cart SET quantity = $new_quantity WHERE user_id = $user_id AND product_id = $product_id";
        $conn->query($update_sql);
    } else {
        // Add new item to cart
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        $conn->query($insert_sql);
    }

    // Get updated cart count
    $count_sql = "SELECT COUNT(*) as cart_count FROM cart WHERE user_id = $user_id";
    $count_result = $conn->query($count_sql);
    $cart_count = $count_result->fetch_assoc()['cart_count'];

    echo json_encode(['success' => true, 'message' => 'Product added to cart', 'cart_count' => $cart_count]);
} else {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
}
?>
