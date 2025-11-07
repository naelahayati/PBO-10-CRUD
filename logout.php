<?php
session_start(); 
session_destroy(); // Hapus semua session
header("location:login.php?pesan=logout"); // Arahkan ke halaman login dengan pesan
exit;
?>