<?php
session_start();
include '../config/koneksi_buah.php';
$db = isset($conn) ? $conn : $koneksi;

$id_buah = $_POST['id_buah'];
$action = $_POST['action'];
$id_pel = $_SESSION['id_pelanggan'] ?? 1;

if ($action == 'plus') {
    // Kurangi stok produk, tambah qty keranjang
    $db->query("UPDATE produk SET stok = stok - 1 WHERE id_produk = '$id_buah' AND stok > 0");
    $db->query("UPDATE keranjang SET jumlah_produk = jumlah_produk + 1 WHERE id_buah = '$id_buah' AND id_pelanggan = '$id_pel'");
} else {
    // Tambah stok produk, kurangi qty keranjang
    $db->query("UPDATE produk SET stok = stok + 1 WHERE id_produk = '$id_buah'");
    $db->query("UPDATE keranjang SET jumlah_produk = jumlah_produk - 1 WHERE id_buah = '$id_buah' AND id_pelanggan = '$id_pel'");
    // Hapus jika qty jadi 0
    $db->query("DELETE FROM keranjang WHERE jumlah_produk <= 0");
}