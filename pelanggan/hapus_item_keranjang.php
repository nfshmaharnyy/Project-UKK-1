<?php
session_start();
include '../config/koneksi_buah.php';
$db = isset($conn) ? $conn : $koneksi;

$id_buah = $_POST['id_buah'];
$id_pel = $_SESSION['id_pelanggan'] ?? 1;

// 1. Ambil jumlah yang ada di keranjang dulu untuk mengembalikan stok
$q = $db->query("SELECT jumlah_produk FROM keranjang WHERE id_buah = '$id_buah' AND id_pelanggan = '$id_pel'");
$data = $q->fetch_assoc();
$qty = $data['jumlah_produk'];

// 2. Kembalikan stok ke tabel produk
$db->query("UPDATE produk SET stok = stok + $qty WHERE id_produk = '$id_buah'");

// 3. Hapus dari keranjang
$db->query("DELETE FROM keranjang WHERE id_buah = '$id_buah' AND id_pelanggan = '$id_pel'");