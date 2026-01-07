<?php
include('../config/db.php');
include('header.php');
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Our Travel Packages</h2>

    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM packages");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-4">
                <div class="card mb-4 shadow">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= htmlspecialchars($row['package_name']); ?>
                        </h5>

                        <p class="card-text">
                            <?= substr(htmlspecialchars($row['description']), 0, 80); ?>...
                        </p>

                        <p>
                            <strong>Price:</strong> ₹<?= $row['price']; ?>
                        </p>

                        <!-- View Details Button -->

                        <a href="book.php?package=<?= urlencode($row['package_name']); ?>"
   class="btn btn-primary">
   Book Now
</a>

                       
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include('footer.php'); ?>
