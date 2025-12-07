<?php
function calculateDeliveryFee($distance) {
    // Base fee: 50 PHP
    $base_fee = 50;
    
    // Additional fee per km: 10 PHP
    $per_km = 10;
    
    if ($distance <= 1) {
        return $base_fee;
    } else {
        return $base_fee + (($distance - 1) * $per_km);
    }
}

// Simplified calculation - use fixed fee for demo
$distance = isset($_POST['distance']) ? floatval($_POST['distance']) : 2;
$fee = calculateDeliveryFee($distance);

echo json_encode(['delivery_fee' => $fee]);
?>
