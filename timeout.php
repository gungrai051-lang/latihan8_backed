<?php
session_start();

$batasIdle = 120; 


if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}


if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $batasIdle) {
    $_SESSION = [];
    session_destroy();

    session_start();
    $_SESSION['flash'] = "Sesi Anda berakhir";
    header("Location: login.php");
    exit();
}


$_SESSION['last_activity'] = time();
?>

<!DOCTYPE html>
<html>
<head><title>Tes Idle Timeout</title></head>
<body>
    <h3>Halo, <?= htmlspecialchars($_SESSION['user']); ?>!</h3>
    <p>Halaman ini memiliki batas diam (idle timeout) selama <strong>2 menit</strong>.</p>
    <p>Coba diamkan halaman ini selama 2 menit lebih, lalu tekan Refresh—Anda akan otomatis dilempar ke halaman login.</p>
    <a href="logout.php">Logout</a>
</body>
</html>