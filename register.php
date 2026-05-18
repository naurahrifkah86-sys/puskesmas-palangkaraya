<?php
// Memanggil koneksi database
include 'koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    // Memasukkan data ke tabel users secara otomatis tanpa isi role/id_user dulu
    $query  = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Login.');
                window.location.href='login.php';
              </script>";
    } else {
        $error = "Gagal mendaftar: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Puskesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container register-container shadow p-4 bg-white rounded">
    <h3 class="text-center mb-4 text-success">Daftar Akun Baru</h3>
    
    <?php if (isset($error)) : ?>
        <div class="alert alert-danger text-center" role="alert">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username Baru</label>
            <input type="text" name="username" class="form-control" id="username" required placeholder="Buat username">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control" id="password" required placeholder="Buat password">
        </div>
        <button type="submit" name="register" class="btn btn-success w-100">Daftar Akun</button>
    </form>
    
    <div class="text-center mt-3">
        <small>Sudah punya akun? <a href="login.php">Login disini</a></small>
    </div>
</div>

</body>
</html>