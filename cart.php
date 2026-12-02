<?php
session_start();


$produk = [
    1 => ['nama' => 'Iphone 11','harga' => 6.50000],
    2 => ['nama' => 'Samsung J2','harga' =>1.00000],
    3 => ['nama' => 'Vivo Y53','harga' => 1.50000],
    4 => ['nama' => 'Vertu',  'harga' => 150.0000],
    5 => ['nama' => 'Advan',  'harga' => 5.000000],
];


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if (isset($_POST['tambah'])) {
    $id     = (int) $_POST['id_produk'];
    $jumlah = (int) $_POST['jumlah'];

    if (isset($produk[$id]) && $jumlah > 0) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $jumlah;
    }
    header("Location: cart.php");
    exit();
}


if (isset($_POST['kosongkan'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
</head>
<body>
    <h3>Pilih Produk</h3>
    <form method="post">
        <select name="id_produk">
            <?php foreach ($produk as $id => $item): ?>
                <option value="<?= $id; ?>">
                    <?= $item['nama']; ?> (Rp <?= number_format($item['harga'], 0, ',', '.'); ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="jumlah" value="1" min="1" style="width: 50px;">
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <h3>Isi Keranjang Anda</h3>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $qty): 
                $subtotal = $produk[$id]['harga'] * $qty;
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $produk[$id]['nama']; ?></td>
                <td>Rp <?= number_format($produk[$id]['harga'], 0, ',', '.'); ?></td>
                <td><?= $qty; ?></td>
                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total Harga</strong></td>
                <td><strong>Rp <?= number_format($total, 0, ',', '.'); ?></strong></td>
            </tr>
        </table>
        <br>
        <form method="post">
            <button type="submit" name="kosongkan">Kosongkan Keranjang</button>
        </form>
    <?php endif; ?>
</body>
</html>