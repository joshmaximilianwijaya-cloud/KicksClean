<?php
require_once 'functions.php';

// --- LOGIKA FORM PROCESSING (CREATE & UPDATE) ---
if (isset($_POST['simpan_layanan'])) {
    echo "<div style='background:#fffbeb;color:#92400e;padding:10px;border-radius:10px;margin:12px 0;'>DEBUG: submit simpan_layanan terdeteksi</div>";

    $id = mysqli_real_escape_string($conn, $_POST['id_layanan']);
    $nama = mysqli_real_escape_string($conn, $_POST['jenis_layanan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = intval($_POST['harga']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    // handle gambar upload (opsional saat update)
    $gambarFileName = null;
    if (!empty($_FILES['gambar']['name'])) {
        $gambarName = $_FILES['gambar']['name'];
        $gambarTmp = $_FILES['gambar']['tmp_name'];

        $ext = strtolower(pathinfo($gambarName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed, true)) {
            $newName = 'layanan_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
            $targetDir = __DIR__ . '/../assets/uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $targetPath = $targetDir . $newName;

            if (move_uploaded_file($gambarTmp, $targetPath)) {
                $gambarFileName = $newName;
            }
        }
    }

    if (empty($id)) {
        // CREATE (wajib gambar)
        if ($gambarFileName === null) {
            // redirect balik bila gambar tidak valid
            redirect('layanan.php');
        }
        $query = "INSERT INTO layanan (jenis_layanan, deskripsi, harga, gambar, kategori) VALUES ('$nama', '$deskripsi', '$harga', '$gambarFileName', '$kategori')";
    } else {
        // UPDATE (gambar opsional)
        if ($gambarFileName !== null) {
            $query = "UPDATE layanan SET jenis_layanan='$nama', deskripsi='$deskripsi', harga='$harga', gambar='$gambarFileName', kategori='$kategori' WHERE id_layanan='$id'";
        } else {
            $query = "UPDATE layanan SET jenis_layanan='$nama', deskripsi='$deskripsi', harga='$harga', kategori='$kategori' WHERE id_layanan='$id'";
        }
    }

    $ok = mysqli_query($conn, $query);
    if (!$ok) {
        // tampilkan error agar ketahuan kenapa insert/update gagal
        $err = mysqli_error($conn);
        echo "<div style='background:#fee2e2;color:#991b1b;padding:12px;border-radius:10px;margin:12px 0;'>Gagal simpan layanan: " . htmlspecialchars($err, ENT_QUOTES, 'UTF-8') . "</div>";
        echo "<pre style='background:#f8fafc;border:1px solid #e5e7eb;padding:12px;overflow:auto;'>Query: " . htmlspecialchars($query, ENT_QUOTES, 'UTF-8') . "</pre>";
        // jangan redirect supaya bisa dibaca
    } else {
        redirect('layanan.php');
    }
}



// --- LOGIKA ACTION PROCESSING (DELETE) ---
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    
    // Check if the service is used in detail_pesanan
    $checkQuery = "SELECT COUNT(*) as total FROM detail_pesanan WHERE id_layanan = '$id_hapus'";
    $checkResult = mysqli_query($conn, $checkQuery);
    $checkRow = mysqli_fetch_assoc($checkResult);
    
    if ($checkRow['total'] > 0) {
        $_SESSION['error_message'] = "Layanan tidak dapat dihapus karena sudah ada di riwayat pesanan pelanggan.";
    } else {
        $deleteQuery = "DELETE FROM layanan WHERE id_layanan = '$id_hapus'";
        if (mysqli_query($conn, $deleteQuery)) {
            $_SESSION['success_message'] = "Layanan berhasil dihapus.";
        } else {
            $_SESSION['error_message'] = "Gagal menghapus layanan: " . mysqli_error($conn);
        }
    }
    redirect('layanan.php');
}

// Fetch active record to fill update form if requested
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = intval($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM layanan WHERE id_layanan='$id_edit'");
    if ($res) {
        $edit_data = mysqli_fetch_assoc($res);
    }
}

// READ data to render cards grid
$data_layanan = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id_layanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Layanan — KicksClean Admin</title>
  <link rel="stylesheet" href="admin.css">
  <style>
    .crud-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 32px;
    }
  </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
  <div class="topbar">
    <h1 class="topbar-title">Kelola Layanan</h1>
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

  <!-- COMPACT FORM INPUT (CREATE / UPDATE WINDOW) -->
  <div class="crud-box">
    <h3 style="font-size:14px; font-weight:700; margin-bottom:14px; text-transform:uppercase;">
        <?= $edit_data ? 'Edit Data Layanan' : 'Tambah Layanan Baru' ?>
    </h3>
    <form method="POST" action="layanan.php" enctype="multipart/form-data">
      <input type="hidden" name="id_layanan" value="<?= $edit_data['id_layanan'] ?? '' ?>">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div class="form-group">
          <label>Nama Layanan</label>
          <input type="text" name="jenis_layanan" class="form-control" required placeholder="Contoh: FAST CLEANING" value="<?= htmlspecialchars($edit_data['jenis_layanan'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Kategori</label>
          <select name="kategori" class="form-control" required>
            <?php
              $kategoriOptions = [
                'sneakers_treatment' => 'SNEAKERS TREATMENT',
                'repaint_recolor' => 'REPAINT/RECOLOR',
                'special_treatment' => 'SPECIAL TREATMENT'
              ];
              $selectedKategori = $edit_data['kategori'] ?? 'sneakers_treatment';
            ?>
            <?php foreach ($kategoriOptions as $k => $label): ?>
              <option value="<?= $k ?>" <?= ($selectedKategori === $k ? 'selected' : '') ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px;">
        <div class="form-group">
          <label>Harga (IDR)</label>
          <input type="number" name="harga" class="form-control" required placeholder="Contoh: 35000" value="<?= $edit_data['harga'] ?? '' ?>">
        </div>
        <div class="form-group">
          <label>Upload Gambar</label>
          <input type="file" name="gambar" class="form-control" accept="image/*" <?= $edit_data ? '' : 'required' ?>>
          <?php if($edit_data && !empty($edit_data['gambar'])): ?>
            <div style="margin-top:10px;">
              <img src="../assets/uploads/<?= htmlspecialchars($edit_data['gambar']) ?>" alt="Gambar layanan" style="width:80px; height:60px; object-fit:cover; border-radius:8px; border:1px solid #e5e7eb;">
            </div>
          <?php endif; ?>
          <p style="font-size:12px;color:#6b7280;margin-top:8px;">Format: jpg/jpeg/png/webp</p>
        </div>
      </div>


      <div class="form-group" style="margin-top: 16px;">
        <label>Deskripsi Layanan</label>
        <input type="text" name="deskripsi" class="form-control" required placeholder="Masukkan detail durasi/cakupan cuci..." value="<?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?>">
      </div>

      <button type="submit" name="simpan_layanan" class="btn btn-primary">+ Simpan Layanan</button>
      <?php if($edit_data): ?>
        <a href="layanan.php" class="btn btn-edit" style="margin-left:8px;">Batal</a>
      <?php endif; ?>

    </form>
  </div>

  <!-- DYNAMIC CARDS LIST (MATCHING FIGMA CARD SYSTEM) -->
  <div class="layanan-grid">
    <?php if ($data_layanan && mysqli_num_rows($data_layanan) > 0):
      while ($row = mysqli_fetch_assoc($data_layanan)):
    ?>
    <div class="layanan-card">
    <div class="layanan-img-placeholder" style="background-image: url('<?= !empty($row['gambar']) ? '../assets/uploads/' . htmlspecialchars($row['gambar']) : '' ?>'); background-size: cover; background-position: center;">
        <?php if (empty($row['gambar'])): ?>
          <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        <?php endif; ?>
      </div>

      <div class="layanan-body">
        <h3><?= htmlspecialchars($row['jenis_layanan']) ?></h3>

        <div class="price"><?= formatRp($row['harga']) ?></div>
        <div class="desc"><?= htmlspecialchars($row['deskripsi']) ?></div>
        <div class="layanan-actions">
          <a href="layanan.php?edit=<?= $row['id_layanan'] ?>" class="btn btn-edit">Edit</a>
          <a href="#" onclick="showDeleteConfirm('<?= $row['id_layanan'] ?>', '<?= htmlspecialchars($row['jenis_layanan'], ENT_QUOTES, 'UTF-8') ?>'); return false;" class="btn btn-danger">Hapus</a>
        </div>
      </div>
    </div>
    <?php endwhile; else: ?>
      <p style="grid-column: 1/-1; text-align:center; color:#6b7280; padding:40px;">Belum ada data layanan di database.</p>
    <?php endif; ?>
  </div>
</div>

<div id="delete-modal" class="custom-modal">
    <div class="custom-modal-backdrop" onclick="closeDeleteModal()"></div>
    <div class="custom-modal-card">
        <h3 class="modal-title">Konfirmasi Hapus</h3>
        <p class="modal-text">Apakah Anda yakin ingin menghapus layanan <span id="modal-service-name" style="font-weight: 700; color: #ef4444;"></span>?</p>
        <div class="modal-actions">
            <button type="button" class="btn-modal btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <button type="button" class="btn-modal btn-confirm" onclick="submitDeleteService()">Ya, Hapus</button>
        </div>
    </div>
</div>

<form id="delete-form" method="GET" action="layanan.php">
    <input type="hidden" name="hapus" id="delete-id-input" value="">
</form>

<script>
function showDeleteConfirm(id, serviceName) {
    document.getElementById('delete-id-input').value = id;
    document.getElementById('modal-service-name').innerText = serviceName;
    document.getElementById('delete-modal').classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.remove('show');
}

function submitDeleteService() {
    document.getElementById('delete-form').submit();
}
</script>

</body>
</html>
