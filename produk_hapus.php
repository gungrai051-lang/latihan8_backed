<?php
require 'koneksi.php';
require 'Auth.php';
Auth::wajibRole(['admin']);

$id = (int) ($_GET['id'] ?? 0);
$pdo->prepare("DELETE FROM produk WHERE id = ?")->execute([$id]);

header("Location: produk_index.php");
exit();