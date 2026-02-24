<?php
session_start();
include '../config/koneksi_buah.php';

// 1. PROTEKSI: Pastikan hanya admin yang bisa menghapus
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// 2. LOGIKA HAPUS
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Ambil nama file gambar dulu sebelum datanya dihapus
    $ambil_gambar = $conn->query("SELECT gambar FROM produk WHERE id_produk = '$id'");
    $data = $ambil_gambar->fetch_assoc();
    $nama_file = $data['gambar'];

    // Hapus data dari database
    $hapus = $conn->query("DELETE FROM produk WHERE id_produk = '$id'");

    if ($hapus) {
        // Jika data berhasil dihapus dari DB, hapus juga file fisiknya di folder
        if (!empty($nama_file) && file_exists("../assets/img/produk/" . $nama_file)) {
            unlink("../assets/img/produk/" . $nama_file);
        }
        
        header("Location: dashboard_buah.php?status=hapus_sukses");
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
} else {
    header("Location: dashboard_buah.php");
}
?>