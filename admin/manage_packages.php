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
    <title>Manage Packages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Manage Packages</h2>

    <a href="add_package.php" class="btn btn-success mb-3">Add New Package</a>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Package Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM packages");
        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['package_name']; ?></td>
            <td><?= $row['description']; ?></td>
            <td>₹<?= $row['price']; ?></td>
            <td>
                <a href="delete_package.php?id=<?= $row['id']; ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this package?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
<?php
include('admin_footer.php');
?>