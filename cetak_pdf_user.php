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
    <title>Laporan Data User</title>
    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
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
        padding: 8px 10px;
        text-align: center;
        vertical-align: middle;
    }

    th {
        background-color: cyan;
        font-weight: bold;
    }
    </style>
</head>

<body>
    <div class="header">
        <h2>Laporan Data User / Admin</h2>
        <p>Dicetak pada : <?= date('d-m-Y H:i') ?> WIB</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="45%">Username</th>
                <th width="45%">Password</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($koneksi, "SELECT * FROM tb_login ORDER BY id ASC");
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>" . $no++ . "</td>
                    <td>" . htmlspecialchars($row['username']) . "</td>
                    <td>" . htmlspecialchars($row['password']) . "</td>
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

// Karena kolomnya sedikit, kita gunakan orientasi Portrait (Berdiri)
$dompdf->setPaper('A4', 'portrait');

$dompdf->render();
$dompdf->stream('Laporan_Data_User.pdf', ["Attachment" => false]);
?>