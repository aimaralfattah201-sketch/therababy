<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TheraBaby - Pijat Anak 4+ Tahun</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi Fade-in */
    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeIn 0.8s ease-out forwards;
    }
    @keyframes fadeIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Scale on Hover */
    .hover-scale {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
      transform: scale(1.02);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    }

    /* Delay animasi */
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }

    /* Animasi tombol muncul */
    .order-btn {
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      transition: all 0.3s ease;
    }
    .order-btn.show {
      opacity: 1;
      max-height: 100px;
      margin-top: 0.75rem;
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 font-sans pb-20">

  <!-- Header -->
  <header class="bg-gradient-to-br from-blue-600 via-blue-700 to-blue-600 text-white px-6 py-10 fade-in">
    <h1 class="text-3xl font-bold">Pijat Anak 4+ Tahun</h1>
    <p class="text-blue-100">Durasi 20–30 menit</p>
  </header>

  <!-- List Layanan -->
  <main class="max-w-3xl mx-auto px-6 py-8 space-y-4">

    <!-- Pijat Relaksasi -->
    <div class="service-item bg-white rounded-2xl p-4 shadow hover-scale fade-in delay-1 cursor-pointer">
      <div class="flex justify-between items-center">
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-lg bg-blue-700"></div>
          <div>
            <h3 class="font-bold text-gray-800">Pijat Relaksasi</h3>
            <p class="text-gray-500 text-sm">Meredakan Tegang Otot & Menenangkan</p>
          </div>
        </div>
        <span class="font-semibold text-gray-800">Rp85.000</span>
      </div>
      <div class="order-btn">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition">
          Order Sekarang
        </button>
      </div>
    </div>

    <!-- Pijat Setelah Olahraga -->
    <div class="service-item bg-white rounded-2xl p-4 shadow hover-scale fade-in delay-2 cursor-pointer">
      <div class="flex justify-between items-center">
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-lg bg-blue-500"></div>
          <div>
            <h3 class="font-bold text-gray-800">Pijat Setelah Olahraga</h3>
            <p class="text-gray-500 text-sm">Mempercepat Pemulihan Tubuh</p>
          </div>
        </div>
        <span class="font-semibold text-gray-800">Rp90.000</span>
      </div>
      <div class="order-btn">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition">
          Order Sekarang
        </button>
      </div>
    </div>

    <!-- Pijat Punggung & Leher -->
    <div class="service-item bg-white rounded-2xl p-4 shadow hover-scale fade-in delay-3 cursor-pointer">
      <div class="flex justify-between items-center">
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-lg bg-blue-400"></div>
          <div>
            <h3 class="font-bold text-gray-800">Pijat Punggung & Leher</h3>
            <p class="text-gray-500 text-sm">Mengurangi Pegal & Ketegangan</p>
          </div>
        </div>
        <span class="font-semibold text-gray-800">Rp80.000</span>
      </div>
      <div class="order-btn">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition">
          Order Sekarang
        </button>
      </div>
    </div>

  </main>

  <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-t border-blue-100 px-6 py-3 shadow-lg">
    <div class="max-w-md mx-auto flex justify-around items-center">
      <a href="dashboard" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
        </svg>
        <span class="text-xs font-medium">Beranda</span>
      </a>
       <button class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <a href="riwayat" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-xs font-medium">riwayat</span>
        </a>
      </button>
      <button class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <a href="akun" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 017 17h10a4 4 0 011.879.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        </a>
        <span class="text-xs font-medium">Profil</span>
      </button>
    </div>
  </nav>

  

  <script>
    document.querySelectorAll(".service-item").forEach(item => {
      item.addEventListener("click", () => {
        const btn = item.querySelector(".order-btn");
        const isOpen = btn.classList.contains("show");

        document.querySelectorAll(".order-btn").forEach(b => b.classList.remove("show"));

        if (!isOpen) {
          btn.classList.add("show");
        }
      });
    });
  </script>

</body>
</html>
