<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT * FROM bookings 
    WHERE user_id='$user_id'
    ORDER BY id DESC
");
?>

<?php include('header.php'); ?>

<div class="container mt-4">
    <h2>My Bookings</h2>

    <table class="table table-striped mt-3">
        <tr>
            <th>Package</th>
            <th>Travel Date</th>
            <th>Persons</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['package_name'] ?></td>
            <td><?= $row['travel_date'] ?></td>
            <td><?= $row['persons'] ?></td>
            <td>
                <span class="badge 
                <?= $row['status']=='Approved'?'bg-success':($row['status']=='Rejected'?'bg-danger':'bg-warning') ?>">
                <?= $row['status'] ?>
                </span>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include('footer.php'); ?>
