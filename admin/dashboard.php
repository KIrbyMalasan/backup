<?php
include '../config/db_connection.php';
include '../config/session.php';

if (!isAdminLoggedIn()) {
    header("Location: ../public/admin_login.html");
    exit();
}

/* ========================
   FETCH DASHBOARD COUNTS
   ======================== */

// Total Orders
$orders_sql = "SELECT COUNT(*) AS total_orders FROM orders";
$orders_result = $conn->query($orders_sql);
$total_orders = $orders_result->fetch_assoc()['total_orders'];

/* ========================
   TOTAL REVENUE (100% FIXED)
   - Case insensitive
   - Handles NULL values
   - Works even if status has spaces/casing variations
   ======================== */

$revenue_sql = "
    SELECT COALESCE(SUM(
        CASE 
            WHEN LOWER(TRIM(status)) = 'delivered' THEN COALESCE(total_amount, 0)
            ELSE 0
        END
    ), 0) AS total_revenue
    FROM orders
";

$revenue_result = $conn->query($revenue_sql);
$revenue_row = $revenue_result->fetch_assoc();
$total_revenue = $revenue_row['total_revenue'];

// Pending Orders
$pending_sql = "SELECT COUNT(*) AS pending_orders FROM orders WHERE LOWER(TRIM(status)) = 'pending'";
$pending_result = $conn->query($pending_sql);
$pending_orders = $pending_result->fetch_assoc()['pending_orders'];

// Total Riders
$riders_sql = "SELECT COUNT(*) AS total_riders FROM riders";
$riders_result = $conn->query($riders_sql);
$total_riders = $riders_result->fetch_assoc()['total_riders'];

/* ========================
   RECENT ORDERS
   ======================== */

$recent_sql = "SELECT o.id, o.order_date, o.status, o.total_amount, u.name, u.phone 
               FROM orders o 
               JOIN users u ON o.user_id = u.id 
               ORDER BY o.order_date DESC 
               LIMIT 10";
$recent_result = $conn->query($recent_sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pizza Shop</title>
    <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">Pizza Shop Admin</h1>
            <ul class="nav-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="riders.php">Riders</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Dashboard</h2>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Orders</h3>
                <p class="stat-value"><?php echo $total_orders; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <p class="stat-value">₱<?php echo number_format($total_revenue, 2); ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Orders</h3>
                <p class="stat-value"><?php echo $pending_orders; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Riders</h3>
                <p class="stat-value"><?php echo $total_riders; ?></p>
            </div>
        </div>

        <h3>Recent Orders</h3>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $recent_result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                    <td><span class="badge badge-<?php echo strtolower($row['status']); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span></td>
                    <td><?php echo date('M d, Y', strtotime($row['order_date'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
