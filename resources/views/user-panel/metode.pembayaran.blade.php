<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Metode Pembayaran</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 min-h-screen flex items-center justify-center p-4">

  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-lg">
    <!-- Header -->
    <div class="flex items-center mb-8">
      <a href="#" class="flex items-center text-blue-600 hover:text-blue-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        <span class="font-semibold text-lg">Metode Pembayaran</span>
      </a>
    </div>

    <!-- Pilihan Bank -->
    <div class="space-y-4">
      <!-- BCA -->
      <button class="w-full bg-white border border-gray-200 rounded-xl shadow-sm p-4 flex items-center space-x-4 hover:shadow-md hover:border-blue-300 transition">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6c/Logo_BCA.svg" alt="BCA" class="h-10">
        <span class="font-semibold text-gray-800 text-lg">Bank BCA</span>
      </button>

      <!-- BRI -->
      <button class="w-full bg-white border border-gray-200 rounded-xl shadow-sm p-4 flex items-center space-x-4 hover:shadow-md hover:border-blue-300 transition">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/69/Logo_BRI.svg" alt="BRI" class="h-10">
        <span class="font-semibold text-gray-800 text-lg">Bank BRI</span>
      </button>

      <!-- Mandiri -->
      <button class="w-full bg-white border border-gray-200 rounded-xl shadow-sm p-4 flex items-center space-x-4 hover:shadow-md hover:border-blue-300 transition">
        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3a/Bank_Mandiri_logo.svg" alt="Mandiri" class="h-10">
        <span class="font-semibold text-gray-800 text-lg">Bank Mandiri</span>
      </button>

      <!-- BNI -->
      <button class="w-full bg-white border border-gray-200 rounded-xl shadow-sm p-4 flex items-center space-x-4 hover:shadow-md hover:border-blue-300 transition">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/0d/BankNegaraIndonesia46-logo.svg" alt="BNI" class="h-10">
        <span class="font-semibold text-gray-800 text-lg">Bank BNI</span>
      </button>
    </div>
  </div>

</body>
</html>
