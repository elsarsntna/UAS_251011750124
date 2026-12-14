<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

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
    $waktu_selesai = $_POST['waktu_selesai'];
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
        $stmt_update = mysqli_prepare($koneksi, "UPDATE tb_agenda SET nama_kegiatan=?, tanggal=?, waktu=?, waktu_selesai=?, lokasi=?, penyelenggara=?, deskripsi=?, gambar=? WHERE id_agenda=?");
        mysqli_stmt_bind_param($stmt_update, "ssssssssi", $nama_kegiatan, $tanggal, $waktu, $waktu_selesai, $lokasi, $penyelenggara, $deskripsi, $gambar_baru, $id_agenda);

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

<div class="main-content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">

                <!-- Membungkus Form dengan Card -->
                <div class="card shadow-sm border-0">

                    <!-- Header Card -->
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold text-primary">Ubah Data Agenda</h4>
                    </div>

                    <!-- Body Card (Isi Form) -->
                    <div class="card-body p-4">
                        <form action="" method="post" enctype="multipart/form-data">
                            <!-- Hidden Inputs -->
                            <input type="hidden" name="id_agenda"
                                value="<?php echo htmlspecialchars($row['id_agenda'], ENT_QUOTES); ?>">
                            <input type="hidden" name="gambar_lama"
                                value="<?php echo htmlspecialchars($row['gambar'], ENT_QUOTES); ?>">

                            <div class="row">
                                <!-- Kolom Kiri -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Nama Kegiatan</label>
                                        <input type="text" name="nama_kegiatan" class="form-control"
                                            value="<?php echo htmlspecialchars($row['nama_kegiatan'], ENT_QUOTES); ?>"
                                            required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control"
                                            value="<?php echo htmlspecialchars($row['tanggal'], ENT_QUOTES); ?>"
                                            required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="fw-bold mb-1">Waktu Mulai</label>
                                                <input type="time" name="waktu" class="form-control"
                                                    value="<?php echo htmlspecialchars($row['waktu'], ENT_QUOTES); ?>"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="fw-bold mb-1">Waktu Selesai</label>
                                                <input type="time" name="waktu_selesai" class="form-control"
                                                    value="<?php echo htmlspecialchars($row['waktu_selesai'], ENT_QUOTES); ?>"
                                                    required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Lokasi</label>
                                        <input type="text" name="lokasi" class="form-control"
                                            value="<?php echo htmlspecialchars($row['lokasi'], ENT_QUOTES); ?>"
                                            required>
                                    </div>
                                </div>

                                <!-- Kolom Kanan -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Penyelenggara</label>
                                        <input type="text" name="penyelenggara" class="form-control"
                                            value="<?php echo htmlspecialchars($row['penyelenggara'], ENT_QUOTES); ?>"
                                            required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="4"
                                            required><?php echo htmlspecialchars($row['deskripsi'], ENT_QUOTES); ?></textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="fw-bold mb-1">Gambar <small
                                                class="text-muted fw-normal">(Kosongkan jika tidak
                                                diganti)</small></label>
                                        <input type="file" name="gambar" id="gambar" class="form-control"
                                            accept="image/*">

                                        <div class="d-flex align-items-center mt-3" style="gap: 15px;">
                                            <?php if (!empty($row['gambar']) && file_exists($folder . $row['gambar'])): ?>
                                            <div>
                                                <small class="d-block text-muted mb-1">Gambar Saat Ini:</small>
                                                <img src="<?php echo htmlspecialchars($folder . $row['gambar'], ENT_QUOTES); ?>"
                                                    style="width: 100px; border: 1px solid #ddd; padding: 2px; border-radius: 5px;">
                                            </div>
                                            <?php endif; ?>

                                            <div id="previewContainer" style="display: none;">
                                                <small class="d-block text-primary mb-1">Preview Baru:</small>
                                                <img src="#" id="previewImg"
                                                    style="width: 100px; border: 1px solid #007bff; padding: 2px; border-radius: 5px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <hr class="mt-4 mb-3">
                            <div class="d-flex justify-content-between">
                                <a href="agenda.php" class="btn btn-secondary">&larr; Kembali</a>
                                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Akhir Card -->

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