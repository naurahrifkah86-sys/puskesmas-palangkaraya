<?php 
    session_start();
    include 'koneksi.php';

    // Proteksi halaman - pastikan user sudah login
    if(!isset($_SESSION["user"])){
        header("Location: login.php");
        exit;
    }

    // Ambil data pasien berdasarkan id_pasien yang dikirim lewat URL
    if(isset($_GET["id"])){
        $id_pasien = mysqli_real_escape_string($conn, $_GET["id"]);
        $query = "SELECT * FROM pasien WHERE id_pasien = '$id_pasien'";
        $result = mysqli_query($conn, $query);
        $pasien = mysqli_fetch_assoc($result);

        // Jika data pasien tidak ditemukan, kembalikan ke dashboard
        if(!$pasien){
            header("Location: dashboard.php");
            exit;
        }
    } else {
        header("Location: dashboard.php");
        exit;
    }

    // Proses Update Data
    if(isset($_POST["submit"])){
        $id_pasien = mysqli_real_escape_string($conn, $_POST["id_pasien"]);
        $nik = mysqli_real_escape_string($conn, $_POST["nik"]);
        $nama_pasien = mysqli_real_escape_string($conn, $_POST["nama_pasien"]);
        $tanggal_lahir = mysqli_real_escape_string($conn, $_POST["tanggal_lahir"]);
        $jenis_kelamin = mysqli_real_escape_string($conn, $_POST["jenis_kelamin"]);
        $no_hp = mysqli_real_escape_string($conn, $_POST["no_hp"]);
        $alamat = mysqli_real_escape_string($conn, $_POST["alamat"]);

        $query = "UPDATE pasien SET
                    nik = '$nik',
                    nama_pasien = '$nama_pasien',
                    tanggal_lahir = '$tanggal_lahir',
                    jenis_kelamin = '$jenis_kelamin',
                    no_hp = '$no_hp',
                    alamat = '$alamat'
                  WHERE id_pasien = '$id_pasien'";
        
        $result = mysqli_query($conn, $query);

        // mysqli_affected_rows akan mengembalikan nilai >= 0 jika query berhasil.
        // Diubah menjadi >= 0 karena jika user klik update tapi tidak mengubah data apa pun, query-nya tetap sukses.
        if($result){
            echo "<script>
                    alert('Data Pasien berhasil diperbarui!'); 
                    window.location.href = 'dashboard.php';
                </script>";
        } else { 
            echo "<script>
                    alert('Gagal memperbarui data pasien!'); 
                    window.location.href = 'dashboard.php';
                </script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card-header { font-weight: bold; }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning py-3">
                        <h5 class="mb-0 fw-bold text-dark">Edit Data Pasien</h5>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <form method="POST">

                            <input type="hidden" name="id_pasien" value="<?= $pasien['id_pasien']; ?>">

                            <div class="mb-3">
                                <label class="form-label fw-bold">NIK (No. KTP)</label>
                                <input type="text" name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($pasien["nik"]) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap Pasien</label>
                                <input type="text" name="nama_pasien" class="form-control" value="<?= htmlspecialchars($pasien["nama_pasien"]) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= $pasien["tanggal_lahir"] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold d-block">Jenis Kelamin</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" <?= $pasien["jenis_kelamin"] == 'L' ? 'checked' : '' ?> required>
                                    <label class="form-check-label" href="#laki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P" <?= $pasien["jenis_kelamin"] == 'P' ? 'checked' : '' ?>>
                                    <label class="form-check-label" href="#perempuan">Perempuan</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">No. HP / Telepon</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($pasien["no_hp"] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat Rumah</label>
                                <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($pasien["alamat"] ?? '') ?></textarea>
                            </div>
                    
                            <hr class="my-4">
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-light border">Kembali</a>
                                <button type="submit" name="submit" class="btn btn-warning px-4 fw-bold">Update Data Pasien</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>