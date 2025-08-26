<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Atur Layanan - Thera Baby</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    .fade-up { opacity: 0; transform: translateY(20px); transition: opacity 0.6s ease, transform 0.6s ease; }
    .fade-up.show { opacity: 1; transform: translateY(0); }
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
      <a href="{{ route('admin.atur.layanan')}}" class="flex items-center space-x-2 py-2 px-4 rounded bg-blue-500">
        <i data-lucide="settings-2" class="w-5 h-5"></i><span>Atur Layanan</span>
      </a>
      <a href="{{ route('ulasan.masuk.admin')}}" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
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

  <!-- Main content -->
  <main class="flex-1 p-6">
    <div class="flex justify-between items-center mb-6 fade-up">
      <h2 class="text-2xl font-bold text-blue-700">Atur Layanan</h2>
      <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center space-x-2">
        <i data-lucide="plus" class="w-5 h-5"></i>
        <span>Tambah Layanan</span>
      </button>
    </div>

    <!-- Kategori -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 fade-up">
      <div onclick="showServices('bayi')" class="bg-white p-4 rounded shadow hover:shadow-lg transition cursor-pointer">
        <h3 class="text-lg font-bold text-blue-600">Bayi</h3>
        <p class="text-gray-500">0 - 1 Tahun</p>
      </div>
      <div onclick="showServices('balita')" class="bg-white p-4 rounded shadow hover:shadow-lg transition cursor-pointer">
        <h3 class="text-lg font-bold text-blue-600">Balita</h3>
        <p class="text-gray-500">1 - 4 Tahun</p>
      </div>
      <div onclick="showServices('anak')" class="bg-white p-4 rounded shadow hover:shadow-lg transition cursor-pointer">
        <h3 class="text-lg font-bold text-blue-600">Anak</h3>
        <p class="text-gray-500">4+ Tahun</p>
      </div>
    </div>

    <!-- Daftar Layanan -->
    <div class="bg-white p-4 rounded shadow mt-6 fade-up">
      <h3 id="categoryTitle" class="text-blue-600 font-bold mb-4">Pilih kategori untuk melihat layanan</h3>
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-blue-100">
            <th class="p-2">Nama Layanan</th>
            <th class="p-2">Deskripsi</th>
            <th class="p-2">Harga</th>
            <th class="p-2">Aksi</th>
          </tr>
        </thead>
        <tbody id="serviceTable">
          <tr>
            <td colspan="4" class="p-2 text-center text-gray-500">Belum ada data</td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Modal Tambah Layanan -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
  <div class="bg-white p-6 rounded shadow-lg w-96">
    <h3 class="text-lg font-bold mb-4">Tambah Layanan</h3>
    <form>
      <label class="block mb-2">Nama Layanan</label>
      <input type="text" class="w-full border px-3 py-2 rounded mb-3" placeholder="Masukkan nama layanan">

      <label class="block mb-2">Deskripsi</label>
      <textarea class="w-full border px-3 py-2 rounded mb-3" placeholder="Masukkan deskripsi"></textarea>

      <label class="block mb-2">Harga</label>
      <input type="number" class="w-full border px-3 py-2 rounded mb-3" placeholder="Masukkan harga">

      <div class="flex justify-end space-x-2">
        <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded">Batal</button>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  lucide.createIcons();

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".fade-up").forEach((el, index) => {
      setTimeout(() => {
        el.classList.add("show");
      }, index * 150);
    });
  });

  function openModal() {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
  }
  function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('modal').classList.remove('flex');
  }

  // Data layanan
  const services = {
    bayi: [
      { nama: "Pijat Bayi 30 Menit", deskripsi: "Meredakan ketegangan & membantu tidur nyenyak", harga: "Rp60.000" },
      { nama: "Pijat Bayi + Minyak Herbal", deskripsi: "Relaksasi dengan minyak herbal alami", harga: "Rp75.000" }
    ],
    balita: [
      { nama: "Pijat Balita Relaksasi", deskripsi: "Mengurangi pegal & ketegangan otot", harga: "Rp70.000" },
      { nama: "Pijat Balita Setelah Olahraga", deskripsi: "Mempercepat pemulihan tubuh", harga: "Rp85.000" }
    ],
    anak: [
      { nama: "Pijat Relaksasi", deskripsi: "Meredakan Tegang Otot & Menenangkan", harga: "Rp85.000" },
      { nama: "Pijat Setelah Olahraga", deskripsi: "Mempercepat Pemulihan Tubuh", harga: "Rp90.000" },
      { nama: "Pijat Punggung & Leher", deskripsi: "Mengurangi Pegal & Ketegangan", harga: "Rp80.000" }
    ]
  };

  // Fungsi tampilkan layanan sesuai kategori
  function showServices(category) {
    const tableBody = document.getElementById("serviceTable");
    const categoryTitle = document.getElementById("categoryTitle");

    categoryTitle.textContent = `Daftar Layanan (${capitalize(category)})`;
    tableBody.innerHTML = "";

    if (!services[category] || services[category].length === 0) {
      tableBody.innerHTML = `<tr><td colspan="4" class="p-2 text-center text-gray-500">Belum ada layanan</td></tr>`;
      return;
    }

    services[category].forEach(s => {
      tableBody.innerHTML += `
        <tr class="border-t hover:bg-gray-50 transition">
          <td class="p-2">${s.nama}</td>
          <td class="p-2">${s.deskripsi}</td>
          <td class="p-2">${s.harga}</td>
          <td class="p-2 space-x-2">
            <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</button>
            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
          </td>
        </tr>
      `;
    });
  }

  function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
  }
</script>

</body>
</html>
