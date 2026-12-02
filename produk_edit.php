<?php
require 'koneksi.php';
require 'Auth.php';
Auth::wajibRole(['admin', 'editor']);

$id   = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    exit("Produk tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama_produk'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $stok  = (int) ($_POST['stok'] ?? 0);

    $update = $pdo->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id = ?");
    $update->execute([$nama, $harga, $stok, $id]);

    header("Location: produk_index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Produk</title></head>
<body>
    <h3>Edit Produk</h3>
    <form method="post">
        Nama Produk: <br><input type="text" name="nama_produk" value="<?= htmlspecialchars($item['nama_produk']); ?>" required><br><br>
        Harga: <br><input type="number" name="harga" value="<?= (int) $item['harga']; ?>" required><br><br>
        Stok: <br><input type="number" name="stok" value="<?= (int) $item['stok']; ?>" required><br><br>
        <button type="submit">Update</button>
        <a href="produk_index.php">Batal</a>
    </form>
</body>
</html>