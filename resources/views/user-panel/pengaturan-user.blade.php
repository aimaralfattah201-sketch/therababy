<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pengaturan User</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #f0f4ff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      padding: 1rem 0;
      text-align: center;
      font-weight: 700;
      font-size: 1.75rem;
      color: #1e3a8a;
    }

    main {
      flex: 1;
      padding: 1rem 2rem 5rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .setting-option {
      background: white;
      padding: 1rem 1.25rem;
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      color: #1e3a8a;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
      cursor: pointer;
      transition: transform 0.2s ease;
    }

    .setting-option:hover {
      transform: translateY(-2px);
    }

    .setting-option svg {
      width: 24px;
      height: 24px;
      stroke: #1e3a8a;
    }

    footer {
      background: white;
      border-top: 2px solid #2563eb;
      display: flex;
      justify-content: space-around;
      align-items: center;
      position: fixed;
      bottom: 0;
      width: 100%;
      padding: 0.5rem 0;
      border-radius: 20px 20px 0 0;
      box-shadow: 0 -2px 8px rgba(37, 99, 235, 0.2);
      font-weight: 700;
      color: #1e3a8a;
    }

    footer button {
      background: none;
      border: none;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 0.85rem;
      color: #1e3a8a;
      gap: 0.2rem;
    }

    footer button svg {
      width: 24px;
      height: 24px;
      stroke: currentColor;
      stroke-width: 2;
      fill: none;
    }

    @media (max-width: 400px) {
      header {
        font-size: 1.25rem;
      }
    }
  </style>
</head>
<body>
  <header>Pengaturan</header>

  <main role="main" aria-label="Pengaturan Pengguna">
    <div class="setting-option">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4 -4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
      </svg>
      Ubah Profil
    </div>
    <div class="setting-option">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
        <path d="M12 15v-6m0 0v-3m0 3h3m-3 0H9m3-6a9 9 0 110 18 9 9 0 010-18z" />
      </svg>
      Ubah Password
    </div>
    <div class="setting-option">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
        <path d="M17 16l4-4m0 0l-4-4m4 4H7" />
        <path d="M3 21h12a2 2 0 002-2V5a2 2 0 00-2-2H3" />
      </svg>
      Keluar
    </div>
  </main>

  <footer>
    <button aria-label="Beranda">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3 12L12 3l9 9v9a3 3 0 0 1-3 3h-3a3 3 0 0 1-3-3v-4H9v4a3 3 0 0 1-3 3H3z" />
      </svg>
      Beranda
    </button>
    <button aria-label="Pesanan">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M7 8h10M7 12h8m-8 4h6M5 19v-6a4 4 0 0 1 4-4h6" />
        <circle cx="18" cy="18" r="3" />
      </svg>
      Pesanan
    </button>
    <button aria-label="Riwayat">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="12" r="10" />
        <polyline points="12 6 12 12 16 14" />
      </svg>
      Riwayat
    </button>
    <button aria-current="page" aria-label="Akun">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="7" r="4" />
        <path d="M5.5 21a9 9 0 0 1 13 0" />
      </svg>
      Akun
    </button>
  </footer>
</body>
</html>
