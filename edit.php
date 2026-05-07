<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// 1. Fetch current data
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);
}

// 2. Handle Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    $sql = "UPDATE products SET name='$name', quantity='$qty', price='$price' WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Edit Product</h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        
        <label>Product Name</label>
        <input type="text" name="name" value="<?php echo $product['name']; ?>" class="form-control mb-2" required>
        
        <label>Quantity</label>
        <input type="number" name="qty" value="<?php echo $product['quantity']; ?>" class="form-control mb-2" required>
        
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" class="form-control mb-2" required>
        
        <button type="submit" name="update" class="btn btn-warning">Update Product</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>