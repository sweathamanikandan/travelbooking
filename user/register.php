<?php

include "../config/db.php";

/* ================= REGISTER ================= */
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered!";
    } else {
        mysqli_query($conn,
            "INSERT INTO users (name,email,password)
             VALUES ('$name','$email','$password')"
        );
        $msg = "Registration successful! Please login.";
    }
}
?>

<?php include('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #198754, #20c997);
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

                <h3 class="text-center mb-3">📝 Create Account</h3>
                <p class="text-center text-muted">Join SM Travel Management</p>

                <?php if (isset($msg)) { ?>
                    <div class="alert alert-info text-center">
                        <?php echo $msg; ?>
                    </div>
                <?php } ?>

                <form method="post">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button name="register" class="btn btn-success w-100">
                        Register
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <span class="text-muted">Already have an account?</span><br>
                    <a href="login.php" class="btn btn-outline-primary btn-sm mt-2">
                        Login Here
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include('footer.php'); ?>

</body>
</html>
