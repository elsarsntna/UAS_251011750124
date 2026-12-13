<?php
include 'partials/header.php';
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $lokasi = $_POST['lokasi'];
    $penyelenggara = $_POST['penyelenggara'];
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "uploads/";

    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $fotoname = time() . '_' . basename($foto);

    if (move_uploaded_file($tmp, $folder . $fotoname)) {
        // Menggunakan Prepared Statement untuk keamanan
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_agenda (nama_kegiatan, tanggal, waktu, lokasi, penyelenggara, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssss", $nama_kegiatan, $tanggal, $waktu, $lokasi, $penyelenggara, $deskripsi, $fotoname);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Data berhasil disimpan'); window.location.href='agenda.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Gagal mengunggah gambar');</script>";
    }
}
?>
<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2">
                    <h3>Tambah Agenda Kegiatan</h3>
                </header>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row py-3">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Nama Kegiatan</label>
                                <input type="text" name="nama_kegiatan" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Waktu</label>
                                <input type="time" name="waktu" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Penyelenggara</label>
                                <input type="text" name="penyelenggara" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Deskripsi Singkat</label>
                                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label>Gambar / File</label>
                                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*"
                                    required>
                                <img src="#" id="previewImg" alt=""
                                    style="display:none; width: 150px; margin-top: 10px; border:1px solid #ddd; padding:2px;">
                            </div>
                        </div>
                        <div class="col-md-12 mt-3">
                            <footer class="py-2">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="agenda.php" class="btn btn-secondary">Kembali</a>
                            </footer>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('gambar').addEventListener('change', function(event) {
    const [file] = event.target.files;
    if (file) {
        const previewImg = document.getElementById('previewImg');
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    }
});
</script>
<?php include 'partials/footer.php'; ?>