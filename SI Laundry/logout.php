<?php
    session_start();
    
    // Menghapus semua data session yang tersimpan saat ini
    $_SESSION = array();
    session_destroy();
    
    // Alihkan langsung ke halaman login aplikasi laundry
    header('location: login.php');
    exit;
?>