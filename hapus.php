<?php 
    session_start();
    include 'koneksi.php';

    // Proteksi halaman - pastikan user sudah login sebelum bisa menghapus data
    if(!isset($_SESSION["user"])){
        header("Location: login.php");
        exit;
    }

    if(isset($_GET["id"])){
        // Mengamankan parameter ID dan menyesuaikan dengan kolom id_pasien
        $id_pasien = mysqli_real_escape_string($conn, $_GET["id"]);
        
        // Query hapus disesuaikan ke tabel pasien
        $query = "DELETE FROM pasien WHERE id_pasien = '$id_pasien'";
        $result = mysqli_query($conn, $query);

        if(mysqli_affected_rows($conn) > 0){
            echo "<script>
                    alert('Data Pasien Berhasil dihapus'); 
                    window.location.href = 'dashboard.php';
                </script>";
        } else { 
            echo "<script>
                    alert('Data Pasien Gagal dihapus atau tidak ditemukan'); 
                    window.location.href = 'dashboard.php';
                </script>";
        }
    } else {
        // Jika tidak ada ID di URL, langsung kembalikan ke dashboard
        header("Location: dashboard.php");
        exit;
    }
?>