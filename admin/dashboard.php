<?php
session_start();
include('../config/db.php');
include('admin_header.php');

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Admin Dashboard</h2>

    <ul class="list-group">
        <li class="list-group-item">
            Total Users:
            <?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users")); ?>
        </li>
        <li class="list-group-item">
            Total Packages:
            <?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM packages")); ?>
        </li>
      
         <li class="list-group-item">
            Total Bookings:
            <?php echo mysqli_num_rows(mysqli_query($conn,"SELECT * FROM bookings")); ?>
        </li>
    </ul>

    <a href="manage_packages.php" class="btn btn-primary mt-3">Manage Packages</a>
    
    <a href="view_bookings.php" class="btn btn-warning mt-3">View Bookings</a>
   
</div>
</body>
</html>
<?php include('admin_footer.php');?>