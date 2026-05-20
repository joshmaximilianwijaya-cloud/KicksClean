<?php
session_start();
include '../includes/koneksi.php';

if (isset($_POST['login'])) {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];

    if (empty($identifier) || empty($password)) {
        $_SESSION['error'] = "Username/Email dan Password harus diisi!";
        header("Location: login.php");
        exit();
    } else {
        $stmt = $conn->prepare("SELECT id_users, username, password, role, profile_image FROM users WHERE email=? OR username=? LIMIT 1");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id_users'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_image'] = !empty($user['profile_image']) ? basename($user['profile_image']) : '';
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                       header("Location: ../index.php");
                  }
exit();
            } else {
                $_SESSION['error'] = "Password salah!";
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Username atau Email tidak ditemukan!";
            header("Location: login.php");
            exit();
        }
    }
} else {
    header("Location: login.php");
    exit();
}
?>
