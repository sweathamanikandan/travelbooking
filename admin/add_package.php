<?php
session_start();
include('../config/db.php');
include('admin_header.php');
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];

    mysqli_query($conn, "INSERT INTO packages(package_name, description, price)
    VALUES('$name','$desc','$price')");

    echo "<script>alert('Package Added'); window.location='manage_packages.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Package</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add Package</h2>

    <form method="POST">
        <input type="text" name="name" class="form-control mb-3" placeholder="Package Name" required>
        <textarea name="desc" class="form-control mb-3" placeholder="Description" required></textarea>
        <input type="number" name="price" class="form-control mb-3" placeholder="Price" required>
        <button name="add" class="btn btn-success">Add</button>
        <a href="manage_packages.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
<?php include('admin_footer.php');?>