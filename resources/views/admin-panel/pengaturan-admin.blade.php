<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pengaturan Admin - Thera Baby</title>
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
      <a href="{{ route('ulasan.masuk.admin')}}" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
        <i data-lucide="message-circle" class="w-5 h-5"></i><span>Ulasan Masuk</span>
      </a>
      <a href="{{ route('pengaturan.admin')}}" class="flex items-center space-x-2 py-2 px-4 rounded bg-blue-500">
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

  <!-- Main content -->
  <main class="flex-1 p-6">
    <!-- Topbar -->
    <div class="flex justify-between items-center mb-6 fade-up">
      <h2 class="text-2xl font-bold text-blue-700">Pengaturan Admin</h2>
      <div class="flex items-center space-x-4">
        <button class="relative">
          <span class="absolute -top-1 -right-1 bg-red-500 text-xs rounded-full px-1 text-white">3</span>
          <i data-lucide="bell" class="w-6 h-6 text-blue-700"></i>
        </button>
        <div class="flex items-center space-x-2">
          <div class="w-8 h-8 bg-blue-300 rounded-full"></div>
          <span class="text-blue-700">Admin</span>
        </div>
      </div>
    </div>

    <!-- Form Pengaturan -->
    <div class="bg-white p-6 rounded shadow fade-up">
      <h3 class="text-lg font-bold text-blue-600 mb-4">Informasi Akun</h3>
      <form action="{{ route('admin.update') }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="id" value="{{ auth()->user()->id }}">




    

        <div>
          <label class="block text-gray-600">Nama Admin</label>
          <input type="text" name="nama" value="Admin" class="w-full p-2 border rounded focus:ring focus:ring-blue-300">
        </div>
        <div>
          <label class="block text-gray-600">Email</label>
          <input type="email" name="email" value="admin@example.com" class="w-full p-2 border rounded focus:ring focus:ring-blue-300">
        </div>
        <div>
          <label class="block text-gray-600">Password Baru</label>
          <input type="password" name="password" class="w-full p-2 border rounded focus:ring focus:ring-blue-300">
        </div>
        <div>
          <label class="block text-gray-600">Konfirmasi Password</label>
          <input type="password" name="konfirmasi_password" class="w-full p-2 border rounded focus:ring focus:ring-blue-300">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
      </form>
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
