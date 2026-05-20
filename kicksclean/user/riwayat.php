<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "../includes/koneksi.php";

$id_user = (int) $_SESSION["user_id"];

if (isset($_POST['action']) && $_POST['action'] === 'cancel_order') {
    $cancel_id = trim($_POST['id_pesanan'] ?? '');
    if ($cancel_id !== '') {
        $stmt_check = mysqli_prepare($conn, "SELECT status_pesanan FROM pesanan WHERE id_pesanan = ? AND id_users = ?");
        mysqli_stmt_bind_param($stmt_check, "si", $cancel_id, $id_user);
        mysqli_stmt_execute($stmt_check);
        $res_check = mysqli_stmt_get_result($stmt_check);
        if ($row_check = mysqli_fetch_assoc($res_check)) {
            if ($row_check['status_pesanan'] === 'Pending') {
                $stmt_update = mysqli_prepare($conn, "UPDATE pesanan SET status_pesanan = 'Dibatalkan' WHERE id_pesanan = ?");
                mysqli_stmt_bind_param($stmt_update, "s", $cancel_id);
                if (mysqli_stmt_execute($stmt_update)) {
                    $_SESSION['success_message'] = "Pesanan Anda berhasil dibatalkan.";
                } else {
                    $_SESSION['error_message'] = "Gagal membatalkan pesanan. Silakan coba lagi.";
                }
            } else {
                $_SESSION['error_message'] = "Pesanan ini tidak dapat dibatalkan karena statusnya sudah diproses.";
            }
        } else {
            $_SESSION['error_message'] = "Pesanan tidak ditemukan.";
        }
    }
    header("Location: riwayat.php");
    exit();
}

$filter = $_GET["status"] ?? "semua";
$filter = strtolower(trim($filter));

$allowed = ["semua", "selesai", "proses", "pending", "dibatalkan"];
if (!in_array($filter, $allowed, true)) {
    $filter = "semua";
}

$filterKategori = $_GET["kategori"] ?? "semua";
$filterKategori = strtolower(trim($filterKategori));

$allowedKategori = ["semua", "special_treatment", "sneakers_treatment", "repaint_recolor"];
if (!in_array($filterKategori, $allowedKategori, true)) {
    $filterKategori = "semua";
}

$statusMap = [
    "selesai" => "Selesai",
    "proses" => "Proses",
    "pending" => "Pending",
    "dibatalkan" => "Dibatalkan",
];

$conditions = ["p.id_users = ?"];
$params = [$id_user];
$types = "i";

if ($filter !== "semua") {
    $statusDb = $statusMap[$filter] ?? $filter;
    $conditions[] = "p.status_pesanan = ?";
    $params[] = $statusDb;
    $types .= "s";
}

if ($filterKategori !== "semua") {
    $conditions[] = "p.id_pesanan IN (
        SELECT dp2.id_pesanan 
        FROM detail_pesanan dp2
        JOIN layanan l2 ON dp2.id_layanan = l2.id_layanan
        WHERE l2.kategori = ?
    )";
    $params[] = $filterKategori;
    $types .= "s";
}

$whereClause = implode(" AND ", $conditions);

$sql = "SELECT p.id_pesanan, p.tgl_pesan, p.status_pesanan, p.total_harga
        FROM pesanan p
        WHERE $whereClause
        GROUP BY p.id_pesanan
        ORDER BY p.tgl_pesan DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$title = "Riwayat Pesanan - KicksClean";
include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="halaman-riwayat">
    <div class="riwayat-container">
        <div class="riwayat-header">
            <h1>Riwayat</h1>
        </div>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div style="background: rgba(254, 226, 226, 0.95); color: #b91c1c; padding: 16px 20px; border-radius: 16px; margin-bottom: 24px; font-weight: 600; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgba(239, 68, 68, 0.2); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); box-shadow: 0 4px 20px rgba(239, 68, 68, 0.05); font-family: 'Segoe UI', Roboto, sans-serif; font-size: 14px;">
                <span><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></span>
                <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; color: #b91c1c; cursor: pointer; font-size: 20px; font-weight: 700; line-height: 1; padding: 0; margin-left: 10px;">&times;</button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div style="background: rgba(236, 253, 245, 0.95); color: #047857; padding: 16px 20px; border-radius: 16px; margin-bottom: 24px; font-weight: 600; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgba(16, 185, 129, 0.2); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); box-shadow: 0 4px 20px rgba(16, 185, 129, 0.05); font-family: 'Segoe UI', Roboto, sans-serif; font-size: 14px;">
                <span><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></span>
                <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; color: #047857; cursor: pointer; font-size: 20px; font-weight: 700; line-height: 1; padding: 0; margin-left: 10px;">&times;</button>
            </div>
        <?php endif; ?>

        <div class="filter-card">
            <div class="status-tabs">
                <a href="riwayat.php?status=semua&kategori=<?= $filterKategori ?>" class="status-tab <?= $filter === 'semua' ? 'active' : '' ?>">Semua Pesanan</a>
                <a href="riwayat.php?status=pending&kategori=<?= $filterKategori ?>" class="status-tab <?= $filter === 'pending' ? 'active' : '' ?>">Menunggu Konfirmasi</a>
                <a href="riwayat.php?status=proses&kategori=<?= $filterKategori ?>" class="status-tab <?= $filter === 'proses' ? 'active' : '' ?>">Diproses</a>
                <a href="riwayat.php?status=selesai&kategori=<?= $filterKategori ?>" class="status-tab <?= $filter === 'selesai' ? 'active' : '' ?>">Pesanan Selesai</a>
                <a href="riwayat.php?status=dibatalkan&kategori=<?= $filterKategori ?>" class="status-tab <?= $filter === 'dibatalkan' ? 'active' : '' ?>">Dibatalkan</a>
            </div>

            <div class="kategori-pills">
                <a href="riwayat.php?status=<?= $filter ?>&kategori=semua" class="kategori-pill <?= $filterKategori === 'semua' ? 'active' : '' ?>">Semua Layanan</a>
                <a href="riwayat.php?status=<?= $filter ?>&kategori=special_treatment" class="kategori-pill <?= $filterKategori === 'special_treatment' ? 'active' : '' ?>">Special Treatment</a>
                <a href="riwayat.php?status=<?= $filter ?>&kategori=sneakers_treatment" class="kategori-pill <?= $filterKategori === 'sneakers_treatment' ? 'active' : '' ?>">Sneakers Treatment</a>
                <a href="riwayat.php?status=<?= $filter ?>&kategori=repaint_recolor" class="kategori-pill <?= $filterKategori === 'repaint_recolor' ? 'active' : '' ?>">Repaint/Recolor</a>
            </div>
        </div>

        <div class="riwayat-cards">
            <?php
            $statusInfo = [
                'Pending'    => ['label' => 'Menunggu Konfirmasi', 'class' => 'status-menunggu'],
                'Proses'     => ['label' => 'Pesanan Diproses',     'class' => 'status-proses'],
                'Selesai'    => ['label' => 'Pesanan Selesai',      'class' => 'status-selesai'],
                'Dibatalkan' => ['label' => 'Pesanan Dibatalkan',    'class' => 'status-dibatalkan'],
            ];

            $kategoriLabels = [
                'sneakers_treatment' => 'Sneakers Treatment',
                'special_treatment'  => 'Special Treatment',
                'repaint_recolor'    => 'Repaint/Recolor'
            ];

            if ($hasil && mysqli_num_rows($hasil) > 0) {
                $sql_details = "SELECT dp.*, l.jenis_layanan, l.kategori
                                FROM detail_pesanan dp
                                JOIN layanan l ON dp.id_layanan = l.id_layanan
                                WHERE dp.id_pesanan = ?";
                $stmt_details = mysqli_prepare($conn, $sql_details);

                while ($row = mysqli_fetch_assoc($hasil)) {
                    $formattedId = is_numeric($row["id_pesanan"]) ? "#KC-" . str_pad($row["id_pesanan"], 3, "0", STR_PAD_LEFT) : $row["id_pesanan"];
                    $statusName = $row["status_pesanan"] ?? 'Pending';
                    $sLabel = $statusInfo[$statusName]['label'] ?? $statusName;
                    $sClass = $statusInfo[$statusName]['class'] ?? 'status-menunggu';
                    $formattedDate = date("d M Y H:i:s", strtotime($row["tgl_pesan"]));

                    mysqli_stmt_bind_param($stmt_details, "s", $row['id_pesanan']);
                    mysqli_stmt_execute($stmt_details);
                    $res_details = mysqli_stmt_get_result($stmt_details);

                    $services_list = [];
                    $categories_list = [];
                    $total_items = mysqli_num_rows($res_details);

                    while ($detail = mysqli_fetch_assoc($res_details)) {
                        $services_list[] = strtoupper($detail['jenis_layanan']);
                        $cat_label = $kategoriLabels[$detail['kategori']] ?? $detail['kategori'];
                        $categories_list[] = $cat_label;
                    }

                    $unique_services = array_unique($services_list);
                    $unique_categories = array_unique($categories_list);

                    $services_str = !empty($unique_services) ? implode(", ", $unique_services) : "BELUM ADA LAYANAN";
                    $categories_str = !empty($unique_categories) ? implode(" - ", $unique_categories) : "-";
                    $average_price = $total_items > 0 ? $row['total_harga'] / $total_items : 0;

                    $waText = urlencode("Halo Admin KicksClean, saya ingin bertanya tentang pesanan saya dengan ID " . $formattedId);
                    $waLink = "https://wa.me/62895326162340?text=" . $waText;
            ?>
                    <div class="order-card">
                        <div class="order-card-header">
                            <div class="header-col">
                                <span class="header-label">Status Pesanan</span>
                                <span class="header-value <?= $sClass ?>"><?= htmlspecialchars($sLabel) ?></span>
                            </div>
                            <div class="header-col">
                                <span class="header-label">Nomor Pesanan</span>
                                <span class="header-value order-id"><?= htmlspecialchars($formattedId) ?></span>
                            </div>
                            <div class="header-col" style="align-items: flex-end;">
                                <span class="header-label">Tanggal Transaksi</span>
                                <span class="header-value"><?= htmlspecialchars($formattedDate) ?></span>
                            </div>
                        </div>

                        <div class="order-card-body">
                            <div class="body-left">
                                <h3 class="services-title"><?= htmlspecialchars($services_str) ?></h3>
                                <p class="categories-subtitle"><?= htmlspecialchars($categories_str) ?></p>
                                <p class="item-count"><?= $total_items ?> Item</p>
                                <?php if ($total_items > 0): ?>
                                    <p class="price-per-item">Rp <?= number_format($average_price, 0, ",", ".") ?>/Item</p>
                                <?php endif; ?>
                                <span class="total-payment-label">Total Pembayaran</span>
                                <span class="total-payment-value">Rp <?= number_format($row['total_harga'], 0, ",", ".") ?>,00</span>
                            </div>
                            <div class="body-right">
                                <span class="shop-name">KicksClean</span>
                                <a href="<?= $waLink ?>" target="_blank" class="btn-hubungi-admin">Hubungi Admin</a>
                                <?php if ($statusName === 'Pending'): ?>
                                    <a href="#" onclick="showCancelConfirm('<?= $row['id_pesanan'] ?>', '<?= $formattedId ?>'); return false;" class="btn-batalkan-pesanan">Batalkan Pesanan</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
            ?>
                <div class="empty-state">
                    <h3>Belum Ada Transaksi</h3>
                    <p>Silakan buat pesanan baru untuk melihat riwayat transaksi Anda dengan filter ini.</p>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<div id="cancel-modal" class="custom-modal">
    <div class="custom-modal-backdrop" onclick="closeCancelModal()"></div>
    <div class="custom-modal-card">
        <h3 class="modal-title">Konfirmasi Pembatalan</h3>
        <p class="modal-text">Apakah Anda yakin ingin membatalkan pesanan <span id="modal-order-id" style="font-weight: 700; color: #ff6b35;"></span>?</p>
        <div class="modal-actions">
            <button type="button" class="btn-modal btn-cancel" onclick="closeCancelModal()">Kembali</button>
            <button type="button" class="btn-modal btn-confirm" onclick="submitCancelOrder()">Ya, Batalkan</button>
        </div>
    </div>
</div>

<form id="cancel-form" method="POST" action="riwayat.php">
    <input type="hidden" name="action" value="cancel_order">
    <input type="hidden" id="cancel-id-input" name="id_pesanan" value="">
</form>

<script>
function showCancelConfirm(id, displayId) {
    document.getElementById('cancel-id-input').value = id;
    document.getElementById('modal-order-id').innerText = displayId;
    document.getElementById('cancel-modal').classList.add('show');
}

function closeCancelModal() {
    document.getElementById('cancel-modal').classList.remove('show');
}

function submitCancelOrder() {
    document.getElementById('cancel-form').submit();
}
</script>

</body>
</html>
