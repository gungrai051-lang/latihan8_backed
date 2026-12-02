<?php
$n = isset($_COOKIE['login_count']) ? (int) $_COOKIE['login_count'] + 1 : 1;
setcookie('login_count', (string) $n, time() + (30 * 24 * 3600), '/');
?>

<!DOCTYPE html>
<html>
<head><title>Counter Login Cookie</title></head>
<body>
    <h3>Anda sudah login sebanyak <?= $n; ?> kali.</h3>
</body>
</html>