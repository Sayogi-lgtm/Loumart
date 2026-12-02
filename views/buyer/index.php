<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LouMart — Minimarket &amp; Kebutuhan Harian Segar</title>
  <!-- Google Fonts: Plus Jakarta Sans (Full Range 400 - 800 + Italic) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <link rel="stylesheet" href="/css/app.css">
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-orange-100 selection:text-brand-roast relative overflow-x-hidden">

  <!-- Decorative Full-Page Subtle Ambient Layer -->
  <div aria-hidden="true" class="fixed inset-0 pointer-events-none -z-10 overflow-hidden bg-aesthetic-pattern">
    <div class="absolute -top-28 -left-24 w-[28rem] sm:w-[32rem] h-[28rem] sm:h-[32rem] rounded-full bg-gradient-to-br from-orange-200/20 via-amber-100/20 to-transparent blur-3xl"></div>
    <div class="absolute top-1/3 -right-32 w-[28rem] sm:w-[34rem] h-[28rem] sm:h-[34rem] rounded-full bg-gradient-to-bl from-rose-100/25 via-orange-100/20 to-transparent blur-3xl"></div>
    <div class="absolute -bottom-32 left-1/4 w-[28rem] sm:w-[32rem] h-[28rem] sm:h-[32rem] rounded-full bg-gradient-to-tr from-amber-100/25 via-orange-50/20 to-transparent blur-3xl"></div>
  </div>

  <!-- Top Announcement Bar (Responsif Mobile, Tablet & Desktop) -->
  <aside class="bg-gradient-to-r from-[#FFF9F2] via-[#FFF1E2] to-[#FFE8D1] text-[#4A2E1D] text-xs font-medium py-2 sm:py-2.5 px-3.5 sm:px-6 border-b border-orange-200/50">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-1.5 sm:gap-2">
      <div class="flex flex-wrap items-center justify-center md:justify-start gap-1.5 sm:gap-2.5 text-center md:text-left leading-snug">
        <span id="nav-promo-badge" class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-white text-brand-primary border border-orange-200/70 text-[10px] font-bold uppercase tracking-[0.12em] shadow-2xs flex-shrink-0">Gratis Ongkir</span>
        <span class="text-[#5C3D2B] text-[11.5px] sm:text-xs tracking-[-0.005em]">
          <span id="nav-promo-text">Belanja harian minimal Rp100.000 • Kode Voucher:</span>
          <strong id="nav-promo-voucher" class="text-brand-primary font-extrabold tracking-[0.04em] underline decoration-orange-300 underline-offset-2 ml-0.5">LOUMARTHEMAT</strong>
        </span>
      </div>
      <div class="flex items-center justify-center gap-3 sm:gap-4 text-[11px] sm:text-xs text-[#6B4A37]">
        <button type="button" onclick="copyVoucherCode()" class="hover:text-brand-primary transition flex items-center gap-1.5 font-semibold tracking-[-0.005em] py-0.5">
          <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-brand-primary lm-icon" viewBox="0 0 24 24" fill="none"><path d="M4 8.5C4 7.1 5.1 6 6.5 6H17.5C18.9 6 20 7.1 20 8.5V10.2C19 10.5 18.3 11.4 18.3 12.5C18.3 13.6 19 14.5 20 14.8V16.5C20 17.9 18.9 19 17.5 19H6.5C5.1 19 4 17.9 4 16.5V14.8C5 14.5 5.7 13.6 5.7 12.5C5.7 11.4 5 10.5 4 10.2V8.5Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.8"/><path d="M10 9.5L14 15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="9.8" cy="15.2" r="1" fill="currentColor"/><circle cx="14.2" cy="9.8" r="1" fill="currentColor"/></svg>
          <span id="nav-promo-cta">Salin Voucher 10%</span>
        </button>
        <span class="h-3.5 w-px bg-orange-300/60"></span>
        <a href="#lacak-pesanan-section" class="hover:text-brand-primary transition font-semibold tracking-[-0.005em] py-0.5">Lacak Pesanan</a>
      </div>
    </div>
  </aside>

  <!-- Main Header (Konsisten di Mobile, Tablet & Desktop) -->
  <header class="bg-white/90 backdrop-blur-2xl border-b border-stone-200/70 sticky top-0 z-40 shadow-[0_8px_30px_-12px_rgba(45,26,16,0.06)]">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-3 sm:py-3.5">
      <div class="flex items-center justify-between gap-2.5 sm:gap-4 lg:gap-6">
        <!-- Brand Logo -->
        <a href="#beranda" class="flex items-center gap-2.5 sm:gap-3 group flex-shrink-0">
          <div class="h-10 w-10 sm:h-11 sm:w-11 rounded-2xl bg-gradient-to-br from-[#FB923C] via-[#EA580C] to-[#C2410C] text-white flex items-center justify-center shadow-[0_8px_18px_-4px_rgba(234,88,12,0.35)] ring-2 sm:ring-4 ring-orange-50 group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 28 28" fill="none">
              <path d="M5.5 10.5C5.5 8.8 6.8 7.5 8.5 7.5H19.5C21.2 7.5 22.5 8.8 22.5 10.5L21.3 20.5C21.1 22.2 19.7 23.5 18 23.5H10C8.3 23.5 6.9 22.2 6.7 20.5L5.5 10.5Z" fill="#FFF7ED" fill-opacity="0.22" stroke="white" stroke-width="2"/>
              <path d="M10.5 7.5V6.2C10.5 4.4 12 3 14 3C16 3 17.5 4.4 17.5 6.2V7.5" stroke="#FEF3C7" stroke-width="2" stroke-linecap="round"/>
              <path d="M10.5 12V17.5H15.5" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              <circle cx="18.2" cy="17.2" r="1.6" fill="#FDE68A"/>
            </svg>
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <span class="text-[1.25rem] sm:text-[1.45rem] font-extrabold tracking-[-0.04em] leading-none text-brand-primary">Lou<span class="text-[#2D1A10]">Mart</span></span>
              <span class="px-1.5 sm:px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[8.5px] sm:text-[9px] font-bold uppercase tracking-[0.12em]">Fresh</span>
            </div>
            <p class="hidden sm:block text-[10px] tracking-[0.15em] font-semibold text-[#8A7163] uppercase mt-1">Minimarket Online Keluarga</p>
          </div>
        </a>

        <!-- Global Search Bar (Tablet md+ & Desktop) -->
        <div class="flex-1 max-w-xl hidden md:block">
          <form onsubmit="handleSearch(event)" class="relative flex items-center">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-orange-400">
              <svg class="w-4 h-4 lm-icon" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </div>
            <input id="desktop-search-input" oninput="filterProductsBySearch(this.value)" type="search" placeholder="Cari beras pulen, minyak goreng, susu segar..." class="w-full pl-11 pr-20 lg:pr-24 py-2.5 bg-[#FAF6F1] text-[13px] lg:text-[13.5px] font-medium text-[#2D1A10] placeholder:text-[#9A8476] placeholder:font-normal border border-stone-200/90 rounded-full focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-100 focus:border-brand-primary/60 transition">
            <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 lg:px-5 bg-gradient-to-r from-[#F97316] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white text-xs font-bold tracking-[-0.01em] rounded-full shadow-2xs transition active:scale-[0.98]">
              Cari
            </button>
          </form>
        </div>

        <!-- Right Controls (Tersusun Rapi di Semua Lebar Layar) -->
        <div class="flex items-center gap-2 sm:gap-2.5 lg:gap-3">
          <!-- Location Selector (Desktop xl+) -->
          <button type="button" onclick="showToast('Lokasi pengiriman aktif: Jakarta Selatan, 12730', 'info')" class="hidden xl:flex items-center gap-2.5 text-left group px-3.5 py-1.5 rounded-full bg-[#FAF6F1] hover:bg-orange-50/80 border border-stone-200/80 transition">
            <div class="w-8 h-8 rounded-full bg-white border border-orange-100 flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition shadow-2xs">
              <svg class="w-4 h-4 lm-icon" viewBox="0 0 24 24" fill="none"><path d="M12 21C12 21 18.5 15.2 18.5 9.8C18.5 6.1 15.6 3.2 12 3.2C8.4 3.2 5.5 6.1 5.5 9.8C5.5 15.2 12 21 12 21Z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.9"/><circle cx="12" cy="9.8" r="2.4" fill="currentColor"/></svg>
            </div>
            <div class="text-xs">
              <span class="text-[#8C7365] block text-[10px] font-medium tracking-[0.02em]">Dikirim Ke</span>
              <span class="font-bold text-[#2D1A10] tracking-[-0.01em] group-hover:text-brand-primary transition flex items-center gap-1">
                Jakarta Selatan, 12730 <svg class="w-3.5 h-3.5 lm-icon" viewBox="0 0 20 20" fill="none"><path d="M5.5 7.75L10 12.25L14.5 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </div>
          </button>

          <!-- Buyer Account Button -->
          <div id="buyer-account-wrapper" class="relative">
            <button type="button" onclick="handleAccountButtonClick(event)" class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full border border-stone-200/90 bg-white hover:border-brand-primary/40 hover:bg-[#FFF9F2] text-[11.5px] sm:text-xs font-semibold tracking-[-0.01em] text-[#2D1A10] transition shadow-2xs active:scale-[0.98]">
              <span id="buyer-header-avatar" class="w-5 h-5 rounded-full bg-orange-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24">
                  <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.6l3.1-3.1C17.3 1.7 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/>
                  <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/>
                  <path fill="#FBBC05" d="M5.3 14.8c-.2-.8-.4-1.6-.4-2.5s.2-1.7.4-2.5L1.6 7C.6 9 0 11.4 0 12.3s.6 3.3 1.6 5.3l3.7-2.8z"/>
                  <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 21.1 7.4 24 12 24z"/>
                </svg>
              </span>
              <span id="auth-header-label" class="max-w-[82px] sm:max-w-none truncate">Masuk</span>
            </button>

            <div id="account-dropdown" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-3xl shadow-warm-lg border border-stone-200/80 p-3 z-50 space-y-2">
              <div class="px-2.5 py-2 border-b border-orange-100 flex items-center gap-2.5">
                <div id="dropdown-user-avatar" class="w-9 h-9 rounded-full bg-gradient-to-br from-orange-400 to-brand-primary text-white font-extrabold text-xs flex items-center justify-center flex-shrink-0">BS</div>
                <div class="min-w-0">
                  <p id="dropdown-user-name" class="text-xs font-extrabold text-[#2D1A10] tracking-[-0.01em] truncate">Budi Santoso</p>
                  <p id="dropdown-user-meta" class="text-[10.5px] text-[#7C6354] truncate">budi@gmail.com</p>
                  <span id="dropdown-user-badge" class="inline-block mt-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[9.5px] font-bold">✓ Terhubung Google</span>
                </div>
              </div>
              <a href="#lacak-pesanan-section" onclick="document.getElementById('account-dropdown').classList.add('hidden')" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-[#2D1A10] hover:bg-orange-50 flex items-center gap-2 transition">
                <span>Lacak Pesanan Saya</span>
              </a>
              <button type="button" onclick="openMyOrdersModal()" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-brand-primary hover:bg-orange-50 flex items-center gap-2 transition">
                <span>Pesanan Saya</span>
              </button>
              <button type="button" onclick="openBuyerAuthModal()" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-brand-primary hover:bg-orange-50 flex items-center gap-2 transition">
                <span>Ganti Akun Pembeli / Google</span>
              </button>
              <button type="button" onclick="logoutUser()" class="w-full text-left px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2 transition">
                <span>Keluar Akun</span>
              </button>
            </div>
          </div>

          <!-- Cart Trigger -->
          <button type="button" onclick="toggleCartDrawer()" aria-label="Buka Keranjang Belanja" class="flex items-center gap-2 sm:gap-2.5 bg-gradient-to-r from-[#FFF5EA] to-[#FFEAD4] hover:from-[#EA580C] hover:to-[#C2410C] text-[#2D1A10] hover:text-white border border-orange-200/80 hover:border-brand-primary px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-full shadow-2xs transition-all duration-200 active:scale-[0.98] group">
            <div class="relative">
              <svg class="w-4 h-4 text-brand-primary group-hover:text-white transition-colors lm-icon" viewBox="0 0 24 24" fill="none"><path d="M3.5 5H6.2L8.1 14.5C8.3 15.4 9.1 16 10 16H17.8C18.7 16 19.5 15.4 19.7 14.5L21 8H7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="19.5" r="1.5" fill="currentColor"/><circle cx="17.5" cy="19.5" r="1.5" fill="currentColor"/></svg>
              <span id="cart-count-badge" class="absolute -top-2 -right-2 bg-brand-primary group-hover:bg-amber-300 text-white group-hover:text-[#2D1A10] text-[10px] font-extrabold w-4 h-4 rounded-full flex items-center justify-center shadow-2xs transition-colors price-tabular">3</span>
            </div>
            <span id="header-cart-total" class="text-xs font-extrabold hidden sm:inline price-tabular">Rp130.500</span>
          </button>
        </div>
      </div>

      <!-- Sub-Navigation Strip (Responsif: Scroll Horizontal di Mobile & Tablet, Flex Penuh di Desktop) -->
      <nav aria-label="Navigasi Cepat" class="flex items-center justify-between pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-stone-100 text-[12px] sm:text-[12.5px] gap-3">
        <div class="flex items-center gap-1.5 font-medium text-[#5C4436] tracking-[-0.008em] overflow-x-auto no-scrollbar py-0.5 w-full lg:w-auto">
          <a href="#kategori-section" class="px-3.5 py-1.5 rounded-full bg-[#FFF7ED] text-brand-primary font-bold border border-orange-200/60 hover:bg-orange-100/70 transition flex items-center gap-1.5 whitespace-nowrap flex-shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-primary"></span> Semua Kategori
          </a>
          <a href="#featured-products" onclick="selectCategory('Sembako')" class="px-3.5 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition whitespace-nowrap flex-shrink-0">Sembako &amp; Dapur</a>
          <a href="#featured-products" onclick="selectCategory('Snack')" class="px-3.5 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition whitespace-nowrap flex-shrink-0">Makanan &amp; Camilan</a>
          <a href="#featured-products" onclick="selectCategory('Minuman')" class="px-3.5 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition whitespace-nowrap flex-shrink-0">Minuman Segar</a>
          <a href="#featured-products" onclick="selectCategory('Rumah')" class="px-3.5 py-1.5 rounded-full hover:bg-[#FFF7ED] hover:text-brand-primary transition whitespace-nowrap flex-shrink-0">Produk Rumah Tangga</a>
          <a href="#paket-hemat" class="px-3.5 py-1.5 rounded-full text-brand-primary font-bold hover:bg-[#FFF7ED] transition whitespace-nowrap flex-shrink-0">Paket Hemat Mingguan</a>
        </div>
        <div class="hidden lg:flex items-center gap-2 text-[11px] font-semibold tracking-[-0.005em] text-emerald-700 bg-emerald-50/80 border border-emerald-200/60 px-3.5 py-1 rounded-full flex-shrink-0">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
          <span>LouMart Cilandak • Buka 06.00 – 23.00</span>
        </div>
      </nav>

      <!-- Mobile Search Bar (Hanya Mobile <768px) -->
      <div class="mt-2.5 md:hidden">
        <form onsubmit="handleSearch(event)" class="relative flex items-center">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-orange-400">
            <svg class="w-4 h-4 lm-icon" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16L20.5 20.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
          </div>
          <input id="mobile-search-input" oninput="filterProductsBySearch(this.value)" type="search" placeholder="Cari beras, camilan, susu segar, bumbu..." class="w-full pl-10 pr-4 py-2.5 bg-[#FAF6F1] text-xs font-medium text-[#2D1A10] border border-stone-200/90 rounded-full focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-200">
        </form>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main id="beranda" class="flex-grow space-y-12 sm:space-y-14 lg:space-y-16 pb-24">

    <!-- Hero Banner Section (Skala Tipografi & Grid Seimbang di Mobile, Tablet & Desktop) -->
    <section class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 pt-4 sm:pt-6">
      <div class="relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-gradient-to-br from-[#FFFDF9] via-[#FFF6EC] to-[#FDEBD6] border border-orange-200/60 shadow-[0_24px_60px_-16px_rgba(194,65,12,0.10)] p-5 sm:p-8 md:p-10 lg:p-14">
        <div class="absolute -right-24 -top-24 w-72 sm:w-96 h-72 sm:h-96 rounded-full bg-orange-200/25 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-24 w-64 sm:w-80 h-64 sm:h-80 rounded-full bg-amber-100/40 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-7 md:gap-9 lg:gap-12 items-center">
          <div class="lg:col-span-7 space-y-4 sm:space-y-6">
            <div class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-md border border-orange-200/70 px-3.5 sm:px-4 py-1.5 rounded-full shadow-2xs max-w-full">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping flex-shrink-0"></span>
              <span id="hero-badge-text" class="eyebrow-label text-brand-primary !text-[9.5px] sm:!text-[10.5px] truncate">Supermarket Online • Pengiriman Instan 60 Menit</span>
            </div>

            <h1 id="hero-main-title" class="font-display-tight text-[1.75rem] sm:text-[2.45rem] md:text-[2.75rem] lg:text-[3.3rem] font-extrabold text-brand-roast">
              Kebutuhan Harian &amp; Sembako Segar, Langsung ke Pintu Rumah.
            </h1>

            <p id="hero-main-desc" class="text-[14px] sm:text-[15.5px] lg:text-[16px] text-brand-muted max-w-2xl leading-[1.7] sm:leading-[1.75] font-normal tracking-[-0.005em]">
              Belanja beras pulen pilihan, minyak goreng, susu segar dingin, makanan ringan, hingga perlengkapan rumah tangga dengan kualitas terkurasi dan harga hemat setiap hari.
            </p>

            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 sm:gap-3.5 pt-1">
              <a href="#featured-products" class="justify-center bg-gradient-to-r from-[#F97316] via-[#EA580C] to-[#C2410C] hover:from-[#EA580C] hover:to-[#9A3412] text-white font-bold text-[13.5px] tracking-[-0.01em] px-6 sm:px-7 py-3.5 rounded-full shadow-[0_12px_24px_-6px_rgba(234,88,12,0.35)] transition active:scale-[0.98] flex items-center gap-2">
                <span id="hero-cta-primary-text">Mulai Belanja Sekarang</span>
                <svg class="w-4 h-4 lm-icon" viewBox="0 0 20 20" fill="none"><path d="M6 14L14 6M14 6H7.5M14 6V12.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
              <a href="#flash-deal-section" class="justify-center bg-white/95 hover:bg-white text-brand-roast font-semibold text-[13.5px] tracking-[-0.01em] px-6 py-3.5 rounded-full border border-stone-200/90 hover:border-brand-primary/40 transition active:scale-[0.98] flex items-center gap-2 shadow-2xs">
                <svg class="w-4 h-4 text-brand-primary lm-icon" viewBox="0 0 24 24" fill="none"><path d="M13.2 2.8L5.5 13.5H12L10.8 21.2L18.5 10.5H12L13.2 2.8Z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
                <span id="hero-cta-secondary-text">Promo Flash Deal</span>
              </a>
            </div>

            <div class="grid grid-cols-3 gap-2.5 sm:gap-3 pt-3 sm:pt-4 border-t border-orange-200/50 max-w-xl">
              <div class="bg-white/85 backdrop-blur-md rounded-2xl px-3 sm:px-4 py-2.5 sm:py-3 border border-white shadow-2xs">
                <span class="block text-[13px] sm:text-[16px] font-extrabold tracking-[-0.02em] text-brand-roast price-tabular">60 Menit</span>
                <span class="block text-[10.5px] sm:text-[11px] font-medium text-brand-muted mt-0.5">Tiba di Rumah</span>
              </div>
              <div class="bg-white/85 backdrop-blur-md rounded-2xl px-3 sm:px-4 py-2.5 sm:py-3 border border-white shadow-2xs">
                <span class="block text-[13px] sm:text-[16px] font-extrabold tracking-[-0.02em] text-brand-primary price-tabular">500+ SKU</span>
                <span class="block text-[10.5px] sm:text-[11px] font-medium text-brand-muted mt-0.5">Produk Segar</span>
              </div>
              <div class="bg-white/85 backdrop-blur-md rounded-2xl px-3 sm:px-4 py-2.5 sm:py-3 border border-white shadow-2xs">
                <span class="block text-[13px] sm:text-[16px] font-extrabold tracking-[-0.02em] text-emerald-700 price-tabular">100% Segar</span>
                <span class="block text-[10.5px] sm:text-[11px] font-medium text-brand-muted mt-0.5">Garansi Retur</span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div class="relative w-full max-w-lg lg:max-w-md rounded-[2rem] sm:rounded-[2.25rem] overflow-hidden bg-white/95 p-2.5 sm:p-3.5 border border-white shadow-[0_24px_50px_-12px_rgba(45,26,16,0.14)]">
              <img id="hero-main-image" src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=950&q=90" alt="Belanja Sayur & Sembako Segar LouMart" class="w-full h-60 sm:h-72 md:h-80 lg:h-[23rem] object-cover rounded-[1.5rem] sm:rounded-[1.7rem] brightness-[1.02] contrast-[1.02] saturate-[1.04] hover:scale-105 transition duration-700" onerror="this.src='https://placehold.co/800x700/FFEDD5/C2410C?text=Paket+Snack+%26+Sembako'">
              <div class="absolute inset-2.5 sm:inset-3.5 rounded-[1.5rem] sm:rounded-[1.7rem] bg-gradient-to-t from-brand-roast/50 via-transparent to-transparent pointer-events-none"></div>
              <div class="absolute top-5 sm:top-6 right-5 sm:right-6 bg-white/95 backdrop-blur-md text-brand-roast px-3 sm:px-3.5 py-1.5 rounded-full text-[10.5px] sm:text-[11px] font-bold tracking-[-0.01em] shadow-sm border border-orange-100/80 flex items-center gap-1.5">
                <span class="text-amber-500">★</span> <span class="price-tabular font-extrabold">4.9</span> Rating Pelanggan
              </div>
              <div class="absolute bottom-5 sm:bottom-6 left-5 sm:left-6 right-5 sm:right-6 bg-white/95 backdrop-blur-md text-brand-roast px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-2xl text-[11px] sm:text-xs font-bold flex items-center justify-between gap-2 shadow-lg border border-orange-100/80">
                <span class="flex items-center gap-2 min-w-0 tracking-[-0.01em]"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping flex-shrink-0"></span> <span id="hero-caption-text" class="truncate">Sembako &amp; Kebutuhan Harian</span></span>
                <span id="hero-price-tag-text" class="text-brand-primary font-extrabold flex-shrink-0 bg-orange-50 px-2.5 py-0.5 rounded-full price-tabular">Mulai Rp11.500</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Category Row (Grid Responsif 2 Kolom Mobile -> 4 Kolom Tablet -> 8 Kolom Desktop) -->
    <section id="kategori-section" class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 scroll-mt-24">
      <div class="flex items-end justify-between mb-5 sm:mb-6 gap-3">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 sm:mb-1.5">Belanja Praktis</span>
          <h2 class="font-display text-xl sm:text-2xl lg:text-[1.875rem] font-extrabold text-brand-roast leading-[1.2]">Jelajahi Kategori Pilihan</h2>
        </div>
        <button type="button" onclick="selectCategory('Semua')" class="text-xs font-bold tracking-[-0.01em] text-brand-primary hover:underline flex items-center gap-1 flex-shrink-0">
          Semua Kategori <svg class="w-3.5 h-3.5 lm-icon" viewBox="0 0 20 20" fill="none"><path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 sm:gap-3.5">
        <button type="button" onclick="selectCategory('Snack')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-orange-100/90 to-amber-50 text-orange-600 ring-1 ring-orange-200/50 group-hover:from-orange-500 group-hover:to-brand-primary group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M6.5 4.5H17.5L16.3 19.5H7.7L6.5 4.5Z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M6.2 7.5C8 8.5 10 8.5 12 7.5C14 6.5 16 6.5 17.8 7.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="13.5" r="2.2" fill="currentColor" fill-opacity="0.45"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Snack &amp; Camilan</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">140+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Bumbu')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-amber-100/90 to-orange-50 text-amber-700 ring-1 ring-amber-200/50 group-hover:from-amber-500 group-hover:to-orange-600 group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M5 13C5 17.2 8.1 20 12 20C15.9 20 19 17.2 19 13H5Z" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 4.5C12.8 6 12.8 7.5 12 9M15.5 5.5C16.1 6.7 16.1 7.8 15.5 9M8.5 5.5C9.1 6.7 9.1 7.8 8.5 9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Bumbu &amp; Dapur</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">95+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Sembako')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-orange-100/90 to-rose-50 text-brand-primary ring-1 ring-orange-200/50 group-hover:from-brand-primary group-hover:to-brand-dark group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M6.5 8.5C6.5 7.4 7.4 6.5 8.5 6.5H15.5C16.6 6.5 17.5 7.4 17.5 8.5L18.5 18.5C18.6 19.6 17.7 20.5 16.6 20.5H7.4C6.3 20.5 5.4 19.6 5.5 18.5L6.5 8.5Z" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8"/><path d="M9.5 6.5L8.5 4M14.5 6.5L15.5 4M9.5 13.5C10.8 12.2 13.2 12.2 14.5 13.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Bahan Pokok</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">110+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Sarapan')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-yellow-100/90 to-amber-50 text-amber-800 ring-1 ring-yellow-200/50 group-hover:from-amber-600 group-hover:to-amber-800 group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M5.5 11.5C4.4 10.6 4.4 8.6 5.8 7.6C8.8 5.5 15.2 5.5 18.2 7.6C19.6 8.6 19.6 10.6 18.5 11.5V17.5C18.5 18.6 17.6 19.5 16.5 19.5H7.5C6.4 19.5 5.5 18.6 5.5 17.5V11.5Z" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8"/><path d="M9.5 11V14.5M14.5 11V14.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Roti &amp; Sarapan</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">45+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Minuman')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-sky-100/90 to-cyan-50 text-sky-700 ring-1 ring-sky-200/50 group-hover:from-sky-500 group-hover:to-blue-600 group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M9.5 3.5H14.5V6L16.5 8.8V19C16.5 20.1 15.6 21 14.5 21H9.5C8.4 21 7.5 20.1 7.5 19V8.8L9.5 6V3.5Z" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7.5 13H16.5" stroke="currentColor" stroke-width="1.7"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Minuman Segar</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">80+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Perawatan')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-rose-100/90 to-pink-50 text-rose-600 ring-1 ring-rose-200/50 group-hover:from-rose-500 group-hover:to-pink-600 group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><rect x="8" y="8.5" width="8" height="12" rx="2.5" fill="currentColor" fill-opacity="0.22" stroke="currentColor" stroke-width="1.8"/><path d="M12 8.5V5M9.5 5H14.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M12 12.2C12.9 13.4 13.5 14.2 13.5 15C13.5 15.8 12.8 16.5 12 16.5C11.2 16.5 10.5 15.8 10.5 15C10.5 14.2 11.1 13.4 12 12.2Z" fill="currentColor"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Perawatan Tubuh</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">64+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Rumah')" class="group glass-card rounded-3xl p-3.5 sm:p-4 border border-stone-200/70 hover:border-brand-primary/50 hover:-translate-y-1 soft-elevated soft-elevated-hover transition-all duration-300 text-center flex flex-col items-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-gradient-to-br from-purple-100/90 to-indigo-50 text-purple-700 ring-1 ring-purple-200/50 group-hover:from-purple-500 group-hover:to-indigo-600 group-hover:text-white transition mb-2 sm:mb-2.5">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M4.5 11L12 4.5L19.5 11V18.5C19.5 19.6 18.6 20.5 17.5 20.5H6.5C5.4 20.5 4.5 19.6 4.5 18.5V11Z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9.5 20.5V14.5H14.5V20.5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-bold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Kebutuhan Rumah</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5 price-tabular">55+ Produk</span>
        </button>

        <button type="button" onclick="selectCategory('Semua')" class="group bg-gradient-to-br from-[#FFF3E3] to-[#FFE7CC] rounded-3xl p-3.5 sm:p-4 border border-orange-200/80 hover:border-brand-primary hover:-translate-y-1 soft-elevated transition-all duration-300 text-center flex flex-col items-center justify-center">
          <div class="w-12 h-12 sm:w-13 sm:h-13 p-2.5 sm:p-3 rounded-2xl bg-white text-brand-primary ring-1 ring-orange-200/50 mb-2 sm:mb-2.5 shadow-2xs">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><rect x="4.5" y="4.5" width="6" height="6" rx="1.8" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="1.8"/><rect x="13.5" y="4.5" width="6" height="6" rx="1.8" stroke="currentColor" stroke-width="1.8"/><rect x="4.5" y="13.5" width="6" height="6" rx="1.8" stroke="currentColor" stroke-width="1.8"/><rect x="13.5" y="13.5" width="6" height="6" rx="1.8" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="1.8"/></svg>
          </div>
          <span class="text-[12px] sm:text-[12.5px] font-extrabold tracking-[-0.01em] text-brand-roast group-hover:text-brand-primary">Lihat Semua</span>
          <span class="text-[10px] sm:text-[10.5px] font-medium text-brand-muted mt-0.5">Katalog Lengkap</span>
        </button>
      </div>
    </section>

    <!-- Three Promo Banners (Grid Responsif: 1 Kolom Mobile, 2 Kolom Tablet md, 3 Kolom Desktop lg) -->
    <section class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
      <div id="promo-banners-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5"></div>
    </section>

    <!-- Featured Products Grid -->
    <section id="featured-products" class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-5 sm:space-y-6 scroll-mt-24">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 sm:mb-1.5">Pilihan Terlaris</span>
          <div class="flex flex-wrap items-center gap-2.5">
            <h2 class="font-display text-xl sm:text-2xl lg:text-[1.875rem] font-extrabold text-brand-roast leading-[1.2]">Produk Unggulan LouMart</h2>
            <span id="active-filter-tag" class="text-[11px] font-bold tracking-[0.02em] bg-orange-100/90 text-brand-primary px-3 py-1 rounded-full">Semua</span>
          </div>
        </div>

        <!-- Filter Pills + Sort (Responsif di Mobile & Tablet) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between lg:justify-end gap-2.5">
          <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
            <button type="button" onclick="selectCategory('Semua')" class="filter-pill px-4 py-2 rounded-full text-xs font-bold tracking-[-0.01em] bg-gradient-to-r from-[#F97316] to-[#EA580C] text-white shadow-2xs transition whitespace-nowrap flex-shrink-0" data-pill="Semua">Semua</button>
            <button type="button" onclick="selectCategory('Sembako')" class="filter-pill px-4 py-2 rounded-full text-xs font-semibold tracking-[-0.01em] bg-white text-[#2D1A10] border border-stone-200/90 hover:border-brand-primary/40 hover:bg-[#FFF7ED] transition whitespace-nowrap flex-shrink-0" data-pill="Sembako">Sembako</button>
            <button type="button" onclick="selectCategory('Snack')" class="filter-pill px-4 py-2 rounded-full text-xs font-semibold tracking-[-0.01em] bg-white text-[#2D1A10] border border-stone-200/90 hover:border-brand-primary/40 hover:bg-[#FFF7ED] transition whitespace-nowrap flex-shrink-0" data-pill="Snack">Snack</button>
            <button type="button" onclick="selectCategory('Bumbu')" class="filter-pill px-4 py-2 rounded-full text-xs font-semibold tracking-[-0.01em] bg-white text-[#2D1A10] border border-stone-200/90 hover:border-brand-primary/40 hover:bg-[#FFF7ED] transition whitespace-nowrap flex-shrink-0" data-pill="Bumbu">Bumbu</button>
            <button type="button" onclick="selectCategory('Minuman')" class="filter-pill px-4 py-2 rounded-full text-xs font-semibold tracking-[-0.01em] bg-white text-[#2D1A10] border border-stone-200/90 hover:border-brand-primary/40 hover:bg-[#FFF7ED] transition whitespace-nowrap flex-shrink-0" data-pill="Minuman">Minuman</button>
          </div>
          <select id="product-sort-select" onchange="renderProducts()" aria-label="Urutkan Produk" class="rounded-full border-stone-200/90 bg-white text-xs font-semibold tracking-[-0.01em] text-[#2D1A10] py-2 px-4 focus:ring-brand-primary focus:border-brand-primary self-start sm:self-auto">
            <option value="popular">Terlaris</option>
            <option value="price-asc">Harga Terendah</option>
            <option value="price-desc">Harga Tertinggi</option>
          </select>
        </div>
      </div>

      <div id="products-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5"></div>

      <div id="empty-search-state" class="hidden glass-card rounded-3xl border-2 border-dashed border-orange-200 p-8 sm:p-10 text-center space-y-3">
        <p class="text-sm font-bold text-brand-roast tracking-[-0.01em]">Produk tidak ditemukan</p>
        <p class="text-xs text-brand-muted">Coba kata kunci lain atau tampilkan kembali seluruh katalog produk LouMart.</p>
        <button type="button" onclick="resetFilters()" class="px-5 py-2.5 rounded-full bg-brand-primary text-white text-xs font-bold hover:bg-brand-dark transition">Reset Pencarian</button>
      </div>
    </section>

    <!-- Flash Deal & Top Ranking -->
    <section id="flash-deal-section" class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 scroll-mt-24">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
        <div class="lg:col-span-4 glass-card rounded-[2rem] p-5 sm:p-6 border border-stone-200/75 soft-elevated space-y-4">
          <div class="flex items-center justify-between">
            <h3 class="font-display text-[1.05rem] sm:text-[1.125rem] font-extrabold text-brand-roast">Paling Laris Minggu Ini</h3>
            <span class="text-[11px] font-bold tracking-[0.04em] text-brand-primary bg-orange-50 px-3 py-0.5 rounded-full border border-orange-100">Top 5</span>
          </div>
          <div id="top-ranking-list" class="divide-y divide-stone-100"></div>
        </div>

        <div class="lg:col-span-8 glass-card rounded-[2rem] p-5 sm:p-6 border border-orange-200/70 soft-elevated space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-stone-100 pb-4">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-br from-rose-50 to-orange-100 text-rose-600 ring-1 ring-rose-200/60 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none"><path d="M13.2 2.8L5.5 13.5H12L10.8 21.2L18.5 10.5H12L13.2 2.8Z" fill="currentColor" fill-opacity="0.28" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
              </div>
              <div>
                <h2 class="font-display text-lg sm:text-xl lg:text-[1.4rem] font-extrabold text-brand-roast leading-tight">Flash Deal Hari Ini</h2>
                <p class="text-xs text-brand-muted mt-0.5">Checkout sekarang sebelum kuota promo harian habis!</p>
              </div>
            </div>
            <div class="flex items-center gap-1.5 font-extrabold text-xs">
              <span class="text-brand-muted font-medium mr-1">Berakhir dalam:</span>
              <span id="flash-hours" class="bg-brand-roast text-white px-2.5 py-1.5 rounded-xl price-tabular">04</span>
              <span class="text-brand-roast">:</span>
              <span id="flash-minutes" class="bg-brand-roast text-white px-2.5 py-1.5 rounded-xl price-tabular">45</span>
              <span class="text-brand-roast">:</span>
              <span id="flash-seconds" class="bg-brand-primary text-white px-2.5 py-1.5 rounded-xl price-tabular">00</span>
            </div>
          </div>

          <div id="flash-deal-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-3.5"></div>
        </div>
      </div>
    </section>

    <!-- Paket Hemat Banner -->
    <section id="paket-hemat" class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-5 sm:space-y-6 scroll-mt-24">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1 sm:mb-1.5">Bundling Praktis 1-Klik</span>
          <h2 class="font-display text-xl sm:text-2xl lg:text-[1.875rem] font-extrabold text-brand-roast leading-[1.2]">Paket Hemat Camilan &amp; Bumbu Harian</h2>
        </div>
        <p class="text-xs font-medium text-brand-muted">Paket pilihan keluarga dengan harga jauh lebih hemat</p>
      </div>

      <div id="bundle-cards-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5"></div>

      <!-- Featured Family Sembako Banner -->
      <div class="rounded-[2rem] sm:rounded-[2.5rem] bg-gradient-to-br from-[#352014] via-[#2A180E] to-[#1E1008] text-white p-5 sm:p-8 md:p-10 lg:p-12 relative overflow-hidden shadow-[0_28px_60px_-14px_rgba(45,26,16,0.35)] border border-orange-900/30">
        <div class="absolute right-0 top-0 w-72 sm:w-96 h-72 sm:h-96 bg-brand-primary/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
          <div class="lg:col-span-7 space-y-3.5 sm:space-y-4">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-amber-400/15 border border-amber-300/25 text-amber-300 text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.12em]">
              Paket Best Seller Keluarga
            </span>
            <h3 class="font-display text-xl sm:text-2xl lg:text-[2.25rem] font-extrabold leading-[1.15]">Paket Sembako Keluarga Lengkap</h3>
            <p class="text-orange-100/80 text-[13.5px] sm:text-[15px] max-w-xl leading-[1.7] font-normal">
              Isi dapur aman seminggu penuh: Beras Putih Pulen 5kg, Minyak Goreng Kelapa Sawit 2L, Gula Pasir 1kg, Paket Bumbu Rempah, dan Susu Segar Full Cream 1L. Hemat hingga Rp24.500!
            </p>
            <div class="pt-2 flex flex-col sm:flex-row flex-wrap items-start sm:items-center gap-4">
              <div>
                <span class="text-xs text-orange-200/60 line-through block price-tabular">Rp161.500</span>
                <span class="font-display text-2xl sm:text-[2rem] font-extrabold text-amber-300 price-tabular leading-none">Rp137.000</span>
              </div>
              <button type="button" onclick="addBundleToCart()" class="w-full sm:w-auto justify-center bg-gradient-to-r from-[#F97316] to-[#C2410C] hover:from-[#EA580C] hover:to-[#9A3412] text-white font-bold text-[13px] tracking-[-0.01em] px-6 py-3.5 rounded-full shadow-md border border-orange-300/25 transition active:scale-[0.98] flex items-center gap-2">
                <span>Masukkan Paket ke Keranjang</span>
              </button>
            </div>
          </div>
          <div class="lg:col-span-5">
            <div class="relative rounded-3xl overflow-hidden border border-white/15 shadow-2xl group">
              <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=900&q=90" alt="Paket Sembako Keluarga LouMart" class="w-full h-56 sm:h-64 lg:h-68 object-cover group-hover:scale-105 transition duration-700" onerror="this.src='https://placehold.co/800x600/FFEDD5/C2410C?text=Paket+Sembako+LouMart'">
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
              <span class="absolute bottom-3 left-3 bg-white/95 text-brand-roast text-[10.5px] font-bold tracking-[-0.01em] px-3 py-1 rounded-full shadow-sm">✨ Kemasan Higienis &amp; Segar</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Checkout & Live Order Tracking -->
    <section id="lacak-pesanan-section" class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-6 scroll-mt-24">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">
        <div class="lg:col-span-7 glass-card rounded-[2rem] p-5 sm:p-7 lg:p-8 border border-stone-200/75 soft-elevated space-y-5">
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 pb-4">
            <div>
              <span class="eyebrow-label text-brand-primary block mb-1">Pengiriman Instan</span>
              <h2 class="font-display text-lg sm:text-xl lg:text-[1.5rem] font-extrabold text-brand-roast leading-tight">Checkout Cepat &amp; Titik Lokasi</h2>
            </div>
            <button type="button" onclick="detectUserGPS()" class="px-3.5 py-2 rounded-full bg-white hover:bg-orange-50 text-brand-roast border border-stone-200/90 hover:border-brand-primary/40 text-xs font-semibold tracking-[-0.01em] flex items-center gap-1.5 transition active:scale-[0.98] shadow-2xs">
              <span>Deteksi GPS</span>
            </button>
          </div>

          <form onsubmit="handleQuickCheckout(event)" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div>
                <label class="block text-xs font-semibold tracking-[-0.005em] text-brand-roast mb-1.5">Nama Penerima</label>
                <input id="checkout-name" type="text" required placeholder="Contoh: Siti Rahma" class="w-full rounded-2xl border-stone-200 bg-[#FAF6F1]/60 focus:bg-white text-[13px] font-medium py-2.5 px-3.5">
              </div>
              <div>
                <label class="block text-xs font-semibold tracking-[-0.005em] text-brand-roast mb-1.5">No. WhatsApp</label>
                <input id="checkout-phone" type="tel" required placeholder="0812xxxxxxxx" class="w-full rounded-2xl border-stone-200 bg-[#FAF6F1]/60 focus:bg-white text-[13px] font-medium py-2.5 px-3.5 price-tabular">
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold tracking-[-0.005em] text-brand-roast mb-1.5">Alamat Lengkap Pengiriman</label>
              <textarea id="checkout-address" rows="2" required placeholder="Jalan, nomor rumah, RT/RW, patokan..." class="w-full rounded-2xl border-stone-200 bg-[#FAF6F1]/60 focus:bg-white text-[13px] font-medium py-2.5 px-3.5"></textarea>
            </div>

            <div class="rounded-2xl bg-[#FFF8F1] border border-orange-200/60 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <p id="gps-coord-label" class="text-xs font-bold tracking-[-0.01em] text-brand-roast price-tabular">Titik: Jakarta Selatan (-6.28860, 106.79950)</p>
                <p class="text-[11px] font-medium text-brand-muted mt-0.5">Toko Terdekat: LouMart Cilandak</p>
              </div>
              <div class="flex items-center gap-2 text-[11px] font-bold">
                <a id="gmaps-link" href="https://www.google.com/maps?q=-6.28860,106.79950" target="_blank" rel="noopener" class="px-3.5 py-1.5 rounded-xl bg-white border border-orange-200/80 text-brand-roast hover:border-brand-primary transition">Google Maps</a>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              <div>
                <label class="block text-xs font-semibold tracking-[-0.005em] text-brand-roast mb-1.5">Metode Pembayaran</label>
                <select id="checkout-payment" class="w-full rounded-2xl border-stone-200 bg-[#FAF6F1]/60 focus:bg-white text-[13px] font-medium py-2.5 px-3.5">
                  <option value="QRIS Instan">QRIS Instan (Bebas Biaya)</option>
                  <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                  <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                  <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold tracking-[-0.005em] text-brand-roast mb-1.5">Kode Voucher Promo</label>
                <div class="flex gap-2">
                  <input id="checkout-voucher-input" type="text" placeholder="LOUMARTHEMAT" class="w-full rounded-2xl border-stone-200 bg-[#FAF6F1]/60 focus:bg-white text-xs py-2.5 px-3.5 uppercase font-extrabold tracking-[0.06em]">
                  <button type="button" onclick="applyCheckoutVoucher()" class="px-4 py-2 rounded-2xl bg-white hover:bg-orange-50 border border-stone-200 hover:border-brand-primary/40 text-brand-roast text-xs font-bold transition active:scale-[0.98] flex-shrink-0">Pakai</button>
                </div>
              </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-[#F97316] via-[#EA580C] to-[#C2410C] hover:from-[#EA580C] hover:to-[#9A3412] text-white font-bold text-sm tracking-[-0.01em] py-3.5 rounded-2xl shadow-[0_12px_24px_-6px_rgba(234,88,12,0.35)] transition active:scale-[0.99]">
              Buat Pesanan Sekarang
            </button>
          </form>
        </div>

        <!-- Live Order Tracking Panel -->
        <div id="order-receipt-content" class="lg:col-span-5 glass-card rounded-[2rem] p-5 sm:p-7 border border-orange-200/70 soft-elevated space-y-4">
          <div class="flex items-center justify-between gap-2 border-b border-stone-100 pb-3.5">
            <div>
              <span class="eyebrow-label text-brand-primary block mb-0.5 !text-[10px]">Pelacakan Kurir Live</span>
              <h3 id="track-order-title" class="font-display text-[1.1rem] sm:text-[1.15rem] font-extrabold text-brand-roast price-tabular">Pesanan LM-2026-881</h3>
            </div>
            <div class="flex items-center gap-2">
              <span id="track-status-pill" class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-900 text-[11px] font-bold tracking-[-0.01em]">Diproses Kurir</span>
              <button type="button" onclick="window.print()" class="no-print px-3 py-1.5 rounded-xl bg-brand-primary text-white text-[11px] font-bold hover:bg-brand-dark transition">Cetak Struk</button>
            </div>
          </div>

          <div class="flex gap-2">
            <input id="track-search-input" type="text" value="LM-2026-881" placeholder="Masukkan nomor pesanan..." class="w-full rounded-2xl border-stone-200 bg-[#FAF6F1]/60 focus:bg-white text-xs py-2.5 px-3.5 uppercase font-extrabold tracking-[0.06em] price-tabular">
            <button type="button" onclick="renderOrderTracking(document.getElementById('track-search-input').value)" class="px-5 py-2.5 rounded-2xl bg-brand-roast text-white text-xs font-bold hover:bg-brand-primary transition active:scale-[0.98] flex-shrink-0">Lacak</button>
          </div>

          <div class="rounded-2xl bg-[#FFF8F1] border border-orange-200/60 p-3.5 space-y-3">
            <div class="relative rounded-xl overflow-hidden border border-orange-200/50 bg-[#FFF3E2]">
              <svg viewBox="0 0 600 250" class="w-full h-44 sm:h-48 block">
                <defs>
                  <pattern id="route-grid" width="30" height="30" patternUnits="userSpaceOnUse">
                    <path d="M30 0H0V30" fill="none" stroke="#F6DFCA" stroke-width="1"/>
                  </pattern>
                </defs>
                <rect width="600" height="250" fill="url(#route-grid)"/>
                <path d="M70 190 C150 190 180 85 270 105 S410 175 475 135 S520 65 540 55" fill="none" stroke="#E5C3A6" stroke-width="6" stroke-dasharray="4 9" stroke-linecap="round"/>
                <path d="M70 190 C150 190 180 85 270 105 S410 175 475 135 S520 65 540 55" fill="none" stroke="#EA580C" stroke-width="6" stroke-linecap="round" stroke-dasharray="620" stroke-dashoffset="260"/>
                <circle cx="70" cy="190" r="10" fill="#C2410C" stroke="#FFFFFF" stroke-width="2.5"/>
                <text x="75" y="218" text-anchor="middle" font-size="11" font-weight="700" font-family="Plus Jakarta Sans, sans-serif" fill="#3B2416">LouMart Cilandak</text>
                <circle cx="540" cy="55" r="10" fill="#E11D48" stroke="#FFFFFF" stroke-width="2.5"/>
                <text x="530" y="35" text-anchor="middle" font-size="11" font-weight="700" font-family="Plus Jakarta Sans, sans-serif" fill="#3B2416">Alamat Anda</text>
                <g transform="translate(345 128)">
                  <circle r="22" fill="#F97316" opacity="0.22"/>
                  <circle r="16" fill="#FFB703" stroke="#FFFFFF" stroke-width="3"/>
                  <text y="6" text-anchor="middle" font-size="16">🛵</text>
                </g>
              </svg>
              <div id="courier-live-location-badge" class="absolute bottom-2.5 left-2.5 right-2.5 sm:right-auto bg-white/95 backdrop-blur-xs border border-orange-200 px-3 py-1 rounded-full text-[10px] sm:text-[10.5px] font-bold tracking-[-0.01em] text-brand-roast shadow-xs flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping flex-shrink-0"></span>
                <span class="truncate">Posisi: Jl. RS Fatmawati Raya (1,4 km lagi)</span>
              </div>
            </div>

            <div class="flex items-center justify-between gap-2 bg-white rounded-xl p-2.5 border border-stone-100 text-xs">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-orange-50 text-brand-primary font-extrabold flex items-center justify-center border border-orange-100 flex-shrink-0">RH</div>
                <div class="min-w-0">
                  <p class="font-bold tracking-[-0.01em] text-brand-roast truncate">Rudi H. • <span class="text-brand-primary font-extrabold price-tabular">B 3421 KLM</span></p>
                  <p class="text-[11px] font-medium text-brand-muted">Estimasi Tiba: <strong class="text-emerald-700 font-bold price-tabular">±18 Menit</strong></p>
                </div>
              </div>
              <button type="button" onclick="showToast('Menghubungkan ke WhatsApp Kurir Rudi H...', 'success')" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/80 text-[11px] font-bold transition flex-shrink-0">
                Chat Kurir
              </button>
            </div>
          </div>

          <div id="track-timeline-list" class="space-y-2.5 text-xs pt-1"></div>
          <div id="receipt-order-summary" class="hidden border-t border-orange-100 pt-3"></div>
        </div>
      </div>
    </section>

    <!-- Guarantees & Testimonials -->
    <section class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <div class="glass-card rounded-3xl p-5 border border-stone-200/70 border-t-4 border-t-brand-primary soft-elevated">
          <h4 class="text-[14.5px] font-extrabold text-brand-roast">Pengiriman Kilat 60 Menit</h4>
          <p class="text-xs text-brand-muted mt-1.5 leading-[1.65]">Kebutuhan tiba di rumah saat masih segar &amp; dingin.</p>
        </div>
        <div class="glass-card rounded-3xl p-5 border border-stone-200/70 border-t-4 border-t-amber-500 soft-elevated">
          <h4 class="text-[14.5px] font-extrabold text-brand-roast">100% Jaminan Mutu</h4>
          <p class="text-xs text-brand-muted mt-1.5 leading-[1.65]">Produk rusak atau kadaluarsa langsung diganti baru.</p>
        </div>
        <div class="glass-card rounded-3xl p-5 border border-stone-200/70 border-t-4 border-t-emerald-500 soft-elevated">
          <h4 class="text-[14.5px] font-extrabold text-brand-roast">Retur Bebas 7 Hari</h4>
          <p class="text-xs text-brand-muted mt-1.5 leading-[1.65]">Pengembalian barang praktis tanpa prosedur rumit.</p>
        </div>
        <div class="glass-card rounded-3xl p-5 border border-stone-200/70 border-t-4 border-t-sky-500 soft-elevated">
          <h4 class="text-[14.5px] font-extrabold text-brand-roast">Pembayaran Terverifikasi</h4>
          <p class="text-xs text-brand-muted mt-1.5 leading-[1.65]">Dukungan QRIS, Transfer Bank BCA/Mandiri &amp; COD aman.</p>
        </div>
      </div>

      <div class="space-y-4">
        <div>
          <span class="eyebrow-label text-brand-primary block mb-1.5">Ulasan Terverifikasi</span>
          <h2 class="font-display text-xl sm:text-2xl lg:text-[1.875rem] font-extrabold text-brand-roast leading-[1.2]">Apa Kata Pelanggan Setia LouMart?</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
          <blockquote class="glass-card rounded-[2rem] p-5 sm:p-6 border border-stone-200/75 soft-elevated space-y-3">
            <div class="text-amber-400 text-sm tracking-widest">★★★★★</div>
            <p class="text-[13px] sm:text-[14px] text-brand-roast leading-[1.7] font-normal">“Belanja di LouMart ngebantu banget pas sibuk kerja dari rumah. Beras, susu segar, dan camilan anak datang kurang dari sejam. Kurirnya ramah!”</p>
            <footer class="text-xs text-brand-muted pt-2.5 border-t border-stone-100"><strong class="text-brand-primary font-bold">Siti Rahma K.</strong> • Ibu Rumah Tangga, Jakarta Selatan</footer>
          </blockquote>
          <blockquote class="glass-card rounded-[2rem] p-5 sm:p-6 border border-stone-200/75 soft-elevated space-y-3">
            <div class="text-amber-400 text-sm tracking-widest">★★★★★</div>
            <p class="text-[13px] sm:text-[14px] text-brand-roast leading-[1.7] font-normal">“Harga beras dan minyak goreng sering lebih hemat dari supermarket mall. Flash deal-nya nyata dan kemasannya rapi banget.”</p>
            <footer class="text-xs text-brand-muted pt-2.5 border-t border-stone-100"><strong class="text-brand-primary font-bold">Budi Santoso</strong> • Karyawan Swasta, Tebet</footer>
          </blockquote>
          <blockquote class="glass-card rounded-[2rem] p-5 sm:p-6 border border-stone-200/75 soft-elevated space-y-3">
            <div class="text-amber-400 text-sm tracking-widest">★★★★★</div>
            <p class="text-[13px] sm:text-[14px] text-brand-roast leading-[1.7] font-normal">“Paket Hemat Bumbu Rempah &amp; Camilan penyelamat akhir pekan! Sekali klik semua kebutuhan masak langsung masuk keranjang.”</p>
            <footer class="text-xs text-brand-muted pt-2.5 border-t border-stone-100"><strong class="text-brand-primary font-bold">Nadia Putri</strong> • Food Enthusiast, Kebayoran Baru</footer>
          </blockquote>
        </div>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-brand-roast text-orange-100/85 rounded-t-[2rem] sm:rounded-t-[2.5rem] pt-10 sm:pt-12 pb-24 sm:pb-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7 sm:gap-8 pb-8 border-b border-orange-200/15 text-xs">
      <div class="space-y-2.5">
        <span class="text-2xl font-extrabold tracking-[-0.04em] text-white">Lou<span class="text-amber-400">Mart</span></span>
        <p class="leading-[1.7] text-orange-100/75">Platform belanja ritel, camilan favorit, dan sembako harian segar terpercaya di Indonesia.</p>
      </div>
      <div>
        <h4 class="text-white font-bold text-sm mb-3 tracking-[-0.015em]">Kategori Populer</h4>
        <ul class="space-y-2 text-orange-100/80">
          <li><a href="#featured-products" onclick="selectCategory('Sembako')" class="hover:text-amber-300 transition">Beras &amp; Sembako Pokok</a></li>
          <li><a href="#featured-products" onclick="selectCategory('Snack')" class="hover:text-amber-300 transition">Snack &amp; Camilan Keluarga</a></li>
          <li><a href="#featured-products" onclick="selectCategory('Bumbu')" class="hover:text-amber-300 transition">Bumbu Rempah Lengkap</a></li>
          <li><a href="#featured-products" onclick="selectCategory('Minuman')" class="hover:text-amber-300 transition">Susu Segar &amp; Minuman</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-bold text-sm mb-3 tracking-[-0.015em]">Layanan Pelanggan</h4>
        <ul class="space-y-2 text-orange-100/80">
          <li><a href="#lacak-pesanan-section" class="hover:text-amber-300 transition">Lacak Status Pesanan</a></li>
          <li><span>Bantuan &amp; FAQ Pelanggan</span></li>
          <li><span>Garansi Retur 7 Hari</span></li>
          <li class="price-tabular"><span>WhatsApp CS: 0812-9988-MART</span></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-bold text-sm mb-3 tracking-[-0.015em]">Pembayaran Terverifikasi</h4>
        <p class="leading-[1.7] text-orange-100/80">BCA Virtual Account • Mandiri • QRIS Instan • Bayar di Tempat (COD)</p>
      </div>
    </div>
    <div class="max-w-7xl mx-auto pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-orange-200/60 text-center sm:text-left">
      <p>© 2026 PT LouMart Retail Indonesia. Seluruh hak cipta dilindungi undang-undang.</p>
      <p class="tracking-[0.14em] uppercase font-semibold">Segar • Hemat • Dekat</p>
    </div>
  </footer>

  <!-- Cart Drawer -->
  <div id="cart-drawer-backdrop" onclick="toggleCartDrawer()" class="fixed inset-0 bg-brand-roast/50 backdrop-blur-xs z-50 hidden"></div>
  <aside id="cart-drawer" aria-label="Keranjang Belanja" class="fixed top-0 right-0 h-full w-full sm:max-w-md bg-white z-50 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col sm:rounded-l-3xl">
    <div class="p-4 sm:p-5 border-b border-orange-100 flex items-center justify-between">
      <div>
        <h2 class="font-display text-lg font-extrabold text-brand-roast">Keranjang Belanja</h2>
        <p id="drawer-item-count" class="text-xs font-medium text-brand-muted price-tabular">3 produk dipilih</p>
      </div>
      <button type="button" onclick="toggleCartDrawer()" aria-label="Tutup Keranjang" class="w-9 h-9 rounded-full hover:bg-orange-50 text-brand-muted flex items-center justify-center">✕</button>
    </div>

    <div class="px-4 sm:px-5 py-3 bg-brand-canvas/80 border-b border-orange-100 space-y-1.5">
      <p id="shipping-status-text" class="text-xs font-bold tracking-[-0.01em] text-brand-primary">Selamat! Anda mendapat Gratis Ongkir</p>
      <div class="w-full h-2 bg-orange-200/70 rounded-full overflow-hidden">
        <div id="shipping-progress-bar" class="h-full bg-gradient-to-r from-amber-400 to-brand-primary transition-all duration-300" style="width: 100%"></div>
      </div>
    </div>

    <div id="cart-items-container" class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3"></div>

    <div class="p-4 sm:p-5 border-t border-orange-100 bg-brand-canvas/40 space-y-2.5">
      <div class="flex justify-between text-xs text-brand-muted">
        <span>Subtotal Belanja</span>
        <span id="drawer-subtotal-price" class="font-bold text-brand-roast price-tabular">Rp130.500</span>
      </div>
      <div id="drawer-discount-row" class="hidden justify-between text-xs text-emerald-700">
        <span class="font-bold">Diskon Voucher (10%)</span>
        <span id="drawer-discount-amount" class="font-extrabold price-tabular">-Rp0</span>
      </div>
      <div class="flex justify-between text-xs text-brand-muted">
        <span>Biaya Pengiriman</span>
        <span id="drawer-shipping-cost" class="font-bold text-emerald-600">GRATIS</span>
      </div>
      <div class="flex justify-between items-center text-sm font-extrabold text-brand-roast pt-2 border-t border-orange-100">
        <span>Total Pembayaran</span>
        <span id="drawer-total-price" class="font-display text-lg text-brand-primary price-tabular">Rp130.500</span>
      </div>
      <button type="button" onclick="toggleCartDrawer(); document.getElementById('lacak-pesanan-section')?.scrollIntoView({behavior:'smooth'});" class="w-full bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#C2410C] hover:to-[#9A3412] text-white font-bold text-xs py-3.5 rounded-2xl shadow-warm-sm transition active:scale-[0.98]">
        Lanjut ke Checkout
      </button>
    </div>
  </aside>

  <!-- Product Detail Modal -->
  <div id="product-detail-modal" class="fixed inset-0 bg-brand-roast/60 backdrop-blur-xs z-[60] hidden items-center justify-center p-4" onclick="if(event.target===this)closeProductDetailModal()">
    <article class="bg-white rounded-[2rem] max-w-2xl w-full p-4 sm:p-6 shadow-2xl border border-orange-100 relative max-h-[92vh] overflow-y-auto">
      <button type="button" onclick="closeProductDetailModal()" aria-label="Tutup detail produk" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/90 hover:bg-orange-50 text-brand-muted shadow flex items-center justify-center">✕</button>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6 items-center">
        <img id="detail-product-image" src="" alt="" class="w-full aspect-square object-cover rounded-2xl bg-brand-canvas border border-orange-100">
        <div class="space-y-3">
          <span id="detail-product-category" class="inline-flex px-3 py-1 rounded-full bg-orange-50 border border-orange-100 text-brand-primary text-[11px] font-bold"></span>
          <h2 id="detail-product-name" class="font-display text-xl sm:text-2xl font-extrabold text-brand-roast leading-tight"></h2>
          <p id="detail-product-weight" class="text-sm text-brand-muted"></p>
          <div><span id="detail-product-old-price" class="text-sm text-stone-400 line-through block"></span><span id="detail-product-price" class="font-display text-2xl font-extrabold text-brand-primary price-tabular"></span></div>
          <p id="detail-product-stock" class="text-xs font-bold text-emerald-700"></p>
          <div class="flex items-center gap-3">
            <span class="text-xs font-semibold text-brand-roast">Jumlah</span>
            <div class="flex items-center gap-2 rounded-xl border border-orange-200 p-1">
              <button type="button" onclick="changeDetailQuantity(-1)" class="w-8 h-8 rounded-lg bg-orange-50 text-brand-primary font-extrabold">−</button>
              <span id="detail-product-quantity" class="w-7 text-center text-sm font-extrabold">1</span>
              <button type="button" onclick="changeDetailQuantity(1)" class="w-8 h-8 rounded-lg bg-brand-primary text-white font-extrabold">+</button>
            </div>
          </div>
          <button id="detail-add-to-cart" type="button" onclick="addDetailProductToCart()" class="w-full rounded-xl bg-gradient-to-r from-[#F97316] to-[#C2410C] hover:from-[#EA580C] hover:to-[#9A3412] disabled:opacity-50 text-white font-bold text-sm py-3 transition">Tambah ke Keranjang</button>
        </div>
      </div>
    </article>
  </div>

  <!-- Buyer Order History Modal -->
  <div id="my-orders-modal" class="fixed inset-0 bg-brand-roast/60 backdrop-blur-xs z-[60] hidden items-center justify-center p-4" onclick="if(event.target===this)closeMyOrdersModal()">
    <section class="bg-white rounded-[2rem] max-w-2xl w-full p-5 sm:p-7 shadow-2xl border border-orange-100 relative max-h-[90vh] flex flex-col">
      <button type="button" onclick="closeMyOrdersModal()" aria-label="Tutup riwayat pesanan" class="absolute top-4 right-4 w-9 h-9 rounded-full hover:bg-orange-50 text-brand-muted">✕</button>
      <div class="mb-4 pr-10">
        <span class="eyebrow-label text-brand-primary">Akun Pembeli</span>
        <h2 class="font-display text-xl font-extrabold text-brand-roast">Pesanan Saya</h2>
        <p class="text-xs text-brand-muted mt-1">Riwayat transaksi pada akun LouMart ini.</p>
      </div>
      <div id="my-orders-list" class="overflow-y-auto space-y-3"></div>
    </section>
  </div>

  <!-- Buyer Auth Modal -->
  <div id="auth-modal" class="fixed inset-0 bg-brand-roast/60 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] max-w-md w-full p-6 sm:p-8 shadow-2xl border border-orange-100 space-y-5 relative max-h-[92vh] overflow-y-auto">
      <button type="button" onclick="closeAuthModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full hover:bg-orange-50 text-brand-muted flex items-center justify-center">✕</button>
      <div class="text-center space-y-1.5">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/70 text-brand-primary text-[10px] font-bold uppercase tracking-[0.12em]">Akun Pelanggan LouMart</span>
        <h3 class="font-display text-2xl font-extrabold text-brand-roast">Masuk Akun Pembeli</h3>
        <p class="text-xs text-brand-muted">Nikmati checkout instan, simpan alamat &amp; lacak kurir live</p>
      </div>

      <div id="buyer-google-btn" class="min-h-[44px] flex justify-center"></div>

      <div class="relative flex items-center py-0.5">
        <div class="flex-grow border-t border-stone-200"></div>
        <span class="flex-shrink mx-3 text-[11px] font-medium text-stone-400">atau masuk dengan email</span>
        <div class="flex-grow border-t border-stone-200"></div>
      </div>

      <form onsubmit="handleLoginSubmit(event)" class="space-y-3.5 text-xs">
        <div>
          <label class="block font-semibold text-brand-roast mb-1">Email Pembeli</label>
          <input id="login-email" type="email" required value="budi.pembeli@loumart.id" class="w-full rounded-xl border-orange-200 font-medium py-2.5 px-3.5">
        </div>
        <div>
          <label class="block font-semibold text-brand-roast mb-1">Kata Sandi</label>
          <input id="login-password" type="password" required value="123456" class="w-full rounded-xl border-orange-200 font-medium py-2.5 px-3.5">
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#C2410C] hover:to-[#9A3412] text-white font-bold text-xs py-3.5 rounded-2xl shadow-warm-sm transition">
          Masuk sebagai Pembeli
        </button>
      </form>
    </div>
  </div>

  <!-- Soft Redesigned Customer Service Chat Widget -->
  <div id="cs-chat-widget" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end">
    <div id="cs-chat-panel" class="hidden w-[calc(100vw-2rem)] sm:w-[376px] mb-3 rounded-[2rem] bg-white/95 backdrop-blur-xl shadow-[0_24px_54px_-12px_rgba(194,65,12,0.18),0_8px_20px_-6px_rgba(45,26,16,0.06)] border border-orange-200/75 overflow-hidden flex-col transition-all duration-300">
      <div class="relative bg-gradient-to-br from-[#FFF6EB] via-[#FFE9D2] to-[#FFD8B4] text-brand-roast px-4 sm:px-5 py-3.5 sm:py-4 border-b border-orange-200/70 flex items-center justify-between gap-3 overflow-hidden">
        <div class="relative z-10 flex items-center gap-3">
          <div class="relative w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-br from-white to-orange-50 border border-orange-200/90 shadow-warm-sm flex items-center justify-center flex-shrink-0 text-brand-primary">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
              <path d="M4.5 12C4.5 7.86 7.86 4.5 12 4.5C16.14 4.5 19.5 7.86 19.5 12V15.5C19.5 17.16 18.16 18.5 16.5 18.5H14.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
              <rect x="3.5" y="11.5" width="3.5" height="5.5" rx="1.75" fill="#FDBA74" fill-opacity="0.45" stroke="currentColor" stroke-width="1.7"/>
              <rect x="17" y="11.5" width="3.5" height="5.5" rx="1.75" fill="#FDBA74" fill-opacity="0.45" stroke="currentColor" stroke-width="1.7"/>
              <circle cx="12" cy="18.5" r="1.4" fill="currentColor"/>
            </svg>
            <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-white"></span>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="font-display text-sm font-extrabold text-brand-roast">LouMart Care</h3>
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white/90 border border-emerald-200/80 text-emerald-700 text-[10px] font-bold shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Online
              </span>
            </div>
            <p class="text-[11px] font-medium text-brand-muted mt-0.5">Asisten Belanja • Respon ±1 menit</p>
          </div>
        </div>
        <button type="button" onclick="toggleCsChat()" aria-label="Tutup Chat CS" class="relative z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-white border border-orange-200/70 text-brand-muted hover:text-brand-primary flex items-center justify-center transition shadow-2xs">
          <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none"><path d="M5.5 7.75L10 12.25L14.5 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>

      <div id="cs-chat-messages" class="h-64 sm:h-76 max-h-[290px] sm:max-h-[310px] overflow-y-auto px-4 py-4 space-y-3.5 bg-gradient-to-b from-[#FFFBF6] via-[#FFF8F0] to-[#FFFDFB] text-xs"></div>

      <div id="cs-typing-indicator" class="hidden px-4 py-2 bg-[#FFF8F0] border-t border-orange-100/60 text-[11px] font-medium text-brand-muted flex items-center gap-2">
        <span>LouMart Care sedang mengetik...</span>
      </div>

      <div class="px-4 py-2.5 bg-white/90 border-t border-orange-100/80 flex items-center gap-2 overflow-x-auto no-scrollbar">
        <button type="button" onclick="sendQuickCsReply('Cek status pesanan saya')" class="px-3 py-1.5 rounded-full bg-gradient-to-r from-[#FFF7ED] to-[#FFEDD5]/70 text-brand-primary border border-orange-200/70 text-[11px] font-semibold whitespace-nowrap flex-shrink-0">Cek Pesanan</button>
        <button type="button" onclick="sendQuickCsReply('Info promo & gratis ongkir')" class="px-3 py-1.5 rounded-full bg-gradient-to-r from-[#FFF7ED] to-[#FFEDD5]/70 text-brand-primary border border-orange-200/70 text-[11px] font-semibold whitespace-nowrap flex-shrink-0">Promo &amp; Ongkir</button>
        <button type="button" onclick="sendQuickCsReply('Cara retur produk rusak')" class="px-3 py-1.5 rounded-full bg-gradient-to-r from-[#FFF7ED] to-[#FFEDD5]/70 text-brand-primary border border-orange-200/70 text-[11px] font-semibold whitespace-nowrap flex-shrink-0">Retur 7 Hari</button>
      </div>

      <form onsubmit="handleCsChatSubmit(event)" class="p-3 sm:p-3.5 bg-white border-t border-orange-100/80 flex items-center gap-2">
        <input id="cs-chat-input" type="text" required placeholder="Ketik pesan untuk LouMart Care..." class="flex-1 rounded-full border-orange-200/80 bg-[#FFF9F3] focus:bg-white text-xs text-brand-roast py-2.5 px-4">
        <button type="submit" aria-label="Kirim Pesan" class="w-10 h-10 rounded-full bg-gradient-to-br from-[#F97316] to-[#C2410C] text-white flex items-center justify-center shadow-warm-sm flex-shrink-0">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M4.5 11.5L19.5 4.5L13.5 19.5L11 13L4.5 11.5Z" fill="white" fill-opacity="0.25" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/></svg>
        </button>
      </form>
    </div>

    <button type="button" onclick="toggleCsChat()" class="group flex items-center gap-2.5 sm:gap-3 bg-gradient-to-r from-white via-[#FFF9F2] to-[#FFEDD5]/90 hover:from-white hover:to-[#FFEDD5] backdrop-blur-md text-brand-roast border border-orange-200/90 hover:border-brand-primary/50 pl-2 sm:pl-2.5 pr-3.5 sm:pr-4 py-2 rounded-full shadow-[0_14px_30px_-6px_rgba(194,65,12,0.18)] transition-all duration-300 active:scale-95">
      <div class="relative w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-[#FB923C] to-[#C2410C] text-white flex items-center justify-center shadow-warm-sm">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
          <path d="M5 18.5L6.2 15.1C5.4 13.9 5 12.5 5 11C5 7.1 8.4 4 12.5 4C16.6 4 20 7.1 20 11C20 14.9 16.6 18 12.5 18C11.1 18 9.8 17.6 8.7 17L5 18.5Z" fill="white" fill-opacity="0.22" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
          <circle cx="9.5" cy="11" r="1" fill="currentColor"/>
          <circle cx="12.5" cy="11" r="1" fill="currentColor"/>
          <circle cx="15.5" cy="11" r="1" fill="currentColor"/>
        </svg>
        <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
      </div>
      <div class="text-left">
        <span class="block text-[11.5px] sm:text-xs font-extrabold text-brand-roast group-hover:text-brand-primary leading-tight tracking-[-0.01em]">LouMart Care</span>
        <span class="block text-[9.5px] sm:text-[10px] font-semibold text-emerald-700 leading-tight mt-0.5">Online • Siap Bantu</span>
      </div>
    </button>
  </div>

  <!-- Toast Container -->
  <div id="toast-container" class="fixed bottom-20 sm:bottom-24 right-4 sm:right-6 z-50 space-y-2 pointer-events-none max-w-[calc(100vw-2rem)]"></div>
  <script src="/js/format.js"></script>
  <script src="/js/api.js"></script>
  <script src="/js/buyer.js"></script>
</body>
</html>
