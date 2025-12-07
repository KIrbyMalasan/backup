<?php
include '../config/db_connection.php';
include '../config/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isUserLoggedIn()) {
    $user_id = getCurrentUserID();
    $address = $conn->real_escape_string($_POST['address']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $delivery_fee = floatval($_POST['delivery_fee']);
    $notes = $conn->real_escape_string($_POST['notes']);

    // Get cart items
    $cart_sql = "SELECT c.product_id, c.quantity, p.price FROM cart c 
                 JOIN products p ON c.product_id = p.id 
                 WHERE c.user_id = $user_id";
    $cart_result = $conn->query($cart_sql);

    if ($cart_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        exit();
    }

    // Calculate total
    $total_amount = 0;
    $cart_items = [];
    while ($row = $cart_result->fetch_assoc()) {
        $subtotal = $row['price'] * $row['quantity'];
        $total_amount += $subtotal;
        $cart_items[] = $row;
    }
    $total_amount += $delivery_fee;

    // Create order
    $order_sql = "INSERT INTO orders (user_id, address, payment_method, delivery_fee, total_amount, notes, status) 
                  VALUES ($user_id, '$address', '$payment_method', $delivery_fee, $total_amount, '$notes', 'pending')";
    
    if ($conn->query($order_sql)) {
        $order_id = $conn->insert_id;

        // Add order items
        foreach ($cart_items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            
            $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES ($order_id, $product_id, $quantity, $price)";
            $conn->query($item_sql);

            // Update product inventory
            $inventory_sql = "UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id";
            $conn->query($inventory_sql);
        }

        // Create delivery tracking
        $tracking_sql = "INSERT INTO delivery_tracking (order_id) VALUES ($order_id)";
        $conn->query($tracking_sql);

        // Clear cart
        $clear_sql = "DELETE FROM cart WHERE user_id = $user_id";
        $conn->query($clear_sql);

        echo json_encode(['success' => true, 'message' => 'Order placed successfully!', 'order_id' => $order_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to place order: ' . $conn->error]);
    }
}
?>
