<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../config/db.php');

/* Package validation */
if (!isset($_GET['package'])) {
    header("Location: packages.php");
    exit();
}
$package = $_GET['package'];

/* Login check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* ================= SAVE BOOKING ================= */
if (isset($_POST['submit'])) {

    $user_id   = $_SESSION['user_id'];
    $name      = trim($_POST['name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $travel_dt = $_POST['travel_date'];
    $persons   = (int)$_POST['persons'];
    $location  = trim($_POST['location']);
    $message   = trim($_POST['message']);

    /* ---- SERVER SIDE VALIDATION ---- */
    if (
        empty($name) || empty($email) || empty($phone) ||
        empty($travel_dt) || empty($location)
    ) {
        $error = "❌ All required fields must be filled.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Invalid email address.";
    }
    elseif (!preg_match("/^[a-zA-Z ]{3,}$/", $name)) {
    $error = "❌ Name must contain only letters and spaces (min 3 characters).";}
    
    elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "❌ Phone number must be 10 digits.";
    } elseif ($persons < 1) {
        $error = "❌ Number of persons must be at least 1.";
    } elseif ($travel_dt < date('Y-m-d')) {
        $error = "❌ Travel date cannot be in the past.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO bookings 
            (user_id, package_name, name, email, phone, travel_date, persons, pickup_location, message)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isssssiss",
            $user_id,
            $package,
            $name,
            $email,
            $phone,
            $travel_dt,
            $persons,
            $location,
            $message
        );

        if ($stmt->execute()) {
            $success = "🎉 Booking confirmed successfully!";
        } else {
            $error = "❌ Booking failed. Please try again.";
        }
    }
}
?>

<?php include('header.php'); ?>

<main class="flex-fill">
<div class="container mt-5 mb-5">
    <h2 class="mb-4">Book Your Travel Package</h2>

    <?php if (isset($success)) { ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validateBooking();">

        <label>Selected Package</label>
        <input type="text" class="form-control mb-3"
               value="<?= htmlspecialchars($package); ?>" readonly>

        <label>Full Name</label>
        <input type="text" name="name" id="name" class="form-control mb-3" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email" class="form-control mb-3" required>

        <label>Mobile Number</label>
        <input type="text" name="phone" id="phone" class="form-control mb-3" required>

        <label>Travel Date</label>
        <input type="date" name="travel_date" id="travel_date" class="form-control mb-3" required>

        <label>Number of Persons</label>
        <input type="number" name="persons" id="persons" min="1" class="form-control mb-3" required>

        <label>Pickup Location</label>
        <input type="text" name="location" id="location" class="form-control mb-3" required>

        <label>Special Requests</label>
        <textarea name="message" class="form-control mb-3" rows="3"></textarea>

        <button type="submit" name="submit" class="btn btn-success">
            Confirm Booking
        </button>

    </form>
</div>
</main>

<!-- CLIENT SIDE VALIDATION -->
<script>
function validateBooking() {
    const phone = document.getElementById("phone").value;
    const date  = document.getElementById("travel_date").value;
    const today = new Date().toISOString().split('T')[0];

    if (!/^\d{10}$/.test(phone)) {
        alert("Phone number must be 10 digits");
        return false;
    }

    if (date < today) {
        alert("Travel date cannot be in the past");
        return false;
    }

    return true;
}
</script>

<?php include('footer.php'); ?>
