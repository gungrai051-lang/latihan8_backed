<?php
require 'koneksi.php';
require 'Auth.php';
Auth::mulaiSession();

$user = trim($_POST['username'] ?? '');
$pass = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$user]);
$u = $stmt->fetch();

if ($u && password_verify($pass, $u['password'])) {
    session_regenerate_id(true);

    $pdo->prepare("UPDATE users SET login_count = login_count + 1 WHERE id = ?")->execute([$u['id']]);

    $_SESSION['login']         = true;
    $_SESSION['user']          = $u['username'];
    $_SESSION['role']          = $u['role'];
    $_SESSION['login_count']   = $u['login_count'] + 1;
    $_SESSION['last_activity'] = time();

    header("Location: produk_index.php");
    exit();
} else {
    $_SESSION['flash'] = "Login gagal! Username atau password salah.";
    header("Location: login.php");
    exit();
}