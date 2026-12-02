'use strict';

const ORDER_STATUSES = ['Pesanan Baru', 'Dikemas Toko', 'Diproses Kurir', 'Selesai Diantar', 'Dibatalkan'];
const DEFAULT_HERO_SETTINGS = {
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
const DEFAULT_PROMOS = [
  {id:'promo-1',tag:'Snack Hemat',title:'Diskon Hingga 30%',subtitle:'Keripik Kentang, Biskuit & Camilan Pilihan',cta_text:'Beli Sekarang',badge_text:'-30%',target_category:'Snack',image_url:'https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=600&q=85'},
  {id:'promo-2',tag:'Bumbu Dapur',title:'Potongan s/d 25%',subtitle:'Paket Rempah, Merica, Garam & Bumbu Masak',cta_text:'Klaim Kupon',badge_text:'-25%',target_category:'Bumbu',image_url:'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=600&q=85'},
  {id:'promo-3',tag:'Sarapan Praktis',title:'Beli 1 Gratis 1',subtitle:'Roti Tawar Gandum, Selai & Susu Segar',cta_text:'Serbu Promo',badge_text:'B1G1',target_category:'Sarapan',image_url:'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=85'}
];

let currentSeller = null;
let products = [];
let orders = [];
let heroSettings = {...DEFAULT_HERO_SETTINGS};
let promoBanners = [];
let barChartInstance = null;
let doughnutChartInstance = null;
let resizeChartTimer = null;
let sellerGoogleInitialized = false;

function showSellerToast(message, type = 'success') {
  const container = document.getElementById('seller-toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  const color = type === 'error' ? 'bg-rose-400' : 'bg-emerald-400';
  toast.className = 'bg-brand-roast text-white text-xs font-semibold tracking-[-0.005em] px-4 py-3 rounded-2xl shadow-warm-lg border border-orange-300/40 flex items-center gap-2 pointer-events-auto';
  toast.innerHTML = `<span class="w-2 h-2 rounded-full ${color} flex-shrink-0"></span><span>${escapeHtml(message)}</span>`;
  container.appendChild(toast);
  window.setTimeout(() => toast.remove(), 3500);
}
function handleSellerAccessError(error) {
  if (![401,403].includes(error?.status)) return false;
  const message=error.status===401
    ? 'Sesi penjual berakhir. Silakan masuk kembali.'
    : 'Akses ditolak. Fitur ini khusus akun penjual LouMart.';
  showSellerToast(message,'error');
  openSellerAuthModal();
  return true;
}

function getOrderCustomer(order) { return order.customer_name || 'Pembeli'; }
function getOrderPayment(order) { return order.payment_method || '-'; }
function getOrderTotal(order) { return Number(order.grand_total || 0); }
function getOrderQty(order) { return (order.items || []).reduce((sum,item)=>sum+Number(item.quantity||0),0); }
function getOrderItemsSummary(order) {
  return (order.items || []).map(item => `${item.product_name_snapshot} (${item.quantity}x)`).join(', ') || '-';
}
function formatOrderDate(date) {
  if (!date) return '-';
  const parsed = new Date(String(date).replace(' ', 'T'));
  return Number.isNaN(parsed.getTime()) ? String(date) : parsed.toLocaleString('id-ID',{day:'2-digit',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'});
}

async function loadDashboardData() {
  try {
    const [productRows, orderRows, store] = await Promise.all([
      apiRequest('/api/produk'),
      apiRequest('/api/pesanan'),
      apiRequest('/api/store')
    ]);
    products = Array.isArray(productRows) ? productRows : [];
    const orderList = Array.isArray(orderRows) ? orderRows : [];
    orders = await Promise.all(orderList.map(async order => {
      try { return await apiRequest(`/api/pesanan/${encodeURIComponent(order.id)}`); }
      catch (_) { return {...order,items:[]}; }
    }));
    readStoreConfig(store || {});
    populateHeroForm();
    renderSellerPromoBanners();
    renderSellerDashboard();
    renderAnalyticsCharts();
  } catch (error) {
    showSellerToast(error.message || 'Data Seller Center gagal dimuat.', 'error');
  }
}

function readStoreConfig(store) {
  try {
    const raw = store.hero_nav;
    const parsed = typeof raw === 'string' ? JSON.parse(raw) : (raw || {});
    if (parsed.announcement || parsed.hero) {
      heroSettings = {
        ...DEFAULT_HERO_SETTINGS,
        ...parsed,
        navBadge: parsed.navBadge || parsed.announcement?.badge || DEFAULT_HERO_SETTINGS.navBadge,
        navText: parsed.navText || parsed.announcement?.text || DEFAULT_HERO_SETTINGS.navText,
        navVoucher: parsed.navVoucher || parsed.announcement?.voucher || DEFAULT_HERO_SETTINGS.navVoucher,
        navCtaText: parsed.navCtaText || parsed.announcement?.cta || DEFAULT_HERO_SETTINGS.navCtaText,
        heroBadge: parsed.heroBadge || parsed.hero?.badge || DEFAULT_HERO_SETTINGS.heroBadge,
        heroTitle: parsed.heroTitle || parsed.hero?.title || DEFAULT_HERO_SETTINGS.heroTitle,
        heroDesc: parsed.heroDesc || parsed.hero?.subtitle || DEFAULT_HERO_SETTINGS.heroDesc,
        heroImg: parsed.heroImg || parsed.hero?.image_url || DEFAULT_HERO_SETTINGS.heroImg,
        heroCtaPrimary: parsed.heroCtaPrimary || parsed.hero?.cta_text || DEFAULT_HERO_SETTINGS.heroCtaPrimary,
        heroCaption: parsed.heroCaption || parsed.hero?.caption || DEFAULT_HERO_SETTINGS.heroCaption,
        heroPriceTag: parsed.heroPriceTag || parsed.hero?.price_tag || DEFAULT_HERO_SETTINGS.heroPriceTag
      };
    } else heroSettings = {...DEFAULT_HERO_SETTINGS,...parsed};
  } catch (_) { heroSettings = {...DEFAULT_HERO_SETTINGS}; }
  promoBanners = Array.isArray(store.banners) && store.banners.length
    ? store.banners.map(normalizeBanner) : DEFAULT_PROMOS.map(item=>({...item}));
}

function normalizeBanner(banner,index) {
  const fallback = DEFAULT_PROMOS[index] || DEFAULT_PROMOS[0];
  return {
    id:banner.id || fallback.id,
    tag:banner.tag || fallback.tag,
    title:banner.title || fallback.title,
    subtitle:banner.subtitle || fallback.subtitle,
    cta_text:banner.cta_text || banner.ctaText || fallback.cta_text,
    badge_text:banner.badge_text || banner.badgeText || fallback.badge_text,
    target_category:banner.target_category || banner.category || fallback.target_category,
    image_url:banner.image_url || banner.img || fallback.image_url
  };
}

function populateHeroForm() {
  const inputs = {
    'nav-badge-input':'navBadge','nav-text-input':'navText','nav-voucher-input':'navVoucher',
    'nav-cta-input':'navCtaText','hero-badge-input':'heroBadge','hero-title-input':'heroTitle',
    'hero-desc-input':'heroDesc','hero-cta-primary-input':'heroCtaPrimary',
    'hero-cta-secondary-input':'heroCtaSecondary','hero-img-input':'heroImg',
    'hero-caption-input':'heroCaption','hero-price-tag-input':'heroPriceTag'
  };
  Object.entries(inputs).forEach(([id,key])=>{const el=document.getElementById(id);if(el)el.value=heroSettings[key]||'';});
  updateHeroLivePreview();
}

function updateHeroLivePreview() {
  const map = [
    ['preview-nav-badge','nav-badge-input'],['preview-nav-text','nav-text-input'],
    ['preview-nav-voucher','nav-voucher-input'],['preview-hero-badge','hero-badge-input'],
    ['preview-hero-title','hero-title-input'],['preview-hero-desc','hero-desc-input'],
    ['preview-hero-cta1','hero-cta-primary-input'],['preview-hero-cta2','hero-cta-secondary-input'],
    ['preview-hero-caption','hero-caption-input'],['preview-hero-price','hero-price-tag-input']
  ];
  map.forEach(([preview,input])=>{const val=document.getElementById(input)?.value; if(val)setText(preview,val);});
  const image=document.getElementById('preview-hero-img'),url=document.getElementById('hero-img-input')?.value;
  if(image&&url)image.src=url;
}
function setText(id,value){const el=document.getElementById(id);if(el)el.textContent=value??'';}

function readHeroForm() {
  const value=(id,key)=>document.getElementById(id)?.value.trim()||DEFAULT_HERO_SETTINGS[key];
  return {
    navBadge:value('nav-badge-input','navBadge'),navText:value('nav-text-input','navText'),
    navVoucher:value('nav-voucher-input','navVoucher').toUpperCase(),navCtaText:value('nav-cta-input','navCtaText'),
    heroBadge:value('hero-badge-input','heroBadge'),heroTitle:value('hero-title-input','heroTitle'),
    heroDesc:value('hero-desc-input','heroDesc'),heroCtaPrimary:value('hero-cta-primary-input','heroCtaPrimary'),
    heroCtaSecondary:value('hero-cta-secondary-input','heroCtaSecondary'),heroImg:value('hero-img-input','heroImg'),
    heroCaption:value('hero-caption-input','heroCaption'),heroPriceTag:value('hero-price-tag-input','heroPriceTag')
  };
}
async function saveHeroAndNavbarSettings() {
  heroSettings=readHeroForm();updateHeroLivePreview();
  try{await apiRequest('/api/store/hero',{method:'PUT',body:JSON.stringify(heroSettings)});showSellerToast('Hero Banner & Teks Promo Navbar berhasil disimpan!');}
  catch(error){if(!handleSellerAccessError(error))showSellerToast(error.message||'Pengaturan hero gagal disimpan.','error');}
}
function resetDefaultHeroAndNavbar(){heroSettings={...DEFAULT_HERO_SETTINGS};populateHeroForm();showSellerToast('Form hero dikembalikan ke pengaturan bawaan. Klik Simpan untuk menerapkan.');}
function applyHeroPreset(url){const input=document.getElementById('hero-img-input');if(input){input.value=url;updateHeroLivePreview();}}
async function handleHeroFileUpload(event) {
  const file=event.target.files?.[0];if(!file)return;
  const form=new FormData();form.append('image',file);
  try{
    const result=await apiRequest('/api/upload',{method:'POST',body:form});
    const input=document.getElementById('hero-img-input');if(input)input.value=result.url;
    updateHeroLivePreview();showSellerToast('Foto Hero Banner berhasil diunggah ke server.');
  }catch(error){if(!handleSellerAccessError(error))showSellerToast(error.message||'Unggah foto gagal.','error');}
  finally{event.target.value='';}
}

function renderSellerPromoBanners() {
  const grid=document.getElementById('seller-promo-banners-grid');if(!grid)return;
  const rows=[...promoBanners];
  while(rows.length<3)rows.push({...DEFAULT_PROMOS[rows.length]});
  grid.innerHTML=rows.slice(0,3).map((banner,index)=>`<div class="rounded-2xl bg-brand-canvas/80 p-4 border border-orange-200/80 space-y-3 ${index===2?'md:col-span-2 lg:col-span-1':''}">
    <div class="flex items-center justify-between"><span class="text-xs font-extrabold text-brand-primary">Banner #${index+1} (${escapeHtml(banner.badge_text)})</span></div>
    <div class="h-32 sm:h-28 rounded-xl overflow-hidden bg-white border border-orange-100"><img id="banner-preview-img-${index}" src="${escapeHtml(banner.image_url)}" alt="${escapeHtml(banner.title)}" class="w-full h-full object-cover"></div>
    <div class="grid grid-cols-2 gap-2"><div><label class="block text-[10px] font-semibold text-brand-muted mb-0.5">Label Kategori</label><input id="banner-tag-${index}" type="text" value="${escapeHtml(banner.tag)}" class="w-full rounded-xl border-orange-200 text-xs py-1.5 px-2.5 font-bold"></div>
    <div><label class="block text-[10px] font-semibold text-brand-muted mb-0.5">Badge Promo</label><input id="banner-badge-${index}" type="text" value="${escapeHtml(banner.badge_text)}" class="w-full rounded-xl border-orange-200 text-xs py-1.5 px-2.5 font-extrabold"></div></div>
    <div><label class="block text-[10px] font-semibold text-brand-muted mb-0.5">Judul Promo</label><input id="banner-title-${index}" type="text" value="${escapeHtml(banner.title)}" class="w-full rounded-xl border-orange-200 text-xs py-1.5 px-2.5 font-extrabold"></div>
    <div><label class="block text-[10px] font-semibold text-brand-muted mb-0.5">Subjudul Singkat</label><input id="banner-sub-${index}" type="text" value="${escapeHtml(banner.subtitle)}" class="w-full rounded-xl border-orange-200 text-xs font-medium py-1.5 px-2.5"></div>
    <div><label class="block text-[10px] font-semibold text-brand-muted mb-0.5">URL Gambar</label><input id="banner-img-${index}" type="text" value="${escapeHtml(banner.image_url)}" class="w-full rounded-xl border-orange-200 text-xs font-medium py-1.5 px-2.5"></div>
    </div>`).join('');
  grid.querySelectorAll('[id^="banner-img-"]').forEach(input=>input.addEventListener('input',()=>{
    const index=input.id.split('-').at(-1),img=document.getElementById(`banner-preview-img-${index}`);if(img)img.src=input.value;
  }));
}
async function savePromoBanners() {
  const outgoing=promoBanners.slice(0,3).map((banner,index)=>({
    ...banner,tag:document.getElementById(`banner-tag-${index}`)?.value.trim()||banner.tag,
    badge_text:document.getElementById(`banner-badge-${index}`)?.value.trim()||banner.badge_text,
    title:document.getElementById(`banner-title-${index}`)?.value.trim()||banner.title,
    subtitle:document.getElementById(`banner-sub-${index}`)?.value.trim()||banner.subtitle,
    image_url:document.getElementById(`banner-img-${index}`)?.value.trim()||banner.image_url
  }));
  try{await apiRequest('/api/store/banners',{method:'PUT',body:JSON.stringify({banners:outgoing})});promoBanners=outgoing;renderSellerPromoBanners();showSellerToast('Perubahan Banner Promo berhasil disimpan!');}
  catch(error){if(!handleSellerAccessError(error))showSellerToast(error.message||'Banner promo gagal disimpan.','error');}
}
function resetDefaultPromoBanners(){promoBanners=DEFAULT_PROMOS.map(item=>({...item}));renderSellerPromoBanners();showSellerToast('Banner bawaan dimuat. Klik Simpan untuk menerapkan.');}

function getFilteredSalesOrders() {
  const query=(document.getElementById('sales-search-input')?.value||'').trim().toLowerCase();
  const status=document.getElementById('sales-status-filter')?.value||'Semua';
  const payment=document.getElementById('sales-payment-filter')?.value||'Semua';
  return orders.filter(order=>(status==='Semua'||order.status===status)&&(payment==='Semua'||getOrderPayment(order)===payment)&&
    (!query||`${order.id} ${getOrderCustomer(order)} ${getOrderItemsSummary(order)}`.toLowerCase().includes(query)));
}
function statusBadge(status) {
  const colors={'Selesai Diantar':'bg-emerald-50 text-emerald-700 border-emerald-200','Diproses Kurir':'bg-sky-50 text-sky-700 border-sky-200','Dikemas Toko':'bg-amber-50 text-amber-800 border-amber-200','Dibatalkan':'bg-rose-50 text-rose-700 border-rose-200','Pesanan Baru':'bg-orange-50 text-brand-primary border-orange-200'};
  return `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[10.5px] font-bold ${colors[status]||colors['Pesanan Baru']}"><span class="w-1.5 h-1.5 rounded-full bg-current"></span>${escapeHtml(status)}</span>`;
}
function renderSalesReport() {
  const list=getFilteredSalesOrders(),revenue=list.reduce((sum,o)=>sum+getOrderTotal(o),0);
  const net=list.filter(o=>o.status==='Selesai Diantar').reduce((sum,o)=>sum+getOrderTotal(o),0);
  const quantity=list.reduce((sum,o)=>sum+getOrderQty(o),0);
  setText('sales-kpi-omzet',formatRupiah(revenue));setText('sales-kpi-count-sub',`${list.length} transaksi tercatat`);
  setText('sales-kpi-net',formatRupiah(net));setText('sales-kpi-items',`${quantity} Item`);
  setText('sales-kpi-avg',formatRupiah(list.length?Math.round(revenue/list.length):0));
  setText('sales-showing-label',`Menampilkan ${list.length} dari ${orders.length} transaksi`);
  setText('sales-footer-qty',quantity);setText('sales-footer-total',formatRupiah(revenue));
  const tbody=document.getElementById('sales-report-tbody');if(!tbody)return;
  if(!list.length){tbody.innerHTML='<tr><td colspan="8" class="py-10 px-4 text-center text-xs text-brand-muted">Tidak ada data transaksi yang sesuai dengan filter pencarian.</td></tr>';return;}
  tbody.innerHTML=list.map(order=>`<tr class="hover:bg-[#FFF9F2]/75 transition">
    <td class="py-3.5 px-4 font-extrabold text-brand-primary tracking-[0.03em] whitespace-nowrap">${escapeHtml(order.id)}</td>
    <td class="py-3.5 px-4 text-[11.5px] font-medium text-brand-muted whitespace-nowrap">${escapeHtml(formatOrderDate(order.created_at))}</td>
    <td class="py-3.5 px-4 font-bold text-brand-roast whitespace-nowrap">${escapeHtml(getOrderCustomer(order))}</td>
    <td class="py-3.5 px-4 text-[11.5px] text-brand-muted max-w-xs leading-[1.5]">${escapeHtml(getOrderItemsSummary(order))}</td>
    <td class="py-3.5 px-4 text-center font-extrabold text-brand-roast">${getOrderQty(order)}</td>
    <td class="py-3.5 px-4 whitespace-nowrap"><span class="px-2.5 py-1 rounded-lg bg-stone-100 text-brand-roast text-[11px] font-semibold">${escapeHtml(getOrderPayment(order))}</span></td>
    <td class="py-3.5 px-4 whitespace-nowrap">${statusBadge(order.status)}</td>
    <td class="py-3.5 px-4 text-right font-extrabold text-brand-roast whitespace-nowrap">${formatRupiah(getOrderTotal(order))}</td>
    </tr>`).join('');
}
function resetSalesFilters(){['sales-search-input','sales-status-filter','sales-payment-filter'].forEach((id,index)=>{const el=document.getElementById(id);if(el)el.value=index===0?'':'Semua';});renderSalesReport();}

function exportSalesToExcel(scope='filtered') {
  const data=scope==='all'?orders:getFilteredSalesOrders();
  if(!data.length){showSellerToast('Tidak ada data transaksi untuk di-export ke Excel.','error');return;}
  if(typeof XLSX==='undefined'){showSellerToast('Pustaka Excel belum tersedia.','error');return;}
  const now=new Date(),stamp=now.toLocaleString('id-ID',{day:'2-digit',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'});
  const omzet=data.reduce((sum,o)=>sum+getOrderTotal(o),0),qty=data.reduce((sum,o)=>sum+getOrderQty(o),0);
  const net=data.filter(o=>o.status==='Selesai Diantar').reduce((sum,o)=>sum+getOrderTotal(o),0);
  const rows=[
    ['LAPORAN HASIL PENJUALAN — LOUMART SELLER CENTER'],['Cabang Toko','LouMart Cilandak (Jakarta Selatan)'],
    ['Waktu Export',stamp],['Cakupan Data',scope==='all'?'Seluruh Transaksi Penjualan':'Data Transaksi Terfilter'],[],
    ['No.','Nomor Invoice','Tanggal & Waktu Transaksi','Nama Pembeli','Rincian Produk Terjual','Total Qty (Item)','Metode Pembayaran','Status Pesanan','Total Penjualan (Rp)','Catatan Pengiriman'],
    ...data.map((o,i)=>[i+1,o.id,formatOrderDate(o.created_at),getOrderCustomer(o),getOrderItemsSummary(o),getOrderQty(o),getOrderPayment(o),o.status,getOrderTotal(o),o.courier_note||'-']),
    [],['','','','TOTAL KESELURUHAN',`${data.length} Transaksi`,qty,'','Omzet Kotor (Rp)',omzet,''],
    ['','','','PENDAPATAN SELESAI DIANTAR','','','','Pendapatan Bersih (Rp)',net,'']
  ];
  const sheet=XLSX.utils.aoa_to_sheet(rows);sheet['!cols']=[{wch:6},{wch:18},{wch:22},{wch:22},{wch:48},{wch:16},{wch:24},{wch:20},{wch:22},{wch:34}];
  const workbook=XLSX.utils.book_new();XLSX.utils.book_append_sheet(workbook,sheet,'Hasil Penjualan');
  const filename=`Laporan_Hasil_Penjualan_LouMart_${now.toISOString().slice(0,10)}.xlsx`;
  XLSX.writeFile(workbook,filename);showSellerToast(`Berhasil mengunduh ${filename} (${data.length} transaksi)!`);
}

function renderAnalyticsCharts() {
  if(typeof Chart==='undefined')return;
  const compact=window.innerWidth<640;
  const canvas=document.getElementById('seller-bar-chart');
  if(canvas){
    barChartInstance?.destroy();
    const days=[];
    for(let i=6;i>=0;i--){const d=new Date();d.setDate(d.getDate()-i);days.push(d);}
    const labels=days.map(day=>day.toLocaleDateString('id-ID',{weekday:'short'}));
    const revenue=days.map(day=>orders.filter(order=>{const date=new Date(String(order.created_at||'').replace(' ','T'));return !Number.isNaN(date.getTime())&&date.toDateString()===day.toDateString()&&order.status!=='Dibatalkan';}).reduce((sum,order)=>sum+getOrderTotal(order),0));
    const context=canvas.getContext('2d');
    const revenueGradient=context.createLinearGradient(0,0,0,260);
    revenueGradient.addColorStop(0,'#EA580C');
    revenueGradient.addColorStop(0.55,'#F97316');
    revenueGradient.addColorStop(1,'rgba(251,146,60,.35)');
    const targetGradient=context.createLinearGradient(0,0,0,260);
    targetGradient.addColorStop(0,'rgba(253,186,116,.85)');
    targetGradient.addColorStop(1,'rgba(254,215,170,.25)');
    const targets=[500000,500000,550000,600000,750000,950000,900000];
    barChartInstance=new Chart(canvas,{type:'bar',data:{labels,datasets:[
      {
        label:'Pendapatan (Rp)',data:revenue,backgroundColor:revenueGradient,
        hoverBackgroundColor:'#C2410C',
        borderRadius:{topLeft:10,topRight:10,bottomLeft:4,bottomRight:4},
        borderSkipped:false,barPercentage:.62,categoryPercentage:.72
      },
      {
        label:'Target Harian (Rp)',data:targets,backgroundColor:targetGradient,
        borderColor:'rgba(234,88,12,.35)',borderWidth:1,
        borderRadius:{topLeft:10,topRight:10,bottomLeft:4,bottomRight:4},
        borderSkipped:false,barPercentage:.62,categoryPercentage:.72
      }
    ]},options:{
      responsive:true,maintainAspectRatio:false,
      interaction:{mode:'index',intersect:false},
      plugins:{
        legend:{
          position:'top',align:compact?'center':'end',
          labels:{
            usePointStyle:true,pointStyle:'circle',boxWidth:8,padding:compact?10:16,
            font:{family:'Plus Jakarta Sans',size:compact?10:11,weight:'700'},color:'#432818'
          }
        },
        tooltip:{
          backgroundColor:'rgba(45,26,16,.94)',
          titleFont:{family:'Plus Jakarta Sans',size:12,weight:'800'},
          bodyFont:{family:'Plus Jakarta Sans',size:11,weight:'600'},
          padding:12,cornerRadius:14,displayColors:true,
          callbacks:{label:ctx=>` ${ctx.dataset.label}: ${formatRupiah(ctx.raw)}`}
        }
      },
      scales:{
        y:{
          beginAtZero:true,border:{display:false},
          grid:{color:'rgba(234,88,12,.08)',tickLength:0},
          ticks:{font:{family:'Plus Jakarta Sans',size:10.5,weight:'600'},color:'#7C6354',callback:value=>formatRupiah(value)}
        },
        x:{
          border:{display:false},grid:{display:false},
          ticks:{font:{family:'Plus Jakarta Sans',size:11,weight:'700'},color:'#432818'}
        }
      }
    }});
  }
  const doughnut=document.getElementById('seller-doughnut-chart');
  if(doughnut){
    doughnutChartInstance?.destroy();const groups={};products.forEach(product=>groups[product.category]=(groups[product.category]||0)+1);
    doughnutChartInstance=new Chart(doughnut,{type:'doughnut',data:{
      labels:Object.keys(groups),
      datasets:[{
        data:Object.values(groups),
        backgroundColor:['#EA580C','#F59E0B','#10B981','#0EA5E9','#F43F5E','#8B5CF6','#FB923C'],
        borderColor:'#FFFDFB',borderWidth:3,borderRadius:6,spacing:3,hoverOffset:8
      }]
    },options:{
      responsive:true,maintainAspectRatio:false,cutout:'62%',
      plugins:{
        legend:{
          position:compact?'bottom':'right',
          labels:{
            usePointStyle:true,pointStyle:'circle',boxWidth:8,
            font:{family:'Plus Jakarta Sans',size:10.5,weight:'700'},
            color:'#432818',padding:compact?10:12
          }
        },
        tooltip:{
          backgroundColor:'rgba(45,26,16,.94)',
          titleFont:{family:'Plus Jakarta Sans',size:12,weight:'800'},
          bodyFont:{family:'Plus Jakarta Sans',size:11,weight:'600'},
          padding:12,cornerRadius:14,
          callbacks:{label:ctx=>{
            const total=ctx.dataset.data.reduce((a,b)=>a+b,0)||1;
            const percentage=Math.round((ctx.raw/total)*100);
            return ` ${ctx.label}: ${ctx.raw} Produk (${percentage}%)`;
          }}
        }
      }
    }});
  }
}

function renderSellerDashboard() {
  setText('kpi-total-revenue',formatRupiah(orders.reduce((sum,o)=>sum+getOrderTotal(o),0)));
  setText('kpi-active-orders',`${orders.filter(o=>!['Selesai Diantar','Dibatalkan'].includes(o.status)).length} Pesanan`);
  setText('kpi-total-products',`${products.length} Produk`);
  const query=(document.getElementById('seller-product-search')?.value||'').toLowerCase();
  const tbody=document.getElementById('seller-products-tbody');
  renderLowStockAlert();
  if(tbody){
    const rows=products.filter(p=>!query||`${p.name} ${p.category}`.toLowerCase().includes(query));
    tbody.innerHTML=rows.map(product=>`<tr class="hover:bg-brand-canvas/40 transition">
      <td class="py-3 px-3"><div class="flex items-center gap-3"><img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" class="w-11 h-11 rounded-xl object-cover bg-brand-canvas border border-orange-100 flex-shrink-0"><div class="min-w-0"><p class="font-bold text-brand-roast truncate max-w-[220px]">${escapeHtml(product.name)}</p><p class="text-[11px] font-medium text-brand-muted">${escapeHtml(product.weight)}</p></div></div></td>
      <td class="py-3 px-3 whitespace-nowrap"><span class="px-2.5 py-1 rounded-full bg-orange-50 text-brand-primary font-bold">${escapeHtml(product.category)}</span></td>
      <td class="py-3 px-3 font-extrabold text-brand-roast whitespace-nowrap">${formatRupiah(product.price)}</td>
      <td class="py-3 px-3 font-semibold whitespace-nowrap">${escapeHtml(product.discount_label||'-')}${Number(product.is_flash)===1?' • Flash':''}</td>
      <td class="py-3 px-3 text-right space-x-1 whitespace-nowrap"><button type="button" onclick="quickRestock(${Number(product.id)})" class="px-2.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 font-bold">+20</button><button type="button" onclick="openProductModal(${Number(product.id)})" class="px-3 py-1.5 rounded-xl bg-brand-canvas hover:bg-brand-primary text-brand-roast hover:text-white border border-orange-200 font-bold">Edit</button><button type="button" onclick="deleteProduct(${Number(product.id)})" class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-bold">Hapus</button></td></tr>`).join('');
  }
  const list=document.getElementById('seller-orders-list');
  if(list)list.innerHTML=orders.map(order=>`<article class="rounded-2xl bg-white p-4 border border-orange-200/80 shadow-2xs flex flex-col justify-between gap-3"><div class="space-y-1.5">
    <div class="flex items-center justify-between gap-2"><span class="text-xs font-extrabold tracking-[0.04em] text-brand-primary">${escapeHtml(order.id)}</span>${statusBadge(order.status)}</div>
    <p class="text-xs font-bold text-brand-roast">${escapeHtml(getOrderCustomer(order))} • <span class="text-brand-primary">${formatRupiah(getOrderTotal(order))}</span></p>
    <p class="text-[11px] font-medium text-brand-muted line-clamp-2">${escapeHtml(getOrderItemsSummary(order))}</p>
    <p class="text-[10px] text-brand-muted">${escapeHtml(formatOrderDate(order.created_at))} · ${escapeHtml(getOrderPayment(order))}</p></div>
    <select data-order-status data-order-id="${escapeHtml(order.id)}" class="w-full rounded-xl border-orange-200 text-[11px] py-2 px-2.5 font-bold">${ORDER_STATUSES.map(status=>`<option value="${escapeHtml(status)}" ${order.status===status?'selected':''}>${escapeHtml(status)}</option>`).join('')}</select>
    </article>`).join('');
  renderSalesReport();
}
function renderLowStockAlert(){
  const panel=document.getElementById('low-stock-alert');
  const list=document.getElementById('low-stock-alert-list');
  if(!panel||!list)return;
  const critical=products.filter(product=>Number(product.stock)<=5);
  panel.classList.toggle('hidden',critical.length===0);
  list.innerHTML=critical.map(product=>`<div class="flex items-center justify-between gap-3 rounded-xl bg-white/90 border border-rose-100 px-3 py-2">
    <div class="min-w-0"><p class="text-xs font-bold text-brand-roast truncate">${escapeHtml(product.name)}</p><p class="text-[10px] font-semibold text-rose-700">Sisa ${Number(product.stock)} pcs</p></div>
    <button type="button" onclick="quickRestock(${Number(product.id)})" class="px-3 py-1.5 rounded-lg bg-brand-primary hover:bg-brand-dark text-white text-[10px] font-extrabold whitespace-nowrap">+20 Stok</button>
  </div>`).join('');
}
async function quickRestock(id){
  try{
    const result=await apiRequest(`/api/produk/${Number(id)}/restock`,{method:'PATCH',body:JSON.stringify({amount:20})});
    await loadProductsAndOrders();
    showSellerToast(result?.message||'Stok berhasil ditambah 20.');
  }catch(error){
    if(!handleSellerAccessError(error))showSellerToast(error.message||'Restock cepat gagal.','error');
  }
}

async function updateOrderStatus(id,status) {
  const order=orders.find(item=>item.id===id);if(!order)return;
  try{
    await apiRequest(`/api/pesanan/${encodeURIComponent(id)}/status`,{method:'PATCH',body:JSON.stringify({status,courier_note:order.courier_note||'Sedang dikemas di LouMart Cilandak'})});
    await reloadOrdersAndProducts();showSellerToast(`Status pesanan ${id} diperbarui.`);
  }catch(error){if(!handleSellerAccessError(error)){showSellerToast(error.message||'Status pesanan gagal diperbarui.','error');await reloadOrdersAndProducts();}}
}
async function reloadOrdersAndProducts() {
  const [productRows,orderRows]=await Promise.all([apiRequest('/api/produk'),apiRequest('/api/pesanan')]);
  products=Array.isArray(productRows)?productRows:[];
  orders=await Promise.all((Array.isArray(orderRows)?orderRows:[]).map(async order=>{try{return await apiRequest(`/api/pesanan/${encodeURIComponent(order.id)}`);}catch(_){return {...order,items:[]};}}));
  renderSellerDashboard();renderAnalyticsCharts();
}

function openProductModal(id=null) {
  const modal=document.getElementById('product-modal');if(!modal)return;
  const product=id===null?null:products.find(item=>Number(item.id)===Number(id));
  if(id!==null&&!product)return;
  setText('product-modal-title',product?'Edit Produk Katalog':'Tambah Produk Baru');
  document.getElementById('prod-id').value=product?.id||'';
  document.getElementById('prod-name').value=product?.name||'';
  const categorySelect=document.getElementById('prod-category');
  categorySelect.querySelector('option[value="Paket"]')?.remove();
  if(product?.category==='Paket')categorySelect.add(new Option('Paket','Paket'));
  categorySelect.value=product?.category||'Sembako';
  document.getElementById('prod-weight').value=product?.weight||'1 kg';
  document.getElementById('prod-price').value=product?.price||'';
  document.getElementById('prod-old-price').value=product?.old_price||'';
   document.getElementById('prod-img-url').value=product?.image_url||'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=950&q=90';
  modal.classList.remove('hidden');modal.classList.add('flex');
}
function closeProductModal(){const modal=document.getElementById('product-modal');modal?.classList.add('hidden');modal?.classList.remove('flex');}
async function saveProductForm(event) {
  event.preventDefault();const id=document.getElementById('prod-id').value;
  const existing=id?products.find(product=>Number(product.id)===Number(id)):null;
  const payload={
    name:document.getElementById('prod-name').value.trim(),category:document.getElementById('prod-category').value,
    weight:document.getElementById('prod-weight').value.trim(),price:Number(document.getElementById('prod-price').value),
    old_price:document.getElementById('prod-old-price').value?Number(document.getElementById('prod-old-price').value):null,
     discount_label:existing?.discount_label||null,stock:existing?.stock??50,
     rating:existing?.rating??4.9,sold_count:existing?.sold_count??0,
     is_flash:existing?.is_flash??0,image_url:document.getElementById('prod-img-url').value.trim()
  };
  try{
    await apiRequest(id?`/api/produk/${id}`:'/api/produk',{method:id?'PUT':'POST',body:JSON.stringify(payload)});
    await loadProductsAndOrders();closeProductModal();showSellerToast(id?'Produk berhasil diperbarui.':'Produk baru berhasil ditambahkan.');
  }catch(error){if(handleSellerAccessError(error))return;if(error.status===422&&error.errors?.length)error.errors.forEach(message=>showSellerToast(message,'error'));else showSellerToast(error.message||'Produk gagal disimpan.','error');}
}
async function loadProductsAndOrders(){const [p,o]=await Promise.all([apiRequest('/api/produk'),apiRequest('/api/pesanan')]);products=p;orders=await Promise.all(o.map(async item=>{try{return await apiRequest(`/api/pesanan/${encodeURIComponent(item.id)}`);}catch(_){return {...item,items:[]};}}));renderSellerDashboard();renderAnalyticsCharts();}
async function deleteProduct(id) {
  if(!window.confirm('Hapus produk ini dari katalog?'))return;
  try{await apiRequest(`/api/produk/${id}`,{method:'DELETE'});await loadProductsAndOrders();showSellerToast('Produk dihapus dari katalog.');}
  catch(error){if(!handleSellerAccessError(error))showSellerToast(error.message||'Produk gagal dihapus.','error');}
}

function updateSellerAuthUI() {
  const label=document.getElementById('seller-auth-label'),avatar=document.getElementById('seller-account-avatar');
  const pill=document.getElementById('seller-google-status-pill');
  if(!currentSeller){if(label)label.textContent='Masuk';if(pill)pill.textContent='Belum Masuk Akun';return;}
  const initials=currentSeller.name.split(/\s+/).map(part=>part[0]||'').slice(0,2).join('').toUpperCase();
  setText('seller-auth-label',currentSeller.name);setText('seller-dropdown-name',currentSeller.name);setText('seller-dropdown-email',currentSeller.email);
  setText('seller-dropdown-avatar',initials);setText('seller-dropdown-badge',currentSeller.provider==='google'?'✓ Terhubung Akun Google':'✓ Akun Mitra Terverifikasi');
  if(avatar){avatar.className='w-5 h-5 rounded-full bg-gradient-to-br from-orange-500 to-brand-primary text-white text-[9px] font-extrabold flex items-center justify-center';avatar.textContent=initials;}
  if(pill)pill.textContent=`${currentSeller.provider==='google'?'Google':'Mitra'}: ${currentSeller.email}`;
}
function handleSellerAccountClick(event){event?.stopPropagation();if(currentSeller)document.getElementById('seller-account-dropdown')?.classList.toggle('hidden');else openSellerAuthModal();}
function openSellerAuthModal(){document.getElementById('seller-account-dropdown')?.classList.add('hidden');const modal=document.getElementById('seller-auth-modal');modal?.classList.remove('hidden');modal?.classList.add('flex');}
function closeSellerAuthModal(){const modal=document.getElementById('seller-auth-modal');modal?.classList.add('hidden');modal?.classList.remove('flex');}
async function sellerLogin(payload,provider='email') {
  try{
    const result=await apiRequest('/api/auth/login',{method:'POST',body:JSON.stringify({...payload,role:'seller'})});
    if(result.user?.role!=='seller'){await apiRequest('/api/auth/logout',{method:'POST',body:'{}'});throw new Error('Akun ini bukan akun penjual.');}
    currentSeller={...result.user,provider};updateSellerAuthUI();closeSellerAuthModal();
    showSellerToast(`Selamat datang di Seller Center, ${currentSeller.name}!`);
    await loadDashboardData();
  }catch(error){showSellerToast(error.message||'Login penjual gagal.','error');}
}
function handleSellerEmailLogin(event){event.preventDefault();sellerLogin({email:document.getElementById('seller-login-email').value.trim(),password:document.getElementById('seller-login-password').value});}
async function handleSellerGoogleCredential(response){
  try{
    const result=await apiRequest('/api/auth/google',{method:'POST',body:JSON.stringify({credential:response.credential,context:'seller'})});
    currentSeller={...result.user,provider:'google'};updateSellerAuthUI();closeSellerAuthModal();
    showSellerToast(`Selamat datang di Seller Center, ${currentSeller.name}!`);
    await loadDashboardData();
  }catch(error){showSellerToast(error.message||'Login Google penjual gagal.','error');}
}
async function initializeSellerGoogle(){
  try{
    const config=await apiRequest('/api/auth/config');
    if(!config?.google_client_id){showSellerToast('Google Login belum dikonfigurasi. Isi GOOGLE_CLIENT_ID di .env.','error');return;}
    const renderButton=()=>{
      if(sellerGoogleInitialized)return;
      if(!window.google?.accounts?.id){showSellerToast('Layanan Google Identity Services gagal dimuat.','error');return;}
      const container=document.getElementById('seller-google-btn');
      if(!container)return;
      window.google.accounts.id.initialize({client_id:config.google_client_id,callback:handleSellerGoogleCredential});
      window.google.accounts.id.renderButton(container,{type:'standard',theme:'outline',size:'large',shape:'pill',text:'continue_with',width:320,locale:'id'});
      sellerGoogleInitialized=true;
    };
    let attempts=0;
    const waitForGoogle=()=>{
      if(window.google?.accounts?.id){renderButton();return;}
      if(attempts++<100){window.setTimeout(waitForGoogle,100);return;}
      showSellerToast('Layanan Google Identity Services gagal dimuat.','error');
    };
    waitForGoogle();
  }catch(error){showSellerToast(error.message||'Konfigurasi Google Login gagal dimuat.','error');}
}
async function logoutSeller(){try{await apiRequest('/api/auth/logout',{method:'POST',body:'{}'});currentSeller=null;updateSellerAuthUI();document.getElementById('seller-account-dropdown')?.classList.add('hidden');showSellerToast('Anda telah keluar dari portal penjual.');}catch(error){showSellerToast(error.message||'Logout gagal.','error');}}

async function initializeSeller() {
  initializeSellerGoogle();
  document.addEventListener('click',event=>{const wrapper=document.getElementById('seller-account-wrapper'),dropdown=document.getElementById('seller-account-dropdown');if(wrapper&&dropdown&&!wrapper.contains(event.target))dropdown.classList.add('hidden');});
  document.getElementById('seller-orders-list')?.addEventListener('change',event=>{const select=event.target.closest('[data-order-status]');if(select)updateOrderStatus(select.dataset.orderId,select.value);});
  window.addEventListener('resize',()=>{window.clearTimeout(resizeChartTimer);resizeChartTimer=window.setTimeout(renderAnalyticsCharts,250);});
  try{
    const result=await apiRequest('/api/auth/me');
    if(result.user?.role!=='seller'){openSellerAuthModal();return;}
    currentSeller={...result.user,provider:'email'};updateSellerAuthUI();
    await loadDashboardData();
  }catch(_){openSellerAuthModal();}
}

window.updateHeroLivePreview=updateHeroLivePreview;window.saveHeroAndNavbarSettings=saveHeroAndNavbarSettings;
window.resetDefaultHeroAndNavbar=resetDefaultHeroAndNavbar;window.applyHeroPreset=applyHeroPreset;
window.handleHeroFileUpload=handleHeroFileUpload;window.renderSellerPromoBanners=renderSellerPromoBanners;
window.savePromoBanners=savePromoBanners;window.resetDefaultPromoBanners=resetDefaultPromoBanners;
window.renderSalesReport=renderSalesReport;window.resetSalesFilters=resetSalesFilters;window.exportSalesToExcel=exportSalesToExcel;
window.renderSellerDashboard=renderSellerDashboard;window.updateOrderStatus=updateOrderStatus;window.quickRestock=quickRestock;
window.openProductModal=openProductModal;window.closeProductModal=closeProductModal;window.saveProductForm=saveProductForm;window.deleteProduct=deleteProduct;
window.handleSellerAccountClick=handleSellerAccountClick;window.openSellerAuthModal=openSellerAuthModal;window.closeSellerAuthModal=closeSellerAuthModal;
window.handleSellerEmailLogin=handleSellerEmailLogin;window.logoutSeller=logoutSeller;
document.addEventListener('DOMContentLoaded',initializeSeller);
