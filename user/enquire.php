

<?php include('header.php'); ?>

<div class="container mt-5">
    <h2>Book Package</h2>

    <form method="POST">
        <label>Package</label>
        <input type="text" name="package" class="form-control mb-3"
               value="<?= htmlspecialchars($package); ?>" readonly>

        <label>Your Name</label>
        <input type="text" name="name" class="form-control mb-3" required>

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <label>Message</label>
        <textarea name="message" class="form-control mb-3" required></textarea>

        <button type="submit" name="submit" class="btn btn-success">
            Confirm Booking
        </button>
    </form>
</div>

<?php include('footer.php'); ?>
