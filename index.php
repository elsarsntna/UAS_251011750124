<?php
include 'partials/header.php';
include 'koneksi.php';

$is_admin = isset($_SESSION['username']);
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$limit = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

if (!empty($search)) {
    $keyword = "%" . $search . "%";

    $stmt_count = mysqli_prepare($koneksi, "SELECT COUNT(*) as total FROM tb_agenda WHERE nama_kegiatan LIKE ? OR deskripsi LIKE ?");
    mysqli_stmt_bind_param($stmt_count, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt_count);
    $total_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_count))['total'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_agenda WHERE nama_kegiatan LIKE ? OR deskripsi LIKE ? ORDER BY tanggal DESC LIMIT $limit OFFSET $offset");
    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_agenda");
    $total_data = mysqli_fetch_assoc($result_count)['total'];

    $query = "SELECT * FROM tb_agenda ORDER BY tanggal DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($koneksi, $query);
}

$total_pages = ceil($total_data / $limit);
?>

<div class="main-content pt-4 pb-5">
    <div class="container-fluid">

        <!-- Header Halaman & Form Pencarian -->
        <div class="row align-items-center mb-4 pb-3 border-bottom">
            <div class="col-md-6">
                <h2 class="fw-bold mb-1">Agenda Kegiatan Kampus</h2>
                <p class="text-muted mb-0">Temukan informasi seputar kegiatan terbaru di kampus kami.</p>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <form action="" method="GET" class="d-flex justify-content-md-end">
                    <div class="input-group" style="max-width: 400px; width: 100%;">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama kegiatan..."
                            value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-primary" type="submit">Cari</button>
                        <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $deskripsi_singkat = mb_strimwidth(strip_tags($row['deskripsi']), 0, 100, "...");
                    $gambar_path = 'uploads/' . $row['gambar'];
                    $has_gambar = (!empty($row['gambar']) && file_exists($gambar_path));
            ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow">
                    <?php if ($has_gambar): ?>
                    <img src="<?= $gambar_path ?>" class="card-img-top"
                        alt="<?= htmlspecialchars($row['nama_kegiatan']) ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                        style="height: 200px;">
                        <span>Tidak ada gambar</span>
                    </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary fw-bold"><?= htmlspecialchars($row['nama_kegiatan']) ?></h5>
                        <p class="text-muted mb-2" style="font-size: 0.9rem;">
                            📅 <?= date('d M Y', strtotime($row['tanggal'])) ?> <br>
                            ⏰ <?= date('H:i', strtotime($row['waktu'])) ?> -
                            <?= date('H:i', strtotime($row['waktu_selesai'])) ?> WIB
                        </p>
                        <p class="card-text text-secondary flex-grow-1" style="font-size: 0.95rem;">
                            <?= htmlspecialchars($deskripsi_singkat) ?>
                        </p>
                        <a href="detail_agenda.php?id=<?= $row['id_agenda'] ?>"
                            class="btn btn-primary mt-3 w-100 fw-bold">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                $pesan = !empty($search) ? "Kegiatan dengan kata kunci '<b>" . htmlspecialchars($search) . "</b>' tidak ditemukan." : "Belum ada agenda kegiatan.";
                echo "<div class='col-12'><div class='alert alert-warning text-center py-4'>
                        <h5 class='mb-0'>$pesan</h5>
                      </div></div>";
            }
            ?>
        </div>

        <!-- NAVIGASI PAGINATION -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4 mb-5 pb-5">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>"
                        aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                    <a class="page-link"
                        href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>"
                        aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>

            </ul>
        </nav>
        <?php endif; ?>

    </div>
</div>

<style>
.hover-shadow {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
}
</style>

<?php include 'partials/footer.php'; ?>