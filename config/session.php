<?php
// Session Configuration
session_start();

// Function to check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Function to get current user ID
function getCurrentUserID() {
    return isUserLoggedIn() ? $_SESSION['user_id'] : null;
}

// Function to get current admin ID
function getCurrentAdminID() {
    return isAdminLoggedIn() ? $_SESSION['admin_id'] : null;
}
?>
