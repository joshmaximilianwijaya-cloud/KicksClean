<?php
// functions.php - Global Helper Functions & DB Connection Initialization
require_once '../includes/koneksi.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function formatRp($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatTanggal($tanggal) {
    return date('d M Y', strtotime($tanggal));
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>
