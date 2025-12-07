<?php
include '../config/db_connection.php';

$sql = "SELECT id, name, description, price, category, image_url, quantity FROM products WHERE quantity > 0";
$result = $conn->query($sql);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>
