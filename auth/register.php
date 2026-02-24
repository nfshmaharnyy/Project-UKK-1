<?php
include '../config/koneksi_buah.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cek apakah username sudah ada dengan proteksi error
    $cek = $conn->query("SELECT * FROM pelanggan WHERE username = '$username'");
    
    if (!$cek) {
        // Jika tabel atau kolom salah, pesan ini akan muncul
        die("Kesalahan Database: " . $conn->error);
    }

    if ($cek->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.history.back();</script>";
    } else {
        // Pastikan nama kolom di bawah ini (nama_pelanggan, telepon, alamat, username, password) 
        // SAMA PERSIS dengan yang ada di phpMyAdmin
        $sql = "INSERT INTO pelanggan (nama_pelanggan, telepon, alamat, username, password) 
                VALUES ('$nama', '$phone', '$address', '$username', '$password')";
        
        if ($conn->query($sql)) {
            echo "<script>alert('Pendaftaran berhasil!'); window.location='login.php';</script>";
        } else {
            echo "Gagal Simpan: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshGo | Daftar Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #f0fdf4, #f9fafb);
        }
        .input-focus-effect:focus {
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
        }
    </style>
</head>
<body class="text-gray-900 overflow-x-hidden">

    <div class="fixed top-0 right-0 -z-10 opacity-20 transform translate-x-1/4 -translate-y-1/4">
        <div class="w-96 h-96 bg-green-300 rounded-full blur-[100px]"></div>
    </div>

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-md w-full">
            
            <div class="flex justify-center items-center gap-3 mb-8">
                <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center text-xs font-bold">1</div>
                <div class="w-12 h-1 bg-gray-200 rounded-full"></div>
                <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center text-xs font-bold">2</div>
            </div>

            <div class="bg-white rounded-[3.5rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.05)] p-10 border border-white/50 backdrop-blur-sm relative">
                
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-green-50 text-green-600 rounded-[2rem] text-3xl mb-6 shadow-inner">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Buat Akun</h1>
                    <p class="text-gray-400 font-semibold mt-2 px-4">Daftar sekarang untuk mempermudah proses checkout kamu.</p>
                </div>

                <form method="POST" action="" class="space-y-5">
                    
                    <div class="relative group">
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-4">Nama Lengkap</label>
                        <input type="text" name="nama" required placeholder="Contoh: Budi Santoso"
                            class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 focus:border-green-500 focus:bg-white rounded-2xl outline-none transition-all font-bold input-focus-effect">
                    </div>

                    <div class="relative group">
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-4">Username</label>
                        <input type="text" name="username" required placeholder="budisegar123"
                            class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 focus:border-green-500 focus:bg-white rounded-2xl outline-none transition-all font-bold input-focus-effect">
                    </div>

                    <div class="relative group">
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-4">Nomor WhatsApp</label>
                        <input type="tel" name="phone" required placeholder="08123456789"
                            class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 focus:border-green-500 focus:bg-white rounded-2xl outline-none transition-all font-bold input-focus-effect">
                    </div>

                    <div class="relative group">
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-4">Alamat Pengiriman</label>
                        <textarea name="address" required placeholder="Jl. Raya Buah No. 123..."
                            class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 focus:border-green-500 focus:bg-white rounded-2xl outline-none transition-all font-bold h-24 input-focus-effect resize-none"></textarea>
                    </div>

                    <div class="relative group">
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 ml-4">Password</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full px-6 py-4 bg-gray-50 border-2 border-gray-50 focus:border-green-500 focus:bg-white rounded-2xl outline-none transition-all font-bold input-focus-effect">
                    </div>

                    <button type="submit" 
                        class="w-full bg-gray-900 text-white py-5 rounded-[1.5rem] font-black text-lg hover:bg-green-600 transition-all shadow-xl hover:shadow-green-200 active:scale-95 flex items-center justify-center gap-3">
                        Daftar Akun <i class="fas fa-check-circle text-sm"></i>
                    </button>
                </form>
            </div>
            
            <p class="text-center mt-8 text-gray-400 text-sm font-bold">
                Sudah punya akun? <a href="login.php" class="text-green-600 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>