<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tambah Kartu BRI Direct Debit</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen">

  <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6">
    <!-- Header -->
    <div class="flex items-center space-x-3 mb-6">
      <button onclick="window.history.back()" 
              class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
        Kembali
      </button>
      <h1 class="text-lg font-semibold text-gray-800">Tambah kartu BRI Direct Debit</h1>
    </div>

    <!-- Nomor Kartu Debit -->
    <div class="mb-5">
      <label class="block font-medium text-gray-700 mb-1">Nomor Kartu Debit ?</label>
      <div class="flex items-center border rounded-lg overflow-hidden">
        <span class="px-3 py-2 text-gray-600">**** **** ****</span>
        <input type="text" maxlength="4" placeholder="0000" 
               class="w-20 px-3 py-2 outline-none border-l text-center focus:ring focus:ring-blue-300" />
      </div>
      <p class="text-sm text-gray-500 mt-1">Mohon masukkan 4 angka terakhir nomor kartu</p>
    </div>

    <!-- Tanggal Kadaluwarsa -->
    <div class="mb-5">
      <label class="block font-medium text-gray-700 mb-1">Tanggal Kadaluwarsa Kartu ?</label>
      <div class="flex items-center border rounded-lg overflow-hidden">
        <input type="text" maxlength="2" placeholder="MM" 
               class="w-16 px-3 py-2 outline-none text-center focus:ring focus:ring-blue-300" />
        <span class="px-2">/</span>
        <input type="text" maxlength="2" placeholder="YY" 
               class="w-16 px-3 py-2 outline-none text-center focus:ring focus:ring-blue-300" />
      </div>
      <p class="text-sm text-gray-500 mt-1">Mohon masukkan tanggal kadaluwarsa kartu sesuai format mm/yy.</p>
    </div>

    <!-- Nomor Handphone -->
    <div class="mb-6">
      <label class="block font-medium text-gray-700 mb-1">Nomor Handphone</label>
      <div class="flex items-center border rounded-lg overflow-hidden">
        <input id="phone" type="text" value="+6285*******479" readonly
               class="flex-1 px-3 py-2 outline-none bg-gray-50" />
        <button id="editBtn" 
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 text-sm font-medium">
          Edit
        </button>
      </div>
      <p class="text-sm text-gray-500 mt-1">
        Nomor telepon harus sesuai dengan yang terdaftar di bank untuk menambahkan kartu BRI.
      </p>
    </div>

    <!-- Tombol Simpan -->
    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg text-lg font-semibold">
      Simpan
    </button>
  </div>

  <script>
    const phoneInput = document.getElementById("phone");
    const editBtn = document.getElementById("editBtn");

    editBtn.addEventListener("click", () => {
      if (phoneInput.readOnly) {
        phoneInput.readOnly = false;
        phoneInput.classList.remove("bg-gray-50");
        phoneInput.focus();
        editBtn.textContent = "Selesai";
      } else {
        phoneInput.readOnly = true;
        phoneInput.classList.add("bg-gray-50");
        editBtn.textContent = "Edit";
      }
    });
  </script>

</body>
</html>
