<?php
require 'koneksi.php';
require 'Auth.php';
Auth::wajibRole(['admin', 'editor', 'viewer']);

$produk = $pdo->query("SELECT * FROM produk ORDER BY id DESC")->fetchAll();
$role   = $_SESSION['role'];
?>
<!DOCTYPE html>
<html>
<head><title>Data Produk (CRUD + RBAC)</title></head>
<body>
    <h3>Data Produk</h3>
    <p>
        Login sebagai: <strong><?= htmlspecialchars($_SESSION['user']); ?></strong>
        | Role: <strong><?= $role; ?></strong>
        | Total Login: <strong><?= (int) $_SESSION['login_count']; ?>x</strong>
        | <a href="logout.php">Logout</a>
    </p>

    <?php if (in_array($role, ['admin', 'editor'], true)): ?>
        <p><a href="produk_tambah.php">+ Tambah Produk</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <?php if (in_array($role, ['admin', 'editor'], true)): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($produk as $i => $row): ?>
        <tr>
            <td><?= $i + 1; ?></td>
            <td><?= htmlspecialchars($row['nama_produk']); ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
            <td><?= (int) $row['stok']; ?></td>
            <?php if (in_array($role, ['admin', 'editor'], true)): ?>
                <td>
                    <a href="produk_edit.php?id=<?= $row['id']; ?>">Edit</a>
                    <?php if ($role === 'admin'): ?>
                        | <a href="produk_hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                    <?php endif; ?>
                </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>