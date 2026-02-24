<?php
session_start();
include '../config/koneksi_buah.php';

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: ../auth/login.php");
    exit();
}

$id_pelanggan = $_SESSION['pembeli']['id'];

// 2. PROSES UPDATE SAAT TOMBOL DIKLIK
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $phone   = mysqli_real_escape_string($conn, $_POST['telepon']);
    $address = mysqli_real_escape_string($conn, $_POST['alamat']);

    $sql = "UPDATE pelanggan SET 
            nama_pelanggan = '$nama', 
            telepon = '$phone', 
            alamat = '$address' 
            WHERE id = '$id_pelanggan'";

    if ($conn->query($sql)) {
        // Update data di session agar nama di navbar juga berubah
        $_SESSION['pembeli']['nama_pelanggan'] = $nama;
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    } else {
        echo "Gagal memperbarui: " . $conn->error;
    }
}

// 3. AMBIL DATA LAMA UNTUK DI FORM
$ambil = $conn->query("SELECT * FROM pelanggan WHERE id = '$id_pelanggan'");
$user = $ambil->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil | FreshGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-[Plus Jakarta Sans]">

    <div class="max-w-xl mx-auto mt-20 p-6">
        <div class="bg-white rounded-[3rem] shadow-xl p-10 border border-gray-100">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-gray-800">Ubah Profil</h1>
                <p class="text-gray-400 font-medium mt-2">Pastikan alamat pengiriman sudah benar ya.</p>
            </div>

            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $user['nama_pelanggan'] ?>" 
                           class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 font-bold" required>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Nomor WhatsApp</label>
                    <input type="text" name="telepon" value="<?= $user['telepon'] ?>" 
                           class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 font-bold" required>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-4">Alamat Lengkap</label>
                    <textarea name="alamat" class="w-full p-4 bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-green-500 font-bold h-32 resize-none" required><?= $user['alamat'] ?></textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <a href="profil.php" class="flex-1 py-4 bg-gray-100 text-gray-600 rounded-2xl font-black text-center">Batal</a>
                    <button type="submit" class="flex-1 py-4 bg-green-600 text-white rounded-2xl font-black hover:bg-green-700 transition shadow-lg shadow-green-100">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>