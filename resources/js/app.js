/* ===================================================================
   Singularia — Vite entry point
   Loads shared helpers (window.App) then initializes whichever page
   is on screen. Both public and admin layouts import this file.
   =================================================================== */
import '../css/theme.css';
import '../css/admin.css';

import App from './modules/core.js';
import initCatalog from './modules/catalog.js';
import initAdmin from './modules/admin.js';

function boot() {
  App.theme.init();

  // Surface server flash messages as toasts (rendered as data attributes).
  document.querySelectorAll('[data-flash]').forEach((el) => {
    App.toast(el.dataset.flash, el.dataset.flashType || 'info');
    el.remove();
  });

  initCatalog();
  initAdmin();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}
