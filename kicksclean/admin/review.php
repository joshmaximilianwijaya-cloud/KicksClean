<?php
// Fitur admin review dimatikan.
// Halaman ini sengaja di-disable supaya tidak ada CRUD review.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
header('Location: dashboard.php');
exit();

