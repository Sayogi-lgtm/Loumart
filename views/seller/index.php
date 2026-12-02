<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LouMart Seller Center — Portal Khusus Penjual</title>
  <!-- Google Fonts: Plus Jakarta Sans (Full Range 400 - 800 + Italic) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <!-- Chart.js untuk Diagram Batang & Lingkaran -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <!-- SheetJS (xlsx) untuk Export Laporan Penjualan ke Excel (.xlsx) -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <link rel="stylesheet" href="/css/app.css">
</head>
<body class="seller-theme antialiased min-h-screen flex flex-col selection:bg-amber-200 selection:text-brand-roast relative overflow-x-hidden">

  <!-- Top Announcement Bar (Responsif Mobile, Tablet & Desktop) -->
  <aside class="bg-gradient-to-r from-[#FFF7ED] via-[#FFEDD5] to-[#FFE4C4] text-[#432818] text-xs font-medium py-2 sm:py-2.5 px-3.5 sm:px-6 border-b border-orange-200/75">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-1.5 sm:gap-2">
      <div class="flex flex-wrap items-center justify-center md:justify-start gap-1.5 sm:gap-2.5 text-center md:text-left">
        <span class="px-2.5 py-0.5 rounded-full bg-white text-brand-primary border border-orange-200 text-[10px] font-bold uppercase tracking-[0.12em]">Seller Center</span>
        <span class="text-[11.5px] sm:text-xs tracking-[-0.005em]">Portal Manajemen Toko <strong class="font-bold">LouMart Cilandak</strong> • Sinkronisasi Real-Time</span>
      </div>
      <div class="flex items-center justify-center gap-2.5 sm:gap-3">
        <span id="seller-google-status-pill" class="inline-flex items-center gap-1.5 text-[10.5px] sm:text-[11px] font-semibold text-brand-roast bg-white/80 px-2.5 py-0.5 rounded-full border border-orange-200/70">
          Akun Toko Terhubung
        </span>
        <span class="inline-flex items-center gap-1.5 text-[10.5px] sm:text-[11px] font-semibold tracking-[-0.005em] text-emerald-700">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Toko Online
        </span>
      </div>
    </div>
  </aside>

  <!-- Main Header -->
  <header class="bg-white/95 backdrop-blur-xl border-b border-orange-200/70 sticky top-0 z-40 shadow-[0_6px_26px_-8px_rgba(194,65,12,0.08)]">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-3 sm:py-3.5 flex items-center justify-between gap-2.5 sm:gap-3">
      <a href="#dashboard-top" class="flex items-center gap-2.5 sm:gap-3 flex-shrink-0">
        <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-2xl bg-gradient-to-br from-[#FB923C] via-[#EA580C] to-[#C2410C] text-white flex items-center justify-center shadow-warm-sm ring-2 ring-orange-100">
          <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 28 28" fill="none">
            <path d="M5.5 10.5C5.5 8.8 6.8 7.5 8.5 7.5H19.5C21.2 7.5 22.5 8.8 22.5 10.5L21.3 20.5C21.1 22.2 19.7 23.5 18 23.5H10C8.3 23.5 6.9 22.2 6.7 20.5L5.5 10.5Z" fill="#FFF7ED" fill-opacity="0.22" stroke="white" stroke-width="2"/>
            <path d="M10.5 7.5V6.2C10.5 4.4 12 3 14 3C16 3 17.5 4.4 17.5 6.2V7.5" stroke="#FEF3C7" stroke-width="2" stroke-linecap="round"/>
            <path d="M10.5 12V17.5H15.5" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <div>
          <div class="flex items-center gap-1.5">
            <span class="text-[1.25rem] sm:text-[1.45rem] font-extrabold tracking-[-0.04em] leading-none text-brand-primary">Lou<span class="text-[#432818]">Mart</span></span>
            <span class="px-1.5 sm:px-2 py-0.5 rounded-full bg-orange-50 text-brand-primary border border-orange-200 text-[8.5px] sm:text-[9px] font-bold uppercase tracking-[0.12em]">Seller</span>
          </div>
          <p class="hidden sm:block text-[10px] tracking-[0.15em] font-semibold text-[#7C6354] uppercase mt-1">Dashboard Manajemen Minimarket</p>
        </div>
      </a>

      <!-- Navigasi Menu Utama Dashboard Penjual (Desktop xl+) -->
      <nav aria-label="Menu Navigasi Seller Center" class="hidden xl:flex items-center gap-1 text-[12.5px] font-medium tracking-[-0.008em] text-[#5C4436]">
        <a href="#sales-report-section" class="px-3.5 py-1.5 rounded-full bg-[#FFF7ED] text-brand-primary font-bold border border-orange-200/80 hover:bg-orange-100/70 transition flex items-center gap-1.5">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-primary"></span> Hasil Penjualan
        </a>
        <a href="#analytics-charts" class="px-3 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition">Diagram Analitik</a>
        <a href="#hero-navbar-manager" class="px-3 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition">Hero &amp; Navbar</a>
        <a href="#promo-banners-manager" class="px-3 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition">Banner Promo</a>
        <a href="#catalog-manager" class="px-3 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition">Katalog Produk</a>
        <a href="#orders-manager" class="px-3 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition">Pesanan Masuk</a>
      </nav>

      <div class="flex items-center gap-2 sm:gap-2.5">
        <!-- Seller Google Account Button -->
        <div id="seller-account-wrapper" class="relative">
          <button type="button" onclick="handleSellerAccountClick(event)" class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-3.5 py-2 rounded-full border border-stone-200/90 bg-white hover:border-brand-primary/45 hover:bg-[#FFF9F2] text-[11.5px] sm:text-xs font-semibold tracking-[-0.01em] text-brand-roast transition shadow-2xs active:scale-[0.98]">
            <span id="seller-account-avatar" class="w-5 h-5 rounded-full bg-orange-50 flex items-center justify-center overflow-hidden flex-shrink-0">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24">
                <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.6l3.1-3.1C17.3 1.7 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/>
                <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/>
                <path fill="#FBBC05" d="M5.3 14.8c-.2-.8-.4-1.6-.4-2.5s.2-1.7.4-2.5L1.6 7C.6 9 0 11.4 0 12.3s.6 3.3 1.6 5.3l3.7-2.8z"/>
                <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 21.1 7.4 24 12 24z"/>
              </svg>
            </span>
            <span id="seller-auth-label" class="max-w-[78px] sm:max-w-[130px] truncate">Masuk</span>
          </button>

          <!-- Seller Account Dropdown -->
          <div id="seller-account-dropdown" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-3xl shadow-warm-lg border border-orange-100 p-3 z-50 space-y-2">
            <div class="px-2.5 py-2 border-b border-orange-100 flex items-center gap-2.5">
              <div id="seller-dropdown-avatar" class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-400 to-brand-primary text-white font-extrabold text-xs flex items-center justify-center flex-shrink-0">LM</div>
              <div class="min-w-0">
                <p id="seller-dropdown-name" class="text-xs font-extrabold text-brand-roast truncate">Admin LouMart Cilandak</p>
                <p id="seller-dropdown-email" class="text-[10.5px] text-brand-muted truncate">seller@loumart.id</p>
                <span id="seller-dropdown-badge" class="inline-block mt-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[9.5px] font-bold">Terhubung Google</span>
              </div>
            </div>
            <button type="button" onclick="openSellerAuthModal()" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-brand-roast hover:bg-orange-50 flex items-center gap-2 transition">
              <span>Ganti Akun Penjual / Google</span>
            </button>
            <button type="button" onclick="logoutSeller()" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2 transition">
              <span>Keluar Portal Penjual</span>
            </button>
          </div>
        </div>

        <button type="button" onclick="openProductModal()" class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-full bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#C2410C] hover:to-[#9A3412] text-white text-[11.5px] sm:text-xs font-bold tracking-[-0.01em] shadow-warm-sm transition active:scale-[0.98] whitespace-nowrap">
          + Produk
        </button>
      </div>
    </div>

    <!-- Mobile / Tablet Quick Menu Strip (Scroll Bersih Tanpa Scrollbar) -->
    <div class="xl:hidden border-t border-orange-100/80 px-3.5 sm:px-6 py-2 flex items-center gap-2 overflow-x-auto no-scrollbar text-xs bg-[#FFFDFB]">
      <a href="#sales-report-section" class="px-3.5 py-1.5 rounded-full bg-orange-50 text-brand-primary font-bold border border-orange-200 whitespace-nowrap flex-shrink-0">Hasil Penjualan</a>
      <a href="#analytics-charts" class="px-3.5 py-1.5 rounded-full bg-white text-brand-roast border border-stone-200 whitespace-nowrap flex-shrink-0">Diagram Analitik</a>
      <a href="#hero-navbar-manager" class="px-3.5 py-1.5 rounded-full bg-white text-brand-roast border border-stone-200 whitespace-nowrap flex-shrink-0">Hero &amp; Navbar</a>
      <a href="#promo-banners-manager" class="px-3.5 py-1.5 rounded-full bg-white text-brand-roast border border-stone-200 whitespace-nowrap flex-shrink-0">Banner Promo</a>
      <a href="#catalog-manager" class="px-3.5 py-1.5 rounded-full bg-white text-brand-roast border border-stone-200 whitespace-nowrap flex-shrink-0">Katalog Produk</a>
      <a href="#orders-manager" class="px-3.5 py-1.5 rounded-full bg-white text-brand-roast border border-stone-200 whitespace-nowrap flex-shrink-0">Pesanan Masuk</a>
    </div>
  </header>

  <!-- Main Dashboard -->
  <main id="dashboard-top" class="flex-grow max-w-7xl w-full mx-auto px-3.5 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">

    <!-- KPI Summary Row (Grid Responsif: 1 Kolom Mobile, 3 Kolom Tablet & Desktop) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-3.5 sm:gap-4">
      <div class="glass-card rounded-3xl p-4 sm:p-5 border border-orange-100 shadow-warm-sm">
        <span class="eyebrow-label text-brand-muted !text-[10px] sm:!text-[10.5px]">Total Pendapatan</span>
        <p id="kpi-total-revenue" class="font-display text-2xl sm:text-[1.75rem] font-extrabold text-brand-roast mt-1 leading-tight price-tabular">Rp430.000</p>
        <span class="inline-block mt-2 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Tersinkronisasi Live</span>
      </div>
      <div class="glass-card rounded-3xl p-4 sm:p-5 border border-orange-100 shadow-warm-sm">
        <span class="eyebrow-label text-brand-muted !text-[10px] sm:!text-[10.5px]">Pesanan Aktif</span>
        <p id="kpi-active-orders" class="font-display text-2xl sm:text-[1.75rem] font-extrabold text-brand-primary mt-1 leading-tight price-tabular">2 Pesanan</p>
        <span class="inline-block mt-2 text-[11px] font-medium text-brand-muted">Menunggu proses &amp; kurir</span>
      </div>
      <div class="glass-card rounded-3xl p-4 sm:p-5 border border-orange-100 shadow-warm-sm">
        <span class="eyebrow-label text-brand-muted !text-[10px] sm:!text-[10.5px]">Total Katalog Produk</span>
        <p id="kpi-total-products" class="font-display text-2xl sm:text-[1.75rem] font-extrabold text-brand-roast mt-1 leading-tight price-tabular">8 Produk</p>
        <span class="inline-block mt-2 text-[11px] font-medium text-brand-muted">Siap dijual ke pembeli</span>
      </div>
    </section>

    <!-- ========================================================================= -->
    <!-- MENU HASIL PENJUALAN & EXPORT EXCEL (.XLSX)                               -->
    <!-- ========================================================================= -->
    <section id="sales-report-section" class="glass-card rounded-[2rem] p-5 sm:p-7 border border-orange-200/85 shadow-warm-md relative overflow-hidden space-y-5 sm:space-y-6 scroll-mt-28">
      <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-emerald-100/35 blur-3xl pointer-events-none"></div>
      <div class="absolute -left-16 -bottom-16 w-56 h-56 rounded-full bg-orange-100/35 blur-3xl pointer-events-none"></div>

      <!-- Header & Tombol Export Excel -->
      <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-orange-100 pb-5">
        <div class="flex items-start sm:items-center gap-3.5">
          <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-gradient-to-br from-[#FB923C] via-[#EA580C] to-[#C2410C] text-white flex items-center justify-center shadow-warm-sm flex-shrink-0">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none">
              <path d="M9 17V11M12 17V7M15 17V13" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/>
              <rect x="4" y="3" width="16" height="18" rx="3.5" fill="white" fill-opacity="0.14" stroke="currentColor" stroke-width="1.9"/>
            </svg>
          </div>
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="eyebrow-label text-brand-primary !text-[10px]">Menu Laporan Keuangan &amp; Transaksi</span>
              <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Siap Export .XLSX</span>
            </div>
            <h2 class="font-display text-lg sm:text-xl lg:text-[1.5rem] font-extrabold text-brand-roast leading-tight mt-0.5">Hasil Penjualan Toko</h2>
            <p class="text-xs text-brand-muted mt-0.5">Rekap transaksi penjualan lengkap dengan rincian produk, metode pembayaran, status, dan unduhan file Microsoft Excel (.xlsx).</p>
          </div>
        </div>

        <!-- Aksi Export Excel (Full-Width Mobile, Inline Tablet & Desktop) -->
        <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2.5">
          <button type="button" onclick="exportSalesToExcel('filtered')" class="group inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white text-xs font-extrabold tracking-[-0.01em] shadow-[0_10px_22px_-6px_rgba(5,150,105,0.4)] transition active:scale-[0.98]">
            <svg class="w-4 h-4 text-emerald-100 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="none">
              <path d="M14 2H7C5.9 2 5 2.9 5 4V20C5 21.1 5.9 22 7 22H17C18.1 22 19 21.1 19 20V7L14 2Z" fill="white" fill-opacity="0.18" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
              <path d="M14 2V7H19" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
              <path d="M9.5 12.5L14.5 17.5M14.5 12.5L9.5 17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Export ke Excel (.xlsx)</span>
          </button>

          <button type="button" onclick="exportSalesToExcel('all')" class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-2xl bg-white hover:bg-emerald-50/70 text-emerald-800 border border-emerald-200/90 text-xs font-bold transition active:scale-[0.98]" title="Unduh seluruh data transaksi tanpa filter">
            <span>Semua Data (.xlsx)</span>
          </button>
        </div>
      </div>

      <!-- 4 Kartu Ringkasan Hasil Penjualan (2 Kolom Mobile & Tablet, 4 Kolom Desktop) -->
      <div class="relative z-10 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-3.5">
        <div class="rounded-2xl bg-gradient-to-br from-[#FFF9F2] to-[#FFEDD5]/55 p-3.5 sm:p-4 border border-orange-200/75">
          <span class="text-[10.5px] sm:text-[11px] font-semibold text-brand-muted block">Total Omzet (Terfilter)</span>
          <p id="sales-kpi-omzet" class="font-display text-base sm:text-xl font-extrabold text-brand-roast mt-1 price-tabular">Rp0</p>
          <span id="sales-kpi-count-sub" class="text-[10px] sm:text-[10.5px] font-bold text-brand-primary mt-1 inline-block">0 transaksi tercatat</span>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-emerald-50/80 to-teal-50/50 p-3.5 sm:p-4 border border-emerald-200/75">
          <span class="text-[10.5px] sm:text-[11px] font-semibold text-emerald-800/80 block">Pendapatan Bersih</span>
          <p id="sales-kpi-net" class="font-display text-base sm:text-xl font-extrabold text-emerald-700 mt-1 price-tabular">Rp0</p>
          <span class="text-[10px] sm:text-[10.5px] font-semibold text-emerald-700/80 mt-1 inline-block">Potongan admin 0%</span>
        </div>

        <div class="rounded-2xl bg-white p-3.5 sm:p-4 border border-stone-200/80">
          <span class="text-[10.5px] sm:text-[11px] font-semibold text-brand-muted block">Total Produk Terjual</span>
          <p id="sales-kpi-items" class="font-display text-base sm:text-xl font-extrabold text-brand-roast mt-1 price-tabular">0 Item</p>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-1 inline-block">Akumulasi kuantitas SKU</span>
        </div>

        <div class="rounded-2xl bg-white p-3.5 sm:p-4 border border-stone-200/80">
          <span class="text-[10.5px] sm:text-[11px] font-semibold text-brand-muted block">Rata-Rata Pesanan</span>
          <p id="sales-kpi-avg" class="font-display text-base sm:text-xl font-extrabold text-brand-primary mt-1 price-tabular">Rp0</p>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-1 inline-block">Average Order Value</span>
        </div>
      </div>

      <!-- Bar Filter & Pencarian Laporan Penjualan (Grid Responsif Tablet & Mobile) -->
      <div class="relative z-10 rounded-2xl bg-[#FAF6F1] p-3.5 border border-orange-100 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-1 items-center gap-2.5">
          <div class="sm:col-span-2 lg:flex-1 lg:min-w-[220px]">
            <input id="sales-search-input" oninput="renderSalesReport()" type="search" placeholder="Cari ID Invoice, nama pembeli, atau produk..." class="w-full rounded-xl border-orange-200/90 bg-white text-xs font-medium py-2 px-3.5 focus:ring-brand-primary focus:border-brand-primary">
          </div>

          <select id="sales-status-filter" onchange="renderSalesReport()" aria-label="Filter Status Transaksi" class="w-full lg:w-auto rounded-xl border-orange-200/90 bg-white text-xs font-semibold text-brand-roast py-2 px-3">
            <option value="Semua">Semua Status</option>
            <option value="Selesai Diantar">Selesai Diantar</option>
            <option value="Diproses Kurir">Diproses Kurir</option>
            <option value="Dikemas Toko">Dikemas Toko</option>
            <option value="Pesanan Baru">Pesanan Baru</option>
          </select>

          <select id="sales-payment-filter" onchange="renderSalesReport()" aria-label="Filter Metode Pembayaran" class="w-full lg:w-auto rounded-xl border-orange-200/90 bg-white text-xs font-semibold text-brand-roast py-2 px-3">
            <option value="Semua">Semua Pembayaran</option>
            <option value="QRIS Instan">QRIS Instan</option>
            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
            <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
          </select>
        </div>

        <div class="flex items-center justify-between lg:justify-end gap-2 text-xs pt-1 lg:pt-0 border-t lg:border-t-0 border-orange-200/50">
          <span id="sales-showing-label" class="text-[11px] font-semibold text-brand-muted">Menampilkan 0 data</span>
          <button type="button" onclick="resetSalesFilters()" class="px-3 py-1.5 rounded-xl bg-white hover:bg-orange-50 border border-stone-200 text-brand-roast font-semibold transition">Reset</button>
        </div>
      </div>

      <!-- Tabel Laporan Transaksi Hasil Penjualan -->
      <div class="relative z-10 overflow-x-auto rounded-2xl border border-orange-100 bg-white">
        <table class="w-full text-left border-collapse text-xs min-w-[760px]">
          <thead>
            <tr class="border-b border-orange-100 text-[10.5px] font-bold uppercase tracking-[0.09em] text-brand-muted bg-[#FFF9F2]">
              <th class="py-3.5 px-4">No. Invoice</th>
              <th class="py-3.5 px-4">Tanggal &amp; Waktu</th>
              <th class="py-3.5 px-4">Nama Pembeli</th>
              <th class="py-3.5 px-4">Rincian Produk Terjual</th>
              <th class="py-3.5 px-4 text-center">Qty</th>
              <th class="py-3.5 px-4">Metode Bayar</th>
              <th class="py-3.5 px-4">Status</th>
              <th class="py-3.5 px-4 text-right">Total Penjualan</th>
            </tr>
          </thead>
          <tbody id="sales-report-tbody" class="divide-y divide-stone-100"></tbody>
          <tfoot>
            <tr class="bg-[#FFF9F2]/90 border-t-2 border-orange-200/70 font-extrabold text-brand-roast">
              <td colspan="4" class="py-3.5 px-4 text-xs">TOTAL HASIL PENJUALAN (SESUAI FILTER)</td>
              <td id="sales-footer-qty" class="py-3.5 px-4 text-center text-brand-primary price-tabular">0</td>
              <td colspan="2" class="py-3.5 px-4 text-[11px] font-medium text-brand-muted">Format Export: Excel Workbook (.xlsx)</td>
              <td id="sales-footer-total" class="py-3.5 px-4 text-right text-sm text-brand-primary price-tabular">Rp0</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>

    <!-- Diagram Batang & Diagram Lingkaran Analitik (Responsif Tablet & Mobile) -->
    <section id="analytics-charts" class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 scroll-mt-28">
      <!-- Diagram Batang -->
      <div class="lg:col-span-7 glass-card rounded-[2rem] p-5 sm:p-7 border border-orange-200/80 shadow-warm-md relative overflow-hidden space-y-4 sm:space-y-5">
        <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-orange-200/20 blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-3 border-b border-orange-100 pb-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#FB923C] to-[#C2410C] text-white flex items-center justify-center shadow-warm-sm flex-shrink-0">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M5 19V11M10 19V7M15 19V13M20 19V5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </div>
            <div>
              <span class="eyebrow-label text-brand-primary block !text-[10px]">Performa Penjualan Mingguan</span>
              <h2 class="font-display text-base sm:text-lg lg:text-[1.3rem] font-extrabold text-brand-roast leading-tight">Diagram Batang Pendapatan &amp; Target</h2>
            </div>
          </div>
          <span class="px-3 py-1 rounded-full bg-gradient-to-r from-[#FFF7ED] to-[#FFEDD5] border border-orange-200 text-brand-primary text-[11px] font-extrabold shadow-2xs price-tabular">+18.4% Minggu Ini</span>
        </div>
        <div class="relative h-64 sm:h-72 w-full bg-gradient-to-b from-[#FFFDFB] to-[#FFF8F0]/60 rounded-2xl p-2.5 sm:p-3 border border-orange-100/80">
          <canvas id="seller-bar-chart"></canvas>
        </div>
      </div>

      <!-- Diagram Lingkaran -->
      <div class="lg:col-span-5 glass-card rounded-[2rem] p-5 sm:p-7 border border-orange-200/80 shadow-warm-md relative overflow-hidden space-y-4 sm:space-y-5">
        <div class="absolute -left-12 -bottom-12 w-44 h-44 rounded-full bg-amber-200/25 blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-3 border-b border-orange-100 pb-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-600 text-white flex items-center justify-center shadow-warm-sm flex-shrink-0">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M12 3C7.03 3 3 7.03 3 12C3 16.97 7.03 21 12 21C16.97 21 21 16.97 21 12H12V3Z" fill="white" fill-opacity="0.25" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M15 3.5C17.8 4.6 19.9 6.7 21 9.5H15V3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            </div>
            <div>
              <span class="eyebrow-label text-brand-primary block !text-[10px]">Distribusi Katalog</span>
              <h2 class="font-display text-base sm:text-lg lg:text-[1.3rem] font-extrabold text-brand-roast leading-tight">Diagram Lingkaran Kategori</h2>
            </div>
          </div>
          <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">Live Katalog</span>
        </div>
        <div class="relative h-64 sm:h-72 w-full bg-gradient-to-b from-[#FFFDFB] to-[#FFF8F0]/60 rounded-2xl p-2.5 sm:p-3 border border-orange-100/80 flex items-center justify-center">
          <canvas id="seller-doughnut-chart"></canvas>
        </div>
      </div>
    </section>

    <!-- Kelola Hero Banner Utama & Teks Promo Navbar -->
    <section id="hero-navbar-manager" class="glass-card rounded-3xl p-5 sm:p-6 border border-orange-100 shadow-warm-sm space-y-5 scroll-mt-28">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-orange-100 pb-4">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 !text-[10px]">Tampilan Depan Halaman Pembeli</span>
          <h2 class="font-display text-lg sm:text-xl lg:text-[1.45rem] font-extrabold text-brand-roast leading-tight">Kelola Diskon di Halaman Tampil &amp; Teks Promonya </h2>
          <p class="text-xs text-brand-muted mt-1 leading-[1.6]">Ubah bilah pengumuman navbar teratas, judul hero, deskripsi, tombol aksi, serta foto banner depan secara langsung.</p>
        </div>
        <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">Terhubung ke Halaman Pembeli</span>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
        <div class="lg:col-span-7 space-y-4 text-xs">
          <div class="rounded-2xl bg-brand-canvas/80 p-4 border border-orange-200/80 space-y-3">
            <h3 class="eyebrow-label text-brand-primary !text-[11px]">1. Teks Promo Navbar Atas (Announcement Bar)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Lencana Navbar</label>
                <input id="nav-badge-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-bold">
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Teks Pengumuman Promo</label>
                <input id="nav-text-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-medium">
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Kode Voucher Navbar</label>
                <input id="nav-voucher-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-extrabold uppercase tracking-[0.06em]">
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Teks Tombol Salin Voucher</label>
                <input id="nav-cta-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-semibold">
              </div>
            </div>
          </div>

          <div class="rounded-2xl bg-brand-canvas/80 p-4 border border-orange-200/80 space-y-3">
            <h3 class="eyebrow-label text-brand-primary !text-[11px]">2. Konten &amp; Gambar Hero Banner Utama</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Badge Atas Hero</label>
                <input id="hero-badge-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-bold">
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Caption Kartu Gambar Hero</label>
                <input id="hero-caption-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-bold">
              </div>
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-brand-roast mb-1">Judul Utama Hero Banner</label>
              <input id="hero-title-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-extrabold">
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-brand-roast mb-1">Deskripsi Hero Banner</label>
              <textarea id="hero-desc-input" oninput="updateHeroLivePreview()" rows="2" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-medium leading-[1.6]"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Tombol Utama</label>
                <input id="hero-cta-primary-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-bold">
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Tombol Sekunder</label>
                <input id="hero-cta-secondary-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-bold">
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-brand-roast mb-1">Label Harga Mulai</label>
                <input id="hero-price-tag-input" oninput="updateHeroLivePreview()" type="text" class="w-full rounded-xl border-orange-200 text-xs py-2 px-3 font-extrabold price-tabular">
              </div>
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-brand-roast mb-1">URL Gambar Hero Banner atau Unggah Foto</label>
              <div class="flex flex-col sm:flex-row gap-2">
                <input id="hero-img-input" oninput="updateHeroLivePreview()" type="text" class="flex-1 rounded-xl border-orange-200 text-xs py-2 px-3 font-medium">
                <label class="cursor-pointer px-3.5 py-2 rounded-xl bg-white hover:bg-orange-50 border border-orange-200 text-brand-primary font-bold text-xs text-center transition flex items-center justify-center gap-1.5">
                  <span>Unggah Foto</span>
                  <input type="file" accept="image/*" onchange="handleHeroFileUpload(event)" class="hidden">
                </label>
              </div>
              <div class="flex flex-wrap items-center gap-1.5 mt-2">
                <span class="text-[10px] font-bold text-brand-muted">Preset Cepat:</span>
                <button type="button" onclick="applyHeroPreset('https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=950&q=90')" class="px-2.5 py-1 rounded-full bg-white border border-orange-200 text-[10px] font-semibold text-brand-roast hover:border-brand-primary">Sembako Segar</button>
                <button type="button" onclick="applyHeroPreset('https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&w=950&q=90')" class="px-2.5 py-1 rounded-full bg-white border border-orange-200 text-[10px] font-semibold text-brand-roast hover:border-brand-primary">Rak Supermarket</button>
                <button type="button" onclick="applyHeroPreset('https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=950&q=90')" class="px-2.5 py-1 rounded-full bg-white border border-orange-200 text-[10px] font-semibold text-brand-roast hover:border-brand-primary">Belanja Keluarga</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Live Preview Pratinjau Foto & Hero Banner -->
        <div class="lg:col-span-5 space-y-3">
          <div class="flex items-center justify-between">
            <span class="eyebrow-label text-brand-primary !text-[10.5px]">Pratinjau Langsung (Live Preview)</span>
            <span class="text-[10.5px] font-medium text-brand-muted">Tampilan di Halaman Pembeli</span>
          </div>

          <div class="rounded-2xl bg-gradient-to-r from-[#FFF7ED] via-[#FFEDD5] to-[#FFE4C4] px-3.5 py-2.5 border border-orange-200/80 text-[11px] flex flex-wrap items-center gap-1.5 shadow-2xs">
            <span id="preview-nav-badge" class="px-2 py-0.5 rounded-full bg-white text-brand-primary border border-orange-200 text-[9px] font-bold uppercase tracking-[0.1em]">Gratis Ongkir</span>
            <span id="preview-nav-text" class="text-[#5C3A24] font-medium">Belanja harian minimal Rp100.000 • Kode Voucher:</span>
            <strong id="preview-nav-voucher" class="text-brand-primary font-extrabold tracking-[0.04em] underline">LOUMARTHEMAT</strong>
          </div>

          <div class="rounded-[1.75rem] bg-gradient-to-br from-[#FFF9F2] via-[#FFF1E0] to-[#FFE4C4] p-4 border border-orange-200/80 shadow-warm-sm space-y-3.5">
            <div class="relative rounded-2xl overflow-hidden bg-white p-2 border border-orange-100 shadow-sm">
              <img id="preview-hero-img" src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=950&q=90" alt="Pratinjau Foto Hero Banner" class="w-full h-48 sm:h-56 object-cover rounded-xl" onerror="this.src='https://placehold.co/800x500/FFEDD5/C2410C?text=Foto+Hero+Banner'">
              <div class="absolute inset-2 rounded-xl bg-gradient-to-t from-brand-roast/60 via-transparent to-transparent pointer-events-none"></div>
              <div class="absolute bottom-4 left-4 right-4 bg-brand-roast/90 backdrop-blur-md text-white px-3 py-2 rounded-xl text-[11px] font-bold flex items-center justify-between gap-2">
                <span id="preview-hero-caption" class="truncate">Sembako &amp; Kebutuhan Harian</span>
                <span id="preview-hero-price" class="text-amber-300 font-extrabold flex-shrink-0 price-tabular">Mulai Rp11.500</span>
              </div>
            </div>

            <div class="space-y-1.5 px-1">
              <span id="preview-hero-badge" class="inline-block px-2.5 py-0.5 rounded-full bg-white text-brand-primary border border-orange-200 text-[9px] font-bold uppercase tracking-[0.1em]">Supermarket Online • Pengiriman Instan 60 Menit</span>
              <h4 id="preview-hero-title" class="font-display text-sm font-extrabold text-brand-roast leading-snug">Kebutuhan Harian &amp; Sembako Segar, Langsung ke Pintu Rumah.</h4>
              <p id="preview-hero-desc" class="text-[11px] text-brand-muted line-clamp-2 leading-[1.6]">Belanja beras pulen pilihan, minyak goreng, susu segar dingin, makanan ringan, hingga perlengkapan rumah tangga.</p>
              <div class="flex flex-wrap items-center gap-2 pt-1.5">
                <span id="preview-hero-cta1" class="px-3 py-1.5 rounded-full bg-gradient-to-r from-[#EA580C] to-[#C2410C] text-white text-[10px] font-bold">Mulai Belanja Sekarang</span>
                <span id="preview-hero-cta2" class="px-3 py-1.5 rounded-full bg-white text-brand-roast border border-orange-200 text-[10px] font-semibold">Promo Flash Deal</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 pt-2 border-t border-orange-100">
        <button type="button" onclick="saveHeroAndNavbarSettings()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#C2410C] hover:to-[#9A3412] text-white text-xs font-bold shadow-warm-sm transition active:scale-[0.98] text-center">Simpan &amp; Terbitkan Hero + Navbar</button>
        <button type="button" onclick="resetDefaultHeroAndNavbar()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-orange-50 text-brand-roast border border-orange-200 text-xs font-semibold transition text-center">Reset Bawaan</button>
      </div>
    </section>

    <!-- Kelola Banner Promo Utama Pembeli (1 Kolom Mobile, 2 Kolom Tablet md, 3 Kolom Desktop lg) -->
    <section id="promo-banners-manager" class="glass-card rounded-3xl p-5 sm:p-6 border border-orange-100 shadow-warm-sm space-y-5 scroll-mt-28">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-orange-100 pb-4">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 !text-[10px]">Promo Unggulan Halaman Utama</span>
          <h2 class="font-display text-lg sm:text-xl lg:text-[1.45rem] font-extrabold text-brand-roast leading-tight">Kelola Banner Promo Utama Pembeli</h2>
          <p class="text-xs text-brand-muted mt-1 leading-[1.6]">Edit teks, lencana promo, kategori filter tujuan, dan foto visual untuk Diskon, Potongan Harga, serta Beli 1 Gratis 1.</p>
        </div>
        <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-bold">3 Kartu Promo Aktif</span>
      </div>

      <div id="seller-promo-banners-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5"></div>

      <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 pt-2 border-t border-orange-100">
        <button type="button" onclick="savePromoBanners()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#C2410C] hover:to-[#9A3412] text-white text-xs font-bold shadow-warm-sm transition active:scale-[0.98] text-center">Simpan Perubahan Banner Promo</button>
        <button type="button" onclick="resetDefaultPromoBanners()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-orange-50 text-brand-roast border border-orange-200 text-xs font-semibold transition text-center">Reset Banner Bawaan</button>
      </div>
    </section>

    <!-- Product Catalog Manager -->
    <section id="catalog-manager" class="glass-card rounded-3xl p-5 sm:p-6 border border-orange-100 shadow-warm-sm space-y-4 scroll-mt-28">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-orange-100 pb-4">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 !text-[10px]">Sinkronisasi Produk</span>
          <h2 class="font-display text-lg sm:text-xl lg:text-[1.45rem] font-extrabold text-brand-roast leading-tight">Katalog Produk Toko</h2>
          <p class="text-xs text-brand-muted mt-1">Perubahan produk langsung memperbarui tampilan di halaman Pembeli.</p>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <input id="seller-product-search" oninput="renderSellerDashboard()" type="search" placeholder="Cari produk..." class="flex-1 sm:w-48 lg:w-56 rounded-full border-orange-200 text-xs font-medium py-2 px-4">
          <button type="button" onclick="openProductModal()" class="px-4 py-2 rounded-full bg-gradient-to-r from-[#EA580C] to-[#C2410C] text-white text-xs font-bold shadow-warm-sm whitespace-nowrap flex-shrink-0">+ Produk Baru</button>
        </div>
      </div>

      <div id="low-stock-alert" class="hidden rounded-2xl border border-rose-200 bg-gradient-to-r from-rose-50 to-orange-50 p-4 space-y-3">
        <div>
          <span class="eyebrow-label text-rose-700 !text-[10px]">Perlu Perhatian</span>
          <h3 class="text-sm font-extrabold text-brand-roast">Stok Produk Menipis</h3>
          <p class="text-[11px] text-brand-muted">Produk dengan stok 5 atau kurang. Tambah stok cepat agar tetap tersedia untuk pembeli.</p>
        </div>
        <div id="low-stock-alert-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2"></div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs min-w-[600px]">
          <thead>
            <tr class="border-b border-orange-100 text-[10.5px] font-bold uppercase tracking-[0.1em] text-brand-muted bg-brand-canvas/60">
              <th class="py-3 px-3 rounded-tl-xl">Produk</th>
              <th class="py-3 px-3">Kategori</th>
              <th class="py-3 px-3">Harga Jual</th>
              <th class="py-3 px-3">Promo</th>
              <th class="py-3 px-3 text-right rounded-tr-xl">Aksi</th>
            </tr>
          </thead>
          <tbody id="seller-products-tbody" class="divide-y divide-orange-100"></tbody>
        </table>
      </div>
    </section>

    <!-- Incoming Orders Manager -->
    <section id="orders-manager" class="glass-card rounded-3xl p-5 sm:p-6 border border-orange-100 shadow-warm-sm space-y-4 scroll-mt-28">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-orange-100 pb-4">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 !text-[10px]">Pesanan Real-Time</span>
          <h2 class="font-display text-lg sm:text-xl lg:text-[1.45rem] font-extrabold text-brand-roast leading-tight">Daftar Pesanan Masuk Pembeli</h2>
        </div>
      </div>
      <div id="seller-orders-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
    </section>

  </main>

  <!-- Modal Tambah / Edit Produk -->
  <div id="product-modal" class="fixed inset-0 bg-brand-roast/60 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-orange-100 space-y-4 relative max-h-[90vh] overflow-y-auto">
      <button type="button" onclick="closeProductModal()" class="absolute top-4 right-4 p-2 rounded-full hover:bg-orange-50 text-brand-muted">✕</button>
      <h3 id="product-modal-title" class="font-display text-xl font-extrabold text-brand-roast">Tambah Produk Baru</h3>

      <form onsubmit="saveProductForm(event)" class="space-y-3.5 text-xs">
        <input type="hidden" id="prod-id" value="">
        <div>
          <label class="block font-semibold text-brand-roast mb-1">Nama Produk</label>
          <input id="prod-name" type="text" required placeholder="Contoh: Beras Putih Pulen 5kg" class="w-full rounded-xl border-orange-200 font-medium py-2 px-3">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-brand-roast mb-1">Kategori</label>
            <select id="prod-category" class="w-full rounded-xl border-orange-200 font-medium py-2 px-3">
              <option value="Sembako">Sembako</option>
              <option value="Snack">Snack</option>
              <option value="Bumbu">Bumbu</option>
              <option value="Minuman">Minuman</option>
              <option value="Sarapan">Sarapan</option>
              <option value="Perawatan">Perawatan</option>
              <option value="Rumah">Rumah</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold text-brand-roast mb-1">Berat / Kemasan</label>
            <input id="prod-weight" type="text" required value="1 kg" class="w-full rounded-xl border-orange-200 font-medium py-2 px-3 price-tabular">
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-brand-roast mb-1">Harga Jual (Rp)</label>
            <input id="prod-price" type="number" required min="500" class="w-full rounded-xl border-orange-200 py-2 px-3 font-extrabold price-tabular">
          </div>
          <div>
            <label class="block font-semibold text-brand-roast mb-1">Harga Coret (Rp)</label>
            <input id="prod-old-price" type="number" min="0" class="w-full rounded-xl border-orange-200 font-medium py-2 px-3 price-tabular">
          </div>
        </div>
        <div>
          <label class="block font-semibold text-brand-roast mb-1">URL Gambar Produk</label>
          <input id="prod-img-url" type="url" required value="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=950&q=90" class="w-full rounded-xl border-orange-200 font-medium py-2 px-3">
        </div>

        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="closeProductModal()" class="px-4 py-2.5 rounded-xl bg-stone-100 text-brand-roast font-semibold">Batal</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#EA580C] to-[#C2410C] text-white font-bold shadow-warm-sm">Simpan Produk</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Seller Auth Modal -->
  <div id="seller-auth-modal" class="fixed inset-0 bg-brand-roast/60 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] max-w-md w-full p-6 sm:p-8 shadow-2xl border border-orange-100 space-y-5 relative max-h-[92vh] overflow-y-auto">
      <button type="button" onclick="closeSellerAuthModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full hover:bg-orange-50 text-brand-muted flex items-center justify-center">✕</button>
      <div class="text-center space-y-1.5">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/70 text-brand-primary text-[10px] font-bold uppercase tracking-[0.12em]">Portal Mitra Penjual</span>
        <h3 class="font-display text-2xl font-extrabold text-brand-roast">Masuk Seller Center</h3>
        <p class="text-xs text-brand-muted">Kelola katalog, promo &amp; pesanan toko secara real-time</p>
      </div>

      <div id="seller-google-btn" class="min-h-[44px] flex justify-center"></div>

      <div class="relative flex items-center py-0.5">
        <div class="flex-grow border-t border-stone-200"></div>
        <span class="flex-shrink mx-3 text-[11px] font-medium text-stone-400">atau gunakan email toko</span>
        <div class="flex-grow border-t border-stone-200"></div>
      </div>

      <form onsubmit="handleSellerEmailLogin(event)" class="space-y-3.5 text-xs">
        <div>
          <label class="block font-semibold text-brand-roast mb-1">Email Mitra Penjual</label>
          <input id="seller-login-email" type="email" required value="admin.cilandak@loumart.id" class="w-full rounded-xl border-orange-200 font-medium py-2.5 px-3.5">
        </div>
        <div>
          <label class="block font-semibold text-brand-roast mb-1">Kata Sandi</label>
          <input id="seller-login-password" type="password" required value="123456" class="w-full rounded-xl border-orange-200 font-medium py-2.5 px-3.5">
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#C2410C] hover:to-[#9A3412] text-white font-bold text-xs py-3.5 rounded-2xl shadow-warm-sm transition">
          Masuk ke Dashboard Penjual
        </button>
      </form>
    </div>
  </div>

  <!-- Toast Container -->
  <div id="seller-toast-container" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 space-y-2 pointer-events-none max-w-[calc(100vw-2rem)]"></div>
  <script src="/js/format.js"></script>
  <script src="/js/api.js"></script>
  <script src="/js/seller.js"></script>
</body>
</html>
