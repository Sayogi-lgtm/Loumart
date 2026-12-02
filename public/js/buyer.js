'use strict';

const CART_STORAGE_KEY = 'loumart_buyer_cart_v1';
const DEFAULT_HERO = {
  navBadge: 'Gratis Ongkir',
  navText: 'Belanja harian minimal Rp100.000 • Kode Voucher:',
  navVoucher: 'LOUMARTHEMAT',
  navCtaText: 'Salin Voucher 10%',
  heroBadge: 'Supermarket Online • Pengiriman Instan 60 Menit',
  heroTitle: 'Kebutuhan Harian & Sembako Segar, Langsung ke Pintu Rumah.',
  heroDesc: 'Belanja beras pulen pilihan, minyak goreng, susu segar dingin, makanan ringan, hingga perlengkapan rumah tangga dengan kualitas terkurasi dan harga hemat setiap hari.',
  heroCtaPrimary: 'Mulai Belanja Sekarang',
  heroCtaSecondary: 'Promo Flash Deal',
  heroImg: 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=950&q=90',
  heroCaption: 'Sembako & Kebutuhan Harian',
  heroPriceTag: 'Mulai Rp11.500'
};

let productsData = [];
let promoBannersData = [];
let currentBuyer = null;
let activeCategory = 'Semua';
let searchQuery = '';
let voucherApplied = false;
let activeTrackedOrderId = '';
let detailProductId = null;
let detailProductQty = 1;
let buyerGoogleInitialized = false;
let cart = loadCart();
let csMessages = [{
  sender: 'cs',
  time: 'Baru saja',
  text: 'Halo! Selamat datang di <strong>LouMart Care</strong> 👋 Ada yang bisa kami bantu seputar pesanan, promo, atau produk harian?'
}];

function loadCart() {
  try {
    const parsed = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
    return Array.isArray(parsed) ? parsed.filter(item => Number.isInteger(Number(item.product_id)) && Number(item.qty) > 0) : [];
  } catch (_) {
    return [];
  }
}

function persistCart() {
  try { localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart)); } catch (_) {}
}

function productImage(product) { return product.image_url || ''; }
function productSold(product) { return Number(product.sold_count || 0).toLocaleString('id-ID'); }
function setText(id, value) {
  const el = document.getElementById(id);
  if (el) el.textContent = value ?? '';
}

async function loadProducts() {
  try {
    productsData = await apiRequest('/api/produk');
    if (!Array.isArray(productsData)) productsData = [];
    renderProducts();
    renderFlashAndTop();
    renderBundles();
    updateCartUI();
  } catch (error) {
    showToast(error.message || 'Katalog produk gagal dimuat.', 'error');
  }
}

async function loadStore() {
  try {
    const store = await apiRequest('/api/store');
    let hero = {};
    try { hero = typeof store.hero_nav === 'string' ? JSON.parse(store.hero_nav) : (store.hero_nav || {}); } catch (_) {}
    renderHeroAndNavbar(hero);
    promoBannersData = Array.isArray(store.banners) ? store.banners : [];
    renderPromoBanners();
  } catch (error) {
    renderHeroAndNavbar({});
    showToast(error.message || 'Informasi toko gagal dimuat.', 'error');
  }
}

function renderHeroAndNavbar(settings) {
  const announcement = settings.announcement || {};
  const hero = settings.hero || {};
  const values = {
    navBadge: settings.navBadge || announcement.badge || DEFAULT_HERO.navBadge,
    navText: settings.navText || announcement.text || DEFAULT_HERO.navText,
    navVoucher: settings.navVoucher || announcement.voucher || DEFAULT_HERO.navVoucher,
    navCtaText: settings.navCtaText || announcement.cta || DEFAULT_HERO.navCtaText,
    heroBadge: settings.heroBadge || hero.badge || DEFAULT_HERO.heroBadge,
    heroTitle: settings.heroTitle || hero.title || DEFAULT_HERO.heroTitle,
    heroDesc: settings.heroDesc || hero.subtitle || DEFAULT_HERO.heroDesc,
    heroCtaPrimary: settings.heroCtaPrimary || hero.cta_text || DEFAULT_HERO.heroCtaPrimary,
    heroCtaSecondary: settings.heroCtaSecondary || DEFAULT_HERO.heroCta_secondary || DEFAULT_HERO.heroCtaSecondary,
    heroImg: settings.heroImg || hero.image_url || DEFAULT_HERO.heroImg,
    heroCaption: settings.heroCaption || hero.caption || DEFAULT_HERO.heroCaption,
    heroPriceTag: settings.heroPriceTag || hero.price_tag || DEFAULT_HERO.heroPriceTag
  };
  [
    ['nav-promo-badge','navBadge'],['nav-promo-text','navText'],['nav-promo-voucher','navVoucher'],
    ['nav-promo-cta','navCtaText'],['hero-badge-text','heroBadge'],['hero-main-title','heroTitle'],
    ['hero-main-desc','heroDesc'],['hero-cta-primary-text','heroCtaPrimary'],
    ['hero-cta-secondary-text','heroCtaSecondary'],['hero-caption-text','heroCaption'],
    ['hero-price-tag-text','heroPriceTag']
  ].forEach(([id,key]) => setText(id, values[key]));
  const image = document.getElementById('hero-main-image');
  if (image) image.src = values.heroImg;
  const voucher = document.getElementById('checkout-voucher-input');
  if (voucher) voucher.placeholder = values.navVoucher;
}

function renderPromoBanners() {
  const grid = document.getElementById('promo-banners-grid');
  if (!grid) return;
  const themes = [
    'from-[#FFF5EA] via-[#FFEAD4] to-[#FDE0C1]/70 border-orange-200/60',
    'from-[#FFFBEB] via-[#FEF3C7] to-[#FDE68A]/65 border-amber-200/60',
    'from-[#FFF1F2] via-[#FFE4E6] to-[#FECDD3]/60 border-rose-200/60'
  ];
  grid.innerHTML = promoBannersData.map((banner, index) => {
    const category = banner.target_category || banner.category || '';
    const tag = banner.tag || '';
    const title = banner.title || '';
    const subtitle = banner.subtitle || '';
    const image = banner.image_url || banner.img || '';
    const cta = banner.cta_text || banner.ctaText || 'Lihat Promo';
    return `<article class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br ${themes[index % 3]} p-5 sm:p-6 border flex items-center justify-between gap-3.5 sm:gap-4 min-h-[204px] sm:min-h-[216px] group soft-elevated soft-elevated-hover transition-all duration-300 ${index === 2 ? 'md:col-span-2 lg:col-span-1' : ''}">
      <div class="relative z-10 flex flex-col justify-between h-full flex-1 min-w-0 space-y-3">
        <div><span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-[0.12em] text-brand-primary bg-white/95 px-3 py-1 rounded-full shadow-2xs">${escapeHtml(tag)}</span>
          <h3 class="font-display text-lg sm:text-[1.25rem] font-extrabold text-brand-roast mt-2.5 leading-[1.2]">${escapeHtml(title)}</h3>
          <p class="text-xs text-brand-muted mt-1.5 leading-[1.55] line-clamp-2">${escapeHtml(subtitle)}</p>
        </div>
        <button type="button" data-promo-category="${escapeHtml(category)}" class="bg-white/95 hover:bg-white text-brand-roast border border-white text-xs font-bold tracking-[-0.01em] px-4 py-2 rounded-full transition active:scale-[0.98] shadow-2xs inline-flex items-center gap-1.5">${escapeHtml(cta)}</button>
      </div>
      <div class="relative z-10 w-24 sm:w-28 lg:w-32 h-32 sm:h-36 lg:h-40 flex-shrink-0 rounded-2xl overflow-hidden bg-white p-1.5 border border-white shadow-sm group-hover:scale-105 transition duration-500">
        <img src="${escapeHtml(image)}" alt="${escapeHtml(title)}" class="w-full h-full object-cover rounded-xl" loading="lazy">
        <span class="absolute top-2 right-2 bg-gradient-to-r from-rose-600 to-orange-500 text-white text-[9px] sm:text-[9.5px] font-extrabold tracking-[0.04em] px-2 py-0.5 rounded-full shadow-xs price-tabular">${escapeHtml(banner.badge_text || banner.badgeText || '')}</span>
      </div>
    </article>`;
  }).join('');
}

function selectCategory(category) {
  activeCategory = category;
  document.querySelectorAll('.filter-pill').forEach(button => {
    button.className = `filter-pill px-4 py-2 rounded-full text-xs ${button.dataset.pill === category ? 'font-bold bg-gradient-to-r from-[#F97316] to-[#EA580C] text-white shadow-2xs' : 'font-semibold bg-white text-[#2D1A10] border border-stone-200/90 hover:border-brand-primary/40 hover:bg-[#FFF7ED]'} tracking-[-0.01em] transition whitespace-nowrap flex-shrink-0`;
  });
  renderProducts();
}

function filterProductsBySearch(value) { searchQuery = value || ''; renderProducts(); }
function handleSearch(event) { event.preventDefault(); document.getElementById('featured-products')?.scrollIntoView({behavior:'smooth'}); }
function resetFilters() {
  activeCategory = 'Semua'; searchQuery = '';
  ['desktop-search-input','mobile-search-input'].forEach(id => { const input=document.getElementById(id); if (input) input.value=''; });
  selectCategory('Semua');
}

function renderProducts() {
  const grid = document.getElementById('products-grid');
  const empty = document.getElementById('empty-search-state');
  if (!grid) return;
  const sort = document.getElementById('product-sort-select')?.value || 'popular';
  let products = productsData.filter(p => p.category !== 'Paket')
    .filter(p => (activeCategory === 'Semua' || p.category === activeCategory) &&
      (!searchQuery || `${p.name} ${p.category}`.toLowerCase().includes(searchQuery.toLowerCase())));
  products.sort((a,b) => sort === 'price-asc' ? a.price-b.price : sort === 'price-desc' ? b.price-a.price : b.sold_count-a.sold_count);
  setText('active-filter-tag', activeCategory);
  if (!products.length) { grid.innerHTML=''; empty?.classList.remove('hidden'); return; }
  empty?.classList.add('hidden');
  grid.innerHTML = products.map(p => {
    const stock = Number(p.stock || 0);
    return `<article class="group bg-white/95 rounded-[1.5rem] sm:rounded-[1.85rem] p-3 sm:p-3.5 border border-stone-200/70 hover:border-brand-primary/45 hover:-translate-y-1.5 soft-elevated soft-elevated-hover transition-all duration-300 flex flex-col justify-between">
      <div><div class="relative aspect-square rounded-[1.15rem] sm:rounded-[1.35rem] overflow-hidden bg-[#FAF7F2] mb-3">
        <button type="button" onclick="openProductDetailModal(${Number(p.id)})" aria-label="Lihat detail ${escapeHtml(p.name)}" class="absolute inset-0 z-[1] w-full h-full cursor-zoom-in"><img src="${escapeHtml(productImage(p))}" alt="${escapeHtml(p.name)}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"></button>
        ${p.discount_label ? `<span class="absolute z-10 top-2 left-2 bg-gradient-to-r from-rose-600 to-orange-600 text-white text-[9.5px] sm:text-[10px] font-extrabold tracking-[0.04em] px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full shadow-xs price-tabular">${escapeHtml(p.discount_label)}</span>` : ''}
        ${stock > 0 && stock <= 5 ? `<span class="absolute top-2 right-2 z-10 bg-rose-100 text-rose-700 border border-rose-200 text-[9px] sm:text-[10px] font-extrabold px-2 py-1 rounded-full">Sisa ${stock} pcs!</span>` : ''}
        <div class="absolute z-10 bottom-2 left-2 right-2 flex items-center justify-between gap-1">
          <span class="bg-white/95 backdrop-blur-xs text-brand-roast text-[9.5px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full border border-stone-100">${escapeHtml(p.weight)}</span>
          <span class="bg-white/95 text-brand-roast text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full border border-stone-100">Stok: ${stock}</span>
        </div></div>
        <div class="flex items-center justify-between text-[10px] sm:text-[11px] text-stone-500 mb-1 gap-1">
          <span class="font-bold tracking-[0.02em] text-brand-primary bg-orange-50/90 px-2 py-0.5 rounded-full border border-orange-100 truncate">${escapeHtml(p.category)}</span>
          <span class="font-bold text-amber-600 price-tabular flex-shrink-0">★ ${escapeHtml(p.rating)} (${productSold(p)})</span>
        </div>
        <button type="button" onclick="openProductDetailModal(${Number(p.id)})" class="text-left text-[13px] sm:text-[14.5px] font-bold tracking-[-0.015em] text-brand-roast hover:text-brand-primary transition line-clamp-2 leading-[1.38] mt-1">${escapeHtml(p.name)}</button>
      </div>
      <div class="mt-3 pt-2.5 sm:pt-3 border-t border-stone-100 flex items-center justify-between gap-1.5"><div class="min-w-0">
        ${p.old_price ? `<span class="text-[10px] sm:text-[11px] text-stone-400 line-through block price-tabular">${formatRupiah(p.old_price)}</span>` : ''}
        <span class="font-display text-[14px] sm:text-[16.5px] font-extrabold text-brand-primary price-tabular block truncate">${formatRupiah(p.price)}</span>
      </div><button type="button" onclick="addToCart(${Number(p.id)})" ${stock <= 0 ? 'disabled' : ''} class="bg-orange-50 hover:bg-brand-primary disabled:bg-stone-100 disabled:text-stone-400 disabled:border-stone-200 disabled:cursor-not-allowed text-brand-primary hover:text-white border border-orange-200/70 font-bold text-[11px] sm:text-xs tracking-[-0.01em] px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-full transition-colors active:scale-95 flex-shrink-0">${stock <= 0 ? 'Habis' : '+ Beli'}</button></div>
    </article>`;
  }).join('');
}

function renderFlashAndTop() {
  const top = document.getElementById('top-ranking-list');
  const flash = document.getElementById('flash-deal-grid');
  const sorted = [...productsData].filter(p => p.category !== 'Paket').sort((a,b) => b.sold_count-a.sold_count);
  if (top) top.innerHTML = sorted.slice(0,5).map((p,i) => `<div class="py-2.5 flex items-center justify-between gap-3"><div class="flex items-center gap-2.5 min-w-0">
    <span class="w-6 h-6 rounded-full bg-brand-100 text-brand-primary font-extrabold text-xs flex items-center justify-center flex-shrink-0">${i+1}</span>
    <img src="${escapeHtml(productImage(p))}" alt="${escapeHtml(p.name)}" class="w-10 h-10 rounded-xl object-cover bg-brand-canvas flex-shrink-0">
    <div class="min-w-0"><p class="text-[12.5px] font-bold text-brand-roast truncate">${escapeHtml(p.name)}</p><p class="text-[11.5px] font-extrabold text-brand-primary">${formatRupiah(p.price)}</p></div></div>
    <button type="button" onclick="addToCart(${Number(p.id)})" ${Number(p.stock)<=0?'disabled':''} class="px-2.5 py-1.5 rounded-xl bg-brand-50 hover:bg-brand-primary disabled:opacity-40 text-brand-primary hover:text-white text-xs font-bold transition flex-shrink-0">+</button></div>`).join('');
  if (flash) flash.innerHTML = productsData.filter(p => Number(p.is_flash) === 1).slice(0,4).map(p => `<div class="group rounded-2xl bg-brand-canvas/80 border border-orange-100 hover:border-brand-primary/60 transition p-2.5 sm:p-3 flex flex-col justify-between">
    <div><div class="relative aspect-square rounded-xl overflow-hidden bg-white mb-2"><img src="${escapeHtml(productImage(p))}" alt="${escapeHtml(p.name)}" class="w-full h-full object-cover" loading="lazy"><span class="absolute top-1.5 left-1.5 bg-gradient-to-r from-rose-600 to-orange-500 text-white text-[9px] font-extrabold px-2 py-0.5 rounded-full">⚡ FLASH</span></div>
    <p class="text-[12px] sm:text-[12.5px] font-bold text-brand-roast line-clamp-2">${escapeHtml(p.name)}</p></div>
    <div class="mt-2.5 pt-2 border-t border-orange-200/60 flex items-center justify-between gap-1"><span class="text-[12.5px] font-extrabold text-brand-primary truncate">${formatRupiah(p.price)}</span><button type="button" onclick="addToCart(${Number(p.id)})" ${Number(p.stock)<=0?'disabled':''} class="px-2 py-1 rounded-lg bg-brand-primary disabled:opacity-40 text-white text-[10px] font-bold">+ Keranjang</button></div></div>`).join('');
}

function renderBundles() {
  const container = document.getElementById('bundle-cards-grid');
  if (!container) return;
  const bundles = productsData.filter(p => p.category === 'Paket');
  container.innerHTML = bundles.map(p => `<article class="group glass-card rounded-3xl overflow-hidden border border-orange-100 shadow-warm-sm hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
    <div><div class="relative h-40 sm:h-44 overflow-hidden bg-[#FAF7F2]"><img src="${escapeHtml(productImage(p))}" alt="${escapeHtml(p.name)}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy"><span class="absolute top-3 left-3 bg-white/95 text-brand-primary text-[10px] font-bold px-2.5 py-1 rounded-full">${escapeHtml(p.discount_label || 'Paket Hemat')}</span><span class="absolute bottom-2 right-2 bg-white/95 text-brand-roast text-[10px] font-bold px-2 py-1 rounded-full">Stok: ${Number(p.stock)}</span></div>
    <div class="p-4 space-y-1.5"><h3 class="font-display text-[14.5px] sm:text-[15px] font-extrabold text-brand-roast">${escapeHtml(p.name)}</h3><p class="text-[11.5px] text-brand-muted line-clamp-2">Bundling praktis pilihan keluarga LouMart.</p></div></div>
    <div class="px-4 pb-4 pt-2.5 border-t border-orange-50 flex items-center justify-between gap-2"><div>${p.old_price?`<span class="text-[11px] text-stone-400 line-through block">${formatRupiah(p.old_price)}</span>`:''}<span class="font-display text-base font-extrabold text-brand-primary">${formatRupiah(p.price)}</span></div>
    <button type="button" onclick="addCustomBundleToCart(${Number(p.id)})" ${Number(p.stock)<=0?'disabled':''} class="px-3.5 py-2 rounded-xl bg-orange-50 disabled:opacity-40 hover:bg-brand-primary text-brand-primary hover:text-white border border-orange-200/80 text-xs font-bold transition">Beli Paket</button></div></article>`).join('');
  const featured = bundles.find(p => /keluarga/i.test(p.name)) || bundles[0];
  const bundleButton = document.querySelector('[onclick="addBundleToCart()"]');
  if (bundleButton) {
    if (featured) bundleButton.setAttribute('onclick', `addCustomBundleToCart(${Number(featured.id)})`);
    else bundleButton.disabled = true;
  }
}

function toggleCartDrawer() {
  const drawer=document.getElementById('cart-drawer'), backdrop=document.getElementById('cart-drawer-backdrop');
  if (!drawer || !backdrop) return;
  const closed=drawer.classList.contains('translate-x-full');
  drawer.classList.toggle('translate-x-full',!closed); backdrop.classList.toggle('hidden',!closed);
}

function addToCart(id) {
  const product=productsData.find(p=>Number(p.id)===Number(id));
  if (!product) return;
  const item=cart.find(row=>Number(row.product_id)===Number(product.id));
  if (Number(product.stock)<=0 || (item && item.qty>=Number(product.stock))) { showToast('Stok produk tidak mencukupi.','error'); return; }
  if (item) item.qty+=1;
  else cart.push({product_id:Number(product.id),name:product.name,price:Number(product.price),qty:1,img:productImage(product)});
  updateCartUI(); showToast(`${product.name} ditambahkan ke keranjang!`,'success');
}
function openProductDetailModal(id) {
  const product=productsData.find(item=>Number(item.id)===Number(id));
  if(!product)return;
  detailProductId=Number(product.id);detailProductQty=1;
  const image=document.getElementById('detail-product-image');
  if(image){image.src=productImage(product);image.alt=product.name;}
  setText('detail-product-category',product.category);
  setText('detail-product-name',product.name);
  setText('detail-product-weight',product.weight);
  setText('detail-product-price',formatRupiah(product.price));
  setText('detail-product-old-price',product.old_price?formatRupiah(product.old_price):'');
  setText('detail-product-stock',Number(product.stock)>0?`Stok tersedia: ${Number(product.stock)} pcs`:'Stok sedang habis');
  renderDetailQuantity();
  const modal=document.getElementById('product-detail-modal');
  modal?.classList.remove('hidden');modal?.classList.add('flex');
}
function closeProductDetailModal(){const modal=document.getElementById('product-detail-modal');modal?.classList.add('hidden');modal?.classList.remove('flex');}
function renderDetailQuantity(){
  setText('detail-product-quantity',detailProductQty);
  const product=productsData.find(item=>Number(item.id)===detailProductId);
  const addButton=document.getElementById('detail-add-to-cart');
  const inCart=cart.find(item=>Number(item.product_id)===detailProductId)?.qty||0;
  if(addButton)addButton.disabled=!product||Number(product.stock)<=Number(inCart);
}
function changeDetailQuantity(delta){
  const product=productsData.find(item=>Number(item.id)===detailProductId);
  if(!product)return;
  const inCart=cart.find(item=>Number(item.product_id)===detailProductId)?.qty||0;
  const remaining=Math.max(0,Number(product.stock)-Number(inCart));
  detailProductQty=Math.max(1,Math.min(remaining||1,detailProductQty+delta));
  renderDetailQuantity();
}
function addDetailProductToCart(){
  const product=productsData.find(item=>Number(item.id)===detailProductId);
  if(!product)return;
  const item=cart.find(row=>Number(row.product_id)===detailProductId);
  const remaining=Number(product.stock)-Number(item?.qty||0);
  const quantity=Math.min(detailProductQty,remaining);
  if(quantity<=0){showToast('Stok produk tidak mencukupi.','error');return;}
  if(item)item.qty+=quantity;
  else cart.push({product_id:Number(product.id),name:product.name,price:Number(product.price),qty:quantity,img:productImage(product)});
  updateCartUI();
  showToast(`${product.name} (${quantity} pcs) ditambahkan ke keranjang!`,'success');
  closeProductDetailModal();
}
function addCustomBundleToCart(id) { addToCart(id); }
function addBundleToCart() {
  const p=productsData.find(item=>item.category==='Paket');
  if (p) addToCart(p.id); else showToast('Paket bundling belum tersedia.','error');
}
function changeCartQty(index,delta) {
  const item=cart[index]; if (!item) return;
  const product=productsData.find(p=>Number(p.id)===Number(item.product_id));
  item.qty+=delta;
  if (item.qty<=0) cart.splice(index,1);
  else if (product && item.qty>Number(product.stock)) { item.qty=Number(product.stock); showToast('Jumlah disesuaikan dengan stok tersedia.','info'); }
  updateCartUI();
}

function updateCartUI() {
  const count=cart.reduce((sum,item)=>sum+Number(item.qty),0);
  const subtotal=cart.reduce((sum,item)=>sum+Number(item.price)*Number(item.qty),0);
  const discount=voucherApplied?Math.ceil(subtotal*0.10):0;
  const shipping=subtotal>=100000||subtotal===0?0:10000;
  const total=subtotal-discount+shipping;
  setText('cart-count-badge',count); setText('header-cart-total',formatRupiah(total));
  setText('drawer-item-count',`${count} produk dipilih`); setText('drawer-subtotal-price',formatRupiah(subtotal));
  setText('drawer-shipping-cost',shipping===0?'GRATIS':formatRupiah(shipping)); setText('drawer-total-price',formatRupiah(total));
  const progress=document.getElementById('shipping-progress-bar');
  if(progress) progress.style.width=`${Math.min(100,(subtotal/100000)*100)}%`;
  setText('shipping-status-text',subtotal>=100000?'Selamat! Anda mendapat Gratis Ongkir':`Belanja ${formatRupiah(Math.max(0,100000-subtotal))} lagi untuk Gratis Ongkir`);
  const disc=document.getElementById('drawer-discount-row');
  if(disc){disc.classList.toggle('hidden',!voucherApplied||discount===0);disc.classList.toggle('flex',voucherApplied&&discount>0);}
  if(voucherApplied&&discount>0)setText('drawer-discount-amount',`-${formatRupiah(discount)}`);
  const container=document.getElementById('cart-items-container');
  if(container) container.innerHTML=cart.length?cart.map((item,index)=>{
    const prod=productsData.find(p=>Number(p.id)===Number(item.product_id));
    const stock=Number(prod?.stock??0);
    return `<div class="flex items-center gap-3 p-3 rounded-2xl bg-brand-canvas/60 border border-orange-100">
      <img src="${escapeHtml(item.img)}" alt="${escapeHtml(item.name)}" class="w-14 h-14 rounded-xl object-cover bg-white flex-shrink-0">
      <div class="flex-1 min-w-0"><p class="text-[12.5px] font-bold text-brand-roast truncate">${escapeHtml(item.name)}</p><p class="text-xs font-extrabold text-brand-primary mt-0.5">${formatRupiah(item.price)}</p><p class="text-[10px] text-brand-muted">Stok: ${stock}</p></div>
      <div class="flex items-center gap-1.5 flex-shrink-0"><button type="button" onclick="changeCartQty(${index},-1)" class="w-7 h-7 rounded-lg bg-white border border-orange-200 font-extrabold text-xs">-</button><span class="text-xs font-extrabold w-5 text-center">${item.qty}</span><button type="button" onclick="changeCartQty(${index},1)" ${item.qty>=stock?'disabled':''} class="w-7 h-7 rounded-lg bg-brand-primary disabled:opacity-40 text-white font-extrabold text-xs">+</button></div></div>`;
  }).join(''):'<p class="text-center text-xs text-brand-muted py-12">Keranjang belanja masih kosong.</p>';
  persistCart();
}

function applyCheckoutVoucher() {
  const input=document.getElementById('checkout-voucher-input'), code=(input?.value||'').trim().toUpperCase();
  if(code==='LOUMARTHEMAT'){voucherApplied=true;updateCartUI();showToast('Voucher LOUMARTHEMAT (Diskon 10%) berhasil diterapkan!','success');}
  else {voucherApplied=false;updateCartUI();showToast('Kode voucher tidak valid. Gunakan LOUMARTHEMAT.','error');}
}

function detectUserGPS() {
  const label=document.getElementById('gps-coord-label');
  if(!navigator.geolocation){showToast('Browser tidak mendukung deteksi GPS.','error');return;}
  navigator.geolocation.getCurrentPosition(position=>{
    const lat=position.coords.latitude.toFixed(5),lng=position.coords.longitude.toFixed(5);
    if(label)label.textContent=`Titik: ${lat}, ${lng} • Terverifikasi`;
    const map=document.getElementById('gmaps-link');if(map)map.href=`https://www.google.com/maps?q=${lat},${lng}`;
    showToast('Titik GPS lokasi pengiriman berhasil diperbarui!','success');
  },()=>showToast('Lokasi tidak dapat diakses. Periksa izin GPS.','error'));
}

async function handleQuickCheckout(event) {
  event.preventDefault();
  if(!cart.length){showToast('Keranjang belanja masih kosong.','error');return;}
  const coords=(document.getElementById('gps-coord-label')?.textContent.match(/-?\d+\.\d+,\s*-?\d+\.\d+/)||[])[0]||null;
  const payload={
    customer_name:document.getElementById('checkout-name').value.trim(),
    customer_phone:document.getElementById('checkout-phone').value.trim(),
    shipping_address:document.getElementById('checkout-address').value.trim(),
    gps_coords:coords,
    payment_method:document.getElementById('checkout-payment').value,
    voucher_code:voucherApplied?'LOUMARTHEMAT':null,
    items:cart.map(item=>({product_id:Number(item.product_id),quantity:Number(item.qty)}))
  };
  try{
    const result=await apiRequest('/api/pesanan',{method:'POST',body:JSON.stringify(payload)});
    cart=[];voucherApplied=false;persistCart();updateCartUI();
    await loadProducts();
    activeTrackedOrderId=result.id;
    setText('track-search-input',result.id);
    const trackInput=document.getElementById('track-search-input');if(trackInput)trackInput.value=result.id;
    await renderOrderTracking(result.id,result.order||null);
    showToast(`Pesanan ${result.id} berhasil dibuat!`,'success');
  }catch(error){
    if(error.status===422&&error.errors?.length) error.errors.forEach(message=>showToast(message,'error'));
    else showToast(error.message||'Checkout gagal.','error');
  }
}

async function renderOrderTracking(orderId, suppliedOrder=null) {
  const id=(orderId||'').trim().toUpperCase(); if(!id)return;
  try{
    const order=suppliedOrder||await apiRequest(`/api/pesanan/${encodeURIComponent(id)}`);
    activeTrackedOrderId=order.id;
    setText('track-order-title',`Pesanan ${order.id}`);setText('track-status-pill',order.status);
    const location=document.querySelector('#courier-live-location-badge span:last-child');
    if(location)location.textContent=`Posisi: ${order.courier_note||'Sedang dikemas di LouMart Cilandak'}`;
    const pill=document.getElementById('track-status-pill');
    if(pill){pill.className='px-3 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-900 text-[11px] font-bold tracking-[-0.01em]';if(order.status==='Selesai Diantar')pill.className='px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold';if(order.status==='Dibatalkan')pill.className='px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-bold';}
    const steps=['Pesanan Baru','Dikemas Toko','Diproses Kurir','Selesai Diantar'];
    const index=steps.indexOf(order.status),timeline=document.getElementById('track-timeline-list');
    if(timeline)timeline.innerHTML=(order.status==='Dibatalkan'?[...steps,'Dibatalkan']:steps).map((step,i)=>`<div class="flex items-center gap-2.5 ${i<=index||step==='Dibatalkan'&&order.status==='Dibatalkan'?'text-brand-roast font-bold':'text-stone-400 font-medium'}"><span class="w-2.5 h-2.5 rounded-full ${i<=index||step==='Dibatalkan'&&order.status==='Dibatalkan'?'bg-brand-primary':'bg-stone-300'}"></span><span>${escapeHtml(step)}</span></div>`).join('');
    renderReceiptSummary(order);
    document.getElementById('order-receipt-content')?.scrollIntoView({behavior:'smooth',block:'center'});
  }catch(error){showToast(error.message||'Pesanan tidak ditemukan.','error');}
}
function renderReceiptSummary(order){
  const summary=document.getElementById('receipt-order-summary');
  if(!summary||!order)return;
  const date=order.created_at?new Date(String(order.created_at).replace(' ','T')).toLocaleString('id-ID'):'-';
  const lines=(order.items||[]).map(item=>`<div class="flex justify-between gap-3 text-[11px]"><span>${escapeHtml(item.product_name_snapshot)} × ${Number(item.quantity)}</span><span class="whitespace-nowrap">${formatRupiah(Number(item.line_total||item.unit_price*item.quantity))}</span></div>`).join('');
  summary.innerHTML=`<div class="flex justify-between gap-2 mb-2"><strong class="text-xs text-brand-roast">Struk LouMart</strong><span class="text-[10px] text-brand-muted">${escapeHtml(date)}</span></div>
    <div class="text-[10px] text-brand-muted mb-2">${escapeHtml(order.customer_name||'')} · ${escapeHtml(order.customer_phone||'')}<br>${escapeHtml(order.shipping_address||'')}</div>
    <div class="space-y-1 border-y border-dashed border-orange-200 py-2">${lines||'<span class="text-[11px] text-brand-muted">Rincian item tidak tersedia.</span>'}</div>
    <div class="mt-2 space-y-1 text-[11px]">
      <div class="flex justify-between"><span>Subtotal</span><span>${formatRupiah(order.subtotal)}</span></div>
      <div class="flex justify-between"><span>Diskon</span><span>−${formatRupiah(order.discount_amount)}</span></div>
      <div class="flex justify-between"><span>Pengiriman</span><span>${formatRupiah(order.shipping_cost)}</span></div>
      <div class="flex justify-between border-t border-orange-100 pt-1 font-extrabold text-brand-primary"><span>Total</span><span>${formatRupiah(order.grand_total)}</span></div>
      <div class="text-brand-muted">Pembayaran: ${escapeHtml(order.payment_method||'-')}</div>
    </div>`;
  summary.classList.remove('hidden');
}

function closeMyOrdersModal(){const modal=document.getElementById('my-orders-modal');modal?.classList.add('hidden');modal?.classList.remove('flex');}
async function openMyOrdersModal(){
  document.getElementById('account-dropdown')?.classList.add('hidden');
  const modal=document.getElementById('my-orders-modal'),list=document.getElementById('my-orders-list');
  if(!currentBuyer){openBuyerAuthModal();return;}
  modal?.classList.remove('hidden');modal?.classList.add('flex');
  if(list)list.innerHTML='<p class="text-center text-sm text-brand-muted py-8">Memuat riwayat pesanan...</p>';
  try{
    const orders=await apiRequest('/api/pesanan?mine=1');
    if(!Array.isArray(orders)||!orders.length){if(list)list.innerHTML='<p class="text-center text-sm text-brand-muted py-8">Belum ada pesanan pada akun ini.</p>';return;}
    if(list)list.innerHTML=orders.map(order=>{
      const items=(order.items||[]).map(item=>`${escapeHtml(item.product_name_snapshot)} × ${Number(item.quantity)}`).join(', ')||'Rincian produk tidak tersedia';
      return `<button type="button" onclick="selectMyOrder('${escapeHtml(order.id)}')" class="w-full text-left rounded-2xl border border-orange-100 bg-[#FFF9F2] hover:bg-orange-50 p-4 transition">
        <div class="flex items-center justify-between gap-3"><strong class="text-sm text-brand-primary">${escapeHtml(order.id)}</strong><span class="rounded-full bg-white border border-orange-200 px-2.5 py-1 text-[10px] font-bold text-brand-roast">${escapeHtml(order.status)}</span></div>
        <p class="text-[10px] text-brand-muted mt-1">${escapeHtml(order.created_at||'')}</p><p class="text-xs text-brand-roast mt-2 line-clamp-2">${items}</p>
        <p class="text-sm font-extrabold text-brand-primary mt-2">${formatRupiah(order.grand_total)}</p>
      </button>`;
    }).join('');
  }catch(error){if(list)list.innerHTML=`<p class="text-center text-sm text-rose-700 py-8">${escapeHtml(error.message||'Riwayat pesanan gagal dimuat.')}</p>`;}
}
async function selectMyOrder(id){
  closeMyOrdersModal();
  const input=document.getElementById('track-search-input');
  if(input)input.value=id;
  await renderOrderTracking(id);
}

function updateBuyerAuthUI() {
  const label=document.getElementById('auth-header-label'),avatar=document.getElementById('buyer-header-avatar');
  const name=currentBuyer?.name||'', initials=name.split(/\s+/).map(part=>part[0]||'').slice(0,2).join('').toUpperCase()||'LM';
  if(currentBuyer){
    setText('auth-header-label',name.split(' ')[0]);setText('dropdown-user-name',name);setText('dropdown-user-meta',currentBuyer.email);
    setText('dropdown-user-avatar',initials);setText('dropdown-user-badge',currentBuyer.provider==='google'?'✓ Terhubung Akun Google':'✓ Member LouMart');
    if(avatar){avatar.className='w-5 h-5 rounded-full bg-gradient-to-br from-orange-500 to-brand-primary text-white text-[9.5px] font-extrabold flex items-center justify-center';avatar.textContent=initials;}
    const user=currentBuyer;
    const n=document.getElementById('checkout-name'),p=document.getElementById('checkout-phone'),a=document.getElementById('checkout-address');
    if(n&&!n.value)n.value=user.name;if(p&&!p.value&&user.phone)p.value=user.phone;if(a&&!a.value&&user.default_address)a.value=user.default_address;
  }else{if(label)label.textContent='Masuk';if(avatar){avatar.className='w-5 h-5 rounded-full bg-orange-50 flex items-center justify-center overflow-hidden flex-shrink-0';avatar.innerHTML='<span class="text-[9px] font-bold text-brand-primary">LM</span>';}}
}

function handleAccountButtonClick(event){event?.stopPropagation();if(currentBuyer)document.getElementById('account-dropdown')?.classList.toggle('hidden');else openBuyerAuthModal();}
function openBuyerAuthModal(){document.getElementById('account-dropdown')?.classList.add('hidden');const modal=document.getElementById('auth-modal');modal?.classList.remove('hidden');modal?.classList.add('flex');}
function closeAuthModal(){const modal=document.getElementById('auth-modal');modal?.classList.add('hidden');modal?.classList.remove('flex');}
async function handleBuyerGoogleCredential(response){
  try{
    const result=await apiRequest('/api/auth/google',{method:'POST',body:JSON.stringify({credential:response.credential,context:'buyer'})});
    currentBuyer={...result.user,provider:'google'};
    updateBuyerAuthUI();closeAuthModal();
    showToast(`Berhasil masuk dengan Google sebagai ${currentBuyer.name}!`,'success');
  }catch(error){showToast(error.message||'Login Google gagal.','error');}
}
async function initializeBuyerGoogle(){
  try{
    const config=await apiRequest('/api/auth/config');
    if(!config?.google_client_id){showToast('Google Login belum dikonfigurasi. Isi GOOGLE_CLIENT_ID di .env.','error');return;}
    const renderButton=()=>{
      if(buyerGoogleInitialized)return;
      if(!window.google?.accounts?.id){showToast('Layanan Google Identity Services gagal dimuat.','error');return;}
      const container=document.getElementById('buyer-google-btn');
      if(!container)return;
      window.google.accounts.id.initialize({client_id:config.google_client_id,callback:handleBuyerGoogleCredential});
      window.google.accounts.id.renderButton(container,{type:'standard',theme:'outline',size:'large',shape:'pill',text:'continue_with',width:320,locale:'id'});
      buyerGoogleInitialized=true;
    };
    let attempts=0;
    const waitForGoogle=()=>{
      if(window.google?.accounts?.id){renderButton();return;}
      if(attempts++<100){window.setTimeout(waitForGoogle,100);return;}
      showToast('Layanan Google Identity Services gagal dimuat.','error');
    };
    waitForGoogle();
  }catch(error){showToast(error.message||'Konfigurasi Google Login gagal dimuat.','error');}
}
async function handleLoginSubmit(event){
  event.preventDefault();
  try{
    const result=await apiRequest('/api/auth/login',{method:'POST',body:JSON.stringify({email:document.getElementById('login-email').value.trim(),password:document.getElementById('login-password').value})});
    currentBuyer={...result.user,provider:'email'};updateBuyerAuthUI();closeAuthModal();showToast(`Selamat datang kembali, ${currentBuyer.name}!`,'success');
  }catch(error){showToast(error.message||'Login gagal.','error');}
}
async function logoutUser(){
  try{await apiRequest('/api/auth/logout',{method:'POST',body:'{}'});currentBuyer=null;updateBuyerAuthUI();document.getElementById('account-dropdown')?.classList.add('hidden');showToast('Anda telah keluar dari akun pembeli.','success');}
  catch(error){showToast(error.message||'Logout gagal.','error');}
}

function copyVoucherCode(){
  navigator.clipboard?.writeText('LOUMARTHEMAT').then(()=>showToast('Kode voucher LOUMARTHEMAT berhasil disalin!','success')).catch(()=>showToast('Kode voucher: LOUMARTHEMAT'));
}
function toggleCsChat(){
  const panel=document.getElementById('cs-chat-panel');if(!panel)return;
  const hidden=panel.classList.contains('hidden');panel.classList.toggle('hidden',!hidden);panel.classList.toggle('flex',hidden);renderCsMessages();
}
function renderCsMessages(){
  const feed=document.getElementById('cs-chat-messages');if(!feed)return;
  feed.innerHTML=csMessages.map(message=>message.sender==='cs'?`<div class="flex items-start gap-2.5"><div class="w-7 h-7 rounded-full bg-gradient-to-br from-orange-400 to-brand-primary text-white text-[10px] font-extrabold flex items-center justify-center flex-shrink-0">LM</div><div class="bg-white border border-orange-100 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-brand-roast shadow-2xs max-w-[82%] leading-[1.6]"><p>${message.text}</p><span class="block text-[9.5px] text-stone-400 mt-1">${escapeHtml(message.time)}</span></div></div>`:`<div class="flex justify-end"><div class="bg-gradient-to-br from-[#F97316] to-[#C2410C] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 shadow-warm-sm max-w-[82%] leading-[1.6]"><p>${escapeHtml(message.text)}</p><span class="block text-[9.5px] text-orange-100 mt-1 text-right">${escapeHtml(message.time)}</span></div></div>`).join('');
  feed.scrollTop=feed.scrollHeight;
}
function sendQuickCsReply(text){
  csMessages.push({sender:'user',time:'Baru saja',text});renderCsMessages();
  const typing=document.getElementById('cs-typing-indicator');typing?.classList.remove('hidden');
  window.setTimeout(()=>{typing?.classList.add('hidden');let reply='Terima kasih telah menghubungi LouMart Care! Tim CS kami siap membantu kebutuhan belanja harian Anda.';const query=text.toLowerCase();
    if(query.includes('pesanan'))reply=`Status pesanan <strong>${escapeHtml(activeTrackedOrderId||'belum dipilih')}</strong> dapat dilihat di panel pelacakan pesanan.`;
    else if(query.includes('promo'))reply='Belanja minimal <strong>Rp100.000</strong> mendapat <strong>Gratis Ongkir</strong>! Gunakan kode voucher <strong>LOUMARTHEMAT</strong> untuk diskon 10%.';
    else if(query.includes('retur'))reply='LouMart memberikan <strong>Garansi Retur Bebas 7 Hari</strong> untuk produk rusak atau kurang segar.';
    csMessages.push({sender:'cs',time:'Baru saja',text:reply});renderCsMessages();},650);
}
function handleCsChatSubmit(event){event.preventDefault();const input=document.getElementById('cs-chat-input'),value=input?.value.trim();if(!value)return;input.value='';sendQuickCsReply(value);}

function startFlashCountdown(){
  let remaining=4*3600+45*60;
  const tick=()=>{remaining=remaining>0?remaining-1:4*3600+45*60;setText('flash-hours',String(Math.floor(remaining/3600)).padStart(2,'0'));setText('flash-minutes',String(Math.floor((remaining%3600)/60)).padStart(2,'0'));setText('flash-seconds',String(remaining%60).padStart(2,'0'));};
  tick();window.setInterval(tick,1000);
}

async function initializeBuyer() {
  updateCartUI();renderCsMessages();startFlashCountdown();
  initializeBuyerGoogle();
  document.addEventListener('click',event=>{
    const wrapper=document.getElementById('buyer-account-wrapper'),dropdown=document.getElementById('account-dropdown');
    if(wrapper&&dropdown&&!wrapper.contains(event.target))dropdown.classList.add('hidden');
    const promoButton=event.target.closest('[data-promo-category]');
    if(promoButton){selectCategory(promoButton.dataset.promoCategory);document.getElementById('featured-products')?.scrollIntoView({behavior:'smooth'});}
  });
  const tasks=[loadProducts(),loadStore()];
  try{
    const result=await apiRequest('/api/auth/me');currentBuyer={...result.user,provider:'email'};updateBuyerAuthUI();
  }catch(error){if(error.status!==401)showToast(error.message||'Sesi pengguna gagal dimuat.','error');}
  if(currentBuyer?.role==='buyer'){
    try{
      const orders=await apiRequest('/api/pesanan?mine=1');
      if(orders.length){const latest=orders[0];const input=document.getElementById('track-search-input');if(input)input.value=latest.id;await renderOrderTracking(latest.id,latest);}
    }catch(error){console.warn('Riwayat pesanan awal belum tersedia:',error.message);}
  }
  await Promise.all(tasks);
}

window.selectCategory=selectCategory;window.filterProductsBySearch=filterProductsBySearch;
window.handleSearch=handleSearch;window.resetFilters=resetFilters;window.renderProducts=renderProducts;
window.addToCart=addToCart;window.addCustomBundleToCart=addCustomBundleToCart;window.addBundleToCart=addBundleToCart;
window.openProductDetailModal=openProductDetailModal;window.closeProductDetailModal=closeProductDetailModal;
window.changeDetailQuantity=changeDetailQuantity;window.addDetailProductToCart=addDetailProductToCart;
window.changeCartQty=changeCartQty;window.toggleCartDrawer=toggleCartDrawer;window.applyCheckoutVoucher=applyCheckoutVoucher;
window.detectUserGPS=detectUserGPS;window.handleQuickCheckout=handleQuickCheckout;window.renderOrderTracking=renderOrderTracking;
window.handleAccountButtonClick=handleAccountButtonClick;window.openBuyerAuthModal=openBuyerAuthModal;
window.closeAuthModal=closeAuthModal;
window.handleLoginSubmit=handleLoginSubmit;window.logoutUser=logoutUser;window.copyVoucherCode=copyVoucherCode;
window.openMyOrdersModal=openMyOrdersModal;window.closeMyOrdersModal=closeMyOrdersModal;window.selectMyOrder=selectMyOrder;
window.toggleCsChat=toggleCsChat;window.sendQuickCsReply=sendQuickCsReply;window.handleCsChatSubmit=handleCsChatSubmit;

document.addEventListener('DOMContentLoaded',initializeBuyer);
