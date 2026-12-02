<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h3>Selamat datang, <?= htmlspecialchars($_SESSION['user']); ?>!</h3>
    <p>Anda berhasil masuk ke halaman dashboard.</p>
    <a href="logout.php">Logout</a>
</body>
</html>