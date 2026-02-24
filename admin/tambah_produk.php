<?php
session_start();
include '../config/koneksi_buah.php'; 

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Logika Simpan Data - VERSI OTOMATIS (TANPA KOLOM GAMBAR)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = $_POST['id_kategori'];
    $harga       = $_POST['harga'];
    
    // Query hanya memasukkan data ke kolom yang ada di database Anda
    $sql = "INSERT INTO produk (nama_produk, id_kategori, harga) 
            VALUES ('$nama_produk', '$id_kategori', '$harga')";
    
    if ($conn->query($sql)) {
        header("Location: dashboard_buah.php?status=sukses");
        exit();
    } else {
        $error = "Gagal simpan ke database: " . $conn->error;
    }
}

// Deteksi halaman untuk menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | FreshGo Admin</title>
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
               class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'dashboard_buah.php' ? 'sidebar-active' : 'text-gray-500 hover:bg-gray-50' ?>">
                <i class="fas fa-th-large"></i>
                <span class="font-bold text-sm">Ringkasan Stok</span>
            </a>

            <a href="tambah_produk.php" 
               class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'tambah_produk.php' ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-50' ?>">
                <i class="fas fa-plus-circle"></i>
                <span class="font-bold text-sm">Input Buah Baru</span>
            </a>

            <a href="kategori_buah.php" 
               class="flex items-center gap-4 p-4 rounded-2xl transition-all group <?= $current_page == 'kategori_buah.php' ? 'sidebar-active' : 'text-gray-500 hover:bg-gray-50' ?>">
                <i class="fas fa-tags"></i>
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
                <i class="fas fa-sign-out-alt"></i>
                <span class="font-bold text-sm">Keluar Sesi</span>
            </a>
        </div>
    </div>

    <div class="flex-1 ml-72 p-12">
        <div class="max-w-3xl">
            <header class="mb-10 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Input Produk Baru</h1>
                    <p class="text-gray-500 mt-1 font-medium">Gambar akan muncul otomatis sesuai nama buah.</p>
                </div>
                <a href="dashboard_buah.php" class="text-sm font-bold text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Batal
                </a>
            </header>

            <?php if (isset($error)): ?>
                <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-2xl border border-red-100 font-bold text-sm">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="bg-white p-10 rounded-[2.5rem] border border-gray-100 shadow-sm space-y-8">
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-3 ml-2">Nama Lengkap Buah</label>
                    <input type="text" name="nama_produk" placeholder="Misal: Apel Fuji" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-green-500 outline-none transition-all" required>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-4 ml-2">Pilih Kategori</label>
                    <div class="grid grid-cols-3 gap-4">
                        <?php
                        $ambil_kategori = $conn->query("SELECT * FROM kategori");
                        while($kat = $ambil_kategori->fetch_assoc()):
                            $icon = "fa-apple-alt"; 
                            if($kat['nama_kategori'] == 'Buah Impor') $icon = "fa-globe-americas";
                            if($kat['nama_kategori'] == 'Berries') $icon = "fa-leaf";
                        ?>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="id_kategori" value="<?= $kat['id_kategori'] ?>" class="peer hidden" required>
                            <div class="p-5 bg-gray-50 border-2 border-transparent rounded-3xl text-center transition-all peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-600 hover:bg-gray-100">
                                <i class="fas <?= $icon ?> text-xl mb-2 block opacity-40 peer-checked:opacity-100"></i>
                                <span class="text-[10px] font-black uppercase"><?= htmlspecialchars($kat['nama_kategori']) ?></span>
                            </div>
                        </label>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-3 ml-2">Harga Jual (Rp)</label>
                    <input type="number" name="harga" placeholder="35000" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-green-500 outline-none transition-all" required>
                </div>

                <div class="p-6 bg-blue-50 rounded-[1.5rem] border border-blue-100 flex items-start gap-4">
                    <div class="bg-blue-500 text-white p-2 rounded-lg">
                        <i class="fas fa-magic text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-blue-900 leading-none mb-1">Smart Image Active</p>
                        <p class="text-[11px] text-blue-700 font-medium">Sistem akan menampilkan ikon buah secara otomatis di halaman pelanggan berdasarkan nama yang Anda masukkan.</p>
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-green-600 text-white rounded-[1.5rem] font-black hover:bg-green-700 transition-all shadow-xl shadow-green-100 uppercase tracking-widest text-sm">
                    <i class="fas fa-plus mr-2"></i> Simpan ke Katalog
                </button>
            </form>
        </div>
    </div>
</body>
</html>