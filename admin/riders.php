<?php
include '../config/db_connection.php';
include '../config/session.php';

if (!isAdminLoggedIn()) {
    header("Location: ../public/admin_login.html");
    exit();
}

/* ============================
   ADD OR UPDATE RIDER
============================ */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // ADD NEW RIDER
    if ($_POST['action'] === 'add') {
        $name       = $conn->real_escape_string($_POST['name']);
        $phone      = $conn->real_escape_string($_POST['phone']);
        $email      = $conn->real_escape_string($_POST['email']);
        $bike_plate = $conn->real_escape_string($_POST['bike_plate']);

        $sql = "
            INSERT INTO riders (name, phone, email, bike_plate, status) 
            VALUES ('$name', '$phone', '$email', '$bike_plate', 'available')
        ";

        $conn->query($sql);
        header("Location: riders.php?msg=added");
        exit();
    }

    // UPDATE RIDER STATUS
    elseif ($_POST['action'] === 'update_status') {

        $rider_id = intval($_POST['rider_id']);
        $status = $conn->real_escape_string($_POST['status']);

        $sql = "UPDATE riders SET status='$status' WHERE id=$rider_id";
        $conn->query($sql);

        echo json_encode(['success' => true]);
        exit();
    }
}

/* ============================
   FETCH ALL RIDERS
============================ */

$riders = $conn->query("SELECT * FROM riders ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Riders - Pizza Shop</title>
    <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <h1 class="logo">Pizza Shop Admin</h1>
        <ul class="nav-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="riders.php" class="active">Riders</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <h2>Manage Riders</h2>

    <button class="btn btn-primary" onclick="openAddRiderModal()">Add New Rider</button>

    <table class="riders-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Bike Plate</th>
                <th>Status</th>
                <th>Deliveries</th>
                <th>Rating</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = $riders->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['bike_plate']; ?></td>

                <td>
                    <select class="status-select"
                        onchange="updateRiderStatus(<?php echo $row['id']; ?>, this.value)">
                        <option value="available" <?php echo ($row['status'] === 'available') ? 'selected' : ''; ?>>Available</option>
                        <option value="busy" <?php echo ($row['status'] === 'busy') ? 'selected' : ''; ?>>Busy</option>
                        <option value="offline" <?php echo ($row['status'] === 'offline') ? 'selected' : ''; ?>>Offline</option>
                    </select>
                </td>

                <td><?php echo $row['total_deliveries']; ?></td>
                <td><?php echo $row['rating'] ?? 'N/A'; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- ADD RIDER MODAL -->
<div id="riderModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeRiderModal()">&times;</span>
        <h2>Add Rider</h2>

        <form method="POST">
            <input type="hidden" name="action" value="add">
            <input type="text" name="name" placeholder="Rider Name" required>
            <input type="tel" name="phone" placeholder="Phone Number" required>
            <input type="email" name="email" placeholder="Email">
            <input type="text" name="bike_plate" placeholder="Bike Plate Number" required>
            <button type="submit" class="btn btn-primary">Add Rider</button>
        </form>
    </div>
</div>

<script src="../js/admin.js"></script>
</body>
</html>
