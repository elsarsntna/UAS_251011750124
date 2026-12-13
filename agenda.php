<?php include 'partials/header.php'; ?>
<div class="main-content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-2">
                <header class="py-2 d-flex justify-content-between align-items-center">
                    <h3>Data Agenda Kegiatan</h3>
                    <div>
                        <a href="tambah.php" class="btn btn-primary">Tambah Agenda</a>
                        <a href="cetak_pdf.php" class="btn btn-danger" target="_blank">Cetak PDF</a>
                    </div>
                </header>

                <table class="table table-bordered w-100" id="tabel_agenda">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Gambar</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th>Penyelenggara</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'koneksi.php';
                        $result = mysqli_query($koneksi, "SELECT * FROM tb_agenda");
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>" . $no++ . "</td>
                                <td><img src='uploads/" . $row['gambar'] . "' width='80' alt='Gambar'></td>
                                <td>" . $row['nama_kegiatan'] . "</td>
                                <td>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
                                <td>" . $row['waktu'] . "</td>
                                <td>" . $row['lokasi'] . "</td>
                                <td>" . $row['penyelenggara'] . "</td>
                                <td>
                                    <a href='edit.php?id=" . $row['id_agenda'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='hapus.php?id=" . $row['id_agenda'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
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
<script>
$(document).ready(function() {
    $('#tabel_agenda').DataTable();
});
</script>
<?php include 'partials/footer.php'; ?>