<?php
require 'koneksi.php';

$users = [
    ['Junkk', password_hash('123', PASSWORD_DEFAULT), 'admin'],
    ['Raditss',   password_hash('123', PASSWORD_DEFAULT), 'editor'],
    ['Subagiaa',   password_hash('123', PASSWORD_DEFAULT), 'viewer'],
];

$stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
foreach ($users as $u) {
    $stmt->execute($u);
}

echo "Berhasil! Akun dadang (admin), budi (editor), dan siti (viewer) siap dipakai.";