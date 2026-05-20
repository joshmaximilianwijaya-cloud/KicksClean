<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../includes/koneksi.php";

$userId = (int) $_SESSION["user_id"];

// Fetch all services
$layananResult = mysqli_query($conn, "SELECT * FROM layanan");
$services = [];
while ($row = mysqli_fetch_assoc($layananResult)) {
    $services[$row['kategori']][] = $row;
}

// Fetch payment methods
$metodeResult = mysqli_query($conn, "SELECT * FROM metode_pembayaran");
$metodePembayaran = [];
if($metodeResult) {
    while ($row = mysqli_fetch_assoc($metodeResult)) {
        $metodePembayaran[] = $row;
    }
}

// Handle POST submit
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $cartData = json_decode($_POST['cart_data'], true);
    $metodePengambilan = $_POST['metode_pengambilan'] ?? 'Drop-off';
    $alamat = $_POST['alamat'] ?? '';
    $idMetode = (int)($_POST['id_metode'] ?? 0);
    
    if (!empty($cartData) && $idMetode > 0) {
        $totalHarga = 0;
        foreach ($cartData as $item) {
            $totalHarga += (int)$item['harga'];
        }
        
        $statusDefault = 'Pending';
        $statusPembayaran = 'Belum Bayar';
        $tglPesan = date('Y-m-d H:i:s');
        
        // Generate a clean sequential numeric ID (e.g. 1, 2, 3)
        $maxId = 0;
        $resId = mysqli_query($conn, "SELECT id_pesanan FROM pesanan");
        if ($resId) {
            while ($rowId = mysqli_fetch_assoc($resId)) {
                $idStr = $rowId['id_pesanan'];
                if (is_numeric($idStr)) {
                    $val = (int)$idStr;
                    if ($val > $maxId) {
                        $maxId = $val;
                    }
                }
            }
        }
        $idPesananStr = (string)($maxId + 1);
        
        $buktiTransfer = null;
        if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/uploads/bukti/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $ext = pathinfo($_FILES['bukti_transfer']['name'], PATHINFO_EXTENSION);
            $fileName = $idPesananStr . '.' . $ext;
            if (move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], $uploadDir . $fileName)) {
                $buktiTransfer = $fileName;
            }
        }
        
        mysqli_begin_transaction($conn);
        try {
            $stmtPesan = mysqli_prepare($conn, "INSERT INTO pesanan (id_pesanan, id_users, tgl_pesan, metode_pengambilan, alamat, id_metode, status_pembayaran, status_pesanan, total_harga, bukti_transfer) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmtPesan, "sisssissis", $idPesananStr, $userId, $tglPesan, $metodePengambilan, $alamat, $idMetode, $statusPembayaran, $statusDefault, $totalHarga, $buktiTransfer);
            mysqli_stmt_execute($stmtPesan);
            
            $stmtDetail = mysqli_prepare($conn, "INSERT INTO detail_pesanan (id_pesanan, id_layanan, merk_sepatu, deskripsi_sepatu) VALUES (?, ?, ?, ?)");
            foreach ($cartData as $item) {
                $idLayanan = (int)$item['id_layanan'];
                $merk = $item['merk'];
                $desc = $item['deskripsi'];
                mysqli_stmt_bind_param($stmtDetail, "siss", $idPesananStr, $idLayanan, $merk, $desc);
                mysqli_stmt_execute($stmtDetail);
            }
            
            mysqli_commit($conn);
            header("Location: riwayat.php");
            exit();
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $error = "Terjadi kesalahan saat memproses pesanan.";
        }
    }
}

$title = "Pesanan - KicksClean";
include "../includes/header.php";
include "../includes/navbar.php";
?>

<link rel="stylesheet" href="../assets/css/pesanan.css">

<div class="pesanan-page">
    <div class="pesanan-container">
        
        <form method="POST" action="" id="pesananForm" enctype="multipart/form-data">
            <input type="hidden" name="cart_data" id="cartDataInput" value="[]">
            
            <!-- DETAIL SEPATU -->
            <div class="section-title">Detail Sepatu</div>
            <div class="input-group">
                <label>Merk Sepatu</label>
                <input type="text" id="merkSepatu" class="form-input" placeholder="Contoh: New Balance" list="merkList">
                <datalist id="merkList">
                    <option value="Nike">
                    <option value="Adidas">
                    <option value="New Balance">
                    <option value="Vans">
                    <option value="Converse">
                    <option value="Puma">
                </datalist>
            </div>
            <div class="input-group mt-10">
                <label>Deskripsi Sepatu</label>
                <input type="text" id="deskripsiSepatu" class="form-input" placeholder="Hitam, Ukuran 40.............">
            </div>
            
            <button type="button" class="btn-tambahkan" id="btnTambahkan">Tambahkan</button>

            <!-- CART LIST (Shows what's added) -->
            <div id="cartList" class="cart-list mt-10"></div>

            <!-- LAYANAN -->
            <div class="section-title mt-20">Layanan</div>
            
            <?php 
            $kategoriLabels = [
                'sneakers_treatment' => 'Sneakers Treatment',
                'special_treatment' => 'Special Treatment',
                'repaint_recolor' => 'Repaint/Recolor'
            ];
            foreach ($kategoriLabels as $key => $label): 
                if (!isset($services[$key])) continue;
            ?>
            <div class="kategori-title"><?= htmlspecialchars($label) ?></div>
            <div class="layanan-grid">
                <?php foreach ($services[$key] as $srv): ?>
                <div class="layanan-card" data-id="<?= $srv['id_layanan'] ?>" data-harga="<?= $srv['harga'] ?>" data-nama="<?= htmlspecialchars($srv['jenis_layanan']) ?>">
                    <div class="layanan-name"><?= htmlspecialchars($srv['jenis_layanan']) ?></div>
                    <?php 
                        $gambarPath = !empty($srv['gambar']) ? '../assets/uploads/' . $srv['gambar'] : ''; 
                    ?>
                    <div class="layanan-img-placeholder" <?= $gambarPath ? 'style="background-image: url(\'' . htmlspecialchars($gambarPath, ENT_QUOTES) . '\'); background-size: cover; background-position: center;"' : '' ?>></div>
                    <div class="layanan-price">Rp <?= number_format($srv['harga'], 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>

            <!-- METODE PENGAMBILAN -->
            <div class="section-title mt-20">Metode Pengambilan</div>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="metode_pengambilan" value="Drop-off" checked> Drop-Off
                </label>
            </div>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="metode_pengambilan" value="Pickup"> Pickup
                </label>
            </div>
            
            <div class="input-group mt-10" id="alamatContainer" style="display:none;">
                <label>Alamat Pengambilan</label>
                <textarea name="alamat" class="form-input" rows="3" placeholder="Masukkan alamat lengkap..."></textarea>
            </div>

            <!-- RINGKASAN PEMBAYARAN -->
            <div class="section-title mt-20">Ringkasan Pembayaran</div>
            <div class="ringkasan-box">
                <div class="ringkasan-row">
                    <span>Harga Layanan :</span> <span id="summaryHarga">Rp0</span>
                </div>
                <div class="ringkasan-row">
                    <span>Item :</span> <span id="summaryItem">0</span>
                </div>
                <div class="ringkasan-row">
                    <span>Ongkir :</span> <span id="summaryOngkir">Rp0 (Drop-Off)</span>
                </div>
                <div class="ringkasan-row total">
                    <span>Total :</span> <span id="summaryTotal">Rp0</span>
                </div>
            </div>

            <!-- METODE PEMBAYARAN -->
            <div class="metode-pembayaran-row mt-20">
                <div class="section-title" style="margin:0;">Metode pembayaran</div>
                <select name="id_metode" id="metodeSelect" class="metode-select" required>
                    <option value="" data-nama="">Pilih Metode</option>
                    <?php foreach ($metodePembayaran as $mp): ?>
                    <option value="<?= $mp['id_metode'] ?>" data-nama="<?= strtolower($mp['nama_metode']) ?>"><?= htmlspecialchars($mp['nama_metode']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="input-group mt-10" id="buktiTransferContainer" style="display:none;">
                <label>Bukti Transfer</label>
                <input type="file" name="bukti_transfer" id="buktiTransfer" class="form-input" accept="image/*">
            </div>
            
            <button type="submit" class="btn-submit mt-20" id="btnSubmit" disabled>Buat Pesanan</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = [];
    let selectedLayanan = null;
    let ongkir = 0;
    
    const cards = document.querySelectorAll('.layanan-card');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            cards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            selectedLayanan = {
                id_layanan: this.dataset.id,
                harga: parseInt(this.dataset.harga),
                nama: this.dataset.nama
            };
        });
    });

    const btnTambahkan = document.getElementById('btnTambahkan');
    const merkInput = document.getElementById('merkSepatu');
    const descInput = document.getElementById('deskripsiSepatu');
    const cartList = document.getElementById('cartList');
    
    btnTambahkan.addEventListener('click', function() {
        const merk = merkInput.value.trim();
        const desc = descInput.value.trim();
        
        if (!merk) {
            alert("Harap isi Merk Sepatu!");
            return;
        }
        if (!selectedLayanan) {
            alert("Harap pilih Layanan di bawah terlebih dahulu!");
            return;
        }
        
        cart.push({
            merk: merk,
            deskripsi: desc,
            id_layanan: selectedLayanan.id_layanan,
            nama_layanan: selectedLayanan.nama,
            harga: selectedLayanan.harga
        });
        
        // Reset inputs
        merkInput.value = '';
        descInput.value = '';
        cards.forEach(c => c.classList.remove('selected'));
        selectedLayanan = null;
        
        renderCart();
        updateSummary();
    });
    
    function renderCart() {
        cartList.innerHTML = '';
        cart.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'cart-item';
            div.innerHTML = `
                <div>
                    <strong>${item.merk}</strong> - ${item.nama_layanan}<br>
                    <small>${item.deskripsi}</small>
                </div>
                <div>
                    Rp ${item.harga.toLocaleString('id-ID')}
                    <button type="button" class="btn-hapus" onclick="removeCartItem(${index})">X</button>
                </div>
            `;
            cartList.appendChild(div);
        });
        document.getElementById('cartDataInput').value = JSON.stringify(cart);
        
        document.getElementById('btnSubmit').disabled = cart.length === 0;
    }
    
    window.removeCartItem = function(index) {
        cart.splice(index, 1);
        renderCart();
        updateSummary();
    }
    
    const radioDrop = document.querySelector('input[value="Drop-off"]');
    const radioPickup = document.querySelector('input[value="Pickup"]');
    const alamatContainer = document.getElementById('alamatContainer');
    const summaryOngkir = document.getElementById('summaryOngkir');
    
    function updateOngkir() {
        if (radioPickup.checked) {
            alamatContainer.style.display = 'block';
            ongkir = 15000; // Example ongkir
            summaryOngkir.textContent = `Rp15.000 (Pickup)`;
        } else {
            alamatContainer.style.display = 'none';
            ongkir = 0;
            summaryOngkir.textContent = `Rp0 (Drop-Off)`;
        }
        updateSummary();
    }
    
    radioDrop.addEventListener('change', updateOngkir);
    radioPickup.addEventListener('change', updateOngkir);
    
    const metodeSelect = document.getElementById('metodeSelect');
    const buktiTransferContainer = document.getElementById('buktiTransferContainer');
    const buktiTransferInput = document.getElementById('buktiTransfer');
    
    metodeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const namaMetode = selectedOption.getAttribute('data-nama');
        
        // If not COD, assume transfer and require proof
        if (namaMetode && !namaMetode.includes('cod') && !namaMetode.includes('cash')) {
            buktiTransferContainer.style.display = 'block';
            buktiTransferInput.setAttribute('required', 'required');
        } else {
            buktiTransferContainer.style.display = 'none';
            buktiTransferInput.removeAttribute('required');
        }
    });

    function updateSummary() {
        let totalLayanan = cart.reduce((sum, item) => sum + item.harga, 0);
        document.getElementById('summaryHarga').textContent = `Rp${totalLayanan.toLocaleString('id-ID')}`;
        document.getElementById('summaryItem').textContent = cart.length;
        
        let total = totalLayanan + ongkir;
        document.getElementById('summaryTotal').textContent = `Rp${total.toLocaleString('id-ID')}`;
    }
});
</script>

</body>
</html>
