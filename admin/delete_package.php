<?php
include('../config/db.php');
include('admin_header.php');
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM packages WHERE id='$id'");
header("Location: manage_packages.php");
?>
<?php include('admin_footer.php');?>
