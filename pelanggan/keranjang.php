<?php
session_start();
include '../config/koneksi_buah.php';
$db = isset($conn) ? $conn : $koneksi;

// 1. Cek Login
$id_pelanggan = $_SESSION['id_pelanggan'] ?? 1; // Default 1 untuk simulasi

// 2. Ambil Data Keranjang dari Database
$query = "SELECT keranjang.*, produk.nama_produk, produk.harga, produk.stok 
          FROM keranjang 
          JOIN produk ON keranjang.id_buah = produk.id_produk 
          WHERE keranjang.id_pelanggan = '$id_pelanggan'";
$result = $db->query($query);

$items = [];
$subtotal = 0;
$total_qty = 0;

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $subtotal += ($row['harga'] * $row['jumlah_produk']);
    $total_qty += $row['jumlah_produk'];
}

$pajak = $subtotal * 0.11;
$total_akhir = $subtotal + $pajak;

// Fungsi visual sederhana (sama dengan katalog)
function getEmoji($nama) {
    $nama = strtolower($nama);
    if (strpos($nama, 'apel') !== false) return "🍎";
    if (strpos($nama, 'mangga') !== false) return "🥭";
    if (strpos($nama, 'stroberi') !== false) return "🍓";
    if (strpos($nama, 'jeruk') !== false) return "🍊";
    return "🍃";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | FreshGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-spinner::-webkit-inner-spin-button, .no-spinner::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <nav class="bg-white/70 backdrop-blur-lg sticky top-0 z-50 border-b border-gray-100/50 px-6 md:px-12 py-3 flex justify-between items-center">
        <a href="katalog.php" class="group flex items-center gap-2 text-gray-500 font-bold hover:text-green-600 transition">
            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Kembali Belanja
        </a>
        <a href="buah.php" class="text-2xl font-black text-gray-900 tracking-tighter uppercase">
            FRESH<span class="text-orange-500">GO.</span>
        </a>
        <div class="w-32"></div> 
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-black mb-10">Keranjang Kamu 🛒</h1>

        <?php if (empty($items)): ?>
        <div class="text-center py-20">
            <div class="text-8xl mb-6">🧺</div>
            <h2 class="text-2xl font-black text-gray-400">Wah, keranjangmu masih kosong!</h2>
            <a href="katalog.php" class="inline-block mt-6 bg-green-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-green-700 transition">Mulai Belanja</a>
        </div>
        <?php else: ?>

        <div class="flex flex-col lg:flex-row gap-12">
            <div class="flex-1 space-y-6">
                <?php foreach ($items as $item): ?>
                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-6 group">
                    <div class="w-24 h-24 bg-gray-50 rounded-2xl flex items-center justify-center text-4xl group-hover:scale-105 transition-transform">
                        <?= getEmoji($item['nama_produk']); ?>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <h3 class="font-black text-xl text-gray-900"><?= $item['nama_produk']; ?></h3>
                        <p class="text-gray-400 font-bold text-sm">Rp <?= number_format($item['harga'], 0, ',', '.'); ?> / kg</p>
                    </div>

                    <div class="flex items-center bg-gray-50 rounded-xl p-1 border border-gray-200">
                        <button onclick="updateQty(<?= $item['id_buah']; ?>, 'minus')" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-red-500 transition"><i class="fas fa-minus"></i></button>
                        <span class="px-4 font-black w-8 text-center"><?= $item['jumlah_produk']; ?></span>
                        <button onclick="updateQty(<?= $item['id_buah']; ?>, 'plus')" class="w-10 h-10 flex items-center justify-center text-green-600 hover:text-green-700 transition"><i class="fas fa-plus"></i></button>
                    </div>

                    <div class="text-right min-w-[140px]">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Sub-total</p>
                        <p class="text-xl font-black text-gray-900">Rp <?= number_format($item['harga'] * $item['jumlah_produk'], 0, ',', '.'); ?></p>
                    </div>
                    <button onclick="removeItem(<?= $item['id_buah']; ?>)" class="text-gray-300 hover:text-red-500 transition px-2">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="w-full lg:w-96">
                <div class="bg-gray-900 text-white p-10 rounded-[3rem] shadow-2xl sticky top-28">
                    <h3 class="text-2xl font-black mb-8">Ringkasan</h3>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-gray-400 font-bold">
                            <span>Total Berat</span>
                            <span class="text-white"><?= $total_qty; ?> kg</span>
                        </div>
                        <div class="flex justify-between text-gray-400 font-bold">
                            <span>Pajak (PPN 11%)</span>
                            <span class="text-white">Rp <?= number_format($pajak, 0, ',', '.'); ?></span>
                        </div>
                        <div class="border-t border-gray-800 pt-4 flex justify-between items-end">
                            <span class="font-bold">Total Harga</span>
                            <span class="text-3xl font-black text-green-400">Rp <?= number_format($total_akhir, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    <button onclick="openPaymentModal()" class="w-full bg-green-500 hover:bg-green-600 text-gray-900 py-5 rounded-2xl font-black text-lg transition shadow-xl">
                        Checkout Sekarang
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <div id="payment-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center px-6">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closePaymentModal()"></div>
        <div class="bg-white w-full max-w-md rounded-[3rem] p-10 relative z-10">
            <div id="step-methods">
                <h3 class="text-2xl font-black mb-2">Metode Pembayaran</h3>
                <div class="space-y-3 mt-6">
                    <button onclick="processCheckout('Transfer Bank')" class="w-full flex items-center gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-green-500 transition text-left">
                        <i class="fas fa-university text-blue-600"></i> <span class="font-bold">Transfer Bank</span>
                    </button>
                    <button onclick="processCheckout('COD')" class="w-full flex items-center gap-4 p-4 rounded-2xl border-2 border-gray-100 hover:border-green-500 transition text-left">
                        <i class="fas fa-truck text-orange-600"></i> <span class="font-bold">Bayar di Tempat (COD)</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateQty(id_buah, action) {
            // Kita gunakan AJAX yang sama dengan katalog (proses_keranjang.php)
            // Namun kita perlu membuat file baru atau memodifikasi proses_keranjang 
            // agar bisa menangani pengurangan ('minus')
            const formData = new FormData();
            formData.append('id_buah', id_buah);
            formData.append('action', action); // 'plus' atau 'minus'

            fetch('update_keranjang_qty.php', {
                method: 'POST',
                body: formData
            }).then(() => location.reload());
        }

        function removeItem(id_buah) {
            if(confirm('Hapus produk ini?')) {
                const formData = new FormData();
                formData.append('id_buah', id_buah);
                fetch('hapus_item_keranjang.php', {
                    method: 'POST',
                    body: formData
                }).then(() => location.reload());
            }
        }

        function openPaymentModal() {
            document.getElementById('payment-modal').classList.remove('hidden');
        }

        function closePaymentModal() {
            document.getElementById('payment-modal').classList.add('hidden');
        }

        function processCheckout(metode) {
            alert('Pesanan diproses dengan metode: ' + metode);
            window.location.href = 'sukses.php';
        }
    </script>
</body>
</html>