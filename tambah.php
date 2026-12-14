<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'partials/header.php';
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $waktu_selesai = $_POST['waktu_selesai'];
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
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_agenda (nama_kegiatan, tanggal, waktu, waktu_selesai, lokasi, penyelenggara, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssssss", $nama_kegiatan, $tanggal, $waktu, $waktu_selesai, $lokasi, $penyelenggara, $deskripsi, $fotoname);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                    alert('Data berhasil disimpan');
                    window.location.href = 'agenda.php';
                  </script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Gagal mengunggah gambar');</script>";
    }
}
?>

<div class="main-content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">

                <!-- Membungkus Form dengan Card -->
                <div class="card shadow-sm border-0">

                    <!-- Header Card -->
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold text-primary">Tambah Agenda Kegiatan</h4>
                    </div>

                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Nama Kegiatan</label>
                                        <input type="text" name="nama_kegiatan" class="form-control" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="fw-bold mb-1">Waktu Mulai</label>
                                                <input type="time" name="waktu" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="fw-bold mb-1">Waktu Selesai</label>
                                                <input type="time" name="waktu_selesai" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Lokasi</label>
                                        <input type="text" name="lokasi" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Penyelenggara</label>
                                        <input type="text" name="penyelenggara" class="form-control" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Deskripsi Singkat</label>
                                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Gambar / File</label>
                                        <input type="file" name="gambar" id="gambar" class="form-control"
                                            accept="image/*" required>
                                        <img src="#" id="previewImg" alt=""
                                            style="display:none; width: 150px; margin-top: 10px; border:1px solid #ddd; padding:2px;">
                                    </div>
                                </div>
                            </div>

                            <hr class="mt-4 mb-3">
                            <div class="d-flex justify-content-between">
                                <a href="agenda.php" class="btn btn-secondary">&larr; Kembali</a>
                                <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('gambar').addEventListener('change', function(event) {
    const [file] = event.target.files;
    const previewImg = document.getElementById('previewImg');

    if (file) {
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    } else {
        previewImg.style.display = 'none';
    }
});
</script>

<?php include 'partials/footer.php'; ?>