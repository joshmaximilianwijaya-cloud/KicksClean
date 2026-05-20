<?php
require_once 'functions.php';

// Fetch stats dynamically
$total_layanan    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM layanan"))['c'] ?? 0;
$pesanan_masuk    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM pesanan WHERE status_pesanan='proses'"))['c'] ?? 0;
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga),0) AS c FROM pesanan WHERE status_pesanan='selesai'"))['c'] ?? 0;

// Recent orders query with table joins
$sql_recent = "
    SELECT 
        p.id_pesanan, p.tgl_pesan, p.status_pesanan, p.total_harga, u.username,
        GROUP_CONCAT(l.jenis_layanan SEPARATOR ', ') AS layanan_list
    FROM pesanan p
    JOIN users u ON p.id_users = u.id_users
    LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
    LEFT JOIN layanan l ON dp.id_layanan = l.id_layanan
    GROUP BY p.id_pesanan
    ORDER BY p.tgl_pesan DESC
    LIMIT 5
";
$recent = mysqli_query($conn, $sql_recent);

$badge_cls = [
    'proses'     => 'badge-proses',
    'selesai'    => 'badge-selesai',
    'dibatalkan' => 'badge-dibatalkan',
    'menunggu'   => 'badge-menunggu',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard — KicksClean Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
  <div class="topbar">
    <h1 class="topbar-title">Dashboard</h1>
  </div>

  <!-- STAT CARDS -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-label">Total Layanan</div>
      <div class="stat-value"><?= $total_layanan ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Pesanan Masuk</div>
      <div class="stat-value"><?= $pesanan_masuk ?></div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Total Pendapatan</div>
      <div class="stat-value"><?= formatRp($total_pendapatan) ?></div>
    </div>
  </div>

  <!-- RECENT ORDERS TABLE -->
  <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
    <h2 style="font-size:16px; font-weight:700;">Pesanan Terbaru</h2>
    <a href="riwayat.php" class="btn btn-sm btn-edit">Lihat Semua →</a>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID Pesanan</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Tanggal</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recent && mysqli_num_rows($recent) > 0):
          while ($row = mysqli_fetch_assoc($recent)):
            $s = strtolower($row['status_pesanan'] ?? '');
            if ($s === 'pending') {
                $s = 'menunggu';
            }
            $displayId = is_numeric($row['id_pesanan']) ? '#KC-' . str_pad($row['id_pesanan'], 3, '0', STR_PAD_LEFT) : $row['id_pesanan'];
        ?>
        <tr>
          <td class="order-id"><?= htmlspecialchars($displayId) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars(strtoupper($row['layanan_list'] ?? '-')) ?></td>
          <td><?= formatTanggal($row['tgl_pesan']) ?></td>
          <td style="font-weight:600;"><?= formatRp($row['total_harga']) ?></td>
          <td><span class="badge <?= $badge_cls[$s] ?? 'badge-menunggu' ?>"><?= ucfirst($s) ?></span></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="6" style="text-align:center; padding:24px; color:#6b7280;">Belum ada pesanan masuk.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
