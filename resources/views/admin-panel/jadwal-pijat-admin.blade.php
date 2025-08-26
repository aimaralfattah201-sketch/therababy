<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Thera Baby - Jadwal Pijat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    .fade-up { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease, transform 0.5s ease; }
    .fade-up.show { opacity: 1; transform: translateY(0); }
    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; }
    .modal.active { display: flex; }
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
      <a href="{{ route('jadwal.pijat') }}" class="flex items-center space-x-2 py-2 px-4 rounded bg-blue-500">
        <i data-lucide="calendar" class="w-5 h-5"></i><span>Jadwal Pijat</span>
      </a>
      <a href="{{ route('admin.atur.layanan')}}" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-blue-500 transition">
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
    <!-- Topbar -->
    <div class="flex justify-between items-center mb-6 fade-up">
      <h2 class="text-2xl font-bold text-blue-700">Jadwal Pijat</h2>
      <button id="btnTambah" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded flex items-center space-x-2">
        <i data-lucide="plus" class="w-4 h-4"></i><span>Tambah Jadwal</span>
      </button>
    </div>

    <!-- Tabel Jadwal -->
    <div class="bg-white p-4 rounded shadow fade-up">
      <h3 class="text-blue-600 font-bold mb-4">Daftar Jadwal Pijat</h3>
      <table class="w-full text-left border-collapse" id="jadwalTable">
        <thead>
          <tr class="bg-blue-100">
            <th class="p-2">Nama</th>
            <th class="p-2">Layanan</th>
            <th class="p-2">Tanggal</th>
            <th class="p-2">Jam</th>
            <th class="p-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t hover:bg-gray-50 transition">
            <td class="p-2">Ayu Lestari</td>
            <td class="p-2">Pijat Bayi 30 Menit</td>
            <td class="p-2">2025-08-10</td>
            <td class="p-2">09:00</td>
            <td class="p-2 space-x-2">
              <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 btnEdit">Edit</button>
              <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Modal Form -->
<div class="modal" id="modalForm">
  <div class="bg-white p-6 rounded shadow-lg w-96">
    <h3 id="modalTitle" class="text-lg font-bold mb-4">Tambah Jadwal</h3>
    <form id="formJadwal" class="space-y-3">
      <input type="hidden" id="editIndex">
      <input type="text" id="nama" placeholder="Nama" class="w-full border p-2 rounded" required>
      <input type="text" id="layanan" placeholder="Layanan" class="w-full border p-2 rounded" required>
      <input type="date" id="tanggal" class="w-full border p-2 rounded" required>
      <input type="time" id="jam" class="w-full border p-2 rounded" required>
      <div class="flex justify-end space-x-2">
        <button type="button" id="btnBatal" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  lucide.createIcons();

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".fade-up").forEach((el, index) => {
      setTimeout(() => { el.classList.add("show"); }, index * 150);
    });

    const modal = document.getElementById("modalForm");
    const btnTambah = document.getElementById("btnTambah");
    const btnBatal = document.getElementById("btnBatal");
    const form = document.getElementById("formJadwal");
    const table = document.getElementById("jadwalTable").querySelector("tbody");

    // Open modal tambah
    btnTambah.addEventListener("click", () => {
      document.getElementById("modalTitle").innerText = "Tambah Jadwal";
      form.reset();
      document.getElementById("editIndex").value = "";
      modal.classList.add("active");
    });

    // Close modal
    btnBatal.addEventListener("click", () => modal.classList.remove("active"));

    // Edit button
    table.addEventListener("click", (e) => {
      if (e.target.classList.contains("btnEdit")) {
        const row = e.target.closest("tr");
        const cells = row.querySelectorAll("td");
        document.getElementById("modalTitle").innerText = "Edit Jadwal";
        document.getElementById("nama").value = cells[0].innerText;
        document.getElementById("layanan").value = cells[1].innerText;
        document.getElementById("tanggal").value = cells[2].innerText;
        document.getElementById("jam").value = cells[3].innerText;
        document.getElementById("editIndex").value = row.rowIndex - 1;
        modal.classList.add("active");
      }
    });

    // Submit form
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const nama = document.getElementById("nama").value;
      const layanan = document.getElementById("layanan").value;
      const tanggal = document.getElementById("tanggal").value;
      const jam = document.getElementById("jam").value;
      const editIndex = document.getElementById("editIndex").value;

      if (editIndex === "") {
        // Tambah data
        const newRow = table.insertRow();
        newRow.innerHTML = `
          <td class="p-2">${nama}</td>
          <td class="p-2">${layanan}</td>
          <td class="p-2">${tanggal}</td>
          <td class="p-2">${jam}</td>
          <td class="p-2 space-x-2">
            <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 btnEdit">Edit</button>
            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
          </td>
        `;
      } else {
        // Edit data
        const row = table.rows[editIndex];
        row.cells[0].innerText = nama;
        row.cells[1].innerText = layanan;
        row.cells[2].innerText = tanggal;
        row.cells[3].innerText = jam;
      }
      modal.classList.remove("active");
    });
  });
</script>
</body>
</html>
