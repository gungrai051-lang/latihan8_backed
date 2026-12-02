<?php

if (isset($_POST['simpan_nama'])) {
    $nama = trim($_POST['nama'] ?? '');
    if ($nama !== '') {
        setcookie('nama_pengunjung', $nama, time() + (30 * 24 * 3600), '/');
    }
    header("Location: sapaan.php");
    exit();
}


if (isset($_POST['hapus_nama'])) {
    setcookie('nama_pengunjung', '', time() - 3600, '/');
    header("Location: sapaan.php");
    exit();
}

$nama = $_COOKIE['nama_pengunjung'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sapaan Pengunjung</title>
</head>
<body>
    <?php if ($nama): ?>
        <h3>Selamat datang kembali, <?= htmlspecialchars($nama); ?>!</h3>
        <form method="post">
            <button type="submit" name="hapus_nama">Hapus Nama</button>
        </form>
    <?php else: ?>
        <h3>Halo! Siapa nama Anda?</h3>
        <form method="post">
            <input type="text" name="nama" placeholder="Masukkan nama (mis. dadang)" required>
            <button type="submit" name="simpan_nama">Simpan</button>
        </form>
    <?php endif; ?>
</body>
</html>