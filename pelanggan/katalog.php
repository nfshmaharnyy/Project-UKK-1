<?php 
// 1. KONEKSI & SESSION
session_start();
include '../config/koneksi_buah.php'; 

// Cek koneksi (mengantisipasi perbedaan nama variabel $conn atau $koneksi)
$db = isset($conn) ? $conn : $koneksi;

// 2. Simulasi Login Pelanggan (Ganti dengan $_SESSION['id_pelanggan'] hasil login)
$_SESSION['id_pelanggan'] = 1; 
$id_pelanggan = $_SESSION['id_pelanggan'];

// 3. AMBIL DATA PRODUK
$query = "SELECT produk.*, kategori.nama_kategori 
          FROM produk 
          JOIN kategori ON produk.id_kategori = kategori.id_kategori 
          ORDER BY produk.id_produk DESC";
$result = $db->query($query);

// 4. AMBIL TOTAL ITEM DI KERANJANG UNTUK BADGE NAVIGASI
$total_items = 0;
$q_count = "SELECT SUM(jumlah_produk) as total FROM keranjang WHERE id_pelanggan = '$id_pelanggan'";
$res_count = $db->query($q_count);
if ($res_count) {
    $row_count = $res_count->fetch_assoc();
    $total_items = $row_count['total'] ?? 0;
}

// 5. FUNGSI MAPPING VISUAL (EMOJI & WARNA)
function getStyle($nama) {
    $nama = strtolower($nama);
    if (strpos($nama, 'apel') !== false) return ["emoji" => "🍎", "bg" => "bg-red-50"];
    if (strpos($nama, 'mangga') !== false) return ["emoji" => "🥭", "bg" => "bg-orange-50"];
    if (strpos($nama, 'stroberi') !== false) return ["emoji" => "🍓", "bg" => "bg-pink-50"];
    if (strpos($nama, 'alpukat') !== false) return ["emoji" => "🥑", "bg" => "bg-green-50"];
    if (strpos($nama, 'anggur') !== false) return ["emoji" => "🍇", "bg" => "bg-purple-50"];
    if (strpos($nama, 'pisang') !== false) return ["emoji" => "🍌", "bg" => "bg-yellow-50"];
    if (strpos($nama, 'jeruk') !== false) return ["emoji" => "🍊", "bg" => "bg-orange-100"];
    if (strpos($nama, 'blueberry') !== false) return ["emoji" => "🫐", "bg" => "bg-blue-50"];
    if (strpos($nama, 'semangka') !== false) return ["emoji" => "🍉", "bg" => "bg-green-100"];
    if (strpos($nama, 'kiwi') !== false) return ["emoji" => "🥝", "bg" => "bg-yellow-100"];
    return ["emoji" => "🍃", "bg" => "bg-gray-50"];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshGo | Katalog Buah Segar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .product-card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <nav class="bg-white/70 backdrop-blur-lg sticky top-0 z-50 border-b border-gray-100/50 px-6 md:px-12 py-3 flex justify-between items-center transition-all duration-300">
        <a href="buah.php" class="group flex items-center space-x-2">
            <div class="bg-green-600 p-2 rounded-xl group-hover:rotate-12 transition-transform duration-300">
                <i class="fas fa-leaf text-white text-xs"></i>
            </div>
            <span class="text-2xl font-black text-gray-900 tracking-tighter group-hover:text-green-600 transition-colors uppercase">
                FRESH<span class="text-orange-500">GO.</span>
            </span>
        </a>
        <div class="flex items-center space-x-3">
            <button onclick="window.location.href='keranjang.php'" 
                    class="relative flex items-center justify-center w-11 h-11 bg-gray-900 rounded-2xl transition-all shadow-lg hover:bg-green-600">
                <i class="fas fa-shopping-basket text-white text-sm"></i>
                <span id="cart-count" class="absolute -top-1 -right-1 bg-orange-500 text-white text-[10px] font-black w-5 h-5 flex items-center justify-center rounded-lg border-2 border-white shadow-sm">
                    <?= $total_items; ?>
                </span>
            </button>
        </div>
    </nav>

    <header class="bg-white px-6 md:px-12 py-12 border-b border-gray-100">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="text-center md:text-left flex items-center gap-6">
                <a href="buah.php" class="group flex items-center justify-center w-12 h-12 rounded-2xl border-2 border-gray-100 hover:border-green-500 hover:bg-green-50 transition-all">
                    <i class="fas fa-arrow-left text-gray-400 group-hover:text-green-600"></i>
                </a>
                <h1 class="text-4xl font-black text-gray-900 leading-tight">Eksplorasi Kesegaran</h1>
            </div>
            <div class="w-full md:w-[500px] relative group">
                <input type="text" id="searchInput" placeholder="Cari buah kesukaanmu..." 
                    class="w-full pl-14 pr-6 py-5 bg-gray-50 border-2 border-transparent focus:border-green-500 focus:bg-white rounded-3xl outline-none transition-all shadow-sm">
                <i class="fas fa-search absolute left-6 top-6 text-gray-300 group-hover:text-green-500 transition-colors text-lg"></i>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12 flex flex-col lg:flex-row gap-12">
        
        <aside class="w-full lg:w-72 space-y-10">
            <div>
                <h3 class="font-black text-gray-800 mb-6 flex items-center gap-2 uppercase text-xs tracking-[0.2em]">
                    <span class="w-8 h-[2px] bg-green-600"></span> Kategori
                </h3>
                <div id="categoryFilter" class="grid grid-cols-2 lg:grid-cols-1 gap-3">
                    <label class="flex items-center justify-between p-4 rounded-2xl bg-white border-2 border-green-600 shadow-sm cursor-pointer transition group">
                        <span class="text-gray-600 font-bold group-hover:text-green-700">Semua</span>
                        <input type="radio" name="cat" value="all" checked class="accent-green-600">
                    </label>

                    <?php 
                    $cat_query = "SELECT * FROM kategori";
                    $cat_result = $db->query($cat_query);
                    while($cat = $cat_result->fetch_assoc()): 
                    ?>
                    <label class="flex items-center justify-between p-4 rounded-2xl bg-white border-2 border-transparent cursor-pointer transition group shadow-sm hover:border-green-100">
                        <span class="text-gray-600 font-bold group-hover:text-green-700"><?= $cat['nama_kategori']; ?></span>
                        <input type="radio" name="cat" value="<?= $cat['nama_kategori']; ?>" class="accent-green-600">
                    </label>
                    <?php endwhile; ?>
                </div>
            </div>
        </aside>

        <div class="flex-1">
            <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                <?php while($row = $result->fetch_assoc()): 
                    $style = getStyle($row['nama_produk']);
                    $is_ready = $row['stok'] > 0;
                ?>
                <div id="card-<?= $row['id_produk']; ?>" class="product-card bg-white rounded-[3rem] p-4 border border-gray-100 <?= $is_ready ? 'hover:shadow-2xl hover:-translate-y-2' : 'opacity-75'; ?> relative group" data-category="<?= $row['nama_kategori']; ?>">
                    
                    <div id="overlay-<?= $row['id_produk']; ?>" class="<?= $is_ready ? 'hidden' : ''; ?> absolute inset-0 z-10 bg-white/40 backdrop-blur-[2px] rounded-[3rem] flex items-center justify-center">
                        <span class="bg-red-500 text-white px-6 py-2 rounded-full font-black rotate-[-10deg] shadow-lg">STOK HABIS</span>
                    </div>

                    <div class="h-56 <?= $style['bg']; ?> rounded-[2.5rem] flex items-center justify-center text-7xl select-none">
                        <?= $style['emoji']; ?>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black text-green-600 uppercase tracking-widest"><?= $row['nama_kategori']; ?></span>
                            
                            <div id="stock-container-<?= $row['id_produk']; ?>">
                                <?php if ($is_ready): ?>
                                    <span class="text-gray-400 text-xs font-medium">Stok: <span id="stok-text-<?= $row['id_produk']; ?>"><?= $row['stok']; ?></span> kg</span>
                                <?php else: ?>
                                    <span class="text-red-500 text-xs font-bold italic">Habis terjual</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <h4 class="product-name font-black text-gray-900 text-lg mb-4"><?= $row['nama_produk']; ?></h4>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-black text-gray-900">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                            
                            <div id="btn-container-<?= $row['id_produk']; ?>">
                                <?php if ($is_ready): ?>
                                    <button onclick="addToCart(<?= $row['id_produk']; ?>)" 
                                            class="bg-gray-900 text-white w-12 h-12 rounded-2xl flex items-center justify-center hover:bg-green-600 transition shadow-lg">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                <?php else: ?>
                                    <button disabled class="bg-gray-200 text-gray-400 w-12 h-12 rounded-2xl flex items-center justify-center cursor-not-allowed">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <script>
        const radios = document.querySelectorAll('input[name="cat"]');
        const searchInput = document.getElementById('searchInput');

        function applyFilters() {
            const selectedCat = document.querySelector('input[name="cat"]:checked').value;
            const query = searchInput.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = card.querySelector('.product-name').innerText.toLowerCase();
                const category = card.dataset.category;
                const matchesCat = (selectedCat === 'all' || category === selectedCat);
                const matchesSearch = name.includes(query);
                card.style.display = (matchesCat && matchesSearch) ? 'block' : 'none';
            });
        }

        radios.forEach(r => r.addEventListener('change', (e) => {
            document.querySelectorAll('#categoryFilter label').forEach(l => {
                l.classList.remove('border-green-600', 'shadow-sm');
                l.classList.add('border-transparent');
            });
            e.target.closest('label').classList.replace('border-transparent', 'border-green-600');
            e.target.closest('label').classList.add('shadow-sm');
            applyFilters();
        }));

        searchInput.addEventListener('keyup', applyFilters);

        function addToCart(productId) {
            const formData = new FormData();
            formData.append('id_buah', productId);

            fetch('proses_keranjang.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    // 1. Update Badge
                    document.getElementById('cart-count').innerText = data.new_count;
                    
                    // 2. Update Angka Stok di layar
                    const stokText = document.getElementById(`stok-text-${productId}`);
                    if(stokText) {
                        stokText.innerText = data.new_stok;
                    }

                    // 3. Jika Stok Menjadi 0, Ubah Tampilan Tanpa Reload
                    if(parseInt(data.new_stok) <= 0) {
                        // Munculkan Overlay Merah
                        document.getElementById(`overlay-${productId}`).classList.remove('hidden');
                        // Redupkan Kartu
                        document.getElementById(`card-${productId}`).classList.add('opacity-75');
                        document.getElementById(`card-${productId}`).classList.remove('hover:shadow-2xl', 'hover:-translate-y-2');
                        // Ubah Teks Stok jadi Merah
                        document.getElementById(`stock-container-${productId}`).innerHTML = '<span class="text-red-500 text-xs font-bold italic">Habis terjual</span>';
                        // Matikan Tombol
                        document.getElementById(`btn-container-${productId}`).innerHTML = '<button disabled class="bg-gray-200 text-gray-400 w-12 h-12 rounded-2xl flex items-center justify-center cursor-not-allowed"><i class="fas fa-times"></i></button>';
                    }
                } else {
                    alert('Gagal: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const catParam = urlParams.get('cat');
            if (catParam) {
                const targetRadio = document.querySelector(`input[name="cat"][value="${catParam}"]`);
                if (targetRadio) { targetRadio.click(); }
            }
        };
    </script>
</body>
</html>