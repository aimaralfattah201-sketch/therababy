<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pemesanan Layanan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi Fade-in */
    .fade-in {
      animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="bg-blue-100 min-h-screen flex items-center justify-center p-4">

  <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-6 space-y-6 fade-in">

    <!-- Alamat Pengiriman -->
    <div class="bg-white border rounded-xl p-5 flex justify-between items-center shadow-sm">
      <div class="flex items-start gap-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-black mt-0.5" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 19.9l-4.95-5.95a7 7 0 010-9.9zM10 11a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
        </svg>
        <div>
          <a href="#" class="text-blue-600 font-medium block">Alamat Pengiriman</a>
          <div class="flex gap-20 text-gray-700 text-sm mt-1">
            <span>nama(nomer)</span>
            <span>kota,kab,dll</span>
          </div>
        </div>
      </div>
      <button class="hover:text-blue-500 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232a2.5 2.5 0 113.536 3.536L7.5 20.036H3v-4.5l12.232-12.304z" />
        </svg>
      </button>
    </div>

    <!-- Layanan -->
    <div class="bg-white border rounded-xl p-5 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-4">
        <div class="w-16 h-16 bg-gray-300 rounded-lg"></div>
        <div>
          <p class="font-bold text-lg">Pijat Setelah Olahraga</p>
          <p class="text-gray-500 text-sm">Pulihkan Tubuh Aktif Anak</p>
        </div>
      </div>
      <p class="text-gray-800 font-semibold text-lg">Rp90.000</p>
    </div>

    <!-- Metode Pembayaran -->
    <div class="bg-white border rounded-xl p-5 shadow-sm">
      <div class="flex justify-between items-center border-b pb-3 mb-3">
        <p class="font-bold text-lg">Metode Pembayaran</p>
        <div class="flex items-center gap-2">
          <p class="text-gray-600 text-sm">Pilih metode pembayaran</p>
          <a href="#" class="text-blue-500 text-sm font-medium hover:underline">Ubah</a>
        </div>
      </div>
      <div class="space-y-2 text-base">
        <div class="flex justify-between">
          <span>Harga Layanan</span>
          <span class="font-medium">Rp90.000</span>
        </div>
        <div class="flex justify-between">
          <span>Biaya Aplikasi</span>
          <span class="font-medium">Rp2.000</span>
        </div>
        <div class="flex justify-between font-bold border-t pt-3 mt-3 text-xl">
          <span>Total</span>
          <span class="text-purple-600">Rp92.000</span>
        </div>
      </div>
    </div>

    <!-- Tombol Pesanan -->
    <div>
      <button class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-4 rounded-xl text-lg shadow-md transition-all duration-200">
        Buat Pesanan
      </button>
    </div>

  </div>

</body>
</html>
