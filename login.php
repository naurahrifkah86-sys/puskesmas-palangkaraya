<?php
// Pastikan baris include ini ada di paling atas
include 'koneksi.php';

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = '';

if (isset($_POST['login'])) {
    // Memakai variabel $koneksi sesuai dengan koneksi.php kamu
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Mencari data akun di tabel users
    $query  = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['login']    = true;
        $_SESSION['username'] = $username;
        
        // Mengalihkan halaman ke dashboard puskesmas
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Puskesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container login-container shadow p-4 bg-white rounded">
    <h3 class="text-center mb-4 text-primary">Login Puskesmas</h3>
    
    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger text-center" role="alert">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" id="username" required placeholder="Masukkan username">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" required placeholder="Masukkan password">
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
    </form>
    
    <div class="text-center mt-3">
        <small>Belum punya akun? <a href="register.php">Daftar disini</a></small>
    </div>
</div>

</body>
</html>