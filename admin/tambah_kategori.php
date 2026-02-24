<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
include '../config/koneksi_buah.php'; 

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    
    $sql = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    if ($conn->query($sql)) {
        header("Location: kategori_buah.php?pesan=kategori_berhasil");
    } else {
        $error = "Gagal menambah kategori: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori | FreshGo Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fafafa; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-6">
        <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="text-center mb-8">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Kategori Baru</h2>
                <p class="text-gray-500 text-sm mt-1">Tambahkan kelompok buah baru.</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="mb-4 p-3 bg-red-50 text-red-600 rounded-xl text-xs font-bold text-center">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-3 ml-1 tracking-[0.2em]">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-green-500 outline-none transition-all" placeholder="Misal: Buah Impor" required autofocus>
                </div>

                <button type="submit" name="simpan" class="w-full bg-green-600 text-white py-4 rounded-2xl font-black shadow-lg shadow-green-100 hover:bg-green-700 transition-all uppercase tracking-widest text-sm">
                    Simpan Kategori
                </button>
                
                <a href="kategori_buah.php" class="block text-center text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors mt-4">
                    KEMBALI KE DAFTAR
                </a>
            </form>
        </div>
    </div>

</body>
</html>