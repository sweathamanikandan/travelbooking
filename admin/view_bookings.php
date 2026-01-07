<?php
session_start();
include('../config/db.php');
include('admin_header.php');

/* ================= ADMIN PROTECTION ================= */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* ================= APPROVE / CANCEL ================= */
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        mysqli_query($conn, "UPDATE bookings SET status='Approved' WHERE id=$id");
    }

    if ($action === 'cancel') {
        mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE id=$id");
    }

    header("Location: view_bookings.php");
    exit();
}

/* ================= FETCH BOOKINGS ================= */
$result = mysqli_query($conn, "SELECT * FROM bookings ORDER BY booking_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Trip Bookings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>✈️ Trip Bookings</h2>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">⬅ Back to Dashboard</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Package</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['package_name']); ?></td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['message']); ?></td>
                        <td><?= $row['booking_date']; ?></td>

                        <!-- STATUS -->
                        <td>
                            <?php
                            if ($row['status'] === 'Approved') {
                                echo '<span class="badge bg-success">Approved</span>';
                            } elseif ($row['status'] === 'Cancelled') {
                                echo '<span class="badge bg-danger">Cancelled</span>';
                            } else {
                                echo '<span class="badge bg-warning text-dark">Pending</span>';
                            }
                            ?>
                        </td>

                        <!-- ACTION -->
                        <td>
                            <?php if ($row['status'] === 'Pending') { ?>
                                <a href="?action=approve&id=<?= $row['id']; ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Approve this booking?')">
                                   Approve
                                </a>

                                <a href="?action=cancel&id=<?= $row['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Cancel this booking?')">
                                   Cancel
                                </a>
                            <?php } else { ?>
                                <span class="text-muted">No action</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">No bookings found</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>
<?php
include('admin_footer.php');
?>
</body>
</html>
