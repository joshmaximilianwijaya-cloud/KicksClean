<?php
$current_page = basename($_SERVER['PHP_SELF']);
$prefix = file_exists('index.php') ? '' : '../';
?>

<nav class="navbar">
    <a href="<?php echo $prefix; ?>index.php" class="nav-logo">
        <div class="circle"></div>
        <div class="text">KicksClean</div>
    </a>
    <div class="nav-center">
        <a href="<?php echo $current_page == 'index.php' ? '#' : $prefix.'index.php'; ?>">Home</a>
        <a href="<?php echo $current_page == 'index.php' ? '#about' : $prefix.'index.php#about'; ?>">About</a>
        <a href="<?php echo $current_page == 'index.php' ? '#services' : $prefix.'index.php#services'; ?>">Services</a>
        <a href="<?php echo $current_page == 'index.php' ? '#footer-content' : $prefix.'index.php#footer-content'; ?>">Contact Us</a>
    </div>
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="nav-dropdown">
            <div class="dropdown-trigger" onclick="toggleDropdown()">
                <?php 
                // Deteksi path foto profil secara aman pake prefix dinamis
                $nav_foto = $prefix . 'assets/images/profile-logo.svg'; 
                if (!empty($_SESSION['profile_image'])) {
                    // Bersihkan sisa path lama jika ada string direktori yang nyangkut di session
                    $clean_name = str_replace(['../', 'assets/uploads/avatars/'], '', $_SESSION['profile_image']);
                    $nav_foto = $prefix . 'assets/uploads/avatars/' . $clean_name;
                }
                ?>
                <div class="circle" style="background-image: url('<?php echo htmlspecialchars($nav_foto, ENT_QUOTES, 'UTF-8'); ?>'); background-size: cover; background-position: center;"></div>
                <div class="text"><?php echo htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
            <div class="dropdown-content" id="dropdownMenu">
                <a href="<?php echo $prefix; ?>user/profile.php">Profile</a>
                <a href="<?php echo $prefix; ?>user/riwayat.php">Riwayat Pesanan</a>
                <a href="<?php echo $prefix; ?>user/logout.php" style="color: #ff4d4d !important;">Logout</a>
            </div>
        </div>
    <?php else: ?>
        <?php if ($current_page == 'login.php'): ?>
            <a href="register.php" class="nav-login">
                <div class="circle"></div>
                <div class="text">Register</div>
            </a>
        <?php elseif ($current_page == 'register.php'): ?>
            <a href="login.php" class="nav-login">
                <div class="circle"></div>
                <div class="text">Login</div>
            </a>
        <?php else: ?>
            <a href="<?php echo $prefix; ?>user/login.php" class="nav-login">
                <div class="circle"></div>
                <div class="text">Login</div>
            </a>
        <?php endif; ?>
    <?php endif; ?>
</nav>