<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt_cek = mysqli_prepare($koneksi, "SELECT username FROM tb_login WHERE id = ?");
    mysqli_stmt_bind_param($stmt_cek, "i", $id);
    mysqli_stmt_execute($stmt_cek);
    $result = mysqli_stmt_get_result($stmt_cek);
    $user_dihapus = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt_cek);

   
    if ($user_dihapus && $user_dihapus['username'] === $_SESSION['username']) {
        echo "<script>alert('Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif!'); window.location.href='user.php';</script>";
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_login WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('User berhasil dihapus'); window.location.href='user.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='user.php';</script>";
}