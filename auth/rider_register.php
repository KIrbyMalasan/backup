<?php
header('Content-Type: application/json');
include '../config/db.php';  // Ensure this file sets $conn correctly

$response = ["success" => false, "message" => ""];

// Check required fields
$required = ['name','email','phone','bike_plate','password','confirm_password'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        $response["message"] = "All fields are required.";
        echo json_encode($response);
        exit;
    }
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$bike_plate = trim($_POST['bike_plate']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);

// Password match check
if ($password !== $confirm_password) {
    $response["message"] = "Passwords do not match.";
    echo json_encode($response);
    exit;
}

// Check email duplicate
$check_email = $conn->prepare("SELECT id FROM riders WHERE email = ?");
if (!$check_email) {
    $response["message"] = "SQL Error (check email): " . $conn->error;
    echo json_encode($response);
    exit;
}

$check_email->bind_param("s", $email);
$check_email->execute();
$check_email->store_result();

if ($check_email->num_rows > 0) {
    $response["message"] = "Email already registered.";
    echo json_encode($response);
    exit;
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert rider
$stmt = $conn->prepare("
    INSERT INTO riders (name, email, phone, bike_plate, password) 
    VALUES (?, ?, ?, ?, ?)
");

if (!$stmt) {
    $response["message"] = "SQL Error (insert): " . $conn->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param("sssss", $name, $email, $phone, $bike_plate, $hashed_password);

if ($stmt->execute()) {
    $response["success"] = true;
    $response["message"] = "Rider registered successfully!";
} else {
    $response["message"] = "Database error: " . $stmt->error;
}

echo json_encode($response);
?>
