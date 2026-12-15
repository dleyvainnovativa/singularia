/* ===================================================================
   Public catalog behaviors (ported from the mockup):
   mobile drawer, scroll-spy nav, product detail <dialog>, subfilters,
   quantity stepper, and the WhatsApp order hand-off.
   Reads product data from window.__SINGULARIA__ (rendered by Blade).
   =================================================================== */
import App from './core.js';

export default function initCatalog() {
  const store = window.__SINGULARIA__;
  if (!store || !document.getElementById('catalog')) return;

  const products = store.products || {};
  const waNumber = (store.waNumber || '').replace(/\D+/g, '');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');

  const header = document.getElementById('header');
  const main = document.getElementById('main');
  const footer = document.getElementById('contacto');
  const drawer = document.getElementById('drawer');
  const menu = document.getElementById('menu');
  const catalog = document.getElementById('catalog');

  /* ---------- sticky header height + scroll-spy ---------- */
  const navLinks = [...document.querySelectorAll('[data-section]')];
  const sections = navLinks
    .map((a) => a.dataset.section)
    .filter((v, i, arr) => arr.indexOf(v) === i)
    .map((id) => document.getElementById(id))
    .filter(Boolean);

  let active = '';
  let queued = false;

  function syncNav() {
    queued = false;
    if (!sections.length) return;
    const y = header.getBoundingClientRect().bottom + 45;
    let current = sections[0].id;
    for (const section of sections) if (section.getBoundingClientRect().top <= y) current = section.id;
    if (window.scrollY > 0 && window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 3)
      current = 'contacto';
    if (current === active) return;
    active = current;
    navLinks.forEach((a) => {
      const on = a.dataset.section === current;
      a.classList.toggle('active', on);
      if (on) a.setAttribute('aria-current', 'location');
      else a.removeAttribute('aria-current');
    });
    const bar = document.querySelector('.categorybar');
    const link = bar?.querySelector('.active');
    if (link && bar.clientWidth) {
      const left = link.offsetLeft - bar.offsetLeft - bar.clientWidth / 2 + link.offsetWidth / 2;
      bar.scrollTo({ left, behavior: reduced.matches ? 'instant' : 'smooth' });
    }
  }
  function queueNav() {
    if (!queued) {
      queued = true;
      requestAnimationFrame(syncNav);
    }
  }
  function measure() {
    document.documentElement.style.setProperty('--header-h', header.offsetHeight + 'px');
    queueNav();
  }
  new ResizeObserver(measure).observe(header);
  window.addEventListener('scroll', queueNav, { passive: true });
  window.addEventListener('resize', measure);
  measure();

  /* ---------- mobile drawer ---------- */
  function openMenu() {
    drawer.inert = false;
    drawer.classList.add('open');
    menu.setAttribute('aria-expanded', 'true');
    [header, main, footer].forEach((el) => (el.inert = true));
    document.body.style.overflow = 'hidden';
    document.getElementById('close-menu').focus();
  }
  function closeMenu(focus = true) {
    if (!drawer.classList.contains('open')) return;
    drawer.classList.remove('open');
    drawer.inert = true;
    [header, main, footer].forEach((el) => (el.inert = false));
    menu.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    if (focus) menu.focus({ preventScroll: true });
  }
  if (menu && drawer) {
    menu.onclick = openMenu;
    document.getElementById('close-menu').onclick = () => closeMenu();
    drawer.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMenu();
      if (e.key === 'Tab') {
        const els = [...drawer.querySelectorAll('a,button')];
        if (e.shiftKey && document.activeElement === els[0]) {
          e.preventDefault();
          els.at(-1).focus();
        } else if (!e.shiftKey && document.activeElement === els.at(-1)) {
          e.preventDefault();
          els[0].focus();
        }
      }
    });
    drawer.querySelectorAll('a').forEach((a) =>
      a.addEventListener('click', () => {
        closeMenu(false);
        const id = a.getAttribute('href');
        if (id?.startsWith('#')) {
          const target = document.querySelector(id);
          if (target) {
            target.setAttribute('tabindex', '-1');
            target.focus({ preventScroll: true });
          }
        }
      })
    );
    matchMedia('(max-width:760px)').addEventListener('change', (e) => {
      if (!e.matches) closeMenu(false);
    });
  }

  /* ---------- subcategory filters (any collection that has them) ---------- */
  document.querySelectorAll('.collection').forEach((collection) => {
    const bar = collection.querySelector('.subfilters');
    if (!bar) return;
    bar.addEventListener('click', (e) => {
      const b = e.target.closest('[data-filter]');
      if (!b) return;
      let count = 0;
      bar.querySelectorAll('[data-filter]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      collection.querySelectorAll('.product').forEach((p) => {
        p.hidden = !!b.dataset.filter && p.dataset.sub !== b.dataset.filter;
        if (!p.hidden) count++;
      });
      const counter = collection.querySelector('.count');
      if (counter) counter.textContent = count + ' ' + (count === 1 ? 'pieza' : 'piezas');
    });
  });

  /* ---------- product detail dialog ---------- */
  const dialog = document.getElementById('product-dialog');
  const body = document.getElementById('dialog-body');
  let selected = null;
  let qty = 1;
  let trigger = null;
  let closing = false;
  let timer;

  const icon = (name, extra = '') => `<i class="fa-solid fa-${name} ${extra}" aria-hidden="true"></i>`;

  function imageMarkup(img, eager = false) {
    if (!img) {
      return `<span class="art art-empty" aria-hidden="true">${icon('image')}</span>`;
    }
    return `<span class="art"><img src="${img.url}" alt="${img.alt || ''}" loading="${
      eager ? 'eager' : 'lazy'
    }" width="800" height="1000"></span>`;
  }

  function gallery(p) {
    const images = p.images || [];
    const main = imageMarkup(images[0], true);
    if (images.length < 2) return `<div class="gallery">${main}</div>`;
    const thumbs = images
      .map(
        (img, i) =>
          `<button type="button" aria-pressed="${i === 0}" data-photo="${i}" aria-label="Imagen ${
            i + 1
          }"><img src="${img.url}" alt="" loading="lazy"></button>`
      )
      .join('');
    return `<div class="gallery">${main}<div class="thumbs" aria-label="Fotografías adicionales">${thumbs}</div></div>`;
  }

  function quantityChange(n) {
    qty = Math.min(99, Math.max(1, n));
    document.getElementById('quantity-value').textContent = qty;
    document.getElementById('minus').disabled = qty === 1;
    document.getElementById('plus').disabled = qty === 99;
    document.getElementById('order-label').textContent = 'Pedir por WhatsApp · ' + App.money(selected.price * qty);
  }

  function openProduct(p, button) {
    if (dialog.open) return;
    selected = p;
    trigger = button;
    qty = 1;
    closing = false;
    document.getElementById('product-category').textContent = p.cat + (p.sub ? ' / ' + p.sub : '');
    const description =
      p.description && p.description.trim()
        ? p.description
        : 'Una pieza con carácter propio, pensada para aportar color y personalidad a lo cotidiano.';
    body.innerHTML = `${gallery(p)}<div class="dialog-info"><span class="eyebrow">Ref. ${p.ref}</span><h2 id="product-title">${p.name}</h2><p class="price">${App.money(
      p.price
    )}</p><p class="description">${description}</p><div class="spec"><div><span>Material / técnica</span><strong>${
      p.material || '—'
    }</strong></div><div><span>Medidas</span><strong>${p.size || '—'}</strong></div><div><span>Disponibilidad</span><strong>${
      p.availability || 'Consultar'
    }</strong></div></div><div class="quantity"><span>Cantidad</span><div class="stepper"><button id="minus" aria-label="Disminuir cantidad">${icon(
      'minus'
    )}</button><output id="quantity-value" aria-live="polite">1</output><button id="plus" aria-label="Aumentar cantidad">${icon(
      'plus'
    )}</button></div></div></div>`;

    body.querySelectorAll('[data-photo]').forEach((b) => {
      b.onclick = () => {
        const index = +b.dataset.photo;
        const g = body.querySelector('.gallery');
        const current = g.querySelector('.art');
        current.outerHTML = imageMarkup(p.images[index], true);
        g.querySelectorAll('[data-photo]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      };
    });
    document.getElementById('minus').onclick = () => quantityChange(qty - 1);
    document.getElementById('plus').onclick = () => quantityChange(qty + 1);
    quantityChange(1);
    document.body.style.overflow = 'hidden';
    dialog.showModal();
    body.scrollTop = 0;
    requestAnimationFrame(() => {
      if (dialog.open && !closing) dialog.classList.add('visible');
    });
  }

  function closeProduct() {
    if (!dialog.open || closing) return;
    closing = true;
    dialog.classList.remove('visible');
    clearTimeout(timer);
    timer = setTimeout(() => dialog.close(), reduced.matches ? 0 : 360);
  }

  if (dialog && catalog) {
    dialog.addEventListener('close', () => {
      document.body.style.overflow = '';
      dialog.classList.remove('visible');
      closing = false;
      trigger?.focus({ preventScroll: true });
      trigger = null;
      selected = null;
    });
    dialog.addEventListener('cancel', (e) => {
      e.preventDefault();
      closeProduct();
    });
    dialog.addEventListener('click', (e) => {
      if (e.target === dialog) closeProduct();
    });
    document.getElementById('close-product').onclick = closeProduct;
    catalog.addEventListener('click', (e) => {
      const b = e.target.closest('[data-product]');
      if (b && products[b.dataset.product]) openProduct(products[b.dataset.product], b);
    });

    /* ---------- WhatsApp order ---------- */
    document.getElementById('order').onclick = () => {
      if (!selected || closing) return;
      const p = selected;
      if (!waNumber) {
        App.toast('El número de WhatsApp aún no está configurado.', 'error');
        return;
      }
      const message = `¡Hola, Singularia! Me interesa la siguiente pieza:\n\n${p.name} (${p.ref})\nCategoría: ${
        p.sub || p.cat
      }\nCantidad: ${qty}\nPrecio unitario de referencia: ${App.money(p.price)}\nTotal de referencia: ${App.money(
        p.price * qty
      )}\n\n¿Me podrían confirmar disponibilidad, forma de pago y opciones de entrega? ¡Gracias!`;
      window.open('https://wa.me/' + waNumber + '?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
    };
  }

  /* ---------- deep-link to a section via hash ---------- */
  if (location.hash && document.getElementById(location.hash.slice(1))) {
    requestAnimationFrame(() =>
      document.getElementById(location.hash.slice(1)).scrollIntoView({ behavior: 'instant' })
    );
  }
}
