<?php
include '../config/db_connection.php';
include '../config/session.php';

if (!isAdminLoggedIn()) {
    header("Location: ../public/admin_login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $name = $conn->real_escape_string($_POST['name']);
            $description = $conn->real_escape_string($_POST['description']);
            $price = floatval($_POST['price']);
            $category = $conn->real_escape_string($_POST['category']);
            $quantity = intval($_POST['quantity']);

            $sql = "INSERT INTO products (name, description, price, category, quantity) 
                   VALUES ('$name', '$description', $price, '$category', $quantity)";
            $conn->query($sql);
            header("Location: products.php?msg=added");
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['product_id']);
            $name = $conn->real_escape_string($_POST['name']);
            $description = $conn->real_escape_string($_POST['description']);
            $price = floatval($_POST['price']);
            $category = $conn->real_escape_string($_POST['category']);
            $quantity = intval($_POST['quantity']);

            $sql = "UPDATE products SET name='$name', description='$description', price=$price, 
                   category='$category', quantity=$quantity WHERE id=$id";
            $conn->query($sql);
            header("Location: products.php?msg=updated");
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['product_id']);
            $sql = "DELETE FROM products WHERE id=$id";
            $conn->query($sql);
            header("Location: products.php?msg=deleted");
        }
    }
}

$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Pizza Shop</title>
    <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">Pizza Shop Admin</h1>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php" class="active">Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="riders.php">Riders</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Manage Products</h2>

        <button class="btn btn-primary" onclick="openAddModal()">Add New Product</button>

        <table class="products-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td>₱<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>
                        <button class="btn btn-small btn-warning" onclick="editProduct(<?php echo $row['id']; ?>)">Edit</button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn btn-small btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Add/Edit Product</h2>
            <form id="productForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="product_id" id="productId">
                
                <input type="text" name="name" id="name" placeholder="Product Name" required>
                <textarea name="description" id="description" placeholder="Description"></textarea>
                <input type="number" step="0.01" name="price" id="price" placeholder="Price" required>
                <select name="category" id="category" required>
                    <option value="">Select Category</option>
                    <option value="Meat">Meat</option>
                    <option value="Vegetarian">Vegetarian</option>
                    <option value="Premium">Premium</option>
                </select>
                <input type="number" name="quantity" id="quantity" placeholder="Quantity" required>
                
                <button type="submit" class="btn btn-primary">Save Product</button>
            </form>
        </div>
    </div>

    <script src="../js/admin.js"></script>
</body>
</html>
