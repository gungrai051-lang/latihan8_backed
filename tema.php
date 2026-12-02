<?php

if (isset($_POST['simpan'])) {
    $tema = $_POST['tema'] ?? 'terang';
    setcookie('tema', $tema, time() + (30 * 24 * 3600), '/'); 
    header("Location: tema.php");
    exit();
}

if (isset($_POST['reset'])) {
    setcookie('tema', '', time() - 3600, '/'); 
    header("Location: tema.php");
    exit();
}

// Baca cookie tema (default: terang)
$temaAktif  = $_COOKIE['tema'] ?? 'terang';
$warnaLatar = ($temaAktif === 'gelap') ? '#222222' : '#ffffff';
$warnaTeks  = ($temaAktif === 'gelap') ? '#ffffff' : '#000000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pilih Tema</title>
</head>
<body style="background-color: <?= $warnaLatar; ?>; color: <?= $warnaTeks; ?>;">
    <h3>Pilih Tema Website</h3>
    <p>Tema saat ini: <strong><?= htmlspecialchars($temaAktif); ?></strong></p>

    <form method="post">
        <label><input type="radio" name="tema" value="terang" <?= $temaAktif === 'terang' ? 'checked' : ''; ?>> Terang</label>
        <label><input type="radio" name="tema" value="gelap" <?= $temaAktif === 'gelap' ? 'checked' : ''; ?>> Gelap</label>
        <br><br>
        <button type="submit" name="simpan">Simpan Tema</button>
        <button type="submit" name="reset">Reset Tema</button>
    </form>

    <br>
    <a href="halaman_lain.php" style="color: inherit;">Buka Halaman Lain &rarr;</a>
</body>
</html>