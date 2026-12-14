<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'partials/header.php';
include 'koneksi.php';
?>

<div class="main-content py-4">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Dashboard Admin</h2>
        </div>

        <?php
        $total_agenda = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_agenda"))['total'];
        $total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_login"))['total'];

        $tgl_sekarang = date('Y-m-d');
        $agenda_mendatang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_agenda WHERE tanggal >= '$tgl_sekarang'"))['total'];
        ?>


        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase mb-2 opacity-75">Total Kegiatan</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_agenda ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase mb-2 opacity-75">Agenda Mendatang</h6>
                        <h2 class="mb-0 fw-bold"><?= $agenda_mendatang ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-warning text-dark shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-uppercase mb-2 opacity-75">Total Admin / User</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_user ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">5 Agenda Terdekat</h5>
                <a href="agenda.php" class="btn btn-sm btn-outline-primary">Lihat Semua Data</a>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover w-100" id="tabel_terdekat">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th class="text-center" width="10%">Gambar</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Waktu (Mulai - Selesai)</th>
                                <th>Lokasi</th>
                                <th>Penyelenggara</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_terdekat = "SELECT * FROM tb_agenda WHERE tanggal >= '$tgl_sekarang' ORDER BY tanggal ASC LIMIT 5";
                            $result_terdekat = mysqli_query($koneksi, $query_terdekat);
                            $no = 1;

                            // Hapus blok if-else. Langsung jalankan while.
                            while ($row = mysqli_fetch_assoc($result_terdekat)) {
                                $gambar_path = 'uploads/' . $row['gambar'];
                                $has_gambar = (!empty($row['gambar']) && file_exists($gambar_path));

                                
                                $img_tag = $has_gambar ? "<img src='$gambar_path' width='60' class='img-thumbnail' alt='Gambar'>" : "-";

                                echo "<tr>
                                    <td class='text-center'>" . $no++ . "</td>
                                    <td class='text-center'>" . $img_tag . "</td>
                                    <td>" . htmlspecialchars($row['nama_kegiatan']) . "</td>
                                    <td>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
                                    <td>" . date('H:i', strtotime($row['waktu'])) . " - " . date('H:i', strtotime($row['waktu_selesai'])) . "</td>
                                    <td>" . htmlspecialchars($row['lokasi']) . "</td>
                                    <td>" . htmlspecialchars($row['penyelenggara']) . "</td>
                                    <td class='text-center'>
                                        <div class='d-flex flex-column gap-1'>
                                            <a href='edit.php?id=" . $row['id_agenda'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                            <a href='hapus.php?id=" . $row['id_agenda'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                                        </div>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
$(document).ready(function() {
    $('#tabel_terdekat').DataTable();
});
</script>
<?php include 'partials/footer.php'; ?>