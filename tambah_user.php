<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'partials/header.php';
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Cek apakah username sudah dipakai
    $cek = mysqli_prepare($koneksi, "SELECT username FROM tb_login WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan, silakan pilih yang lain.');</script>";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_login (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('User berhasil ditambahkan'); window.location.href='user.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($cek);
}
?>

<div class="main-content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class=" col-lg-8">

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold text-primary">Tambah User Baru</h4>
                    </div>

                    <div class="card-body p-4">
                        <form action="" method="POST">

                            <div class="form-group mb-3">
                                <label class="fw-bold mb-1">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan Username"
                                    required autocomplete="off">
                            </div>

                            <div class="form-group mb-4">
                                <label class="fw-bold mb-1">Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Masukkan Password" required>
                            </div>

                            <hr class="mt-4 mb-3">
                            <div class="d-flex justify-content-between">
                                <a href="user.php" class="btn btn-secondary">&larr; Kembali</a>
                                <button type="submit" class="btn btn-primary px-4">Simpan User</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>