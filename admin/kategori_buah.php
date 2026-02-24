<?php
session_start();
include '../config/koneksi_buah.php'; 

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Deteksi halaman untuk menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | FreshGo Admin</title>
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
            
            <a href="dashboard_buah.php" 
               class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'dashboard_buah.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <div class="w-5 h-5 flex items-center justify-center">
                    <i class="fas fa-th-large <?= $current_page == 'dashboard_buah.php' ? 'text-green-600' : 'text-gray-400' ?>"></i>
                </div>
                <span class="font-bold text-sm">Ringkasan Stok</span>
            </a>

            <a href="tambah_produk.php" 
               class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'tambah_produk.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <div class="w-5 h-5 flex items-center justify-center">
                    <i class="fas fa-plus-circle <?= $current_page == 'tambah_produk.php' ? 'text-green-600' : 'text-gray-400' ?>"></i>
                </div>
                <span class="font-bold text-sm">Input Buah Baru</span>
            </a>

            <a href="kategori_buah.php" 
               class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'kategori_buah.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <div class="w-5 h-5 flex items-center justify-center">
                    <i class="fas fa-tags <?= $current_page == 'kategori_buah.php' ? 'text-green-600' : 'text-gray-400' ?>"></i>
                </div>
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
            <a href="../auth/logout.php" 
               class="flex items-center gap-4 p-4 text-red-500 hover:bg-red-50 rounded-2xl transition-all group">
                <div class="w-5 h-5 flex items-center justify-center">
                    <i class="fas fa-sign-out-alt group-hover:-translate-x-1 transition-transform"></i>
                </div>
                <span class="font-bold text-sm">Keluar Sesi</span>
            </a>
        </div>
    </div>

    <div class="flex-1 ml-72 p-12">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Manajemen Kategori</h1>
                <p class="text-gray-500 font-medium italic mt-1">Atur kelompok buah agar katalog lebih rapi.</p>
            </div>
            <a href="tambah_kategori.php" class="bg-slate-900 text-white px-7 py-4 rounded-2xl font-bold text-sm hover:bg-black transition-all flex items-center gap-3 shadow-xl shadow-slate-200 group">
                <i class="fas fa-plus text-[10px] bg-green-500 p-1 rounded-md group-hover:rotate-90 transition-transform"></i> Kategori Baru
            </a>
        </header>

        <div class="max-w-4xl bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em] w-20">No</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em]">Nama Kategori</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase text-gray-400 tracking-[0.15em] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $no = 1;
                    $sql = $conn->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
                    
                    if ($sql && $sql->num_rows > 0):
                        while($row = $sql->fetch_assoc()):
                    ?>
                    <tr class="hover:bg-gray-50/80 transition-all group">
                        <td class="px-8 py-6">
                            <span class="text-xs font-black text-gray-300">#<?= $no++; ?></span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <div>
                                    <p class="font-bold text-slate-800 text-base"><?= htmlspecialchars($row['nama_kategori']) ?></p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter mt-0.5">ID Ref: <?= $row['id_kategori'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>" class="w-9 h-9 bg-white border border-gray-100 text-gray-400 rounded-xl flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-pen text-[10px]"></i>
                                </a>
                                <a href="hapus_kategori.php?id=<?= $row['id_kategori'] ?>" onclick="return confirm('Hapus kategori ini?')" class="w-9 h-9 bg-white border border-gray-100 text-red-400 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-trash-alt text-[10px]"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="3" class="px-8 py-20 text-center text-gray-400 font-medium italic">
                            Belum ada kategori. Klik <span class="text-green-500 font-bold">Kategori Baru</span> untuk menambahkan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-8 px-8 py-5 bg-blue-50/50 border border-blue-100 rounded-[2rem] max-w-4xl flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                <i class="fas fa-info-circle"></i>
            </div>
            <p class="text-xs text-blue-600/80 leading-relaxed font-medium">
                <b>Tips Admin:</b> Gunakan kategori yang spesifik seperti "Buah Organik" atau "Promo Minggu Ini" untuk membantu pelanggan memfilter produk lebih cepat.
            </p>
        </div>
    </div>
</body>
</html>