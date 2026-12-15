/* ===================================================================
   window.App — shared client helpers
   http (GET/POST/PUT/DELETE), toast, loading, modal, forms, theme.
   Used by both the public catalog and the admin panel.
   =================================================================== */

const csrf = () =>
  document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

/* ---- HTTP helpers (JSON by default; pass FormData to send files) ---- */
async function request(method, url, data = null) {
  const headers = {
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN': csrf(),
    Accept: 'application/json',
  };

  let body;
  if (data instanceof FormData) {
    // Let the browser set the multipart boundary; support method spoofing.
    if (method !== 'GET' && method !== 'POST') data.append('_method', method);
    body = data;
    method = method === 'GET' ? 'GET' : 'POST';
  } else if (data != null) {
    headers['Content-Type'] = 'application/json';
    body = JSON.stringify(data);
  }

  const res = await fetch(url, { method, headers, body, credentials: 'same-origin' });
  const payload = res.headers.get('content-type')?.includes('application/json')
    ? await res.json().catch(() => null)
    : await res.text();

  if (!res.ok) {
    const err = new Error('Request failed');
    err.status = res.status;
    err.payload = payload;
    throw err;
  }
  return payload;
}

const http = {
  get: (url) => request('GET', url),
  post: (url, data) => request('POST', url, data),
  put: (url, data) => request('PUT', url, data),
  delete: (url, data) => request('DELETE', url, data),
};

/* ---- Toast notifications ---- */
function toast(message, type = 'info', timeout = 4000) {
  let stack = document.querySelector('.toast-stack');
  if (!stack) {
    stack = document.createElement('div');
    stack.className = 'toast-stack';
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);
  }
  const el = document.createElement('div');
  el.className = `toast toast-${type}`;
  el.setAttribute('role', 'status');
  el.textContent = message;
  stack.appendChild(el);
  requestAnimationFrame(() => el.classList.add('show'));
  const remove = () => {
    el.classList.remove('show');
    setTimeout(() => el.remove(), 260);
  };
  if (timeout) setTimeout(remove, timeout);
  el.addEventListener('click', remove);
}

/* ---- Loading state on a button (keeps its width, shows a spinner) ---- */
function loading(el, on = true) {
  if (!el) return;
  if (on) {
    el.dataset.label = el.innerHTML;
    el.disabled = true;
    el.setAttribute('aria-busy', 'true');
    el.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin" aria-hidden="true"></i>';
  } else {
    el.disabled = false;
    el.removeAttribute('aria-busy');
    if (el.dataset.label != null) el.innerHTML = el.dataset.label;
  }
}

/* ---- Minimal <dialog> modal helpers ---- */
const modal = {
  open(id) {
    const d = typeof id === 'string' ? document.getElementById(id) : id;
    if (d && typeof d.showModal === 'function' && !d.open) d.showModal();
    return d;
  },
  close(id) {
    const d = typeof id === 'string' ? document.getElementById(id) : id;
    if (d && d.open) d.close();
  },
};

/* ---- Form serialization to a plain object ---- */
function serialize(form) {
  const out = {};
  new FormData(form).forEach((value, key) => {
    if (key in out) {
      if (!Array.isArray(out[key])) out[key] = [out[key]];
      out[key].push(value);
    } else {
      out[key] = value;
    }
  });
  return out;
}

/* ---- Theme (light/dark), persisted in localStorage ---- */
const theme = {
  KEY: 'singularia-theme',
  get() {
    return document.documentElement.getAttribute('data-theme') || 'light';
  },
  set(mode) {
    document.documentElement.setAttribute('data-theme', mode);
    try {
      localStorage.setItem(this.KEY, mode);
    } catch (e) { /* storage may be unavailable; ignore */ }
  },
  toggle() {
    this.set(this.get() === 'dark' ? 'light' : 'dark');
  },
  init() {
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) =>
      btn.addEventListener('click', () => this.toggle())
    );
  },
};

const money = (n) =>
  new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN',
    maximumFractionDigits: 0,
  }).format(n) + ' MXN';

const App = { http, toast, loading, modal, serialize, theme, money, csrf };
window.App = App;
export default App;
