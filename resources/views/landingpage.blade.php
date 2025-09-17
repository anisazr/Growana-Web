<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Growana — Sayuran Hidroponik Lokal</title>
  <meta name="description" content="Growana — solusi sayuran sehat berbasis hidroponik, aquaponik, dan aeroponik. Beli langsung dari petani urban." />
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            growana: {
              50: '#f4fbf6',
              100: '#eaf7ee',
              200: '#cFF0d9',
              300: '#a6e6be',
              400: '#66d58c',
              500: '#2fb65c',
              600: '#289a52',
              700: '#1f7b3f',
              800: '#16572b',
              900: '#0f3d17'
            }
          }
        }
      }
    }
  </script>
  <style>
    /* small enhancement for hero background gradient */
    .hero-bg { background: linear-gradient(135deg, rgba(47,182,92,0.06) 0%, rgba(15,61,23,0.03) 100%); }
  </style>
</head>
<body class="antialiased text-gray-800">
  <!-- NAVBAR -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center py-4">
        <a href="#" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-growana-500 to-growana-700 flex items-center justify-center text-white font-bold">G</div>
          <div class="hidden sm:block">
            <h1 class="text-lg font-semibold">Growana</h1>
            <p class="text-xs text-gray-500">Sayuran Hidroponik Lokal</p>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm">
          <a href="#produk" class="hover:text-growana-700">Produk</a>
          <a href="#fitur" class="hover:text-growana-700">Fitur</a>
          <a href="#cara-kerja" class="hover:text-growana-700">Cara Kerja</a>
          <a href="#testimoni" class="hover:text-growana-700">Testimoni</a>
          <a href="#faq" class="hover:text-growana-700">FAQ</a>
        </nav>

        <div class="flex items-center gap-3">
          <a href="#" class="hidden md:inline-block px-4 py-2 text-sm font-medium border rounded-lg hover:bg-gray-50">Masuk</a>
          <a href="#" class="inline-block px-4 py-2 text-sm font-medium rounded-lg bg-growana-500 text-white hover:opacity-95">Daftar</a>
          <button class="md:hidden p-2 rounded-md focus:outline-none" aria-label="menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <main>
    <section class="hero-bg py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="space-y-6">
          <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-growana-100 text-growana-700">Lokal • Segar • Ramah Lingkungan</span>
          <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight">Sayur segar langsung dari kebun urban ke meja makanmu</h2>
          <p class="text-gray-600 max-w-xl">Growana menghubungkan petani hidroponik lokal dengan konsumen yang menginginkan sayuran sehat, bebas pestisida, dan dipanen sesuai pesanan.</p>

          <div class="flex gap-3">
            <a href="#produk" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-growana-600 text-white font-medium">Belanja Sekarang</a>
            <a href="#cara-kerja" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border">Pelajari Cara Kerja</a>
          </div>

          <div class="flex items-center gap-4 text-sm text-gray-500">
            <div class="flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927C9.469 1.806 10.53 1.806 10.951 2.927l.356 1.128a1 1 0 00.95.69h1.188c1.06 0 1.5 1.36.664 1.96l-.96.67a1 1 0 00-.366 1.118l.36 1.21c.36 1.21-.95 2.16-1.86 1.49l-.92-.72a1 1 0 00-1.2 0l-.92.72c-.91.67-2.22-.28-1.86-1.49l.36-1.21a1 1 0 00-.366-1.118l-.96-.67C3.41 7.133 3.85 5.77 4.91 5.77h1.188a1 1 0 00.95-.69l.356-1.128z" /></svg>
              <span>Gratis ongkir untuk area tertentu</span>
            </div>
            <div class="flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3a1 1 0 001 1h2a1 1 0 100-2h-1V7z" clip-rule="evenodd" /></svg>
              <span>Panen sesuai pesanan — lebih segar</span>
            </div>
          </div>
        </div>

        <div class="relative">
          <div class="rounded-2xl overflow-hidden shadow-xl">
            <img src="https://images.unsplash.com/photo-1547496502-affa22d3884f?q=80&w=1400&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" alt="sayuran hidroponik" class="w-full h-80 object-cover" />
          </div>
          <div class="absolute -bottom-6 left-6 bg-white rounded-xl shadow-md p-4 w-64">
            <p class="text-xs text-gray-500">Terjual</p>
            <h3 class="font-semibold">Paketan Salad Mix</h3>
            <p class="text-sm text-gray-600">Dimulai dari Rp25.000 / paket</p>
          </div>
        </div>
      </div>
    </section>

    <!-- PRODUK / KATEGORI -->
    <section id="produk" class="py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
          <h3 class="text-2xl font-semibold">Kategori Produk</h3>
          <a href="#" class="text-sm text-growana-700">Lihat semua</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
          <!-- Card -->
          <article class="border rounded-lg p-6 bg-white">
            <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" alt="hidroponik" class="w-full h-40 object-cover rounded-md mb-4">
            <h4 class="font-semibold">Hidroponik</h4>
            <p class="text-sm text-gray-600 mb-4">Sayuran cepat panen, hemat lahan, tanpa tanah.</p>
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium">Mulai Rp20.000</span>
              <a href="#" class="text-sm text-growana-700">Beli</a>
            </div>
          </article>

          <article class="border rounded-lg p-6 bg-white">
            <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" alt="aquaponik" class="w-full h-40 object-cover rounded-md mb-4">
            <h4 class="font-semibold">Aquaponik</h4>
            <p class="text-sm text-gray-600 mb-4">Sistem ikan + tanaman, sustainable dan efisien.</p>
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium">Mulai Rp35.000</span>
              <a href="#" class="text-sm text-growana-700">Beli</a>
            </div>
          </article>

          <article class="border rounded-lg p-6 bg-white">
            <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=placeholder" alt="aeroponik" class="w-full h-40 object-cover rounded-md mb-4">
            <h4 class="font-semibold">Aeroponik</h4>
            <p class="text-sm text-gray-600 mb-4">Teknologi semprot nutrisi untuk akar—lebih efisien air.</p>
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium">Mulai Rp45.000</span>
              <a href="#" class="text-sm text-growana-700">Beli</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- FITUR -->
    <section id="fitur" class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h3 class="text-2xl font-semibold">Kenapa Pilih Growana?</h3>
          <p class="text-gray-600">Dari kebun lokal, langsung ke konsumen — transparan, sehat, dan berkelanjutan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="p-6 bg-white rounded-xl shadow-sm">
            <div class="mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor"><path d="M5 3a1 1 0 00-1 1v12a1 1 0 001 1h10a1 1 0 001-1V4a1 1 0 00-1-1H5z" /></svg>
            </div>
            <h4 class="font-semibold mb-2">Transparansi Pasokan</h4>
            <p class="text-sm text-gray-600">Lihat asal kebun, metode tanam, dan tanggal panen.</p>
          </div>

          <div class="p-6 bg-white rounded-xl shadow-sm">
            <div class="mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor"><path d="M2 11a1 1 0 011-1h3v-2a1 1 0 011-1h4a1 1 0 011 1v2h3a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5z" /></svg>
            </div>
            <h4 class="font-semibold mb-2">Pengiriman Segar</h4>
            <p class="text-sm text-gray-600">Dikemas dan dikirim sesuai jadwal panen untuk menjaga kesegaran.</p>
          </div>

          <div class="p-6 bg-white rounded-xl shadow-sm">
            <div class="mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a1 1 0 011 1v14a1 1 0 01-2 0V3a1 1 0 011-1z" /></svg>
            </div>
            <h4 class="font-semibold mb-2">Dukungan Petani Lokal</h4>
            <p class="text-sm text-gray-600">Memberi nilai tambah bagi petani urban dan komunitas lokal.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CARA KERJA -->
    <section id="cara-kerja" class="py-16">
      <div class="max-w-4xl mx-auto px-4 text-center">
        <h3 class="text-2xl font-semibold mb-6">Cara Kerja</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
          <div class="p-6 bg-white rounded-lg shadow-sm">
            <h4 class="font-semibold mb-2">1. Pilih Produk</h4>
            <p class="text-sm text-gray-600">Pilih sayur dari katalog dan lihat info kebun.</p>
          </div>
          <div class="p-6 bg-white rounded-lg shadow-sm">
            <h4 class="font-semibold mb-2">2. Pesan & Bayar</h4>
            <p class="text-sm text-gray-600">Pesan sesuai kebutuhan dan pilih jadwal panen.</p>
          </div>
          <div class="p-6 bg-white rounded-lg shadow-sm">
            <h4 class="font-semibold mb-2">3. Panen & Kirim</h4>
            <p class="text-sm text-gray-600">Petani memanen sesuai pesanan & sayur dikirim segar.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- TESTIMONI -->
    <section id="testimoni" class="py-16 bg-gray-50">
      <div class="max-w-5xl mx-auto px-4">
        <div class="text-center mb-8">
          <h3 class="text-2xl font-semibold">Apa kata mereka</h3>
          <p class="text-gray-600">Ulasan pelanggan & mitra petani</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <blockquote class="p-6 bg-white rounded-lg shadow-sm">
            <p class="text-sm text-gray-700 mb-4">"Sayurnya sangat segar dan tahan lama. Pengiriman tepat waktu."</p>
            <footer class="text-xs text-gray-500">— Siti, Jakarta</footer>
          </blockquote>

          <blockquote class="p-6 bg-white rounded-lg shadow-sm">
            <p class="text-sm text-gray-700 mb-4">"Saya suka transparansi asal kebunnya. Jadi tahu siapa yang menanam."</p>
            <footer class="text-xs text-gray-500">— Budi, Bandung</footer>
          </blockquote>

          <blockquote class="p-6 bg-white rounded-lg shadow-sm">
            <p class="text-sm text-gray-700 mb-4">"Bantu banget buat restoran kecil saya. Kualitas konsisten."</p>
            <footer class="text-xs text-gray-500">— Dita, Surabaya</footer>
          </blockquote>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-16">
      <div class="max-w-4xl mx-auto px-4">
        <h3 class="text-2xl font-semibold mb-6 text-center">FAQ</h3>
        <div class="space-y-4">
          <details class="p-4 bg-white rounded-lg shadow-sm">
            <summary class="font-medium">Apakah sayur ini bebas pestisida?</summary>
            <p class="mt-2 text-sm text-gray-600">Kami bekerja dengan petani yang menerapkan praktik minim penggunaan pestisida. Setiap produk memiliki info metode penanaman.</p>
          </details>

          <details class="p-4 bg-white rounded-lg shadow-sm">
            <summary class="font-medium">Berapa lama dikirim setelah panen?</summary>
            <p class="mt-2 text-sm text-gray-600">Standar kami: 24—48 jam sejak panen tergantung lokasi pengiriman.</p>
          </details>

          <details class="p-4 bg-white rounded-lg shadow-sm">
            <summary class="font-medium">Apakah ada langganan bulanan?</summary>
            <p class="mt-2 text-sm text-gray-600">Ya — tersedia paket langganan mingguan/bulanan. Lihat halaman paket untuk detail.</p>
          </details>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-12 bg-growana-600 text-white">
      <div class="max-w-4xl mx-auto px-4 text-center">
        <h3 class="text-2xl font-semibold mb-4">Siap menikmati sayur segar?</h3>
        <p class="mb-6">Daftar sekarang dan dapatkan diskon untuk pembelian pertama.</p>
        <div class="flex justify-center">
          <a href="#" class="px-6 py-3 rounded-lg bg-white text-growana-700 font-semibold">Daftar Sekarang</a>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white border-t">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
          <h4 class="font-semibold text-lg">Growana</h4>
          <p class="text-sm text-gray-600">Menyediakan sayuran sehat dan mendukung petani urban.</p>
        </div>
        <div>
          <h5 class="font-semibold mb-2">Menu</h5>
          <ul class="text-sm text-gray-600 space-y-1">
            <li><a href="#produk">Produk</a></li>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#cara-kerja">Cara Kerja</a></li>
            <li><a href="#faq">FAQ</a></li>
          </ul>
        </div>
        <div>
          <h5 class="font-semibold mb-2">Kontak</h5>
          <p class="text-sm text-gray-600">growanasayur@gmail.com</p>
          <p class="text-sm text-gray-600">Jl.Tb Simatupang, Jakarta Selatan</p>
        </div>
      </div>
      <div class="text-center text-xs text-gray-400 py-6">© 2025 Growana — Tumbuh Bersama Panen Harapan.</div>
    </footer>
  </main>
</body>
</html>
