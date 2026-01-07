<?php

include "../config/db.php";

if (isset($_POST['reset'])) {
    $email = $_POST['email'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) == 1) {
        $msg = "Password reset link has been sent to your email (demo message).";
    } else {
        $msg = "Email not found!";
    }
}
?>

<?php include('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #dc3545, #fd7e14);
        }
        .card {
            border-radius: 15px;
        }
        .form-control {
            border-radius: 30px;
            padding: 12px;
        }
        .btn {
            border-radius: 30px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5">

        <div class="card shadow-lg">
            <div class="card-body p-4">

                <h3 class="text-center mb-3">🔐 Forgot Password</h3>
                <p class="text-center text-muted">
                    Enter your email to reset password
                </p>

                <?php if (isset($msg)) { ?>
                    <div class="alert alert-warning text-center">
                        <?php echo $msg; ?>
                    </div>
                <?php } ?>

                <form method="post">
                    <input type="email" name="email" class="form-control mb-3"
                           placeholder="Enter your email" required>

                    <button name="reset" class="btn btn-danger w-100">
                        Send Reset Link
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <a href="login.php" class="btn btn-outline-primary btn-sm">
                        Back to Login
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include('footer.php'); ?>

</body>
</html>
