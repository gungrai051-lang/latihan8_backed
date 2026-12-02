<?php
session_start();

if (isset($_POST['reset'])) {
    $_SESSION['kunjungan'] = 0;
    header("Location: counter.php"); 
    exit();                         
}

if (!isset($_SESSION['kunjungan'])) {
    $_SESSION['kunjungan'] = 1;
} else {
    $_SESSION['kunjungan']++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan Counter</title>
</head>
<body>
    <h3>Anda mengunjungi halaman ini <?= $_SESSION['kunjungan']; ?> kali</h3>

    <form method="post">
        <button type="submit" name="reset">Reset</button>
    </form>
</body>
</html>