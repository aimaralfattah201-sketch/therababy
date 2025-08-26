<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ulasan Masuk - Thera Baby</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    .fade-up {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .fade-up.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body class="bg-gray-100">

<div class="flex">
  <!-- Sidebar -->
  <aside class="w-64 bg-blue-600 text-white h-screen p-5 flex flex-col">
    <h1 class="text-2xl font-bold mb-8 flex items-center space-x-2">
      <i data-lucide="heart" class="w-6 h-6"></i>
      <span>Thera Baby</span>
    </h1>
    <nav class="space-y-3 flex-1">
      <a href="dashboard" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
        <i data-lucide="layout-dashboard" class="w-5 h-5"></i><span>Dashboard</span>
      </a>
      <a href="jadwal.pijat" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
        <i data-lucide="calendar" class="w-5 h-5"></i><span>Jadwal Pijat</span>
      </a>
      <a href="{{ route('admin.atur.layanan')}}" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
        <i data-lucide="settings-2" class="w-5 h-5"></i><span>Atur Layanan</span>
      </a>
      <a href="{{ route('ulasan.masuk.admin')}}" class="flex items-center space-x-2 py-2 px-4 rounded bg-blue-500">
        <i data-lucide="message-circle" class="w-5 h-5"></i><span>Ulasan Masuk</span>
      </a>
      <a href="{{ route('pengaturan.admin')}}" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
        <i data-lucide="settings" class="w-5 h-5"></i><span>Pengaturan</span>
      </a>
      <form method="POST" action="{{route('logout')}}" class="mt-8">
      @csrf
      <button type="submit" class="w-full text-left flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
        <i data-lucide="log-out" class="w-5 h-5"></i><span>Logout</span>
      </button>

    </form>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <!-- Topbar -->
    <div class="flex justify-between items-center mb-6 fade-up">
      <h2 class="text-2xl font-bold text-blue-700">Ulasan Masuk</h2>
      <div class="flex items-center space-x-4">
        <button class="relative">
          <span class="absolute -top-1 -right-1 bg-red-500 text-xs rounded-full px-1 text-white">2</span>
          <i data-lucide="bell" class="w-6 h-6 text-blue-700"></i>
        </button>
        <div class="flex items-center space-x-2">
          <div class="w-8 h-8 bg-blue-300 rounded-full"></div>
          <span class="text-blue-700">Admin</span>
        </div>
      </div>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white p-4 rounded shadow fade-up">
      <h3 class="text-blue-600 font-bold mb-4">Daftar Ulasan</h3>
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-blue-100">
            <th class="p-2">Nama</th>
            <th class="p-2">Tanggal</th>
            <th class="p-2">Rating</th>
            <th class="p-2">Ulasan</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t hover:bg-gray-50 transition">
            <td class="p-2">Ayu Lestari</td>
            <td class="p-2">09 Agu 2025</td>
            <td class="p-2 text-yellow-500">★★★★★</td>
            <td class="p-2">Pelayanannya ramah dan pijat bayinya lembut, bayi saya tidur nyenyak.</td>
          </tr>
          <tr class="border-t hover:bg-gray-50 transition">
            <td class="p-2">Rani Putri</td>
            <td class="p-2">08 Agu 2025</td>
            <td class="p-2 text-yellow-500">★★★★☆</td>
            <td class="p-2">Bagus, tapi ruangannya agak dingin untuk bayi.</td>
          </tr>
          <tr class="border-t hover:bg-gray-50 transition">
            <td class="p-2">Budi Santoso</td>
            <td class="p-2">07 Agu 2025</td>
            <td class="p-2 text-yellow-500">★★★★★</td>
            <td class="p-2">Bayi saya jadi lebih ceria, terapisnya profesional sekali.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Script -->
<script>
  lucide.createIcons();
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".fade-up").forEach((el, index) => {
      setTimeout(() => {
        el.classList.add("show");
      }, index * 150);
    });
  });
</script>

</body>
</html>
