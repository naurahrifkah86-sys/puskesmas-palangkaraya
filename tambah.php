<?php
session_start();
include 'koneksi.php';

// Cek status login (opsional, jika ingin diproteksi)
// if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$pesan = '';

if (isset($_POST['simpan'])) {
    // Menggunakan variabel $koneksi agar sinkron dengan koneksi.php kamu
    $nik           = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama_pasien   = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $no_hp         = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // Query untuk memasukkan data ke tabel pasien
    $query = "INSERT INTO pasien (nik, nama_pasien, tanggal_lahir, jenis_kelamin, no_hp, alamat) 
              VALUES ('$nik', '$nama_pasien', '$tanggal_lahir', '$jenis_kelamin', '$no_hp', '$alamat')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data pasien berhasil ditambahkan!');
                window.location='dashboard.php';
              </script>";
        exit;
    } else {
        $pesan = "<div class='alert alert-danger'>Gagal menambah data: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Tambah Pasien Baru</h4>
        </div>
        <div class="card-body">
            <?php echo $pesan; ?>
            
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" required placeholder="Masukkan NIK">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_pasien" class="form-control" required placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" required placeholder="Masukkan nomor HP aktif">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required placeholder="Masukkan alamat lengkap"></textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>