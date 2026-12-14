<?php
require_once 'dompdf/autoload.inc.php';
include 'koneksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$option = new Options();
$option->set('isRemoteEnable', true);
$option->set('chroot', __DIR__);

$dompdf = new Dompdf($option);
ob_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laporan Agenda Kegiatan Kampus</title>
    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        color: #333;
    }

    .header {
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }

    .header h2 {
        margin: 0;
        font-size: 18px;
        text-transform: uppercase;
    }

    .header p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th,
    td {
        border: 1px solid #444;
        padding: 6px 8px;
        text-align: center;
        vertical-align: middle;
    }

    th {
        background-color: cyan;
        font-weight: bold;
    }

    .desc {
        text-align: left;
    }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Agenda Kegiatan Kampus</h2>
        <p>Dicetak pada : <?= date('d-m-Y H:i') ?> WIB</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Gambar</th>
                <th width="18%">Nama Kegiatan</th>
                <th width="10%">Tanggal</th>
                <th width="15%">Waktu (Mulai - Selesai)</th>
                <th width="15%">Lokasi</th>
                <th width="15%">Penyelenggara</th>
                <th width="17%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM tb_agenda");
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                // Menggunakan path absolut untuk gambar agar terbaca oleh dompdf
                $gambar_path = __DIR__ . '/uploads/' . $row['gambar'];
                $img_tag = '';
                if (!empty($row['gambar']) && file_exists($gambar_path)) {
                    $img_tag = "<img src='" . $gambar_path . "' width='80' alt='Gambar'>";
                }

                echo "<tr>
                    <td>" . $no++ . "</td>
                    <td>" . $img_tag . "</td>
                    <td>" . htmlspecialchars($row['nama_kegiatan']) . "</td>
                    <td>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
                    <td>" . date('H:i', strtotime($row['waktu'])) . " - " . date('H:i', strtotime($row['waktu_selesai'])) . "</td>
                    <td>" . htmlspecialchars($row['lokasi']) . "</td>
                    <td>" . htmlspecialchars($row['penyelenggara']) . "</td>
                    <td class='desc'>" . htmlspecialchars($row['deskripsi']) . "</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>

<?php
$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Mengunduh / menampilkan PDF
$dompdf->stream('Laporan_Agenda_Kampus.pdf', ["Attachment" => false]);
?>