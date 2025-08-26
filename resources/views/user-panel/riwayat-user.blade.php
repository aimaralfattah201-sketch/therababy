<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Riwayat Transaksi - TheraBaby</title>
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
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    /* Hover scale */
    .hover-scale {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
      transform: scale(1.02);
      box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 font-sans pb-20">

  <!-- Header -->
  <header class="bg-gradient-to-br from-blue-600 via-blue-700 to-blue-600 text-white px-6 py-6 relative">
    <div class="flex items-center gap-3">
      <a href="dashboard" class="p-2 bg-white/20 rounded-full hover:bg-white/30 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </a>
      <h1 class="text-xl font-semibold">Riwayat Transaksi</h1>
    </div>
  </header>

  <!-- Riwayat List -->
  <section class="max-w-3xl mx-auto px-4 py-6 space-y-4">

    <!-- Card 1 -->
    <div class="bg-white rounded-xl shadow hover-scale fade-in delay-1 p-4 flex gap-4">
      <div class="w-20 h-20 bg-gray-200 rounded-lg flex-shrink-0"></div>
      <div class="flex-1">
        <h2 class="font-semibold text-gray-800">
          Kategori Jenis Layanan: <span class="font-normal">Pijat bayi saat demam</span>
        </h2>
        <div class="mt-1 text-sm text-gray-600 flex flex-wrap gap-4">
          <span>📅 7 Agustus 2025</span>
          <span>⏱ Durasi 60 Menit</span>
        </div>
        <div class="mt-1 text-sm text-gray-600">
          👩‍⚕️ Terapis: Sarah Lee
        </div>
        <div class="mt-1 text-sm text-gray-600">
          💰 Rp152.000 | 🏦 BCA
        </div>
        <div class="mt-1 text-sm text-gray-600">
          🕒 Waktu Layanan: 10.00 WIB
        </div>
        <div class="mt-2 flex items-center gap-2 text-green-600 text-sm font-medium">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Status Pembayaran: Lunas
        </div>
      </div>
      <div class="flex items-start">
        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded">Selesai</span>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl shadow hover-scale fade-in delay-2 p-4 flex gap-4">
      <div class="w-20 h-20 bg-gray-200 rounded-lg flex-shrink-0"></div>
      <div class="flex-1">
        <h2 class="font-semibold text-gray-800">
          Kategori Jenis Layanan: <span class="font-normal">Pijat Balita Relaksasi</span>
        </h2>
        <div class="mt-1 text-sm text-gray-600 flex flex-wrap gap-4">
          <span>📅 24 Februari 2025</span>
          <span>⏱ Durasi 45 Menit</span>
        </div>
        <div class="mt-1 text-sm text-gray-600">
          👩‍⚕️ Terapis: Lily Morris
        </div>
        <div class="mt-1 text-sm text-gray-600">
          💰 Rp122.500 | 🏦 BRI
        </div>
        <div class="mt-1 text-sm text-gray-600">
          🕒 Waktu Layanan: 08.00 WIB
        </div>
        <div class="mt-2 flex items-center gap-2 text-green-600 text-sm font-medium">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Status Pembayaran: Lunas
        </div>
      </div>
      <div class="flex items-start">
        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded">Selesai</span>
      </div>
    </div>

  </section>

  <!-- Bottom Navigation -->
<nav class="fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-t border-blue-100 px-6 py-3 shadow-lg">
    <div class="max-w-md mx-auto flex justify-around items-center">
       <a href="{{ route('user.dashboard') }}" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:bg-blue-100 transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
      </svg>
      <span class="text-xs font-medium">Beranda</span>
    </a>
      <button class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <a href="{{ route('user.riwayat') }}" class="nav-btn flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-blue-600 bg-blue-50 hover:text-blue-600 hover:bg-blue-50 transition">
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
