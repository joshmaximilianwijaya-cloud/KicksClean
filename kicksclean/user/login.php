<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/koneksi.php';

$title = "Login - KicksClean";
include '../includes/header.php';
include '../includes/navbar.php';

$error = isset($_SESSION['error']) ? $_SESSION['error'] : "";
unset($_SESSION['error']);
?>


<div class="main-container">
    <div class="card">
        <h2>Login</h2>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="form-group">
                <input type="text" name="identifier" class="form-control" placeholder="Username atau Email" required>
            </div>

            <div class="form-group">
                <div class="password-container">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <span class="eye-icon" id="eye-icon" onclick="togglePassword('password', 'eye-icon')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </span>
                </div>
            </div>

            <button type="submit" name="login" class="btn-submit">Login</button>
        </form>

        <div class="form-footer">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
    </div>
</div>
</body>
</html>
