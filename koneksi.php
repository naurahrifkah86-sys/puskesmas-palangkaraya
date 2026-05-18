<?php
$server = "localhost";
$user   = "root";
$pass   = "";
$db     = "perusahaan_puskesmas";

// Menggunakan variabel $koneksi
$koneksi = mysqli_connect($server, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>