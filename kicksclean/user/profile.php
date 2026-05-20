<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "../includes/koneksi.php";

$id_user = (int) $_SESSION["user_id"];
$pesan = "";

$uploadDir = "../assets/uploads/avatars/";

// --- FORM 1: PROSES UPLOAD FOTO ---
if (isset($_POST["simpan_foto"])) {
    if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES["profile_image"];

        if ($file["error"] === UPLOAD_ERR_OK) {
            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($file["size"] > $maxSize) {
                $pesan = "Ukuran foto terlalu besar (maks 2MB).";
            } else {
                $allowedMime = ["image/jpeg", "image/png", "image/webp"];
                $allowedExt = ["jpg", "jpeg", "png", "webp"];

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file["tmp_name"]);
                $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

                if (!in_array($mime, $allowedMime, true) || !in_array($ext, $allowedExt, true)) {
                    $pesan = "Format foto tidak valid (jpg/png/webp).";
                } else {
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0777, true);
                    }

                    $newName = "user_{$id_user}_" . time() . "." . $ext;
                    $targetPath = $uploadDir . $newName;

                    if (move_uploaded_file($file["tmp_name"], $targetPath)) {
                        $stmt = mysqli_prepare($conn, "UPDATE users SET profile_image = ? WHERE id_users = ?");
                        $stmt->bind_param("si", $newName, $id_user);
                        
                        if ($stmt && $stmt->execute()) {
                            $_SESSION["profile_image"] = $newName;
                            $pesan = "Foto profil berhasil diperbarui!";
                            header("Location: profile.php");
                            exit();
                        } else {
                            $pesan = "Gagal memperbarui database.";
                        }
                    } else {
                        $pesan = "Gagal menyimpan foto profil di server.";
                    }
                }
            }
        }
    }
}

// --- FORM 2: PROSES UPDATE BIODATA ---
if (isset($_POST["simpan_profil"])) {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");

    if (!empty($username) && !empty($email)) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, email=?, no_hp=? WHERE id_users=?");
        $stmt->bind_param("sssi", $username, $email, $no_hp, $id_user);

        if ($stmt && $stmt->execute()) {
            $_SESSION["username"] = $username;
            $pesan = "Profil berhasil disimpan!";
            header("Location: profile.php");
            exit();
        } else {
            $pesan = "Gagal menyimpan profil.";
        }
    } else {
        $pesan = "Username dan Email wajib diisi!";
    }
}

// Tarik data paling fresh
$sql = "SELECT username, email, no_hp, profile_image FROM users WHERE id_users='$id_user'";
$hasil = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($hasil);

$photoSrc = "../assets/images/profile-logo.svg";
if (!empty($user["profile_image"])) {
    // KUNCI PERBAIKAN: basename() memastikan kita cuma ngambil nama file murni, membuang semua bug path bawaan database lu
    $clean_filename = basename($user["profile_image"]);
    $photoSrc = "../assets/uploads/avatars/" . $clean_filename;
    $_SESSION["profile_image"] = $clean_filename;
}

$title = "Profile - KicksClean";
include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="halaman-profile">
    <div class="kotak-profile">
        <h2>Profile</h2>

        <?php if ($pesan != "") { ?>
            <p class="pesan-profile" style="color: green; text-align: center; font-weight: bold; margin-bottom: 10px;"><?php echo $pesan; ?></p>
        <?php } ?>

        <div class="foto-profil">
            <div class="lingkaran-foto">
                <img id="avatarPreview" src="<?php echo htmlspecialchars($photoSrc, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo time(); ?>" alt="Foto Profile" onerror="this.src='../assets/images/profile-logo.svg';">
            </div>

            <form class="upload-profile-block" id="uploadProfileBlock" method="post" action="profile.php" enctype="multipart/form-data">
                <input type="file" name="profile_image" accept="image/jpeg,image/png,image/webp" required>
                <button type="submit" name="simpan_foto" class="btn-submit">Simpan Foto</button>
            </form>
        </div>

        <hr class="garis-profile">

        <form method="post" action="profile.php" enctype="multipart/form-data">
            <div class="baris-profile">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>

            <div class="baris-profile">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="baris-profile">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?php echo htmlspecialchars($user['no_hp'] ?? ''); ?>">
            </div>

            <button type="submit" name="simpan_profil" class="btn-submit">Simpan</button>
        </form>

        <style>
            .upload-profile-block {
                display: block;
                margin-top: 10px;
                text-align: center;
            }
            .edit-profile-details[open] .upload-profile-block {
                display: block;
            }
            .edit-profile-details:not([open]) .upload-profile-block {
                display: none;
            }
            .btn-edit-profile {
                background: rgba(37, 99, 235, 0.10);
                border: 1px solid rgba(37, 99, 235, 0.35);
                color: #2563eb;
                padding: 8px 18px;
                border-radius: 999px;
                font-weight: 700;
                cursor: pointer;
            }
        </style>
    </div>
</div>

</body>
</html>