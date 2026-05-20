<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Cek apakah user udah login atau belum
if (!isset($_SESSION['user_id'])) {
    // Kalau belum login, tendang balik ke halaman login utama
    header("Location: ../login.php"); 
    exit;
}

// 2. Cek apakah role-nya beneran admin
// Pastikan nama session 'role' ini SAMA PERSIS dengan yang lu set di login.php
if ($_SESSION['role'] !== 'admin') {
    // Kalau dia login tapi bukan admin (misal customer biasa), tendang ke index
    header("Location: ../index.php"); 
    exit;
}
?>