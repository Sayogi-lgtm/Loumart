'use strict';

function formatRupiah(num) {
  return 'Rp' + Number(num || 0).toLocaleString('id-ID');
}

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[char]);
}

function showToast(message, type = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  const dot = type === 'success' ? 'bg-emerald-400' : type === 'error' ? 'bg-rose-400' : 'bg-amber-400';
  toast.className = 'bg-brand-roast text-white text-xs font-semibold tracking-[-0.005em] px-4 py-3 rounded-2xl shadow-warm-lg border border-orange-300/40 flex items-center gap-2 transition-all duration-300 pointer-events-auto';
  toast.innerHTML = `<span class="w-2 h-2 rounded-full flex-shrink-0 ${dot}"></span><span>${escapeHtml(message)}</span>`;
  container.appendChild(toast);
  window.setTimeout(() => toast.remove(), 3500);
}

window.formatRupiah = formatRupiah;
window.escapeHtml = escapeHtml;
window.showToast = showToast;
