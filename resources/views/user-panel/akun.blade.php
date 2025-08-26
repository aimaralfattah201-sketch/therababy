<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TheraBaby - Akun Saya</title>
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
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 font-sans pb-20">

  <!-- Header Profil -->
  <header class="bg-gradient-to-br from-blue-600 via-blue-700 to-blue-600 text-white px-6 py-10 relative overflow-hidden fade-in">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-32 translate-x-32"></div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-24 -translate-x-24"></div>

    <!-- Tombol Back -->
    <a href="user.dashboard" class="absolute top-4 left-4 bg-white/20 p-2 rounded-full hover:bg-white/30 transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </a>

    <!-- Info Profil -->
    <div class="relative z-10 max-w-4xl mx-auto flex flex-col items-center text-center">
      <img src="../assets/img/sign.jpg" alt="Foto Profil" class="w-28 h-28 rounded-full border-4 border-white shadow-lg mb-4 object-cover hover-scale">
      <h1 class="text-3xl font-bold">Profil Saya</h1>
      <p class="text-blue-100">adam jawa</p>
      <p class="text-blue-100 text-sm mt-2">Kelola informasi profil Anda untuk melindungi dan mengamankan akun.</p>
    </div>
  </header>

  <!-- Data Profil -->
  <section class="max-w-xl mx-auto mt-8 px-6 fade-in delay-1">
    <div class="bg-white p-6 rounded-2xl shadow hover-scale">
      
      <!-- Nama -->
      <div class="flex items-center mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 017 17h10a4 4 0 011.879.804" />
        </svg>
        <p><span class="font-semibold text-gray-700">Nama Lengkap:</span> Shen Quanrui</p>
      </div>

      <!-- Username -->
      <div class="flex items-center mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 017 17h10a4 4 0 011.879.804" />
        </svg>
        <p><span class="font-semibold text-gray-700">Username:</span> Shen Quanrui Ganteng</p>
      </div>

      <!-- Email -->
      <div class="flex items-center mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m8 0H8m0 0l-4 4m4-4l4-4" />
        </svg>
        <p><span class="font-semibold text-gray-700">Email:</span> shen********@gmail.com</p>
      </div>

      <!-- Password -->
      <div class="flex items-center mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0-6v2m-6 4h12a2 2 0 002-2V9a2 2 0 00-2-2h-2a4 4 0 00-8 0H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
        </svg>
        <p><span class="font-semibold text-gray-700">Password:</span> *****</p>
      </div>

      <!-- Tombol Edit -->
      <div class="text-center">
        <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-full shadow hover:bg-blue-700 transition">
          Edit Profil
        </button>
      </div>
    </div>
  </section>

  <!-- Bottom Navigation -->
  <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-t border-blue-100 px-6 py-3 shadow-lg fade-in delay-2">
    <div class="max-w-md mx-auto flex justify-around items-center">
     <a href="{{ route('user.dashboard') }}" class="flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
  </svg>
  <span class="text-xs font-medium">Beranda</span>
</a>
      <a href="riwayat" class="flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-xs font-medium">Riwayat</span>
      </a>
      <a href="akun" class="flex flex-col items-center gap-1 px-4 py-2 rounded-2xl text-blue-600 bg-blue-50 hover:bg-blue-100 transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <!-- kepala -->
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
    <!-- badan -->
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
          d="M5.121 17.804A4 4 0 017 17h10a4 4 0 011.879.804" />
  </svg>
  <span class="text-xs font-medium">Profil</span>
</a>

    </div>
  </nav>

</body>
</html>
