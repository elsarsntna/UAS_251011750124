<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama gambar untuk dihapus dari folder
    $stmt_select = mysqli_prepare($koneksi, "SELECT gambar FROM tb_agenda WHERE id_agenda = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);
    $row = mysqli_fetch_assoc($result);

    if ($row && !empty($row['gambar']) && file_exists("uploads/" . $row['gambar'])) {
        unlink("uploads/" . $row['gambar']); // Hapus file gambar
    }

    // Hapus data dari database menggunakan prepared statement
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_agenda WHERE id_agenda = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil dihapus'); window.location.href='agenda.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='agenda.php';</script>";
}