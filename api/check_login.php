<?php
include '../config/session.php';

$logged_in = isUserLoggedIn();
$user_name = $logged_in ? $_SESSION['user_name'] : '';

echo json_encode([
    'logged_in' => $logged_in,
    'user_name' => $user_name
]);
?>
