<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Enquiries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>User Enquiries</h2>

    <a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['user_name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['message']; ?></td>
            <td><?= $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
