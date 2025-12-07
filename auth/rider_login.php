<?php
session_start();
include '../config/db_connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$password = mysqli_real_escape_string($conn, $_POST['password'] ?? '');

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email and password required']);
    exit;
}

$query = "SELECT * FROM riders WHERE email = '$email'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    exit;
}

$rider = mysqli_fetch_assoc($result);

if (!password_verify($password, $rider['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    exit;
}

$_SESSION['rider_id'] = $rider['id'];
$_SESSION['rider_name'] = $rider['name'];
$_SESSION['rider_type'] = 'rider';

echo json_encode([
    'success' => true,
    'message' => 'Login successful',
    'rider_id' => $rider['id'],
    'name' => $rider['name']
]);

mysqli_close($conn);
?>
