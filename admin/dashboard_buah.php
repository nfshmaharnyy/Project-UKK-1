<?php
session_start();
include '../config/koneksi_buah.php';

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fungsi Otomatisasi Ikon (DIREVISI)
function getOtomatisIcon($nama_produk) {
    $nama = strtolower($nama_produk);
    
    // Kelompok Tropis & Buah Berbiji (Termasuk Markisa)
    if (preg_match('/(mangga|pisang|jeruk|nanas|melon|lokal|lemon|pepaya|markisa|naga|alpukat|durian)/', $nama)) {
        return "🥭"; 
    }
    
    // Kelompok Apel/Pir/Anggur
    if (preg_match('/(apel|pear|anggur|pir|impor|cherry|ceri)/', $nama)) {
        return "🍎";
    }
    
    // Kelompok Berries
    if (preg_match('/(berry|strawberry|blueberry|rasp)/', $nama)) {
        return "🍓";
    }
    
    return "🧺"; 
}

// 1. Ambil Data Statistik
$total_produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
$total_lokal   = $conn->query("SELECT COUNT(*) as total FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori WHERE k.nama_kategori = 'Buah Lokal'")->fetch_assoc()['total'];
$total_impor   = $conn->query("SELECT COUNT(*) as total FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori WHERE k.nama_kategori = 'Buah Impor'")->fetch_assoc()['total'];
// Tambahan Statistik Stok Menipis
$stok_kritis = $conn->query("SELECT COUNT(*) as total FROM produk WHERE stok < 10")->fetch_assoc()['total'];

// 2. Ambil Semua Data Produk
$query_produk = "SELECT p.*, k.nama_kategori 
                 FROM produk p 
                 JOIN kategori k ON p.id_kategori = k.id_kategori 
                 ORDER BY p.id_produk DESC";
$tampil_produk = $conn->query($query_produk);

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FreshGo Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fafafa; }
        .sidebar-active { background-color: #f0fdf4; color: #16a34a; }
    </style>
</head>
<body class="flex min-h-screen text-slate-800">

    <div class="w-72 border-r border-gray-100 p-8 fixed h-full bg-white flex flex-col">
        <div class="mb-12 flex items-center gap-2">
            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center text-white font-bold italic shadow-lg shadow-green-100">F</div>
            <h2 class="text-xl font-extrabold tracking-tighter uppercase">FRESH<span class="text-orange-500">GO.</span></h2>
        </div>
        
        <nav class="space-y-2 flex-1">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4 ml-4">Menu Utama</p>
            
            <a href="dashboard_buah.php" class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'dashboard_buah.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <i class="fas fa-th-large <?= $current_page == 'dashboard_buah.php' ? 'text-green-600' : 'text-gray-400 group-hover:text-green-600' ?>"></i>
                <span class="font-bold text-sm">Ringkasan Stok</span>
            </a>

            <a href="tambah_produk.php" class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'tambah_produk.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <i class="fas fa-plus-circle <?= $current_page == 'tambah_produk.php' ? 'text-green-600' : 'text-gray-400 group-hover:text-green-600' ?>"></i>
                <span class="font-bold text-sm">Input Buah Baru</span>
            </a>

            <a href="kategori_buah.php" class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'kategori_buah.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <i class="fas fa-tags <?= $current_page == 'kategori_buah.php' ? 'text-green-600' : 'text-gray-400 group-hover:text-green-600' ?>"></i>
                <span class="font-bold text-sm">Kelola Kategori</span>
            </a>
        </nav>

        <div class="border-t border-gray-100 pt-8">
            <div class="flex items-center gap-3 px-4 mb-6">
                <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold shadow-sm text-lg">
                    <?= strtoupper(substr($_SESSION['role'] ?? 'A', 0, 1)) ?>
                </div>
                <div>
                    <p class="text-xs font-black text-slate-800 leading-none capitalize"><?= $_SESSION['role'] ?? 'Admin' ?></p>
                    <p class="text-[10px] text-gray-400 mt-1 font-medium italic underline">Administrator</p>
                </div>
            </div>
            <a href="../auth/logout.php" class="flex items-center gap-4 p-4 text-red-500 hover:bg-red-50 rounded-2xl transition-all group">
                <i class="fas fa-sign-out-alt"></i> <span class="font-bold text-sm">Keluar Sesi</span>
            </a>
        </div>
    </div>

    <div class="flex-1 ml-72 p-12">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Katalog Buah</h1>
                <p class="text-gray-500 font-medium italic mt-1">Stok diperbarui secara otomatis menggunakan sistem Ikon 3D.</p>
            </div>
            <a href="tambah_produk.php" class="bg-slate-900 text-white px-7 py-4 rounded-2xl font-bold text-sm hover:bg-black transition-all flex items-center gap-3 shadow-xl shadow-slate-200 group">
                <i class="fas fa-plus text-[10px] bg-green-500 p-1 rounded-md group-hover:rotate-90 transition-transform"></i> Produk Baru
            </a>
        </header>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'update_sukses'): ?>
        <div class="mb-8 bg-green-500 text-white p-4 rounded-2xl flex items-center gap-3 animate-bounce">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm font-bold">Data buah berhasil diperbarui!</span>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 font-bold italic">All</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Total Produk</p>
                <h3 class="text-2xl font-black"><?= $total_produk ?> <span class="text-xs font-medium text-gray-300">Varietas</span></h3>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm border-b-4 border-b-green-500">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-4 text-xl">🥭</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Buah Lokal</p>
                <h3 class="text-2xl font-black"><?= $total_lokal ?></h3>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm border-b-4 border-b-red-500">
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mb-4 text-xl"><i class="fas fa-exclamation-triangle"></i></div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Stok Kritis</p>
                <h3 class="text-2xl font-black"><?= $stok_kritis ?> <span class="text-xs font-medium text-gray-300">Item</span></h3>
            </div>
            <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm border-b-4 border-b-purple-500">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-4 text-xl">🍓</div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Katalog Berries</p>
                <h3 class="text-2xl font-black"><?= $total_impor ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em]">Informasi Produk</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em] text-center">Sisa Stok</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em]">Harga Jual</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if($tampil_produk && $tampil_produk->num_rows > 0): ?>
                        <?php while($row = $tampil_produk->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50/80 transition-all group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-5">
                                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-gray-100 group-hover:scale-105 transition-transform">
                                        <?= getOtomatisIcon($row['nama_produk']) ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($row['nama_produk']) ?></p>
                                        <p class="text-[10px] text-gray-400 font-bold mt-1 bg-gray-100 inline-block px-2 py-0.5 rounded">ID: FR-<?= $row['id_produk'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <?php 
                                    $stok = $row['stok'];
                                    $bgStok = "bg-green-100 text-green-600";
                                    if($stok < 10) $bgStok = "bg-red-100 text-red-600 animate-pulse";
                                ?>
                                <span class="<?= $bgStok ?> px-4 py-1.5 rounded-full text-[11px] font-black">
                                    <?= $stok ?> Kg
                                </span>
                            </td>
                            <td class="px-8 py-5 font-black text-slate-700 text-sm">
                                <span class="text-gray-300 font-medium mr-1">Rp</span><?= number_format($row['harga'], 0, ',', '.') ?>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="edit_produk.php?id=<?= $row['id_produk'] ?>" class="w-9 h-9 bg-white border border-gray-100 text-gray-400 rounded-xl flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-pen text-[10px]"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $row['id_produk'] ?>)" class="w-9 h-9 bg-white border border-gray-100 text-red-400 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-[10px]"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center text-gray-400 font-medium italic">Belum ada data produk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            if(confirm('Hapus produk ini secara permanen?')) {
                window.location.href = 'hapus_produk.php?id=' + id;
            }
        }
    </script>
</body>
</html>