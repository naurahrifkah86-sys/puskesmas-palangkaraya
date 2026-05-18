<?php 
    session_start();
    
    // Mengosongkan semua data session
    $_SESSION = [];
    
    // Memastikan semua variabel session lepas
    session_unset();
    
    // Menghancurkan session yang tersisa di server
    session_destroy();
    
    // Alihkan kembali ke halaman login
    header("Location: login.php");
    exit;
?>