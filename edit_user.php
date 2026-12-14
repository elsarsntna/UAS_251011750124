<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'partials/header.php';
include 'koneksi.php';

$row = null;

if (isset($_GET['id'])) {
    $id_param = $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_login WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        echo "<script>alert('User tidak ditemukan'); window.location.href='user.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID tidak valid'); window.location.href='user.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt_update = mysqli_prepare($koneksi, "UPDATE tb_login SET username=?, password=? WHERE id=?");
    mysqli_stmt_bind_param($stmt_update, "ssi", $username, $password, $id);

    if (mysqli_stmt_execute($stmt_update)) {
        echo "<script>alert('Data user berhasil diubah'); window.location.href='user.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES) . "');</script>";
    }
    mysqli_stmt_close($stmt_update);
}
?>

<div class="main-content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold text-primary">Ubah Data User</h4>
                    </div>

                    <div class="card-body p-4">
                        <form action="" method="POST">
                            <input type="hidden" name="id"
                                value="<?php echo htmlspecialchars($row['id'], ENT_QUOTES); ?>">

                            <div class="form-group mb-3">
                                <label class="fw-bold mb-1">Username</label>
                                <input type="text" name="username" class="form-control"
                                    value="<?php echo htmlspecialchars($row['username'], ENT_QUOTES); ?>" required
                                    autocomplete="off">
                            </div>

                            <div class="form-group mb-4">
                                <label class="fw-bold mb-1">Password</label>
                                <input type="password" name="password" class="form-control"
                                    value="<?php echo htmlspecialchars($row['password'], ENT_QUOTES); ?>" required>
                            </div>

                            <hr class="mt-4 mb-3">
                            <div class="d-flex justify-content-between">
                                <a href="user.php" class="btn btn-secondary">&larr; Kembali</a>
                                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>