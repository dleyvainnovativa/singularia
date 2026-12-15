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

  // Drag & drop onto the upload zone. Dropped files are written back into the
  // file input so they submit with the normal form; preview updates via change.
  document.querySelectorAll('[data-dropzone]').forEach((zone) => {
    const input = zone.querySelector('input[type="file"]');
    if (!input) return;

    const stop = (e) => {
      e.preventDefault();
      e.stopPropagation();
    };

    ['dragenter', 'dragover'].forEach((ev) =>
      zone.addEventListener(ev, (e) => {
        stop(e);
        zone.classList.add('is-drag');
      })
    );
    ['dragleave', 'dragend', 'drop'].forEach((ev) =>
      zone.addEventListener(ev, (e) => {
        stop(e);
        zone.classList.remove('is-drag');
      })
    );

    zone.addEventListener('drop', (e) => {
      const dropped = [...(e.dataTransfer?.files || [])].filter((f) => f.type.startsWith('image/'));
      if (!dropped.length) return;

      // Merge any already-picked files with the dropped ones.
      const dt = new DataTransfer();
      [...input.files].forEach((f) => dt.items.add(f));
      dropped.forEach((f) => dt.items.add(f));
      input.files = dt.files;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });
}
