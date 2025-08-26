<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pijat Bayi Order</title>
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
      padding: 1rem 2rem 4rem;
      text-align: center;
      color: #1e3a8a;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 1.5rem;
    }
    main h1 {
      font-size: 2.25rem;
      font-weight: 800;
    }
    main p {
      font-size: 1.2rem;
      line-height: 1.5;
      max-width: 400px;
      margin: 0 auto;
      font-weight: 500;
    }
    .basket-icon {
      width: 140px;
      height: 140px;
      margin: 0 auto;
      fill: #2563eb;
      stroke: #2563eb;
      stroke-width: 2px;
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
    footer a {
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      align-items: center;
      font-size: 0.85rem;
      gap: 0.2rem;
    }
    footer a svg {
      width: 24px;
      height: 24px;
      stroke: currentColor;
      stroke-width: 2;
      fill: none;
    }
    footer a:focus-visible {
      outline: 2px solid #1e40af;
      outline-offset: 2px;
    }
    @media (max-width: 400px) {
      main h1 {
        font-size: 1.75rem;
      }
      main p {
        font-size: 1rem;
        max-width: 100%;
      }
      header {
        font-size: 1.25rem;
      }
    }
  </style>
</head>
<body>
  <header>Order Berjalan</header>
  <main role="main" aria-label="Order pijat bayi">
    <svg class="basket-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <rect x="6" y="18" width="52" height="28" rx="4" ry="4" fill="#3b82f6" stroke="#1e40af" stroke-width="2"/>
      <rect x="16" y="22" width="6" height="20" fill="#bfdbfe"/>
      <rect x="26" y="22" width="6" height="20" fill="#bfdbfe"/>
      <rect x="36" y="22" width="6" height="20" fill="#bfdbfe"/>
      <rect x="46" y="22" width="6" height="20" fill="#bfdbfe"/>
      <line x1="16" y1="18" x2="24" y2="6" stroke="#1e40af" stroke-width="5" stroke-linecap="round" />
      <line x1="48" y1="18" x2="40" y2="6" stroke="#1e40af" stroke-width="5" stroke-linecap="round" />
      <circle cx="18" cy="16" r="1" fill="#1e40af"/>
      <circle cx="46" cy="16" r="1" fill="#1e40af"/>
    </svg>
    <h1>Ayo Order Pijat Bayi</h1>
    <p>Anda akan dilayani oleh profesional dan siap memberikan anda layanan yang terbaik</p>
  </main>

  <footer role="navigation" aria-label="Navigasi utama">
    <a href="dashboard-users.html" aria-current="page" aria-label="Beranda">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3 12L12 3l9 9v9a3 3 0 0 1-3 3h-3a3 3 0 0 1-3-3v-4H9v4a3 3 0 0 1-3 3H3z" />
      </svg>
      Beranda
    </a>
    <a href="pesanan.html" aria-label="Pesanan">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M7 8h10M7 12h8m-8 4h6M5 19v-6a4 4 0 0 1 4-4h6" />
        <circle cx="18" cy="18" r="3" />
      </svg>
      Pesanan
    </a>
    <a href="riwayat-user.html" aria-label="Riwayat">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="12" r="10" />
        <polyline points="12 6 12 12 16 14" />
      </svg>
      Riwayat
    </a>
    <a href="akun.html" aria-label="Akun">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="7" r="4" />
        <path d="M5.5 21a9 9 0 0 1 13 0" />
      </svg>
      Akun
    </a>
  </footer>
</body>
</html>
