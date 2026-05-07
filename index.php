<?php
session_start();
include 'db.php';

// 1. SECURITY CHECK: If the user is not logged in, send them to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. DATA FETCH: Get the name of the person logged in
$user_id = $_SESSION['user_id'];
$user_result = mysqli_query($conn, "SELECT username FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light border rounded">
        <div>
            <h2 class="mb-0">Inventory System</h2>
            <p class="text-muted mb-0">Logged in as: <strong><?php echo $user_data['username']; ?></strong></p>
        </div>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between mb-3">
            <h4>Product List</h4>
            <a href="add.php" class="btn btn-success">+ Add New Product</a>
        </div>

        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['quantity']}</td>
                        <td>\${$row['price']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>