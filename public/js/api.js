'use strict';

async function apiRequest(url, options = {}) {
  const headers = new Headers(options.headers || {});
  headers.set('Accept', 'application/json');
  if (!(options.body instanceof FormData)) headers.set('Content-Type', 'application/json');
  const response = await fetch(url, {
    ...options,
    headers,
    credentials: 'same-origin'
  });
  const contentType = response.headers.get('content-type') || '';
  let data = null;
  if (contentType.includes('application/json')) {
    try { data = await response.json(); } catch (_) { data = null; }
  }
  if (!response.ok) {
    const errors = data?.errors && typeof data.errors === 'object'
      ? Object.values(data.errors).flat().map(String)
      : [];
    const error = new Error(data?.message || `Permintaan gagal (HTTP ${response.status}).`);
    error.message = data?.message || error.message;
    error.status = response.status;
    error.errors = errors;
    error.data = data;
    throw error;
  }
  return data;
}

window.apiRequest = apiRequest;
