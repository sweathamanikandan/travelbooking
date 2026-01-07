<?php

include('../config/db.php');
include('header.php');

if (!isset($_GET['id'])) {
    header("Location: packages.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM packages WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<div class='container mt-5'><h3>Package not found</h3></div>";
    include('footer.php');
    exit();
}
?>

<div class="container mt-5">
    <h2><?= htmlspecialchars($row['package_name']); ?></h2>

    <p><strong>Price:</strong> ₹<?= $row['price']; ?></p>

    <p><strong>Description:</strong></p>
    <p><?= nl2br(htmlspecialchars($row['description'])); ?></p>

    <!-- LOGIN PROTECTED BOOK NOW -->
    <?php if (isset($_SESSION['user'])) { ?>
        <a href="enquire.php?package=<?= urlencode($row['package_name']); ?>" 
           class="btn btn-success">
           Book Now
        </a>
    <?php } else { ?>
        <a href="login.php" 
           class="btn btn-warning"
           onclick="return confirm('Please login to book this package');">
           Login to Book
        </a>
    <?php } ?>

    <a href="packages.php" class="btn btn-secondary ms-2">Back</a>
</div>

<?php include('footer.php'); ?>
