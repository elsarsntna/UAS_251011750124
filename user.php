<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<?php include 'partials/header.php'; ?>
<div class="main-content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-2">

                <!-- Membungkus dengan Card -->
                <div class="card shadow-sm border-0">

                    <!-- Header Card -->
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold text-primary">Data User (Akses Login)</h4>
                        <div>
                            <a href="tambah_user.php" class="btn btn-primary">+ Tambah User</a>
                            <a href="cetak_pdf_user.php" class="btn btn-danger" target="_blank">Cetak PDF</a>
                        </div>
                    </div>

                    <!-- Body Card -->
                    <div class="card-body p-3">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle w-100" id="tabel_user">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th>Username</th>
                                        <th>Password</th>
                                        <th width="15%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    include 'koneksi.php';
                                    $result = mysqli_query($koneksi, "SELECT * FROM tb_login ORDER BY id ASC");
                                    $no = 1;

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>
                                                <td class='text-center'>" . $no++ . "</td>
                                                <td>" . htmlspecialchars($row['username']) . "</td>
                                                <td>" . htmlspecialchars($row['password']) . "</td>
                                                <td class='text-center'>
                                                    <a href='edit_user.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm mb-1'>Edit</a>
                                                    <a href='hapus_user.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm mb-1' onclick='return confirm(\"Yakin ingin menghapus user ini?\")'>Hapus</a>
                                                </td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Belum ada data user.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Akhir Card -->

            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tabel_user').DataTable({

    });
});
</script>
<?php include 'partials/footer.php'; ?>