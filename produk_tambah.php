<?php
require 'koneksi.php';
require 'Auth.php';
Auth::wajibRole(['admin', 'editor']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama_produk'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $stok  = (int) ($_POST['stok'] ?? 0);

    $stmt = $pdo->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $harga, $stok]);

    header("Location: produk_index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Produk</title></head>
<body>
    <h3>Tambah Produk Baru</h3>
    <form method="post">
        Nama Produk: <br><input type="text" name="nama_produk" required><br><br>
        Harga: <br><input type="number" name="harga" required><br><br>
        Stok: <br><input type="number" name="stok" required><br><br>
        <button type="submit">Simpan</button>
        <a href="produk_index.php">Batal</a>
    </form>
</body>
</html>