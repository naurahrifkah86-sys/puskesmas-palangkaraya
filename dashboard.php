<?php
session_start();
include 'koneksi.php';

// Mengambil data dari tabel pasien sesuai query kamu
$query  = "SELECT * FROM pasien ORDER BY id_pasien DESC";
$pasien = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Pasien Puskesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Sistem Informasi Puskesmas</a>
        <span class="navbar-text text-white">
            Halo, Admin | <a href="logout.php" class="text-danger text-decoration-none">Logout</a>
        </span>
    </div>
</nav>

<div class="container bg-white p-4 shadow rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Pasien Puskesmas</h3>
        <a href="tambah.php" class="btn btn-success">+ Tambah Pasien Baru</a>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary text-center">
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Lengkap</th>
                <th>Tanggal Lahir</th>
                <th>L/P</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Memastikan variabel $pasien ada dan isinya tidak gagal query
            if ($pasien && mysqli_num_rows($pasien) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($pasien)) {
                    echo "<tr>";
                    echo "<td class='text-center'>".$no++."</td>";
                    echo "<td>".$row['nik']."</td>";
                    echo "<td>".$row['nama_pasien']."</td>";
                    echo "<td>".$row['tanggal_lahir']."</td>";
                    echo "<td class='text-center'>".$row['jenis_kelamin']."</td>";
                    echo "<td>".$row['no_hp']."</td>";
                    echo "<td>".$row['alamat']."</td>";
                    echo "<td class='text-center'>
                            <a href='edit.php?id=".$row['id_pasien']."' class='btn btn-warning btn-sm'>Edit</a> 
                            <a href='hapus.php?id=".$row['id_pasien']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8' class='text-center text-muted'>Belum ada data pasien atau nama tabel salah.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>