<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Agenda Kampus</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">

    <style>
    body {
        background-image: url('assets/gedungviktor.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        height: 100vh;
        margin: 0;
    }

    .card-login {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        border: none;
        border-radius: 15px;
    }
    </style>
</head>

<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card card-login shadow-lg p-4" style="width: 100%; max-width: 450px;">
            <div class="text-center mb-4">
                <img src="assets/image/logo.png" alt="Logo UNPAM" height="70" class="mb-3">
                <h3 class="text-primary">Login Agenda Kampus</h3>
            </div>

            <form action="login/proses_login.php" method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" class="form-control" name="username" placeholder="Masukkan Username" required
                        autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password"
                        required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 mt-2 fw-bold">Login</button>
            </form>
        </div>
    </div>

    <script src="assets/bootstrap.min.js"></script>
</body>

</html>