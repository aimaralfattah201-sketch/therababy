<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Alamat - TheraBaby</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-blue-50 flex items-center justify-center p-6">

  <div class="bg-white rounded-2xl shadow-lg w-full max-w-6xl p-8 flex flex-col lg:flex-row gap-8">
    
    <!-- Form Alamat -->
    <div class="flex-1 space-y-5">
      <h2 class="text-2xl font-bold text-blue-600">Edit Alamat</h2>
      <p class="text-gray-500 text-sm">Perbarui alamat pengiriman Anda di sini.</p>

      <input type="text" placeholder="Nama Lengkap"
        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 outline-none shadow-sm">
      
      <input type="tel" placeholder="Nomor Telepon"
        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 outline-none shadow-sm">
      
      <textarea placeholder="Provinsi, Kota, Kecamatan, Kode Pos"
        class="w-full px-4 py-3 h-20 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 outline-none shadow-sm"></textarea>
      
      <textarea placeholder="Detail Alamat (Patokan, Nama Jalan, No. Rumah)"
        class="w-full px-4 py-3 h-28 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 outline-none shadow-sm"></textarea>

      <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow-lg transition">
        Simpan Alamat
      </button>
    </div>

    <!-- Peta -->
    <div class="flex-1">
      <iframe 
        src="https://www.openstreetmap.org/export/embed.html?bbox=107.575%2C-6.9%2C107.65%2C-6.85&layer=mapnik" 
        class="w-full h-[450px] rounded-lg shadow-lg border-2 border-blue-200">
      </iframe>
    </div>
    
  </div>

</body>
</html>
