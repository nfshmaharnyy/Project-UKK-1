<?php
session_start();
include '../config/koneksi_buah.php';
$db = isset($conn) ? $conn : $koneksi;

header('Content-Type: application/json');

$id_pelanggan = $_SESSION['id_pelanggan'] ?? 0;
$id_buah = $_POST['id_buah'] ?? 0;

if ($id_pelanggan > 0 && $id_buah > 0) {
    $db->begin_transaction();
    try {
        // Cek stok
        $res = $db->query("SELECT stok FROM produk WHERE id_produk = '$id_buah' FOR UPDATE");
        $produk = $res->fetch_assoc();

        if ($produk['stok'] < 1) {
            throw new Exception("Stok habis");
        }

        // Kurangi stok & Update keranjang
        $db->query("UPDATE produk SET stok = stok - 1 WHERE id_produk = '$id_buah'");
        
        $cek = $db->query("SELECT * FROM keranjang WHERE id_pelanggan = '$id_pelanggan' AND id_buah = '$id_buah'");
        if ($cek->num_rows > 0) {
            $db->query("UPDATE keranjang SET jumlah_produk = jumlah_produk + 1 WHERE id_pelanggan = '$id_pelanggan' AND id_buah = '$id_buah'");
        } else {
            $db->query("INSERT INTO keranjang (id_pelanggan, id_buah, jumlah_produk) VALUES ('$id_pelanggan', '$id_buah', 1)");
        }

        $db->commit();

        // Ambil data terbaru
        $q_cart = $db->query("SELECT SUM(jumlah_produk) as total FROM keranjang WHERE id_pelanggan = '$id_pelanggan'");
        $cart = $q_cart->fetch_assoc();
        
        echo json_encode([
            'status' => 'success',
            'new_count' => $cart['total'],
            'new_stok' => $produk['stok'] - 1
        ]);

    } catch (Exception $e) {
        $db->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}