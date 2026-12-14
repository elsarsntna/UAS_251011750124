<?php
include 'partials/header.php';
include 'koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Agenda tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

$id = $_GET['id'];

$stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_agenda WHERE id_agenda = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('Data agenda tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

$gambar_path = 'uploads/' . $row['gambar'];
$has_gambar = (!empty($row['gambar']) && file_exists($gambar_path));
?>

<!-- Gunakan main-content agar otomatis terdorong ke bawah navbar dan tidak tertutup -->
<div class="main-content" style="background-color: #f4f7f6; min-height: calc(100vh - 66px);">
    <div class="container py-4">

        <!-- Tombol Kembali -->
        <div class="mb-4">
            <a href="index.php" class="btn btn-outline-primary" style="border-radius: 8px; font-weight: 500;">
                &larr; Kembali ke Daftar Agenda
            </a>
        </div>

        <!-- Card Utama -->
        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden; background-color: #ffffff;">
            <div class="row g-0 p-4 p-md-5">

                <!-- Kolom Kiri: Gambar -->
                <div class="col-md-4 mb-4 mb-md-0 d-flex align-items-center justify-content-center">
                    <!-- Kotak pembungkus gambar -->
                    <div class="w-100 rounded d-flex align-items-center justify-content-center p-4"
                        style="background-color: #6c8fa3; min-height: 350px; box-shadow: inset 0 0 10px rgba(0,0,0,0.1);">

                        <?php if ($has_gambar): ?>
                        <img src="<?= $gambar_path ?>" class="img-fluid rounded shadow"
                            alt="<?= htmlspecialchars($row['nama_kegiatan']) ?>"
                            style="max-height: 400px; object-fit: contain; width: 100%;">
                        <?php else: ?>
                        <div class="text-white text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                                class="bi bi-image mb-2" viewBox="0 0 16 16">
                                <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                                <path
                                    d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z" />
                            </svg>
                            <br>Tidak Ada Gambar
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kolom Kanan: Detail Informasi -->
                <div class="col-md-8 ps-md-5">

                    <!-- Judul Agenda -->
                    <h2 class="fw-bold mb-2" style="color: #1a202c; font-size: 2.2rem;">
                        <?= htmlspecialchars($row['nama_kegiatan']) ?>
                    </h2>

                    <!-- Sub-judul (Penyelenggara) -->
                    <p class="text-secondary mb-4" style="font-size: 1.1rem;">
                        oleh <span class="text-primary fw-bold"><?= htmlspecialchars($row['penyelenggara']) ?></span>
                    </p>

                    <!-- Tabel Informasi -->
                    <div class="mb-5">
                        <table class="table table-borderless table-sm w-auto" style="font-size: 1rem;">
                            <tbody>
                                <tr>
                                    <th class="fw-bold text-dark pe-4 py-2" width="120">Tanggal</th>
                                    <td class="text-secondary py-2">: <?= date('d F Y', strtotime($row['tanggal'])) ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="fw-bold text-dark pe-4 py-2">Waktu</th>
                                    <td class="text-secondary py-2">: <?= date('H:i', strtotime($row['waktu'])) ?> -
                                        <?= date('H:i', strtotime($row['waktu_selesai'])) ?> WIB</td>
                                </tr>
                                <tr>
                                    <th class="fw-bold text-dark pe-4 py-2">Lokasi</th>
                                    <td class="text-secondary py-2">: <?= htmlspecialchars($row['lokasi']) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Deskripsi -->
                    <h5 class="fw-bold mb-3" style="color: #1a202c;">Deskripsi</h5>
                    <p class="text-secondary" style="line-height: 1.8; text-align: justify; font-size: 1rem;">
                        <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>