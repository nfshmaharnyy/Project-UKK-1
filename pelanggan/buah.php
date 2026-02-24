<?php 
// 1. Inisialisasi Session dan Koneksi
session_start();
include '../config/koneksi_buah.php'; // Pastikan path ini benar

// 2. Simulasi Login Pelanggan (Ganti dengan sistem login Anda nantinya)
// Untuk sementara, kita gunakan ID 1 (Nafisah) sesuai data di SQL Anda
$_SESSION['id_pelanggan'] = 1; 
$id_pelanggan = $_SESSION['id_pelanggan'];

/**
 * 3. Logika Pengambilan Data Keranjang dari Database
 * Berdasarkan tabel: keranjang (id, id_buah, jumlah_produk) 
 * Dan tabel: produk (id_produk, nama_produk, harga)
 */
$query_cart = "SELECT k.*, p.nama_produk, p.harga 
               FROM keranjang k 
               JOIN produk p ON k.id_buah = p.id_produk 
               WHERE k.id_pelanggan = '$id_pelanggan'";

$result_cart = mysqli_query($conn, $query_cart);

$cart_items = [];
$total_bayar = 0;
$total_qty = 0;

if ($result_cart) {
    while ($row = mysqli_fetch_assoc($result_cart)) {
        $cart_items[] = $row;
        $total_bayar += ($row['harga'] * $row['jumlah_produk']);
        $total_qty += $row['jumlah_produk'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshGo | Toko Buah Segar No. 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .hero-gradient {
            background: radial-gradient(circle at top right, rgba(34, 197, 94, 0.1), transparent 50%),
                        radial-gradient(circle at bottom left, rgba(249, 115, 22, 0.05), transparent 50%);
        }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-white text-gray-900">

    <nav class="bg-white/70 backdrop-blur-lg sticky top-0 z-50 border-b border-gray-100/50 px-6 md:px-12 py-3 flex justify-between items-center transition-all duration-300">
        <a href="buah.php" class="group flex items-center space-x-2">
            <div class="bg-green-600 p-2 rounded-xl group-hover:rotate-12 transition-transform duration-300">
                <i class="fas fa-leaf text-white text-xs"></i>
            </div>
            <span class="text-2xl font-black text-gray-900 tracking-tighter group-hover:text-green-600 transition-colors uppercase">
                FRESH<span class="text-orange-500">GO.</span>
            </span>
        </a>
        
        <div class="hidden md:flex items-center bg-gray-100/50 p-1 rounded-2xl border border-gray-200/50">
            <a href="buah.php" class="px-6 py-2 rounded-xl text-sm font-bold transition-all bg-white text-green-600 shadow-sm">Beranda</a>
            <a href="katalog.php" class="px-6 py-2 rounded-xl text-sm font-bold transition-all text-gray-500 hover:text-gray-900">Produk</a>
            <a href="tentang_kami.php" class="px-6 py-2 rounded-xl text-sm font-bold transition-all text-gray-500 hover:text-gray-900">Tentang</a>
        </div>

        <div class="flex items-center space-x-3">
            <div class="relative group z-50">
                <button onclick="window.location.href='keranjang.php'" 
                        class="relative flex items-center justify-center w-11 h-11 bg-gray-900 group-hover:bg-green-600 rounded-2xl transition-all duration-300 shadow-lg shadow-gray-200 group-hover:shadow-green-100 group-hover:-translate-y-1">
                    <i class="fas fa-shopping-basket text-white text-sm"></i>
                    <span class="absolute -top-1 -right-1 bg-orange-500 text-white text-[10px] font-black w-5 h-5 flex items-center justify-center rounded-lg border-2 border-white shadow-sm ring-1 ring-orange-200">
                        <?php echo $total_qty; ?>
                    </span>
                </button>

                <div class="absolute right-0 mt-4 w-72 bg-white rounded-[2rem] shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 p-6 overflow-hidden">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-black text-gray-900 text-sm">Pesanan Kamu</h4>
                        <span class="text-[9px] bg-green-100 text-green-600 px-2 py-1 rounded-full font-extrabold uppercase tracking-tighter">Segar</span>
                    </div>

                    <div id="mini-cart-list" class="space-y-4 max-h-48 overflow-y-auto mb-4 scrollbar-hide">
                        <?php if (empty($cart_items)): ?>
                            <div class="text-center py-4 text-gray-400">
                                <i class="fas fa-box-open mb-2 text-xl"></i>
                                <p class="text-[10px] font-black uppercase tracking-widest">Kosong nih</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($cart_items as $item): ?>
                                <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-2xl">
                                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm text-xl">🍎</div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-black text-gray-900"><?php echo htmlspecialchars($item['nama_produk']); ?></p>
                                        <p class="text-[10px] text-gray-400 font-bold"><?php echo $item['jumlah_produk']; ?> kg x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="border-t border-gray-50 pt-4 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-gray-400 uppercase">Subtotal</span>
                            <span class="font-black text-gray-900 text-sm">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="keranjang.php" class="text-[10px] text-center font-black py-3 rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 transition">DETAIL</a>
                            <a href="keranjang.php" class="text-[10px] text-center font-black py-3 rounded-xl bg-green-600 text-white hover:bg-green-700 transition">CHECKOUT</a>
                        </div>
                    </div>
                </div>
            </div>

            <button class="md:hidden w-11 h-11 flex items-center justify-center rounded-2xl bg-gray-100 text-gray-900">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <section class="hero-gradient px-6 md:px-12 py-16 md:py-24 flex flex-col md:flex-row items-center justify-between">
        <div class="md:w-1/2 space-y-8 text-center md:text-left">
            <div class="inline-block bg-green-100 text-green-700 px-5 py-2 rounded-full text-[10px] font-extrabold uppercase tracking-widest">
                🌿 100% Organik & Segar Langsung Dari Petani
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-gray-900 leading-[1.1]">
                Nikmati Kesegaran <br> 
                <span class="text-green-600">Buah Pilihan</span> Setiap Hari.
            </h1>
            <p class="text-gray-500 text-lg md:text-xl max-w-lg mx-auto md:mx-0 leading-relaxed">
                Kami mengantar buah terbaik langsung dari kebun ke depan pintu rumah Anda dengan jaminan kualitas bintang lima.
            </p>
            
            <div class="pt-4 flex justify-center md:justify-start">
                <a href="katalog.php" class="bg-green-600 text-white px-12 py-5 rounded-3xl font-black text-xl hover:bg-green-700 shadow-2xl shadow-green-200 transition transform hover:scale-105 flex items-center group">
                    Mulai Belanja Sekarang 
                    <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>

        <div class="md:w-1/2 mt-16 md:mt-0 flex justify-center relative">
            <div class="w-72 h-72 md:w-96 md:h-96 bg-orange-400 rounded-full absolute -z-10 blur-[80px] opacity-20 animate-pulse"></div>
            <span class="text-[180px] md:text-[250px] drop-shadow-[0_35px_35px_rgba(0,0,0,0.1)] select-none animate-bounce" style="animation-duration: 3s;">🧺</span>
        </div>
    </section>

    <section class="px-6 md:px-12 py-20 bg-white">
        <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-12 gap-4">
            <div class="text-center md:text-left">
                <h2 class="text-3xl font-black text-gray-800">Cari Berdasarkan Kategori</h2>
                <p class="text-gray-400 mt-1 font-medium">Temukan jenis buah yang sesuai dengan kebutuhan nutrisimu.</p>
            </div>
            <a href="katalog.php" class="text-green-600 font-bold hover:text-orange-500 transition-colors flex items-center">
                Lihat Semua Produk <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="katalog.php?cat=1" class="group">
                <div class="bg-gray-50 border-2 border-transparent group-hover:border-green-500 group-hover:bg-white p-10 rounded-[2.5rem] text-center transition-all duration-300 shadow-sm hover:shadow-xl">
                    <div class="text-6xl mb-4 group-hover:scale-125 transition-transform duration-300">🥭</div>
                    <p class="font-extrabold text-gray-700 text-lg">Buah Lokal</p>
                </div>
            </a>
            <a href="katalog.php?cat=2" class="group">
                <div class="bg-gray-50 border-2 border-transparent group-hover:border-green-500 group-hover:bg-white p-10 rounded-[2.5rem] text-center transition-all duration-300 shadow-sm hover:shadow-xl">
                    <div class="text-6xl mb-4 group-hover:scale-125 transition-transform duration-300">🍎</div>
                    <p class="font-extrabold text-gray-700 text-lg">Buah Impor</p>
                </div>
            </a>
            <a href="katalog.php?cat=3" class="group">
                <div class="bg-gray-50 border-2 border-transparent group-hover:border-green-500 group-hover:bg-white p-10 rounded-[2.5rem] text-center transition-all duration-300 shadow-sm hover:shadow-xl">
                    <div class="text-6xl mb-4 group-hover:scale-125 transition-transform duration-300">🍓</div>
                    <p class="font-extrabold text-gray-700 text-lg">Berries</p>
                </div>
            </a>
            <a href="katalog.php?cat=all" class="group">
                <div class="bg-gray-50 border-2 border-transparent group-hover:border-green-500 group-hover:bg-white p-10 rounded-[2.5rem] text-center transition-all duration-300 shadow-sm hover:shadow-xl">
                    <div class="text-6xl mb-4 group-hover:scale-125 transition-transform duration-300">🧺</div>
                    <p class="font-extrabold text-gray-700 text-lg">Semua Buah</p>
                </div>
            </a>
        </div>
    </section>

    <footer class="bg-gray-900 text-white px-6 md:px-12 py-16 rounded-t-[3rem] md:rounded-t-[5rem]">
        <div class="flex flex-col items-center text-center space-y-6">
            <div class="text-3xl font-black tracking-tighter uppercase">FRESH<span class="text-orange-500">GO.</span></div>
            <div class="border-t border-gray-800 w-full pt-8 text-gray-500 text-sm">
                © <?php echo date("Y"); ?> FreshGo Indonesia
            </div>
        </div>
    </footer>

</body>
</html>