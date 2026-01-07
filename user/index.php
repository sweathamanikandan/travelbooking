<?php include('../config/db.php'); ?>
<?php include('header.php'); ?>
<div class="container mt-5">
    <h1 class="text-center">Welcome to Travel Management</h1>
    <p class="text-center">Plan your trips easily with us</p>

    <div class="row mt-4">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM packages");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5><?= $row['package_name'] ?></h5>
                    <p><?= $row['description'] ?></p>
                    <p><b>₹<?= $row['price'] ?></b></p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php include('footer.php'); ?>
