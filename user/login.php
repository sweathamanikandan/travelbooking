<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/db.php";

/* ================= USER LOGIN ================= */
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email' AND password='$password'"
    );

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        // ✅ IMPORTANT: same session name as header.php
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_id'] = $user['id'];

        // remove admin session if exists
        unset($_SESSION['admin']);

        header("Location: index.php");
        exit();

    } else {
        $msg = "Invalid email or password!";
    }
}
?>

<?php include('header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #0d6efd, #20c997);
        }
        .login-card { border-radius: 15px; }
        .login-title { font-weight: bold; }
        .form-control { border-radius: 30px; padding: 12px; }
        .btn-login { border-radius: 30px; padding: 10px; font-weight: 600; }
    </style>
</head>

<body>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5">

        <div class="card login-card shadow-lg">
            <div class="card-body p-4">

                <h3 class="text-center login-title mb-3">✈️ User Login</h3>
                <p class="text-center text-muted mb-4">
                    Welcome back! Please login to continue
                </p>

                <?php if (isset($msg)) { ?>
                    <div class="alert alert-danger text-center">
                        <?= $msg ?>
                    </div>
                <?php } ?>

                <form method="post">
                    <input type="email" name="email" class="form-control mb-3"
                           placeholder="Email Address" required>

                    <input type="password" name="password" class="form-control mb-3"
                           placeholder="Password" required>

                    <button name="login" class="btn btn-primary btn-login w-100">
                        Login
                    </button>
                </form>

                <hr>
                <div class="text-center">
                    <span class="text-muted">Don’t have an account?</span><br>
                    <a href="register.php" class="btn btn-outline-success btn-sm mt-2">
                        Create New Account
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
