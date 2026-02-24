<?php
session_start();
include '../config/koneksi_buah.php';
// Menyesuaikan variabel koneksi dari file koneksi_buah.php
$db = isset($conn) ? $conn : $koneksi;

// 1. Ambil ID Pelanggan (Gunakan session login Anda)
$id_pelanggan = $_SESSION['id_pelanggan'] ?? 1; 

// 2. Ambil data keranjang dari database
$query_keranjang = "SELECT keranjang.*, produk.harga 
                    FROM keranjang 
                    JOIN produk ON keranjang.id_buah = produk.id_produk 
                    WHERE keranjang.id_pelanggan = '$id_pelanggan'"; // Pastikan kolom id_pelanggan ada di tabel keranjang
$res_keranjang = $db->query($query_keranjang);

if ($res_keranjang && $res_keranjang->num_rows > 0) {
    $db->begin_transaction();

    try {
        $total_final = 0;
        $items = [];
        while ($row = $res_keranjang->fetch_assoc()) {
            $subtotal = $row['harga'] * $row['jumlah_produk'];
            $total_final += $subtotal;
            $items[] = $row;
        }
        
        // Tambahkan PPN 11% sesuai tampilan UI Anda
        $total_dengan_pajak = $total_final + ($total_final * 0.11);
        $tanggal = date('Y-m-d');

        // A. Insert ke tabel `penjualan` (Nama kolom disesuaikan dengan buah.sql)
        $sql_penjualan = "INSERT INTO penjualan (tanggal_penjualan, total_harga, id_pelanggan) 
                          VALUES ('$tanggal', '$total_dengan_pajak', '$id_pelanggan')";
        $db->query($sql_penjualan);
        $id_penjualan_baru = $db->insert_id;

        // B. Insert ke tabel `detail_penjualan` & Update Stok
        foreach ($items as $item) {
            $id_buah = $item['id_buah'];
            $qty = $item['jumlah_produk'];
            $harga_satuan = $item['harga'];
            $sub = $harga_satuan * $qty;

            // Simpan detail (Nama kolom sesuai buah.sql)
            $sql_detail = "INSERT INTO detail_penjualan (id_penjualan, id_buah, jumlah_buah, satuan, harga_satuan, sub_total) 
                           VALUES ('$id_penjualan_baru', '$id_buah', '$qty', 'kg', '$harga_satuan', '$sub')";
            $db->query($sql_detail);

            // Update Stok di tabel `produk`
            $db->query("UPDATE produk SET stok = stok - $qty WHERE id_produk = '$id_buah'");
        }

        // C. Bersihkan keranjang pelanggan setelah checkout
        $db->query("DELETE FROM keranjang WHERE id_pelanggan = '$id_pelanggan'");

        $db->commit();
        $checkout_sukses = true;
    } catch (Exception $e) {
        $db->rollback();
        die("Transaksi Gagal: " . $e->getMessage());
    }
} else {
    // Jika keranjang kosong tapi akses sukses.php, lempar kembali ke katalog
    header("Location: katalog.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil | FreshGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white rounded-[3rem] p-10 shadow-xl text-center">
        <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center text-white text-4xl mx-auto mb-6">
            <i class="fas fa-check"></i>
        </div>
        <h1 class="text-2xl font-black mb-2">Checkout Berhasil!</h1>
        <p class="text-gray-400 mb-8">Pesanan #FG-0<?= $id_penjualan_baru ?> telah tercatat di sistem.</p>
        
        <div class="bg-gray-50 p-6 rounded-2xl text-left mb-8 border border-gray-100">
            <div class="flex justify-between mb-2">
                <span class="text-xs font-bold text-gray-400 uppercase">Total Bayar</span>
                <span class="font-black text-green-600">Rp <?= number_format($total_dengan_pajak, 0, ',', '.') ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-xs font-bold text-gray-400 uppercase">Metode</span>
                <span class="font-bold text-gray-800" id="method-text">Memuat...</span>
            </div>
        </div>

        <a href="katalog.php" class="block w-full bg-gray-900 text-white py-4 rounded-2xl font-bold hover:bg-black transition">Belanja Lagi</a>
    </div>

    <script>
        // Ambil metode dari localStorage untuk ditampilkan di UI
        document.getElementById('method-text').innerText = localStorage.getItem('last_payment_method') || 'Tunai';
    </script>
</body>
</html>