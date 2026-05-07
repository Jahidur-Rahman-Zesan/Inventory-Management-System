<?php
include 'db.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    // This hashes the password correctly for the database
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="col-md-4 offset-md-4">
        <h3 class="text-center">Create Account</h3>
        <form method="POST">
            <input type="text" name="username" placeholder="Choose Username" class="form-control mb-2" required>
            <input type="password" name="password" placeholder="Choose Password" class="form-control mb-2" required>
            <button type="submit" name="register" class="btn btn-success w-100">Register</button>
        </form>
    </div>
</body>
</html>