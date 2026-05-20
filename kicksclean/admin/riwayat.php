<?php
require_once 'auth_admin.php';
require_once 'functions.php';

if (isset($_POST['update_status'])) {
    $id_pesanan = (int) ($_POST['id_pesanan'] ?? 0);
    $status_baru = strtolower(trim($_POST['status_pesanan'] ?? ''));

    $allowedStatuses = [
        'menunggu' => 'Pending',
        'proses' => 'Proses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    if ($id_pesanan > 0 && isset($allowedStatuses[$status_baru])) {
        $statusDb = $allowedStatuses[$status_baru];

        if ($statusDb === 'Proses' || $statusDb === 'Selesai') {
            $sqlUpdate = "UPDATE pesanan SET status_pesanan = ?, status_pembayaran = 'Sudah Bayar' WHERE id_pesanan = ?";
        } elseif ($statusDb === 'Pending') {
            $sqlUpdate = "UPDATE pesanan SET status_pesanan = ?, status_pembayaran = 'Belum Bayar' WHERE id_pesanan = ?";
        } else {
            $sqlUpdate = "UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?";
        }

        $stmt = mysqli_prepare($conn, $sqlUpdate);
        mysqli_stmt_bind_param($stmt, "si", $statusDb, $id_pesanan);
        mysqli_stmt_execute($stmt);
    }

    redirect('riwayat.php');
}

$filter = strtolower(trim($_GET['status'] ?? 'semua'));

$allowedFilter = ['semua', 'proses', 'selesai', 'dibatalkan', 'menunggu'];
if (!in_array($filter, $allowedFilter, true)) {
    $filter = 'semua';
}

$filterDbMap = [
    'proses' => 'Proses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan',
    'menunggu' => 'Pending',
];

$baseSql = "
    SELECT p.*, u.username, GROUP_CONCAT(l.jenis_layanan SEPARATOR ', ') AS layanan_list
    FROM pesanan p
    JOIN users u ON p.id_users = u.id_users
    LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
    LEFT JOIN layanan l ON dp.id_layanan = l.id_layanan
";

if ($filter === 'semua') {
    $query_base = $baseSql . " GROUP BY p.id_pesanan ORDER BY p.tgl_pesan DESC";
    $pesanan = mysqli_query($conn, $query_base);
} else {
    $statusDb = $filterDbMap[$filter] ?? $filter;
    $query_base = $baseSql . " WHERE p.status_pesanan = ? GROUP BY p.id_pesanan ORDER BY p.tgl_pesan DESC";
    $stmt = mysqli_prepare($conn, $query_base);
    mysqli_stmt_bind_param($stmt, "s", $statusDb);
    mysqli_stmt_execute($stmt);
    $pesanan = mysqli_stmt_get_result($stmt);
}

$badge_cls = [
    'proses'     => 'badge-proses',
    'selesai'    => 'badge-selesai',
    'dibatalkan' => 'badge-dibatalkan',
    'menunggu'   => 'badge-menunggu',
];

function formatMetodePengambilan($metode) {
    $metode = trim(strtolower($metode));
    if ($metode === 'pickup') {
        return 'Kurir Jemput';
    }
    if ($metode === 'drop-off' || $metode === 'dropoff' || $metode === 'drop off') {
        return 'Antar Sendiri';
    }
    return $metode !== '' ? ucwords($metode) : '-';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Pesanan — KicksClean Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
  <div class="topbar">
    <h1 class="topbar-title">Riwayat Pesanan</h1>
  </div>

  <div class="filter-container">
    <a href="riwayat.php?status=semua" class="filter-pill <?= $filter == 'semua' ? 'active' : '' ?>">Semua</a>
    <a href="riwayat.php?status=menunggu" class="filter-pill <?= $filter == 'menunggu' ? 'active' : '' ?>">Menunggu</a>
    <a href="riwayat.php?status=proses" class="filter-pill <?= $filter == 'proses' ? 'active' : '' ?>">Proses</a>
    <a href="riwayat.php?status=selesai" class="filter-pill <?= $filter == 'selesai' ? 'active' : '' ?>">Selesai</a>
    <a href="riwayat.php?status=dibatalkan" class="filter-pill <?= $filter == 'dibatalkan' ? 'active' : '' ?>">Dibatalkan</a>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID Pesanan</th>
          <th>Layanan</th>
          <th>Pelanggan</th>
          <th>Tanggal</th>
          <th>Harga</th>
          <th>Jenis Pengiriman</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($pesanan && mysqli_num_rows($pesanan) > 0):
          while ($row = mysqli_fetch_assoc($pesanan)):
            $s = strtolower($row['status_pesanan'] ?? '');
            if ($s === 'pending') {
                $s = 'menunggu';
            }
            $displayId = is_numeric($row['id_pesanan']) ? '#KC-' . str_pad($row['id_pesanan'], 3, '0', STR_PAD_LEFT) : $row['id_pesanan'];
        ?>
        <tr>
          <td class="order-id"><?= htmlspecialchars($displayId) ?></td>
          <td><?= htmlspecialchars(strtoupper($row['layanan_list'] ?? '-')) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= formatTanggal($row['tgl_pesan']) ?></td>
          <td style="font-weight:600;"><?= formatRp($row['total_harga']) ?></td>
          <td><?= htmlspecialchars(formatMetodePengambilan($row['metode_pengambilan'] ?? '')) ?></td>
          <td>
            <form method="POST" action="riwayat.php" style="margin: 0; display: inline-block;">
              <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan'] ?>">
              <input type="hidden" name="update_status" value="1">
              <select name="status_pesanan" onchange="this.form.submit()" class="badge-select <?= $badge_cls[$s] ?? 'badge-menunggu' ?>">
                <option value="menunggu" <?= $s == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                <option value="proses" <?= $s == 'proses' ? 'selected' : '' ?>>Proses</option>
                <option value="selesai" <?= $s == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="dibatalkan" <?= $s == 'dibatalkan' ? 'selected' : '' ?>>Batal</option>
              </select>
            </form>
          </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="7" style="text-align:center; padding:24px; color:#6b7280;">Tidak ada data pesanan untuk filter ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
