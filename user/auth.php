<?php include('header.php'); ?>
<?php

include "../config/db.php";

/* ================= REGISTER ================= */
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // check existing user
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

/* ================= LOGIN ================= */
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email' AND password='$password'"
    );

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: index.php");
        exit();
    } else {
        $msg = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login / Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-4">User Login / Register</h3>

                    <?php if (isset($msg)) { ?>
                        <div class="alert alert-info text-center">
                            <?php echo $msg; ?>
                        </div>
                    <?php } ?>

                    <!-- LOGIN FORM -->
                    <h5 class="text-primary">Login</h5>
                    <form method="post">
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                        <button name="login" class="btn btn-success w-100 mb-3">Login</button>
                    </form>

                    <hr>

                    <!-- REGISTER FORM -->
                    <h5 class="text-primary">Register</h5>
                    <form method="post">
                        <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                        <button name="register" class="btn btn-primary w-100">Register</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
<?php include('footer.php'); ?>
</body>
</html>
