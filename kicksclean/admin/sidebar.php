<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$username = $_SESSION['username'] ?? 'Admin';
?>
<div class="sidebar">
  <div class="sidebar-top">
    <h2>Admin Panel</h2>
    <div class="sidebar-menu">
      <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
      <a href="layanan.php" class="<?= $current_page == 'layanan.php' ? 'active' : '' ?>">Layanan</a>

      <a href="riwayat.php" class="<?= $current_page == 'riwayat.php' ? 'active' : '' ?>">Riwayat Pesanan</a>

      <a href="../user/logout.php" class="logout-link">Logout</a>

    </div>
  </div>

  <div class="sidebar-footer">
    <div class="avatar">J</div>
    <div class="user-info">
      <h4><?= htmlspecialchars($username) ?></h4>
      <p> Admin</p>
    </div>
  </div>
</div>



