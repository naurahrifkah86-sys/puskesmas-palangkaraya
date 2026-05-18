<?php 
    session_start();
    include 'koneksi.php';

    // Jika user sudah login, langsung lempar ke dashboard
    if(isset($_SESSION["user"])){
        header("Location: dashboard.php");
        exit;
    }

    $message = "";
    if(isset($_POST["login"])){
        // Mengamankan data input dari SQL Injection
        $username = mysqli_real_escape_string($conn, $_POST["username"]);
        $password = mysqli_real_escape_string($conn, $_POST["password"]);

        // Query memeriksa ke tabel 'users' sesuai berkas perusahaan_puskesmas.sql
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $cek = mysqli_query($conn, $query);

        if(mysqli_num_rows($cek) > 0){
            $data_user = mysqli_fetch_assoc($cek);
            
            // Menyimpan informasi user ke dalam session agar sinkron dengan dashboard
            $_SESSION["user"] = [
                "id_user"  => $data_user["id_user"],
                "username" => $data_user["username"],
                "role"     => $data_user["role"] // Tersedia pilihan: admin, pendaftaran, medis, apotek
            ];
            
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Username atau Password salah!";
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
        .card { border-radius: 15px; }
    </style>
</head>
<body>

    <div class="container mt-5 pt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body p-5 bg-white rounded">
                        <h3 class="text-center mb-2 fw-bold text-success">Puskesmas</h3>
                        <p class="text-center text-muted small mb-4">Silakan masuk untuk mengelola data</p>

                        <?php if($message): ?>
                            <div class="alert alert-danger p-2 text-center small"><?= $message ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-success w-100 mt-3 py-2 fw-bold shadow-sm">Masuk Dashboard</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none text-success fw-bold">Daftar di sini</a></small><br>
                            <hr class="my-3">
                            <small><a href="index.php" class="text-decoration-none text-muted">&larr; Kembali ke Beranda</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>