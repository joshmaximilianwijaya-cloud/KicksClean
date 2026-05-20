<?php
session_start();
$title = "Beranda - KicksClean";

include 'includes/header.php';
include 'includes/navbar.php';

require_once 'includes/koneksi.php';

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$sections = [
    'sneakers_treatment' => [
        'sectionClass' => 'sneakers-treatment',
        'id' => 'services',
        'heading' => 'SNEAKERS TREATMENT'
    ],
    'repaint_recolor' => [
        'sectionClass' => 'repaint-recolor',
        'id' => null,
        'heading' => 'REPAINT/RECOLOR'
    ],
    'special_treatment' => [
        'sectionClass' => 'special-treatment',
        'id' => null,
        'heading' => 'SPECIAL TREATMENT'
    ],
];
?>


<section class="hero-section">
    <div class="hero-content">
        <h1>“Langkah Bersih, Percaya<br>Diri Kembali”</h1>
        <a href="user/pesanan.php" class="btn-hero">Pesan Sekarang</a>
    </div>
</section>


<section class="about-section" id="about">
    <div class="section-label">
        <span class="dot"></span> ABOUT US
    </div>
    <h2 class="about-heading">Berdiri Sejak 2026 Di Sidoarjo, KicksClean hadir<br>dengan solusi terbaik untuk merawat sepatu</h2>
    <div class="about-container">
        <div class="about-image">
            <img src="assets/images/about-image.png" alt="About KicksClean">
        </div>
        <div class="about-text">
            <p>Di KicksClean, kami percaya sepatu adalah bagian dari identitas Anda. Berawal dari kecintaan kami pada sneakers di Sidoarjo, kami hadir memberikan perawatan terbaik yang tidak hanya membersihkan, tapi juga menjaga kualitas bahan agar tetap awet seperti baru. Kami sangat teliti dalam setiap proses—mulai dari pemilihan sabun hingga teknik pembersihan—untuk memastikan setiap langkah Anda terasa lebih segar dan penuh percaya diri tanpa perlu khawatir sepatu rusak.</p>
        </div>
    </div>
</section>

<?php foreach ($sections as $kategori => $cfg): ?>
    <?php
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_layanan, jenis_layanan, deskripsi, harga, gambar, kategori FROM layanan WHERE kategori=? ORDER BY id_layanan DESC"
        );
        mysqli_stmt_bind_param($stmt, 's', $kategori);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
    ?>

    <section class="services-section <?= h($cfg['sectionClass']) ?>" <?= $cfg['id'] ? 'id="'.h($cfg['id']).'"' : '' ?>>
        <div class="section-label">
            <span class="dot"></span> SERVICES
        </div>
        <h2 class="section-heading"><?= h($cfg['heading']) ?></h2>

        <div class="service-cards">
            <?php if ($res && mysqli_num_rows($res) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($res)): ?>
                    <?php
                        $gambarPath = '';
                        if (!empty($row['gambar'])) {
                            // gambar disimpan sebagai filename/relative path
                            $gambarPath = 'assets/uploads/' . $row['gambar'];
                        }
                    ?>
                        <div class="service-card">
                        <h3><?= h($row['jenis_layanan']) ?></h3>
                        <div class="card-placeholder" <?= $gambarPath ? 'style="background-image:url('.h($gambarPath).');"' : '' ?> aria-hidden="true">
                            <span class="sr-only"></span>
                            <div class="card-overlay"></div>
                        </div>


                        <div class="service-meta">

                            <?php if (!empty($row['harga'])): ?>
                                <div class="price">Rp <?= number_format((int)$row['harga'], 0, ',', '.') ?></div>
                            <?php endif; ?>
                            <?php if (!empty($row['deskripsi'])): ?>
                                <div class="desc"><?= h(mb_strimwidth($row['deskripsi'], 0, 120, '...')) ?></div>

                            <?php endif; ?>
                        </div>
                        <button class="btn-service" onclick="window.location.href='user/pesanan.php?id_layanan=<?= h($row['id_layanan']) ?>'">Pilih Layanan</button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:#6b7280; padding:40px;">Belum ada layanan untuk kategori ini.</p>
            <?php endif; ?>
        </div>
    </section>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>

