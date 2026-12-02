<?php
$temaAktif  = $_COOKIE['tema'] ?? 'terang';
$warnaLatar = ($temaAktif === 'gelap') ? '#222222' : '#ffffff';
$warnaTeks  = ($temaAktif === 'gelap') ? '#ffffff' : '#000000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Lain</title>
</head>
<body style="background-color: <?= $warnaLatar; ?>; color: <?= $warnaTeks; ?>;">
    <h3>Ini Halaman Lain</h3>
    <p>Warna latar otomatis mengikuti cookie tema: <strong><?= htmlspecialchars($temaAktif); ?></strong></p>
    <a href="tema.php" style="color: inherit;">&larr; Kembali ke Pilih Tema</a>
</body>
</html>