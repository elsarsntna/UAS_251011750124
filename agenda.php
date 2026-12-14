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

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold text-primary">Data Agenda Kegiatan</h4>
                        <div>
                            <a href="tambah.php" class="btn btn-primary">+ Tambah Agenda</a>
                            <a href="cetak_pdf.php" class="btn btn-danger" target="_blank">Cetak PDF</a>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle w-100" id="tabel_agenda">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th class="text-center">Gambar</th>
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
                                    include 'koneksi.php';
                                    $result = mysqli_query($koneksi, "SELECT * FROM tb_agenda");
                                    $no = 1;

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            
                                            $gambar_path = 'uploads/' . $row['gambar'];
                                            $has_gambar = (!empty($row['gambar']) && file_exists($gambar_path));
                                            $img_tag = $has_gambar ? "<img src='$gambar_path' width='80' class='img-thumbnail' alt='Gambar'>" : "-";

                                            echo "<tr>
                                                <td class='text-center'>" . $no++ . "</td>
                                                <td class='text-center'>" . $img_tag . "</td>
                                                <td>" . htmlspecialchars($row['nama_kegiatan']) . "</td>
                                                <td>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
                                                <td>" . date('H:i', strtotime($row['waktu'])) . " - " . date('H:i', strtotime($row['waktu_selesai'])) . "</td>
                                                <td>" . htmlspecialchars($row['lokasi']) . "</td>
                                                <td>" . htmlspecialchars($row['penyelenggara']) . "</td>
                                                <td class='text-center'>
                                                    <a href='edit.php?id=" . $row['id_agenda'] . "' class='btn btn-warning btn-sm mb-1'>Edit</a>
                                                    <a href='hapus.php?id=" . $row['id_agenda'] . "' class='btn btn-danger btn-sm mb-1' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                                                </td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' class='text-center py-4 text-muted'>Belum ada data agenda.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#tabel_agenda').DataTable({

    });
});
</script>
<?php include 'partials/footer.php'; ?>