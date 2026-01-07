<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SM Travel Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Top bar */
        .top-bar {
            background: #111;
            color: #fff;
            font-size: 14px;
        }

        /* Navbar */
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-link {
            font-weight: 500;
        }

        /* Profile image */
        .profile-img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffc107;
            margin-right: 6px;
        }

        .btn-sm {
            border-radius: 20px;
        }
    </style>
</head>
<body>

<!-- ================= TOP HEADER ================= -->
<div class="top-bar py-2">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-telephone"></i> Helpline: +91 98765 43210
        </div>

        <div>
            <?php if (!isset($_SESSION['user']) && !isset($_SESSION['admin'])) { ?>
                <a href="login.php" class="btn btn-outline-warning btn-sm me-2">
                    <i class="bi bi-person-plus"></i> Register / Login
                </a>
                <a href=" ../admin/admin_login.php" class="btn btn-outline-info btn-sm">
                    <i class="bi bi-shield-lock"></i> Admin
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<!-- ================= MAIN NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            ✈️ SM Travel Management
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="packages.php">Packages</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>

              

                

                <!-- USER LOGIN -->
               <?php if (isset($_SESSION['user']) && !isset($_SESSION['admin'])) { ?>

                    <li class="nav-item d-flex align-items-center ms-3">
                        <img src="assets/profile.png" class="profile-img">
                        <span class="nav-link text-warning fw-semibold">
                            <?php echo $_SESSION['user']; ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger fw-bold" href="logout.php">
                            Logout
                        </a>
                    </li>
                <?php } ?>

                <!-- ADMIN LOGIN -->
                <?php if (isset($_SESSION['admin']) && !isset($_SESSION['user'])) { ?>

                    <li class="nav-item ms-3">
                        <a class="nav-link text-warning fw-bold" href="../admin/dashboard.php">
                            Admin Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger fw-bold" href="../admin/logout.php">
                            Logout
                        </a>
                    </li>
                <?php } ?>

            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
