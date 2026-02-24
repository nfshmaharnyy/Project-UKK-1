<?php
session_start();
include '../config/koneksi_buah.php'; 

// 1. PROTEKSI
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// 2. LOGIKA AMBIL DATA
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $ambil = $conn->query("SELECT * FROM produk WHERE id_produk = '$id'");
    $data = $ambil->fetch_assoc();

    if (!$data) {
        header("Location: dashboard_buah.php");
        exit();
    }
} else {
    header("Location: dashboard_buah.php");
    exit();
}

// 3. PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk   = mysqli_real_escape_string($conn, $_POST['id']);
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $harga       = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok        = mysqli_real_escape_string($conn, $_POST['stok']); // Tambahan Ambil Data Stok
    
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name  = $_FILES['gambar']['tmp_name'];

    if (!empty($nama_file)) {
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_baru = time() . "_" . $nama_produk . "." . $ekstensi;
        $path_tujuan = "../assets/img/produk/" . $nama_baru;
        
        move_uploaded_file($tmp_name, $path_tujuan);
        
        // Tambahkan kolom stok pada SQL Update
        $sql = "UPDATE produk SET 
                nama_produk = '$nama_produk', 
                id_kategori = '$id_kategori', 
                harga = '$harga', 
                stok = '$stok', 
                gambar = '$nama_baru' 
                WHERE id_produk = '$id_produk'";
    } else {
        // Tambahkan kolom stok pada SQL Update
        $sql = "UPDATE produk SET 
                nama_produk = '$nama_produk', 
                id_kategori = '$id_kategori', 
                harga = '$harga',
                stok = '$stok'
                WHERE id_produk = '$id_produk'";
    }

    if ($conn->query($sql)) {
        header("Location: dashboard_buah.php?status=update_sukses");
        exit();
    } else {
        $error = "Gagal memperbarui: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | FreshGo Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap'); 
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex">
    <div class="w-72 border-r border-gray-100 p-8 fixed h-full bg-white flex flex-col">
        <div class="mb-12 flex items-center gap-2">
            <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center text-white font-bold italic shadow-lg shadow-green-100">F</div>
            <h2 class="text-xl font-extrabold tracking-tighter uppercase">FRESH<span class="text-orange-500">GO.</span></h2>
        </div>
        <nav class="space-y-2 flex-1">
            <a href="dashboard_buah.php" class="flex items-center gap-4 p-4 rounded-2xl text-gray-500 hover:bg-green-50 hover:text-green-600 transition-all group">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> 
                <span class="font-bold text-sm">Kembali ke List</span>
            </a>
        </nav>
    </div>

    <div class="flex-1 ml-72 p-12">
        <div class="max-w-2xl bg-white p-10 rounded-[3rem] shadow-sm border border-gray-100 mx-auto">
            <h1 class="text-2xl font-black text-gray-800 mb-2 text-center">Edit Data Buah</h1>
            <p class="text-center text-gray-400 text-sm mb-8">Perbarui informasi stok dan harga buah</p>
            
            <?php if(isset($error)): ?>
                <div class="bg-red-100 text-red-600 p-4 rounded-xl mb-4 text-xs font-bold flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="id" value="<?= $data['id_produk'] ?>">

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Nama Produk</label>
                        <input type="text" name="nama_produk" value="<?= $data['nama_produk'] ?>" 
                               class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 transition-all" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Harga (Rp)</label>
                        <input type="number" name="harga" value="<?= $data['harga'] ?>" 
                               class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 transition-all" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Stok (Kg/Pcs)</label>
                        <input type="number" name="stok" value="<?= $data['stok'] ?>" 
                               class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 transition-all" required>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Kategori</label>
                    <select name="id_kategori" class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 transition-all" required>
                        <?php
                        $ambil_kategori = $conn->query("SELECT * FROM kategori");
                        while($kat = $ambil_kategori->fetch_assoc()):
                            $selected = ($kat['id_kategori'] == $data['id_kategori']) ? "selected" : "";
                        ?>
                        <option value="<?= $kat['id_kategori'] ?>" <?= $selected ?>><?= $kat['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Foto Saat Ini</label>
                    <div class="flex items-center gap-6 mt-2 ml-2 p-4 bg-gray-50 rounded-3xl border border-dashed border-gray-200">
                        <img src="../assets/img/produk/<?= $data['gambar'] ?>" class="w-24 h-24 object-cover rounded-2xl shadow-md">
                        <div class="flex-1">
                            <input type="file" name="gambar" class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-green-600 file:text-white hover:file:bg-green-700 transition-all cursor-pointer">
                            <p class="text-[9px] text-gray-400 mt-2 font-medium">*Biarkan kosong jika tidak ingin mengubah foto</p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-4 pt-5">
                    <a href="dashboard_buah.php" class="flex-1 py-4 bg-gray-100 text-gray-600 rounded-2xl font-black text-center text-sm hover:bg-gray-200 transition-colors">Batal</a>
                    <button type="submit" class="flex-1 py-4 bg-slate-900 text-white rounded-2xl font-black hover:bg-black transition shadow-xl shadow-gray-200 text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>