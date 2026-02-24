<?php
session_start();
include '../config/koneksi_buah.php';

// Pastikan yang mengakses adalah pelanggan yang sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil data pelanggan dari session (data dikirim dari login.php)
$id_pelanggan = $_SESSION['pembeli']['id'];
$ambil = $conn->query("SELECT * FROM pelanggan WHERE id = '$id_pelanggan'");
$user = $ambil->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya | FreshGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-[Plus Jakarta Sans]">

    <nav class="flex justify-between items-center p-8 max-w-7xl mx-auto">
        <a href="buah.php" class="text-2xl font-black text-green-600 italic">FreshGo.</a>
        <div class="flex items-center gap-6">
            <a href="buah.php" class="font-bold text-gray-600 hover:text-green-600">Kembali Belanja</a>
            <a href="../auth/logout.php" class="bg-red-50 text-red-600 px-6 py-2 rounded-full font-bold hover:bg-red-600 hover:text-white transition">Keluar</a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto mt-10 p-6">
        <div class="bg-white rounded-[3rem] shadow-xl shadow-gray-100 overflow-hidden border border-gray-100">
            <div class="bg-green-600 p-12 text-center text-white relative">
                <div class="w-24 h-24 bg-white/20 backdrop-blur-md rounded-[2rem] flex items-center justify-center mx-auto mb-4 border border-white/30 text-4xl">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h2 class="text-2xl font-black"><?= $user['nama_pelanggan'] ?></h2>
                <p class="text-green-100 font-medium">@<?= $user['username'] ?></p>
            </div>

            <div class="p-10 space-y-8">
                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-green-600 shadow-inner">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">WhatsApp</p>
                        <p class="font-bold text-gray-800"><?= $user['telepon'] ?></p>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-green-600 shadow-inner">
                        <i class="fas fa-map-marked-alt text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Alamat Pengiriman</p>
                        <p class="font-bold text-gray-800 leading-relaxed"><?= $user['alamat'] ?></p>
                    </div>
                </div>

                <hr class="border-gray-50">

                <div class="flex gap-4">
                    <button onclick="alert('Fitur edit sedang dikembangkan!')" class="flex-1 bg-gray-900 text-white py-4 rounded-2xl font-black hover:bg-green-600 transition shadow-lg active:scale-95">
                        Ubah Profil
                    </button>
                </div>
            </div>
        </div>
        
        <p class="text-center mt-8 text-gray-400 text-xs font-bold">
            <i class="fas fa-shield-alt mr-2"></i> ID Pelanggan: #00<?= $user['id'] ?>
        </p>
    </div>

</body>
</html>