<?php
include '../config/db_connection.php';
include '../config/session.php';

if (!isAdminLoggedIn()) {
    header("Location: ../public/admin_login.html");
    exit();
}

$orders = $conn->query("SELECT o.*, u.name, u.phone, u.address as user_address 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Pizza Shop</title>
    <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">Pizza Shop Admin</h1>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="orders.php" class="active">Orders</a></li>
                <li><a href="riders.php">Riders</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Manage Orders</h2>

        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                    <td>
                        <select class="status-select" onchange="updateOrderStatus(<?php echo $row['id']; ?>, this.value)">
                            <option value="pending" <?php echo ($row['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo ($row['status'] === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="preparing" <?php echo ($row['status'] === 'preparing') ? 'selected' : ''; ?>>Preparing</option>
                            <option value="ready" <?php echo ($row['status'] === 'ready') ? 'selected' : ''; ?>>Ready</option>
                            <option value="out_for_delivery" <?php echo ($row['status'] === 'out_for_delivery') ? 'selected' : ''; ?>>Out for Delivery</option>
                            <option value="delivered" <?php echo ($row['status'] === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                        </select>
                    </td>
                    <td><?php echo date('M d, Y H:i', strtotime($row['order_date'])); ?></td>
                    <td>
                        <button class="btn btn-small btn-info" onclick="viewOrder(<?php echo $row['id']; ?>)">View</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="../js/admin.js"></script>
</body>
</html>
