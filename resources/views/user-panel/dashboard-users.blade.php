<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TheraBaby - Pijat Bayi</title>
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

    /* Animasi Scale saat hover */
    .hover-scale {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-scale:hover {
      transform: scale(1.03);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    }

    /* Delay animasi */
    .delay-1 {
      animation-delay: 0.2s;
    }

    .delay-2 {
      animation-delay: 0.4s;
    }

    .delay-3 {
      animation-delay: 0.6s;
    }
  </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 font-sans pb-20">

  <!-- Hero Section -->
  <header class="bg-gradient-to-br from-blue-600 via-blue-700 to-blue-600 text-white px-6 py-14 relative overflow-hidden fade-in">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-32 translate-x-32"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-24 -translate-x-24"></div>

    <div class="relative z-10 max-w-5xl mx-auto text-center md:text-left">
      <div class="flex flex-col md:flex-row items-center md:items-start gap-5 mb-6">
        <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
          <!-- SVG Botol Susu -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 2h6v3H9V2zm0 3h6v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm-3 4h12l-1.5 13.5a1 1 0 01-1 .9H8.5a1 1 0 01-1-.9L6 9z" />
          </svg>
        </div>
        <div>
          <h1 class="text-4xl md:text-5xl font-bold mb-2">TheraBaby</h1>
          <p class="text-blue-100 text-lg">Ahli Pijat Bayi Terpercaya</p>
        </div>
      </div>
      <p class="text-lg text-blue-100 leading-relaxed max-w-2xl">
        Memberikan layanan pijat bayi profesional dengan teknik yang aman, nyaman, dan menenangkan untuk si kecil.
      </p>
    </div>
  </header>

  <!-- Service Selection -->
  <section class="max-w-5xl mx-auto px-6 py-12">
    <h2 class="text-3xl font-bold text-gray-800 mb-2 fade-in">Pilih Layanan Pijat</h2>
    <p class="text-gray-600 mb-8 fade-in delay-1">Sesuaikan dengan usia dan kebutuhan si kecil</p>

    <div class="grid md:grid-cols-3 gap-8">
      <!-- Layanan Bayi -->
      <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-3xl p-6 text-white relative overflow-hidden cursor-pointer hover-scale fade-in delay-1">
        <a href="{{ route('user.layanan.bayi') }}" class="flex flex-col items-start gap-4">

          <div class="flex flex-col items-start gap-4">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c4.418 0 8-1.79 8-4V7a4 4 0 10-8 0v3c0 2.21-3.582 4-8 4" />
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-bold">Bayi <span class="bg-white/20 px-3 py-1 rounded-full text-sm ml-2">0-12 bulan</span></h3>
              <p class="text-white/90 mt-2 mb-4 text-sm">Pijat lembut untuk stimulasi tumbuh kembang bayi</p>
              <div class="flex items-center gap-4 text-yellow-300">
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Layanan Balita -->
      <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-3xl p-6 text-white relative overflow-hidden cursor-pointer hover-scale fade-in delay-2">
        <a href="{{route('user.layanan.balita')}}" class="flex flex-col items-start gap-4">
          <div class="flex flex-col items-start gap-4">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.5 21v-4.5H8.25V21H6v-7.5H4V21H2V9l3-3h3l3 3v12H9.5z" />
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-bold">Balita <span class="bg-white/20 px-3 py-1 rounded-full text-sm ml-2">1-5 tahun</span></h3>
              <p class="text-white/90 mt-2 mb-4 text-sm">Pijat untuk membantu relaksasi dan kualitas tidur balita</p>
              <div class="flex items-center gap-4 text-yellow-300">
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Layanan Anak -->
      <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-3xl p-6 text-white relative overflow-hidden cursor-pointer hover-scale fade-in delay-3">
        <a href="{{ route('user.layanan.anak')}}" class="flex flex-col items-start gap-4">

          <div class="flex flex-col items-start gap-4">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c4.418 0 8-1.79 8-4V7a4 4 0 10-8 0v3c0 2.21-3.582 4-8 4" />
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-bold">Anak <span class="bg-white/20 px-3 py-1 rounded-full text-sm ml-2">6-12 tahun</span></h3>
              <p class="text-white/90 mt-2 mb-4 text-sm">Pijat untuk mengurangi pegal otot dan meningkatkan sirkulasi darah</p>
              <div class="flex items-center gap-4 text-yellow-300">
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  </div>
  </div>
  </section>


  <!-- Bottom Navigation -->
  <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-t border-blue-100 px-6 py-3 shadow-lg">
    <div class="max-w-md mx-auto flex justify-around items-center">
      <a href="{{ route('user.dashboard') }}" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-blue-600 bg-blue-50 hover:bg-blue-100 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
        </svg>
        <span class="text-xs font-medium">Beranda</span>
      </a>
      <button class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <a href="{{ route('user.riwayat') }}" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="text-xs font-medium">Riwayat</span>
        </a>
      </button>
      <button class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <a href="{{ route('user.akun') }}" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 017 17h10a4 4 0 011.879.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <span class="text-xs font-medium">Profil</span>
        </a>
      </button>
      <form method="POST" action="{{route('logout')}}" class="mt-8">
        @csrf
        <button type="submit" class="w-full text-left flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
          <i data-lucide="log-out" class="w-5 h-5"></i><span>Logout</span>
        </button>

      </form>
    </div>


  </nav>

</body>

</html>