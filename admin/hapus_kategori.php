<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
include '../config/koneksi_buah.php';

$id = $_GET['id'];

// Logika Hapus: Berhasil atau Gagal
if ($conn->query("DELETE FROM kategori WHERE id_kategori = '$id'")) {
    header("Location: kategori_buah.php?pesan=hapus_berhasil");
} else {
    // Memberi tahu jika gagal (biasanya karena kategori masih dipakai oleh produk)
    echo "<script>
            alert('Gagal menghapus! Kategori ini mungkin masih digunakan oleh produk di dashboard.');
            window.location.href='kategori_buah.php';
          </script>";
}
?>