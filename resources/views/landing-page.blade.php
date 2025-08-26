<!DOCTYPE html>
<html lang="en" class="scroll-smooth" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Thera Baby</title>
  <link href="assets/css/output.css" rel="stylesheet">

  <style>
    body, html {
  margin: 0;
  padding: 0;
}
html, body {
  height: auto !important;
  overflow: auto !important;
}
    /* Custom styles - Hide scrollbar but keep scroll functionality */
    ::-webkit-scrollbar {
      width: 0px;
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: transparent;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    
    /* For Firefox */
    html {
      scrollbar-width: none;
    }
    
    /* For Internet Explorer and Edge */
    body {
      -ms-overflow-style: none;
    }
    .accordion-item button {
      transition: color 0.3s ease;
    }
    .accordion-item button:focus {
      outline: none;
      color: #4f46e5;
    }

      .active-nav {
    color: #4f46e5; /* Tailwind indigo-600 */
    border-bottom: 2px solid #4f46e5;
    padding-bottom: 4px;
  }
  
  
  
  </style>
</head>
<body class="bg-gradient-to-b from-gray-200 via-gray-100 to-white text-gray-900 font-sans leading-relaxed ">

<!-- Header Navigation -->
<header class="bg-white shadow fixed top-0 left-0 w-full z-50 backdrop-blur-md bg-white/70">
  <nav class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex items-center justify-between h-16">
<a href="#" class="font-extrabold text-2xl tracking-wide transition hover:opacity-80" style="color: #5A43F1;">Thera Baby</a>


    <!-- Desktop Menu -->
    <ul class="hidden md:flex gap-10 items-center text-gray-800 font-semibold relative">
      <li>
        <a href="#home" class="nav-link border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Beranda</a>
      </li>
      <li>
        <a href="#services" class="nav-link border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Layanan</a>
      </li>
      <li>
        <a href="#therapists" class="nav-link border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Terapis</a>
      </li>
      <li>
        <a href="#manfaat" class="nav-link border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Manfaat Pijat Bayi</a>
      </li>
      <li>
        <a href="#contact" class="nav-link border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Kontak</a>
      </li>
    </ul>

    <!-- Register & Login (Desktop) -->
    <div class="hidden md:flex items-center gap-4">
      <a href="{{route('login')}}"
        class="border border-indigo-600 text-indigo-600 py-2 px-5 rounded-lg hover:bg-indigo-600 hover:text-white transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        Login dan Register
      </a>
    </div>

    <!-- Mobile Menu Toggle Button -->
    <button id="mobileMenuBtn" class="md:hidden focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-transform hover:scale-110" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobileMenu">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </nav>

  <!-- Mobile Menu -->
  <div id="mobileMenu"
    class="md:hidden bg-white shadow-lg max-w-xs w-full absolute top-16 left-0 right-0 mx-auto rounded-b-lg hidden z-50"
    role="menu" aria-label="Mobile menu">
    <ul class="flex flex-col p-6 gap-4 text-gray-800 font-semibold border-b border-gray-300">
      <li><a href="#home" class="block border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition nav-link" role="menuitem" tabindex="-1">Beranda</a></li>
      <li><a href="#services" class="block border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition nav-link" role="menuitem" tabindex="-1">Layanan</a></li>
      <li><a href="#therapists" class="block border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition nav-link" role="menuitem" tabindex="-1">Terapis</a></li>
      <li><a href="#manfaat" class="block border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition nav-link" role="menuitem" tabindex="-1">Manfaat Pijat Bayi</a></li>
      <li><a href="#contact" class="block border-b-2 border-transparent hover:border-indigo-700 hover:text-indigo-700 transition nav-link" role="menuitem" tabindex="-1">Kontak</a></li>
      <li><a href="register.html"
          class="block border border-indigo-700 text-center text-indigo-700 py-2 rounded hover:bg-indigo-50 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" role="menuitem" tabindex="-1">Register</a>
      </li>
      <li><a href="login-dan-regist.html"
          class="block bg-indigo-600 text-white text-center py-2 rounded hover:bg-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" role="menuitem" tabindex="-1">Login</a>
      </li>
    </ul>
  </div>
</header>






<main id="main-content" class="fade-in-start mt-24 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

<!-- Hero Section -->
<section id="home" class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center py-16"">
  <div>
    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
      Halo,Selamat Datang Di Thera Babby<br />
      <span class="text-indigo-600">Terapis Pijat Bayi Profesional</span>
    </h1>
    <p class="mt-4 max-w-xl text-gray-700">
      Sentuhan lembut dan penuh kasih untuk mendukung kesehatan, relaksasi, dan ikatan Anda dengan buah hati tercinta.
    </p>
    <div class="mt-6 flex items-center gap-4">
      <a href="login" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
  Ayo mulai
</a>

      <div aria-label="Ikon media sosial" class="flex gap-4 text-indigo-600">
        <a href="#" aria-label="Facebook" class="hover:text-indigo-800 transition">
          <svg fill="currentColor" class="h-6 w-6" viewBox="0 0 24 24">
            <path d="M22 12.07C22 6.5 17.5 2 12 2S2 6.5 2 12.07c0 4.99 3.66 9.12 8.44 9.88v-6.99H7.9v-2.89h2.54V9.97c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.45h-1.25c-1.23 0-1.62.77-1.62 1.56v1.87h2.77l-.44 2.89h-2.33v6.99c4.78-.75 8.44-4.89 8.44-9.88z"/>
          </svg>
        </a>
        <a href="#" aria-label="Twitter" class="hover:text-indigo-800 transition">
          <svg fill="currentColor" class="h-6 w-6" viewBox="0 0 24 24">
            <path d="M23 4.92a9.18 9.18 0 0 1-2.62.72 4.6 4.6 0 0 0 2.02-2.54 9.08 9.08 0 0 1-2.9 1.11 4.54 4.54 0 0 0-7.77 4.15A12.91 12.91 0 0 1 2 4.64a4.56 4.56 0 0 0 1.4 6.07 4.5 4.5 0 0 1-2.05-.57v.06a4.54 4.54 0 0 0 3.64 4.46 4.56 4.56 0 0 1-2.04.08 4.56 4.56 0 0 0 4.24 3.18 9.1 9.1 0 0 1-5.66 1.95A9.35 9.35 0 0 1 1 19.63a12.88 12.88 0 0 0 6.95 2.03c8.35 0 12.92-6.92 12.92-12.92l-.01-.59A9.23 9.23 0 0 0 23 4.92z"/>
          </svg>
        </a>
        <a href="#" aria-label="Instagram" class="hover:text-indigo-800 transition">
          <svg fill="currentColor" class="h-6 w-6" viewBox="0 0 24 24">
            <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm8.42 2.1a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2zM12 7.25a4.75 4.75 0 1 1 0 9.5 4.75 4.75 0 0 1 0-9.5zm0 1.5a3.25 3.25 0 1 0 0 6.5 3.25 3.25 0 0 0 0-6.5z"/>
          </svg>
        </a>
      </div>
    </div>
    <p class="mt-6 text-sm text-gray-600">
      Dipercaya lebih dari <strong>3000+</strong> orang tua bahagia.
    </p>
    <div class="mt-3 flex -space-x-3">
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1541efd7-433c-4964-ae65-61cf399e7cdd.png" alt="Orang tua A" class="w-10 h-10 rounded-full border-2 border-white" onerror="this.style.display='none'" />
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/798847d8-a99b-4f9e-acc8-b06ea741df97.png" alt="Orang tua B" class="w-10 h-10 rounded-full border-2 border-white" onerror="this.style.display='none'" />
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/36a2b48d-2e0e-423a-ba6a-074cec907cd1.png" alt="Orang tua C" class="w-10 h-10 rounded-full border-2 border-white" onerror="this.style.display='none'" />
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/dae10675-7e3a-40f5-a8ca-2c7d13e7dc37.png" alt="Orang tua D" class="w-10 h-10 rounded-full border-2 border-white" onerror="this.style.display='none'" />
    </div>
  </div>

  <div class="relative w-full max-w-md mx-auto">
    <img 
      src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2ea94b1f-f2e6-43d8-a4a1-66a620d9cf2e.png" 
      alt="Terapis pijat bayi profesional menggendong bayi dengan penuh kasih" 
      class="rounded-xl shadow-lg w-full object-cover"
      onerror="this.style.display='none'"
    />
  </div>
</section>


<!-- Core Services Bar -->
<section class="bg-indigo-600 text-white rounded-lg shadow-md px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
  <!-- Sentuhan Lembut -->
  <div>
    <!-- Tangan memegang hati -->
    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-3 h-10 w-10 text-white" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <path d="M11 14h2a2 2 0 0 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/>
      <path d="m14.45 13.39 5.05-4.694C20.196 8 21 6.85 21 5.75a2.75 2.75 0 0 0-4.797-1.837.276.276 0 0 1-.406 0A2.75 2.75 0 0 0 11 5.75c0 1.2.802 2.248 1.5 2.946L16 11.95"/>
      <path d="m2 15 6 6"/>
      <path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a1 1 0 0 0-2.75-2.91"/>
    </svg>
    <h3 class="font-semibold text-lg">Terapi Sentuhan Lembut</h3>
    <p class="mt-1 text-sm">Teknik pijat menenangkan untuk membuat bayi rileks sekaligus mempererat ikatan orang tua dan anak.</p>
  </div>

  <!-- Sesi yang Disesuaikan -->
  <div>
    <!-- Bayi terlindungi -->
    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-3 h-10 w-10 text-white" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <path d="M12 6v6l4 2"/>
      <circle cx="12" cy="12" r="10"/>
    </svg>
    <h3 class="font-semibold text-lg">Sesi yang Disesuaikan</h3>
    <p class="mt-1 text-sm">Paket pijat bayi dirancang khusus sesuai kebutuhan dan tahap tumbuh kembang si kecil.</p>
  </div>

  <!-- Terapis Bersertifikat -->
  <div>
    <!-- Medali Sertifikasi -->
    <svg class="mx-auto mb-3 h-10 w-10 text-white" fill="none" stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <circle cx="12" cy="8" r="4" />
      <path d="M8.5 12.5 5 21l7-3 7 3-3.5-8.5" />
    </svg>
    <h3 class="font-semibold text-lg">Terapis Bersertifikat</h3>
    <p class="mt-1 text-sm">Spesialis pijat bayi bersertifikat dengan pengalaman bertahun-tahun di bidang perawatan anak.</p>
  </div>
</section>


<section id="about" class="mt-24 grid grid-cols-1 md:grid-cols-2 gap-12 items-center px-4 sm:px-6 lg:px-0">
  <!-- Gambar -->
  <div>
    <img
      src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/661d049b-2e2f-4bb3-846d-e970b3793b05.png"
      alt="Terapis memijat bayi dengan lembut dalam suasana hangat dan nyaman"
      class="rounded-2xl shadow-2xl w-full max-w-md mx-auto object-cover"
      onerror="this.style.display='none'"
    />
  </div>

  <!-- Konten -->
  <div class="self-center">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">
      Tentang <span class="text-indigo-600">Thera Baby</span>
    </h2>
    <p class="text-gray-700 text-base leading-relaxed mb-6">
      <strong>Thera Baby</strong> percaya bahwa sentuhan lembut mampu menciptakan kedekatan emosional yang mendalam antara orang tua dan anak. 
      Dengan pendekatan profesional dan penuh kasih, terapis kami membantu meningkatkan kualitas tidur bayi, meredakan stres, dan 
      memperkuat ikatan keluarga melalui sesi pijat yang disesuaikan.
    </p>

    <!-- Statistik -->
    <div class="flex gap-12 mt-6">
      <div>
        <h3 class="text-indigo-600 font-extrabold text-3xl">1500+</h3>
        <p class="text-gray-600 mt-1 text-sm">Bayi Bahagia</p>
      </div>
      <div>
        <h3 class="text-indigo-600 font-extrabold text-3xl">1200+</h3>
        <p class="text-gray-600 mt-1 text-sm">Orang Tua Puas</p>
      </div>
    </div>
  </div>
</section>





<!-- Services Section -->
<section id="services" class="mt-20">
  <h2 class="text-center text-indigo-600 font-bold text-3xl mb-12">Layanan untuk Buah Hati dan Orang Tua</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 max-w-5xl mx-auto">
    
    <!-- Pijat Bayi -->
    <div class="bg-white rounded-lg p-6 shadow hover:shadow-lg transition cursor-default">
      <!-- Ikon: tangan menyentuh bayi -->
      <svg xmlns="http://www.w3.org/2000/svg" class="mb-4 h-12 w-12 text-indigo-600" fill="none" stroke="currentColor"
           stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/>
        <path d="M15 12h.01"/>
        <path d="M19.38 6.813A9 9 0 0 1 20.8 10.2a2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/>
        <path d="M9 12h.01"/>
      </svg>
      <h3 class="font-semibold text-xl mb-2">Pijat Bayi</h3>
      <p class="text-gray-600 text-sm">Pijat khusus untuk bayi baru lahir hingga 1 tahun, membantu tidur nyenyak, pencernaan, dan perkembangan motorik.</p>
    </div>

    <!-- Pijat Anak -->
    <div class="bg-white rounded-lg p-6 shadow hover:shadow-lg transition cursor-default">
      <!-- Ikon: bayi tumbuh / anak kecil -->
      <svg class="mb-4 h-12 w-12 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" 
           stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <circle cx="12" cy="8" r="3" />
        <path d="M5 21s1-6 7-6 7 6 7 6H5z" />
      </svg>
      <h3 class="font-semibold text-xl mb-2">Pijat Anak</h3>
      <p class="text-gray-600 text-sm">Layanan pijat lembut untuk anak usia 1–5 tahun, membantu meredakan stres, mendukung tumbuh kembang, dan memperkuat imunitas.</p>
    </div>

    <!-- Konsultasi Orang Tua -->
    <div class="bg-white rounded-lg p-6 shadow hover:shadow-lg transition cursor-default">
      <!-- Ikon: dua orang berdiskusi -->
      <svg xmlns="http://www.w3.org/2000/svg" class="mb-4 h-12 w-12 text-indigo-600" fill="none" stroke="currentColor"
           stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <path d="M16 2v2"/>
        <path d="M7 22v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/>
        <path d="M8 2v2"/>
        <circle cx="12" cy="11" r="3"/>
        <rect x="3" y="4" width="18" height="18" rx="2"/>
      </svg>
      <h3 class="font-semibold text-xl mb-2">Konsultasi Orang Tua</h3>
      <p class="text-gray-600 text-sm">Diskusi dan panduan langsung seputar pijat bayi, bonding, dan perawatan anak bagi orang tua baru maupun berpengalaman.</p>
    </div>

  </div>
</section>


<!-- Therapists Team Section -->
<section id="therapists" class="mt-32 max-w-6xl mx-auto text-center px-2">
  <h2 class="text-indigo-600 text-3xl font-extrabold mb-8">Kenali Tim Pijat Bayi Kami</h2>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    <div class="bg-white rounded-lg shadow p-4">
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/34b70760-c285-4296-b0b9-2e35d91ec078.png" alt="Foto Emma Collins, terapis pijat bayi profesional dengan senyum hangat" class="rounded-full mx-auto mb-4 object-cover w-32 h-32" onerror="this.style.display='none'"/>
      <h3 class="font-semibold text-lg">Emma Collins</h3>
      <p class="text-indigo-600 text-sm font-medium">Terapis Utama</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ab9d14df-98b6-483c-acef-89990bdf7284.png" alt="Foto Sarah Lee, spesialis perawatan bayi dan terapis pijat berpengalaman" class="rounded-full mx-auto mb-4 object-cover w-32 h-32" onerror="this.style.display='none'"/>
      <h3 class="font-semibold text-lg">Sarah Lee</h3>
      <p class="text-indigo-600 text-sm font-medium">Spesialis Pijat</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6cd6611a-5314-4c61-81e7-46c9ac782e71.png" alt="Foto Ben Foster, pelatih orang tua dengan senyum ramah" class="rounded-full mx-auto mb-4 object-cover w-32 h-32" onerror="this.style.display='none'"/>
      <h3 class="font-semibold text-lg">Ben Foster</h3>
      <p class="text-indigo-600 text-sm font-medium">Konsultan</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/bcee3de8-04f0-4a81-8b3b-d462c1e2d669.png" alt="Foto Lily Morris, asisten terapis pijat bayi dengan latar lembut" class="rounded-full mx-auto mb-4 object-cover w-32 h-32" onerror="this.style.display='none'"/>
      <h3 class="font-semibold text-lg">Lily Morris</h3>
      <p class="text-indigo-600 text-sm font-medium">Asisten Terapis</p>
    </div>
  </div>
</section>

<!-- Manfaat Pijat Bayi Section -->
<section id="manfaat" class="bg-white py-12 mt-32">
  <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
    
    <!-- Gambar -->
    <div class="flex justify-center">
      <img src="assets/img/download.jpg" 
           alt="Pijat Bayi" 
           class="rounded-lg shadow-md object-cover w-full max-w-md h-80">
    </div>
    
    <!-- Teks -->
    <div>
      <h2 class="text-2xl md:text-3xl font-bold text-indigo-600 mb-4 uppercase">
        Manfaat Pijat Bayi
      </h2>
      <p class="text-gray-800 leading-relaxed text-justify">
        Pijat bayi memiliki banyak manfaat untuk tumbuh kembang si kecil. Selain membantu menenangkan 
        dan membuat bayi tidur lebih nyenyak, pijat juga dapat melancarkan pencernaan, memperkuat daya 
        tahan tubuh, serta merangsang perkembangan motorik dan sensorik. 
        <br><br>
        Kegiatan ini juga menjadi momen penting untuk mempererat ikatan emosional antara bayi dan orang tua. 
        Jika dilakukan secara rutin dan dengan teknik yang tepat, pijat bayi bisa menjadi bagian penting dalam 
        perawatan harian.
      </p>
    </div>

  </div>

  <!-- Teks Penutup -->
  <div class="text-center mt-8">
    <p class="text-indigo-600 font-medium">
      Therababy – stimulasi penuh kasih, tumbuh kembang optimal.
    </p>
  </div>
</section>












<!-- Testimonials Section -->
<section class="mt-28 bg-white rounded-lg shadow-md py-12 max-w-6xl mx-auto px-6">
  <h2 class="text-indigo-600 text-3xl font-bold text-center mb-10">Apa Kata Orang Tua</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-gray-700">
    <div class="border p-6 rounded-lg shadow-sm hover:shadow-md transition">
      <p class="mb-4 italic">"Sesi pijat bayi bersama Emma benar-benar mengubah waktu malam kami. Bayi saya tidur lebih nyenyak dan lebih tenang seharian. Sangat membantu."</p>
      <div class="font-semibold">Jessica R.</div>
      <div class="text-yellow-400 mt-1">★★★★★</div>
    </div>
    <div class="border p-6 rounded-lg shadow-sm hover:shadow-md transition">
      <p class="mb-4 italic">"Panduan pijat yang disesuaikan sangat pas dengan kebutuhan bayi saya. Saya jadi bisa memijat bayi dengan aman di rumah — sangat bersyukur!"</p>
      <div class="font-semibold">Marcus H.</div>
      <div class="text-yellow-400 mt-1">★★★★★</div>
    </div>
    <div class="border p-6 rounded-lg shadow-sm hover:shadow-md transition">
      <p class="mb-4 italic">"Mood bayi saya jauh lebih baik hanya dalam beberapa sesi. Perhatian dan profesionalisme tim ini benar-benar luar biasa."</p>
      <div class="font-semibold">Emily K.</div>
      <div class="text-yellow-400 mt-1">★★★★★</div>
    </div>
    <!-- Testimoni tambahan -->
    <div class="border p-6 rounded-lg shadow-sm hover:shadow-md transition">
      <p class="mb-4 italic">"Pelayanan sangat ramah dan informatif. Anak saya jadi lebih ceria dan sehat setelah rutin pijat di Thera Baby."</p>
      <div class="font-semibold">Rina S.</div>
      <div class="text-yellow-400 mt-1">★★★★★</div>
    </div>
        <div class="border p-6 rounded-lg shadow-sm hover:shadow-md transition">
      <p class="mb-4 italic">"Pelayanan sangat ramah dan informatif. Anak saya jadi lebih ceria dan sehat setelah rutin pijat di Thera Baby."</p>
      <div class="font-semibold">Rina S.</div>
      <div class="text-yellow-400 mt-1">★★★★★</div>
    </div>
        <div class="border p-6 rounded-lg shadow-sm hover:shadow-md transition">
      <p class="mb-4 italic">"Pelayanan sangat ramah dan informatif. Anak saya jadi lebih ceria dan sehat setelah rutin pijat di Thera Baby."</p>
      <div class="font-semibold">Rina S.</div>
      <div class="text-yellow-400 mt-1">★★★★★</div>
    </div>
  </div>
</section>

<!-- Contact & Booking Section -->
<section id="contact" class="mt-28 grid grid-cols-1 md:grid-cols-2 gap-16 max-w-5xl mx-auto px-6 sm:px-8 lg:px-12 pb-16">

  <!-- Kolom 1: Accordion -->
  <div>
    <h2 class="text-indigo-600 text-3xl font-extrabold mb-8">Yuk Tanya-Tanya Dulu</h2>
    <div class="space-y-4 text-gray-700">
      <!-- Accordion Item 1 -->
      <div class="accordion-item border rounded-lg overflow-hidden shadow-sm">
        <button aria-expanded="false" class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center hover:bg-indigo-50 focus:outline-none">
          <span>Bagaimana cara konsultasi untuk bayi saya?</span>
          <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
        <p class="px-6 py-4 hidden text-sm">Silakan pesan jadwal melalui formulir online kami atau hubungi langsung untuk membuat janji konsultasi.</p>
      </div>

      <!-- Accordion Item 2 -->
      <div class="accordion-item border rounded-lg overflow-hidden shadow-sm">
        <button aria-expanded="false" class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center hover:bg-indigo-50 focus:outline-none">
          <span>Apakah pijat bayi aman untuk bayi baru lahir?</span>
          <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
        <p class="px-6 py-4 hidden text-sm">Tentu saja, terapis kami bersertifikat dan selalu mengikuti protokol keamanan pijat bayi yang ketat.</p>
      </div>

      <!-- Accordion Item 3 -->
      <div class="accordion-item border rounded-lg overflow-hidden shadow-sm">
        <button aria-expanded="false" class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center hover:bg-indigo-50 focus:outline-none">
          <span>Berapa lama durasi setiap sesi pijat?</span>
          <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
        <p class="px-6 py-4 hidden text-sm">Durasi sesi biasanya antara 30 hingga 60 menit, tergantung usia dan kebutuhan bayi Anda.</p>
      </div>

      <!-- Accordion Item 4 -->
      <div class="accordion-item border rounded-lg overflow-hidden shadow-sm">
        <button aria-expanded="false" class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center hover:bg-indigo-50 focus:outline-none">
          <span>Apakah saya bisa belajar teknik pijat di rumah?</span>
          <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <polyline points="6 9 12 15 18 9"></polyline>
          </svg>
        </button>
        <p class="px-6 py-4 hidden text-sm">Bisa! Kami menyediakan sesi coaching untuk orang tua dan kelas kelompok agar Anda bisa belajar teknik pijat yang aman.</p>
      </div>
    </div>
  </div>

 <!-- Kolom 2: Informasi Kontak -->
<div id="kontak" class="bg-indigo-600 rounded-lg p-8 shadow-lg text-white">
  <h2 class="text-3xl font-extrabold mb-6">Kontak Kami</h2>

  <div class="mb-4">
    <p class="font-semibold">Alamat:</p>
    <p>Jl. Sehat Bahagia No. 10, Jakarta Selatan</p>
  </div>

  <div class="mb-4">
    <p class="font-semibold">Telepon / WhatsApp:</p>
    <p><a href="https://wa.me/6281234567890" target="_blank" class="underline hover:text-indigo-200">+62 812 3456 7890</a></p>
  </div>

  <div class="mb-4">
    <p class="font-semibold">Email:</p>
    <p><a href="mailto:info@babymassage.id" class="underline hover:text-indigo-200">info@babymassage.id</a></p>
  </div>

  <div class="mb-4">
    <p class="font-semibold">Jam Operasional:</p>
    <p>Senin – Sabtu, 08.00 – 17.00 WIB</p>
  </div>

  <div class="mt-6">
    <p class="text-sm italic text-indigo-200">Kami siap membantu Anda memberikan kenyamanan terbaik untuk si kecil 💆‍♀️👶</p>
  </div>
</div>


</section>

<!-- Footer -->
<footer class="bg-indigo-600 text-white mt-12">
  <div class="max-w-7xl mx-auto px-6 py-8 sm:px-8 lg:px-12 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Kolom 1: Brand -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Thera Baby</h3>
      <p class="text-gray-200 mb-2">Layanan pijat bayi profesional dan terpercaya.</p>
      <p class="text-gray-300 text-sm">&copy; 2025 Thera Baby. All rights reserved.</p>
    </div>

    <!-- Kolom 2: Navigasi -->
    <div>
      <h4 class="font-semibold mb-2">Navigasi</h4>
      <ul class="space-y-1 text-sm">
        <li><a href="#home" class="hover:underline">Beranda</a></li>
        <li><a href="#services" class="hover:underline">Layanan</a></li>
        <li><a href="#therapists" class="hover:underline">Terapis</a></li>
        <li><a href="#contact" class="hover:underline">Kontak</a></li>
      </ul>
    </div>

    <!-- Kolom 3: Kontak -->
    <div>
      <h4 class="font-semibold mb-2">Kontak</h4>
      <p class="text-sm text-gray-200">WhatsApp: 0812-3456-7890</p>
      <p class="text-sm text-gray-200">Email: therababy@example.com</p>
    </div>
  </div>
</footer>






<script>
  // Toggle Mobile Menu
  const menuBtn = document.getElementById('mobileMenuBtn');
  const mobileMenu = document.getElementById('mobileMenu');

  menuBtn?.addEventListener('click', () => {
    mobileMenu?.classList.toggle('hidden');
  });

  // Accordion (if used)
  document.querySelectorAll('.accordion-item button')?.forEach(button => {
    button.addEventListener('click', () => {
      const isExpanded = button.getAttribute('aria-expanded') === 'true';
      document.querySelectorAll('.accordion-item button')?.forEach(btn => {
        btn.setAttribute('aria-expanded', 'false');
        btn.nextElementSibling.style.display = 'none';
        btn.querySelector('svg')?.style.setProperty('transform', 'rotate(0deg)');
      });

      if (!isExpanded) {
        button.setAttribute('aria-expanded', 'true');
        button.nextElementSibling.style.display = 'block';
        button.querySelector('svg')?.style.setProperty('transform', 'rotate(180deg)');
      }
    });
  });

  // Booking Form Validation
  const form = document.getElementById('bookingForm');
  const successMsg = document.getElementById('formSuccess');
  const errorMsg = document.getElementById('formError');

  form?.addEventListener('submit', (e) => {
    e.preventDefault();
    const fullName = form.fullName.value.trim();
    const email = form.email.value.trim();
    const phone = form.phone.value.trim();
    const date = form.date.value;

    successMsg?.classList.add('hidden');
    errorMsg?.classList.add('hidden');

    if (fullName && email && phone && date) {
      successMsg?.classList.remove('hidden');
      form.reset();
    } else {
      errorMsg?.classList.remove('hidden');
    }
  });

  // Scrollspy for Navigation Highlighting
  const sections = document.querySelectorAll("section[id]");
  const navLinks = document.querySelectorAll(".nav-link");

  window.addEventListener("scroll", () => {
    let currentSection = "";
    sections.forEach(section => {
      const sectionTop = section.offsetTop - 120;
      const sectionHeight = section.offsetHeight;
      if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
        currentSection = section.getAttribute("id");
      }
    });

    navLinks.forEach(link => {
      link.classList.remove("active-nav");
      if (link.getAttribute("href")?.slice(1) === currentSection) {
        link.classList.add("active-nav");
      }
    });
  });

  // Fade In Content After Page Load
  window.addEventListener('load', () => {
    document.getElementById('main-content')?.classList.add('fade-in-end');
  });

</script>

  
</body>
</html>
