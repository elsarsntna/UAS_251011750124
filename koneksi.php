<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "uas_251011750124";
$koneksi = mysqli_connect($server, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal : " . mysqli_connect_error());
}