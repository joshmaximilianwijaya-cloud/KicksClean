<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/koneksi.php';
$title = "Register - KicksClean";
include '../includes/header.php';
include '../includes/navbar.php';


$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username =  trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
   


    if (empty($username) || empty($email) || empty($password)) {
        $error = "Semua kolom harus diisi!";
    } else if ($password != $confirm_password) {
        $error = "Password tidak sama!";
    } else {
                $cek = $conn->prepare("SELECT id_users FROM users WHERE email=? OR username=? LIMIT 1");
        if (!$cek) {
            $error = "Database prepare failed: " . $conn->error;
        } else {
            $cek->bind_param("ss", $email, $username);
            $cek->execute();
            $cek->store_result();
            if ($cek->num_rows > 0) {
                $error = "Username/Email udah ada yang punya.";
            } else {
                $role = "pelanggan";
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $username, $email, $password_hash, $role);
                if ($stmt->execute()) {
                    $success = "Daftar berhasil! Silakan login.";
                } else {
                    $error = "Gagal mendaftar: " . $stmt->error;
                }
            }
        }
    }
}
?>


    <div class="main-container">
        <div class="card">
            <h2>Register</h2>

            <?php if ($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <input type="text" name="nama" class="form-control" placeholder="Username" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <div class="password-container">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                        <span class="eye-icon" id="eye-icon-1" onclick="togglePassword('password', 'eye-icon-1')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <div class="password-container">
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password" required>
                        <span class="eye-icon" id="eye-icon-2" onclick="togglePassword('confirm_password', 'eye-icon-2')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                    </div>
                </div>

                <button type="submit" name="register" class="btn-submit">Register</button>
            </form>
            <?php if ($success): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <div class="form-footer">
                Sudah punya akun? <a href="login.php">Login disini</a>
            </div>
        </div>
    </div>
</body>
</html>