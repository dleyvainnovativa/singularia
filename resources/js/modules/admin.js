/* ===================================================================
   Admin panel progressive enhancements:
   - confirm before destructive form submits ([data-confirm])
   - live image previews for file inputs ([data-image-input])
   - loading state on submit buttons
   The admin CRUD itself is standard server-side forms + redirects,
   so everything here is enhancement only — it degrades gracefully.
   =================================================================== */
import App from './core.js';

export default function initAdmin() {
  const root = document.querySelector('[data-admin]');
  if (!root) return;

  // Confirm destructive actions.
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (!window.confirm(form.dataset.confirm || '¿Seguro que deseas continuar?')) {
        e.preventDefault();
      }
    });
  });

  // Show a spinner on the button that submitted a form.
  document.querySelectorAll('form[data-loading]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      if (btn) App.loading(btn, true);
    });
  });

  // Live preview for newly selected images.
  document.querySelectorAll('[data-image-input]').forEach((input) => {
    const target = document.querySelector(input.dataset.imageInput);
    if (!target) return;
    input.addEventListener('change', () => {
      target.innerHTML = '';
      [...input.files].forEach((file) => {
        if (!file.type.startsWith('image/')) return;
        const img = document.createElement('img');
        img.className = 'img-preview';
        img.alt = file.name;
        img.src = URL.createObjectURL(file);
        img.onload = () => URL.revokeObjectURL(img.src);
        target.appendChild(img);
      });
    });
  });
}
