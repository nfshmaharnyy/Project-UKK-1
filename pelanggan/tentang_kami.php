<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshGo | Tentang Kami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .about-gradient {
            background: radial-gradient(circle at top right, rgba(34, 197, 94, 0.08), transparent 50%),
                        radial-gradient(circle at bottom left, rgba(249, 115, 22, 0.05), transparent 50%);
        }
    </style>
</head>
<body class="bg-white text-gray-900">

    <nav class="bg-white/70 backdrop-blur-lg sticky top-0 z-50 border-b border-gray-100/50 px-6 md:px-12 py-3 flex justify-between items-center transition-all duration-300">
        <a href="buah.php" class="group flex items-center space-x-2">
            <div class="bg-green-600 p-2 rounded-xl group-hover:rotate-12 transition-transform duration-300">
                <i class="fas fa-leaf text-white text-xs"></i>
            </div>
            <span class="text-2xl font-black text-gray-900 tracking-tighter group-hover:text-green-600 transition-colors">
                FRESH<span class="text-orange-500">GO.</span>
            </span>
        </a>
        
        <div class="hidden md:flex items-center bg-gray-100/50 p-1 rounded-2xl border border-gray-200/50">
            <a href="buah.php" class="px-6 py-2 rounded-xl text-sm font-bold transition-all text-gray-500 hover:text-gray-900">
                Beranda
            </a>
            <a href="katalog.php" class="px-6 py-2 rounded-xl text-sm font-bold transition-all text-gray-500 hover:text-gray-900">
                Produk
            </a>
            <a href="tentang_kami.php" class="px-6 py-2 rounded-xl text-sm font-bold transition-all bg-white text-green-600 shadow-sm">
                Tentang
            </a>
        </div>

        <div class="flex items-center space-x-3">
            <div class="relative cursor-pointer group" onclick="window.location.href='keranjang.php'">
                <div class="w-11 h-11 bg-gray-900 group-hover:bg-green-600 rounded-2xl flex items-center justify-center transition-all duration-300 shadow-lg shadow-gray-200 group-hover:shadow-green-100 group-hover:-translate-y-1">
                    <i class="fas fa-shopping-basket text-white text-sm"></i>
                </div>
                <span id="nav-cart-count" class="absolute -top-1 -right-1 bg-orange-500 text-white text-[10px] font-black w-5 h-5 flex items-center justify-center rounded-lg border-2 border-white shadow-sm ring-1 ring-orange-200">
                    0
                </span>
            </div>

            <button class="md:hidden w-11 h-11 flex items-center justify-center rounded-2xl bg-gray-100 text-gray-900">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <header class="about-gradient px-6 md:px-12 py-24 text-center border-b border-gray-50">
        <div class="max-w-3xl mx-auto">
            <span class="inline-block bg-green-100 text-green-700 px-5 py-2 rounded-full text-[10px] font-extrabold uppercase tracking-widest mb-6">
                🌿 Kisah Perjalanan Kami
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-gray-900 leading-[1.1] mb-8">
                Membawa Alam ke <span class="text-green-600">Meja Makan</span> Anda.
            </h1>
            <p class="text-gray-500 text-lg md:text-xl leading-relaxed">
                Berawal dari misi sederhana untuk mendukung petani lokal, FreshGo hadir menyediakan jembatan tercepat antara kebun terbaik dan rumah keluarga Indonesia.
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-24">
        <div class="grid md:grid-cols-2 gap-20 items-center">
            <div class="relative group">
                <div class="aspect-square bg-slate-50 rounded-[4rem] flex items-center justify-center text-[180px] shadow-inner group-hover:scale-95 transition-transform duration-500 select-none">
                    🧺
                </div>
                <div class="absolute -bottom-10 -right-6 bg-white p-8 rounded-[2.5rem] shadow-2xl shadow-green-100 border border-green-50 hidden md:block animate-bounce" style="animation-duration: 4s;">
                    <p class="text-4xl font-black text-green-600">10+</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mt-1">Mitra Petani Lokal</p>
                </div>
            </div>
            
            <div class="space-y-10">
                <section>
                    <h2 class="text-4xl font-black text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-12 h-1 bg-orange-500 rounded-full"></span> Misi Kami
                    </h2>
                    <p class="text-gray-500 text-lg leading-relaxed">
                        Kami berkomitmen untuk menyediakan buah-buahan yang tidak hanya segar secara visual, tetapi juga mengandung nutrisi maksimal. Setiap buah yang Anda terima telah melalui tahap seleksi ketat untuk memastikan kualitas bintang lima.
                    </p>
                </section>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
                    <div class="p-8 bg-white border border-gray-100 rounded-[2.5rem] hover:border-green-500 transition-all hover:shadow-xl hover:shadow-green-50 group">
                        <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:rotate-12 transition-transform">
                            <i class="fas fa-hand-holding-heart text-xl"></i>
                        </div>
                        <h4 class="font-black text-xl mb-3 text-gray-800">Petani Lokal</h4>
                        <p class="text-sm text-gray-400 leading-relaxed">Mendukung dan memajukan kesejahteraan ekonomi petani di seluruh Indonesia.</p>
                    </div>

                    <div class="p-8 bg-white border border-gray-100 rounded-[2.5rem] hover:border-orange-500 transition-all hover:shadow-xl hover:shadow-orange-50 group">
                        <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:-rotate-12 transition-transform">
                            <i class="fas fa-truck-fast text-xl"></i>
                        </div>
                        <h4 class="font-black text-xl mb-3 text-gray-800">Pengiriman Kilat</h4>
                        <p class="text-sm text-gray-400 leading-relaxed">Sistem logistik cerdas yang menjamin buah sampai di hari yang sama saat dipetik.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-white px-6 md:px-12 py-16 rounded-t-[3rem] md:rounded-t-[5rem]">
        <div class="flex flex-col items-center text-center space-y-6">
            <div class="text-3xl font-black tracking-tighter">FRESH<span class="text-orange-500">GO.</span></div>
            <p class="text-gray-400 max-w-md italic">
                "Terima kasih telah menjadi bagian dari perjalanan kami menyehatkan Indonesia satu keranjang setiap waktu."
            </p>
            <div class="border-t border-gray-800 w-full pt-8 text-gray-500 text-xs font-medium uppercase tracking-widest">
                © <?php echo date("Y"); ?> FreshGo Indonesia • Seluruh Hak Cipta Dilindungi
            </div>
        </div>
    </footer>

    <script>
        function updateCartBadge() {
            // Mengambil angka keranjang dari localStorage
            const cartCount = localStorage.getItem('freshgo_cart') || 0;
            const badge = document.getElementById('nav-cart-count');
            if(badge) badge.innerText = cartCount;
        }

        window.addEventListener('DOMContentLoaded', updateCartBadge);
        window.addEventListener('storage', updateCartBadge);
        window.addEventListener('focus', updateCartBadge);
    </script>
</body>
</html>