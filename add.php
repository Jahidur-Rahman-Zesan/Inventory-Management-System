<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
?>
<?php
include 'db.php';
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    // This command: Inserts if new, Updates quantity if name already exists
    $sql = "INSERT INTO products (name, quantity, price) 
            VALUES ('$name', '$qty', '$price') 
            ON DUPLICATE KEY UPDATE quantity = quantity + $qty, price = $price";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Add New Product</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Product Name" class="form-control mb-2" required>
        <input type="number" name="qty" placeholder="Quantity" class="form-control mb-2" required>
        <input type="number" step="0.01" name="price" placeholder="Price" class="form-control mb-2" required>
        <button type="submit" name="submit" class="btn btn-primary">Save Product</button>
    </form>
</body>
</html>