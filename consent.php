<?php

if (isset($_POST['setuju'])) {
    setcookie('consent', 'ya', time() + (365 * 24 * 3600), '/');
    header("Location: consent.php");
    exit();
}

$sudahSetuju = isset($_COOKIE['consent']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Banner Persetujuan Cookie</title>
</head>
<body>
    <h3>Halaman Utama Website</h3>
    <p>Ini adalah isi konten halaman website.</p>

    <?php if (!$sudahSetuju): ?>
        <div style="position: fixed; bottom: 0; left: 0; right: 0; background: #222; color: #fff; padding: 15px;">
            <span>Situs ini menggunakan cookie untuk meningkatkan pengalaman Anda.</span>
            <form method="post" style="display: inline; margin-left: 10px;">
                <button type="submit" name="setuju">Setuju</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>