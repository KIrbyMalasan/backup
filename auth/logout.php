<?php
session_start();

// Clear all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to index.html in public folder
header("Location: /pizza_shop_db/public/index.html");
exit();
?>
