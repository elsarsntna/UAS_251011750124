<?php
include 'partials/header.php';
include 'koneksi.php';

$folder = "uploads/";
$row = null;

if (isset($_GET['id'])) {
    $id_param = $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_agenda WHERE id_agenda = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        echo "<script>alert('Data tidak ditemukan'); window.location.href='agenda.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID tidak valid'); window.location.href='agenda.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_agenda = $_POST['id_agenda'];
    $gambar_lama = $_POST['gambar_lama'];
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $lokasi = $_POST['lokasi'];
    $penyelenggara = $_POST['penyelenggara'];
    $deskripsi = $_POST['deskripsi'];

    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $gambar_baru = $gambar_lama;
    $upload_berhasil = true;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $foto_name = $_FILES['gambar']['name'];
        $tmp_name  = $_FILES['gambar']['tmp_name'];
        $ext       = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Format gambar harus JPG, JPEG, PNG, GIF, atau WEBP');</script>";
            $upload_berhasil = false;
        } else {
            $nama_file_unik = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($foto_name));

            if (move_uploaded_file($tmp_name, $folder . $nama_file_unik)) {
                if (!empty($gambar_lama) && file_exists($folder . $gambar_lama)) {
                    unlink($folder . $gambar_lama);
                }
                $gambar_baru = $nama_file_unik;
            } else {
                echo "<script>alert('Gagal mengunggah gambar baru');</script>";
                $upload_berhasil = false;
            }
        }
    }

    if ($upload_berhasil) {
        $stmt_update = mysqli_prepare($koneksi, "UPDATE tb_agenda SET nama_kegiatan=?, tanggal=?, waktu=?, lokasi=?, penyelenggara=?, deskripsi=?, gambar=? WHERE id_agenda=?");
        mysqli_stmt_bind_param($stmt_update, "sssssssi", $nama_kegiatan, $tanggal, $waktu, $lokasi, $penyelenggara, $deskripsi, $gambar_baru, $id_agenda);

        if (mysqli_stmt_execute($stmt_update)) {
            echo "<script>alert('Data berhasil diubah'); window.location.href='agenda.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES) . "');</script>";
        }
        mysqli_stmt_close($stmt_update);
    }
}
?>

<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2">
                    <h3>Ubah Data Agenda</h3>
                </header>

                <form action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id_agenda"
                        value="<?php echo htmlspecialchars($row['id_agenda'], ENT_QUOTES); ?>">
                    <input type="hidden" name="gambar_lama"
                        value="<?php echo htmlspecialchars($row['gambar'], ENT_QUOTES); ?>">

                    <div class="row py-3">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Nama Kegiatan</label>
                                <input type="text" name="nama_kegiatan" class="form-control"
                                    value="<?php echo htmlspecialchars($row['nama_kegiatan'], ENT_QUOTES); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control"
                                    value="<?php echo htmlspecialchars($row['tanggal'], ENT_QUOTES); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Waktu</label>
                                <input type="time" name="waktu" class="form-control"
                                    value="<?php echo htmlspecialchars($row['waktu'], ENT_QUOTES); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Lokasi</label>
                                <input type="text" name="lokasi" class="form-control"
                                    value="<?php echo htmlspecialchars($row['lokasi'], ENT_QUOTES); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label>Penyelenggara</label>
                                <input type="text" name="penyelenggara" class="form-control"
                                    value="<?php echo htmlspecialchars($row['penyelenggara'], ENT_QUOTES); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="4"
                                    required><?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label>Gambar (Kosongkan jika tidak diganti)</label>
                                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                                <div class="d-flex align-items-center mt-2" style="gap: 15px;">
                                    <?php if (!empty($row['gambar']) && file_exists($folder . $row['gambar'])): ?>
                                    <div>
                                        <small class="d-block text-muted">Gambar Saat Ini:</small>
                                        <img src="<?php echo htmlspecialchars($folder . $row['gambar'], ENT_QUOTES); ?>"
                                            style="width: 100px; border: 1px solid #ddd; padding: 2px;">
                                    </div>
                                    <?php endif; ?>
                                    <div id="previewContainer" style="display: none;">
                                        <small class="d-block text-muted">Preview Baru:</small>
                                        <img src="#" id="previewImg"
                                            style="width: 100px; border: 1px solid #007bff; padding: 2px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <footer class="py-2">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('previewImg');
    if (file) {
        previewImg.src = URL.createObjectURL(file);
        previewContainer.style.display = 'block';
    } else {
        previewContainer.style.display = 'none';
    }
});
</script>
<?php include 'partials/footer.php'; ?>