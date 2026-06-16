<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal PMI Indonesia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .gradient-pmi { background: linear-gradient(135deg, #b91c1c, #ef4444); }
    .smooth { transition: all .3s ease; }
  </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

  <div class="flex min-h-screen flex-col">

    <nav class="bg-white shadow-md sticky top-0 z-50">
      <div class="max-w-6xl mx-auto px-8 h-20 flex items-center justify-between">
        
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 gradient-pmi text-white rounded-xl flex items-center justify-center text-xl font-bold shadow-md">
            <i class="fa-solid fa-plus"></i>
          </div>
          <div>
            <h1 class="text-xl font-bold tracking-tight text-gray-900">Palang Merah Indonesia</h1>
            <p class="text-xs text-gray-500 font-medium">Layanan Masyarakat</p>
          </div>
        </div>
        
        <div class="hidden md:flex items-center gap-8 font-medium text-gray-600">
          <a href="#" class="text-red-600 font-semibold border-b-2 border-red-600 pb-1">Beranda</a>
          <a href="../layanan_pmi.php" class="hover:text-red-600 smooth">Layanan PMI</a>
          <a href="../donordarah/donor_darah.php" class="hover:text-red-600 smooth">Info Donor</a>
          <a href="#" class="hover:text-red-600 smooth">Gabung Relawan</a>
        </div>

        <div>
          <a href="https://wa.me/6282324467485?text=Halo%20PMI%20Kebumen,%20saya%20membutuhkan%20bantuan%20darurat."
            target="_blank"
            class="gradient-pmi text-white px-5 py-2.5 rounded-xl font-medium shadow-sm hover:opacity-90 smooth text-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-phone-volume animate-pulse"></i> Hubungi Darurat
          </a>
        </div>
      </div>
    </nav>

    <main class="flex-1">

      <section class="bg-gradient-to-r from-red-700 to-red-500 text-white px-8 py-16 rounded-b-[40px] shadow-lg">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">
          <div>
            <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">Portal Resmi PMI Indonesia</span>
            <h1 class="text-4xl md:text-5xl font-bold mt-6 leading-tight">
              Bersama untuk <br> Kemanusiaan Indonesia
            </h1>
            <p class="mt-5 text-red-100 leading-relaxed text-lg">
              Palang Merah Indonesia hadir membantu masyarakat melalui layanan donor darah, relawan kemanusiaan, dan tanggap bencana.
            </p>

            <div class="flex flex-wrap gap-4 mt-8">
              <button onclick="window.location.href='../donordarah/donor_darah.php';" class="bg-white text-red-700 font-bold px-6 py-3 rounded-xl hover:scale-105 transition shadow-md">
                Donor Sekarang
              </button>

              <button class="border border-white px-6 py-3 rounded-xl hover:bg-white hover:text-red-700 transition">
                Pelajari Lebih Lanjut
              </button>
            </div>
          </div>

          <div class="flex justify-center">
            <img src="https://images.unsplash.com/photo-1615461066841-6116e61058f4?q=80&w=1200&auto=format&fit=crop" class="rounded-3xl shadow-2xl w-full max-w-lg object-cover">
          </div>
        </div>
      </section>

      <div class="max-w-6xl mx-auto p-6 space-y-12">

        <div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div onclick="window.location.href='../donordarah/donor_darah.php';" 
                 class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-lg transition cursor-pointer">
              <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl mb-5">
                <i class="fa-solid fa-droplet"></i>
              </div>
              <h3 class="text-xl font-bold text-gray-800 mb-3">Donor Darah</h3>
              <p class="text-gray-600 leading-relaxed">
                Daftar donor darah secara online and bantu menyelamatkan nyawa sesama.
              </p>
            </div>

            <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-lg transition">
              <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl mb-5">
                <i class="fa-solid fa-hand-holding-heart"></i>
              </div>
              <h3 class="text-xl font-bold text-gray-800 mb-3">Relawan PMI</h3>
              <p class="text-gray-600 leading-relaxed">
                Bergabung menjadi relawan PMI untuk membantu kegiatan sosial dan kemanusiaan.
              </p>
            </div>

            <div class="bg-white rounded-3xl shadow-sm p-8 hover:shadow-lg transition">
              <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center text-3xl mb-5">
                <i class="fa-solid fa-truck-medical"></i>
              </div>
              <h3 class="text-xl font-bold text-gray-800 mb-3">Bantuan Darurat</h3>
              <p class="text-gray-600 leading-relaxed">
                Informasi bantuan bencana dan tanggap darurat dari PMI Indonesia.
              </p>
            </div>

          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

          <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-lg transition text-center">
            <div class="w-20 h-20 mx-auto bg-red-100 text-red-600 rounded-3xl flex items-center justify-center text-4xl mb-6">
              <i class="fa-solid fa-hand-holding-heart"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Aksi Kemanusiaan</h3>
            <p class="text-gray-600 leading-relaxed">
              PMI hadir membantu masyarakat melalui berbagai aksi sosial dan kemanusiaan di seluruh Indonesia.
            </p>
          </div>

          <div onclick="window.location.href='../layanan_pmi.php';" 
               class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-lg transition text-center cursor-pointer">
            <div class="w-20 h-20 mx-auto bg-red-100 text-red-600 rounded-3xl flex items-center justify-center text-4xl mb-6">
              <i class="fa-solid fa-house-medical"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Layanan PMI</h3>
            <p class="text-gray-600 leading-relaxed">
              Informasi layanan kesehatan, bantuan darurat, dan program kemanusiaan PMI untuk masyarakat.
            </p>
          </div>

          <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-lg transition text-center">
            <div class="w-20 h-20 mx-auto bg-red-100 text-red-600 rounded-3xl flex items-center justify-center text-4xl mb-6">
              <i class="fa-solid fa-earth-asia"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Siaga Bencana</h3>
            <p class="text-gray-600 leading-relaxed">
              PMI siap membantu penanganan bencana dan memberikan bantuan kemanusiaan secara cepat.
            </p>
          </div>

        </div>

        <div class="bg-white rounded-3xl shadow-sm p-8">
          <div class="text-center mb-8">
            <h3 class="text-3xl font-bold text-gray-800 mb-3">Tentang PMI Indonesia</h3>
            <p class="text-gray-600 max-w-3xl mx-auto leading-relaxed">
              Palang Merah Indonesia merupakan organisasi kemanusiaan yang bergerak di bidang sosial, kesehatan, dan penanggulangan bencana untuk membantu masyarakat Indonesia.
            </p>
          </div>

          <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-gray-50 rounded-2xl p-6 text-center">
              <i class="fa-solid fa-kit-medical text-4xl text-red-600 mb-4"></i>
              <h4 class="font-bold text-lg text-gray-800 mb-2">Layanan Kesehatan</h4>
              <p class="text-sm text-gray-600">Menyediakan bantuan kesehatan dan pelayanan sosial bagi masyarakat.</p>
            </div>

            <div class="bg-gray-50 rounded-2xl p-6 text-center">
              <i class="fa-solid fa-truck-fast text-4xl text-red-600 mb-4"></i>
              <h4 class="font-bold text-lg text-gray-800 mb-2">Tanggap Darurat</h4>
              <p class="text-sm text-gray-600">Respons cepat terhadap bencana dan kondisi darurat kemanusiaan.</p>
            </div>

            <div class="bg-gray-50 rounded-2xl p-6 text-center">
              <i class="fa-solid fa-people-group text-4xl text-red-600 mb-4"></i>
              <h4 class="font-bold text-lg text-gray-800 mb-2">Pelayanan Sosial</h4>
              <p class="text-sm text-gray-600">Membantu masyarakat melalui kegiatan sosial dan edukasi kemanusiaan.</p>
            </div>
          </div>
        </div>

      </div>

      <footer class="mt-12 bg-red-700 text-white rounded-t-[40px] px-8 py-12">
        <div class="max-w-6xl mx-auto grid md:grid-cols-4 gap-8">
          <div>
            <div class="flex items-center gap-3 mb-4">
              <div class="w-12 h-12 bg-white text-red-700 rounded-xl flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-plus"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold">PMI Indonesia</h3>
                <p class="text-sm text-red-100">Portal Kemanusiaan</p>
              </div>
            </div>
            <p class="text-red-100 text-sm leading-relaxed">
              Palang Merah Indonesia hadir membantu masyarakat melalui pelayanan sosial, kesehatan, dan kemanusiaan.
            </p>
          </div>

          <div>
            <h4 class="font-bold text-lg mb-4">Menu</h4>
            <ul class="space-y-2 text-sm text-red-100">
              <li><a href="#" class="hover:underline">Beranda</a></li>
              <li><a href="#" class="hover:underline">Tentang PMI</a></li>
              <li><a href="#" class="hover:underline">Layanan</a></li>
              <li><a href="#" class="hover:underline">Kontak</a></li>
            </ul>
          </div>

          <div>
            <h4 class="font-bold text-lg mb-4">Layanan</h4>
            <ul class="space-y-2 text-sm text-red-100">
              <li>Bantuan Kemanusiaan</li>
              <li>Tanggap Bencana</li>
              <li>Layanan Sosial</li>
              <li>Edukasi Kesehatan</li>
            </ul>
          </div>

          <div>
            <h4 class="font-bold text-lg mb-4">Hubungi Kami</h4>
            <div class="space-y-3 text-sm text-red-100">
              <p><i class="fa-solid fa-location-dot mr-2"></i> Indonesia</p>
              <p><i class="fa-solid fa-phone mr-2"></i> (021) 7992325</p>
              <p><i class="fa-solid fa-envelope mr-2"></i> info@pmi.or.id</p>
            </div>

            <div class="flex gap-3 mt-5">
              <a href="#" class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white hover:text-red-700 transition">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="#" class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white hover:text-red-700 transition">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="#" class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white hover:text-red-700 transition">
                <i class="fa-brands fa-youtube"></i>
              </a>
            </div>
          </div>
        </div>

        <div class="border-t border-red-500 mt-10 pt-5 text-center text-sm text-red-100">
          &copy; 2026 Palang Merah Indonesia. Semua Hak Dilindungi.
        </div>
      </footer>

    </main>
  </div>

</body>
</html>