<?php
include '../koneksi.php';
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM tb_login WHERE username=? AND password=?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("Location: ../dashboard.php");
} else {
    echo "<script>alert('Login gagal. Periksa username dan password Anda.'); window.location.href = '../login.php';</script>";
}