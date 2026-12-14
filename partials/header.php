<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Kampus</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/toastr.min.css">
    <link rel="stylesheet" href="assets/DataTables-1.13.3/css/jquery.dataTables.min.css">
    <script src="assets/jquery-3.6.1.js"></script>
    <script src="assets/bootstrap.min.js"></script>
    <script src="assets/toastr.min.js"></script>
    <script src="assets/DataTables-1.13.3/js/jquery.dataTables.min.js"></script>

    <style>
    :root {
        --navbar-h: 66px;
        --sidebar-w: 200px;
        --footer-h: 44px;
    }

    html,
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }

    .navbar {
        min-height: var(--navbar-h);
        z-index: 1030;
    }

    .sidebar {
        position: fixed;
        top: var(--navbar-h);
        left: 0;
        width: var(--sidebar-w);
        height: calc(100vh - var(--navbar-h));
        background-color: #353002;
        padding-top: 20px;
        overflow-y: auto;
        z-index: 1020;
    }

    .sidebar a {
        display: block;
        color: #fff;
        padding: 10px 15px;
        text-decoration: none;
    }

    .sidebar a:hover {
        background-color: #555;
    }

    .main-content {
        margin-left: var(--sidebar-w);
        margin-top: var(--navbar-h);
        padding: 20px;
        min-height: calc(100vh - var(--navbar-h) - var(--footer-h));

        background-color: #f4f7f6;
    }

    .footer {
        position: fixed;
        bottom: 0;
        left: var(--sidebar-w);
        width: calc(100% - var(--sidebar-w));
        height: var(--footer-h);
        background-color: #f8f9fa;
        text-align: center;
        padding: 10px 0;
        z-index: 1010;
    }

    /* CSS KHUSUS JIKA BELUM LOGIN (PUBLIC VIEW) */
    <?php if ( !$is_logged_in): ?>.sidebar {
        display: none;
    }

    .main-content {
        margin-left: 0;
    }

    .footer {
        left: 0;
        width: 100%;
    }

    <?php endif;
    ?>
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top py-2">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <img src="assets/image/logo.png" alt="Logo UNPAM" height="40" class="me-2">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">

                    <?php if ($is_logged_in): ?>
                    <!-- Menu Jika Sudah Login -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">Welcome Back, <?= $_SESSION['username']; ?></a>
                    </li>
                    <?php else: ?>
                    <!-- Tombol Login Jika Belum Login -->
                    <li class="nav-item ms-2">
                        <a href="login.php" class="btn btn-light text-primary fw-bold btn-sm px-3">Login Admin</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if ($is_logged_in): ?>
    <div class="sidebar py-4">
        <a href="dashboard.php">Dashboard</a>
        <a href="agenda.php">Data Agenda</a>
        <a href="user.php">Data User</a>
        <a href="login/logout.php">Logout</a>
    </div>
    <?php endif; ?>
</body>

</html>