<?php
session_start();
include '../config/koneksi_buah.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // DEBUG: Cek koneksi
    if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

    // 1. CEK ADMIN
    $res_admin = $conn->query("SELECT * FROM admin WHERE username = '$username'");
    if ($res_admin->num_rows > 0) {
        $data = $res_admin->fetch_assoc();
        if (password_verify($password, $data['password'])) {
            $_SESSION['role'] = 'admin';
            header("Location: ../admin/dashboard_buah.php");
            exit();
        } else {
            // Jika ini muncul, berarti username ketemu tapi password hash di DB tidak cocok
            die("<script>alert('Password Admin Salah di sistem Hash!'); window.location='login.php';</script>");
        }
    }

    // 2. CEK PELANGGAN
    $res_user = $conn->query("SELECT * FROM pelanggan WHERE username = '$username'");
    if ($res_user->num_rows > 0) {
        $data = $res_user->fetch_assoc();
        // Cek teks biasa atau hash
        if ($password === $data['password'] || password_verify($password, $data['password'])) {
            $_SESSION['role'] = 'pelanggan';
            $_SESSION['pembeli'] = $data;
            header("Location: ../pelanggan/buah.php");
            exit();
        }
    }

    echo "<script>alert('Username TIDAK DITEMUKAN di tabel admin maupun pelanggan!'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FreshGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #f0fdf4, #f9fafb);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="max-w-md w-full bg-white rounded-[3rem] p-10 shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-white/50 backdrop-blur-sm">
        <div class="text-center mb-10">
            <div class="w-20 h-20 bg-green-600 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-white text-3xl shadow-lg shadow-green-200">
                <i class="fas fa-leaf"></i>
            </div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Selamat Datang!</h1>
            <p class="text-gray-400 font-semibold mt-2">Masuk untuk mulai belanja buah segar</p>
        </div>

        <form method="POST" action="" class="space-y-6">
            <div class="group">
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 ml-4 mb-2 block">Username</label>
                <div class="relative">
                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-green-600 transition-colors">
                        <i class="fas fa-user text-sm"></i>
                    </span>
                    <input type="text" name="username" placeholder="Masukkan username" 
                        class="w-full pl-12 pr-6 py-4 bg-gray-50 rounded-2xl border-2 border-transparent focus:border-green-500 focus:bg-white outline-none transition-all font-bold" required>
                </div>
            </div>

            <div class="group">
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 ml-4 mb-2 block">Password</label>
                <div class="relative">
                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-green-600 transition-colors">
                        <i class="fas fa-lock text-sm"></i>
                    </span>
                    <input type="password" name="password" placeholder="••••••••" 
                        class="w-full pl-12 pr-6 py-4 bg-gray-50 rounded-2xl border-2 border-transparent focus:border-green-500 focus:bg-white outline-none transition-all font-bold" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white py-5 rounded-[1.5rem] font-black text-lg hover:bg-green-600 transition-all shadow-xl hover:shadow-green-100 active:scale-95">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-10 pt-8 border-t border-gray-50 text-center">
            <p class="text-sm text-gray-500 font-bold">
                Belum punya akun? 
                <a href="register.php" class="text-green-600 hover:underline ml-1">Daftar Sekarang</a>
            </p>
        </div>
    </div>

</body>
</html>