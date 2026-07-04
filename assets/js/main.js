/**
 * UniLib — Main JavaScript
 * Scroll Progress · Navbar · Ripple · Scroll Reveal
 * Theme Toggle · Password Toggle · Toasts · Counters
 */
'use strict';

const qs  = (s, c = document) => c.querySelector(s);
const qsa = (s, c = document) => [...c.querySelectorAll(s)];

/* ── 1. Scroll Progress Bar ── */
function initScrollProgress() {
  const bar = Object.assign(document.createElement('div'), { id: 'scroll-progress' });
  document.body.prepend(bar);
  const update = () => {
    const { scrollTop: t, scrollHeight: h, clientHeight: c } = document.documentElement;
    bar.style.width = (h - c > 0 ? t / (h - c) * 100 : 0) + '%';
  };
  window.addEventListener('scroll', update, { passive: true });
}

/* ── 2. Navbar ── */
function initNavbar() {
  const nav = qs('.navbar');
  if (!nav) return;

  // Shrink on scroll
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 20);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile drawer
  const burger = qs('.nav-hamburger', nav);
  const links  = qs('.nav-links', nav);
  if (!burger || !links) return;

  // Overlay
  const overlay = document.createElement('div');
  overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.42);backdrop-filter:blur(4px);z-index:999;opacity:0;pointer-events:none;transition:opacity .3s ease;';
  document.body.appendChild(overlay);

  const close = () => {
    links.classList.remove('open');
    burger.classList.remove('open');
    overlay.style.opacity = '0';
    overlay.style.pointerEvents = 'none';
    document.body.style.overflow = '';
  };
  const open = () => {
    links.classList.add('open');
    burger.classList.add('open');
    overlay.style.opacity = '1';
    overlay.style.pointerEvents = 'auto';
    document.body.style.overflow = 'hidden';
  };
  burger.addEventListener('click', () => links.classList.contains('open') ? close() : open());
  overlay.addEventListener('click', close);
  document.addEventListener('keydown', e => e.key === 'Escape' && close());

  // Mark active link
  qsa('.nav-link', nav).forEach(a => {
    if (a.href && (a.href === location.href || location.pathname.endsWith(new URL(a.href).pathname)))
      a.classList.add('active');
  });
}

/* ── 3. Ripple on .btn ── */
function initRipple() {
  document.addEventListener('click', e => {
    const btn = e.target.closest('.btn');
    if (!btn || btn.disabled) return;
    const r = btn.getBoundingClientRect();
    const size = Math.max(r.width, r.height) * 2;
    const ripple = document.createElement('span');
    ripple.className = 'btn-ripple';
    ripple.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-r.left-size/2}px;top:${e.clientY-r.top-size/2}px`;
    btn.appendChild(ripple);
    ripple.addEventListener('animationend', () => ripple.remove());
  });
}

/* ── 4. Scroll Reveal ── */
function initScrollReveal() {
  if (!('IntersectionObserver' in window)) {
    qsa('.scroll-reveal').forEach(el => el.classList.add('revealed'));
    return;
  }
  // Auto-tag common elements
  qsa('.feature-card,.stat-card,.book-card,.admin-stat-card,.borrowed-card,.step-item,.biblio-block').forEach((el, i) => {
    if (!el.classList.contains('scroll-reveal')) {
      el.classList.add('scroll-reveal');
      el.dataset.delay = Math.min(i % 4 * 75, 300);
    }
  });
  const obs = new IntersectionObserver(entries => {
    entries.forEach(({ isIntersecting, target }) => {
      if (!isIntersecting) return;
      setTimeout(() => target.classList.add('revealed'), +(target.dataset.delay || 0));
      obs.unobserve(target);
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -36px 0px' });
  qsa('.scroll-reveal').forEach(el => obs.observe(el));
}

/* ── 5. Theme Toggle ── */
function initThemeToggle() {
  // Admin pages: always dark — skip toggle
  if (document.body.classList.contains('admin-login-body')) return;

  const DARK_PAGES_ONLY = ['admin/dashboard', 'admin/books', 'admin/loans', 'admin/users', 'admin/settings'];
  const isAdminPage = DARK_PAGES_ONLY.some(p => location.pathname.includes(p));
  if (isAdminPage) return; // admin pages forced dark by PHP $isDarkTheme

  const btn = qs('#theme-toggle');
  const sun  = '☀️';
  const moon = '🌙';

  const saved = localStorage.getItem('unilib-theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const initial = saved || (prefersDark ? 'dark' : 'light');

  const applyTheme = theme => {
    document.documentElement.classList.toggle('theme-dark', theme === 'dark');
    localStorage.setItem('unilib-theme', theme);
    if (btn) {
      qs('[data-icon]', btn) && (qs('[data-icon]', btn).textContent = theme === 'dark' ? sun : moon);
      btn.title = theme === 'dark' ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap';
    }
  };

  applyTheme(initial);
  btn && btn.addEventListener('click', () =>
    applyTheme(document.documentElement.classList.contains('theme-dark') ? 'light' : 'dark')
  );
}

/* ── 6. Password Toggle ── */
function initPasswordToggle() {
  qsa('.pw-toggle').forEach(btn => {
    const wrapper = btn.closest('.pw-wrapper');
    if (!wrapper) return;
    const input = qs('input', wrapper);
    if (!input) return;
    btn.addEventListener('click', () => {
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      const iconEl = qs('[data-pw-icon]', btn);
      if (iconEl) iconEl.textContent = show ? '🙈' : '👁';
    });
  });
}

/* ── 7. Toast System ── */
const ICONS = {
  success: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>`,
  warning: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
  error:   `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
  info:    `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`,
};

function showToast(msg, type = 'info', ms = 4000) {
  let box = qs('#toast-container');
  if (!box) { box = document.createElement('div'); box.id = 'toast-container'; box.className = 'toast-container'; document.body.appendChild(box); }

  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  t.setAttribute('role', 'alert');
  t.innerHTML = `
    <span class="toast-icon">${ICONS[type] || ICONS.info}</span>
    <span class="toast-content">${msg}</span>
    <button class="toast-close" aria-label="Tutup">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
    <div class="toast-progress" style="width:100%;transition:width ${ms}ms linear;"></div>`;
  box.appendChild(t);

  requestAnimationFrame(() => requestAnimationFrame(() => {
    qs('.toast-progress', t).style.width = '0%';
  }));

  const dismiss = () => {
    t.classList.add('dismissing');
    setTimeout(() => t.remove(), 200);
  };
  const timer = setTimeout(dismiss, ms);
  qs('.toast-close', t).addEventListener('click', () => { clearTimeout(timer); dismiss(); });
  t.addEventListener('mouseenter', () => clearTimeout(timer));
}

window.unilib = { toast: showToast };

/* Flash messages from PHP */
function processFlash() {
  const flashes = window.__unilib_flash;
  if (!Array.isArray(flashes)) return;
  flashes.forEach(({ type, message }) => message && showToast(message, type || 'info'));
  delete window.__unilib_flash;
}

/* ── 8. Animated Number Counters ── */
function initCounters() {
  if (!('IntersectionObserver' in window)) return;
  const ease = t => t < .5 ? 4*t*t*t : 1 - Math.pow(-2*t+2, 3)/2;
  const animate = (el, target, dur = 1100) => {
    const start = performance.now();
    const tick = now => {
      const p = Math.min((now - start) / dur, 1);
      const v = Math.round(ease(p) * target);
      el.textContent = v.toLocaleString('id-ID') + (el.dataset.suffix || '');
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const obs = new IntersectionObserver(entries => {
    entries.forEach(({ isIntersecting, target: el }) => {
      if (!isIntersecting) return;
      const raw = el.dataset.count || el.textContent.replace(/[^0-9.]/g, '');
      const val = parseFloat(raw);
      if (!isNaN(val) && val > 0) animate(el, val);
      obs.unobserve(el);
    });
  }, { threshold: .5 });
  qsa('.stat-number,.landing-stats-number,.admin-stat-num').forEach(el => {
    if (!el.dataset.count) el.dataset.count = el.textContent.replace(/[^0-9.]/g, '');
    if (el.textContent.includes('%')) el.dataset.suffix = '%';
    obs.observe(el);
  });
}

/* ── 9. Sticky Filters Bar ── */
function initStickyFilters() {
  const bar = qs('.filters-bar');
  if (!bar) return;
  const base = bar.offsetTop;
  window.addEventListener('scroll', () => bar.classList.toggle('pinned', window.scrollY > base + 10), { passive: true });
}

/* ── 10. Book Cover Tilt & 3D Interactive Cards (Disabled for static design) ── */
function initCoverTilt() {
  // Disabled in favor of high-contrast static 3D depth styling
}

/* ── 11. Category Chips Accessibility ── */
function initChips() {
  qsa('.category-chip').forEach(chip => {
    if (!chip.getAttribute('role')) chip.setAttribute('role', 'button');
    chip.setAttribute('tabindex', '0');
    chip.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chip.click(); } });
  });
}

/* ── 12. Password Strength Meter ── */
function initPasswordStrength() {
  const input = qs('#password-strength-input, input[data-strength]');
  const fill  = qs('.password-strength-fill');
  const text  = qs('.password-strength-text');
  if (!input || !fill || !text) return;

  const levels = [
    { label:'Lemah',   color:'#F43F5E', w:'20%' },
    { label:'Cukup',   color:'#F59E0B', w:'40%' },
    { label:'Bagus',   color:'#4F6EF7', w:'65%' },
    { label:'Kuat',    color:'#10B981', w:'85%' },
    { label:'Sangat Kuat', color:'#10B981', w:'100%' },
  ];
  const score = pw => {
    let s = 0;
    if (pw.length >= 8)  s++;
    if (/[A-Z]/.test(pw)) s++;
    if (/[0-9]/.test(pw)) s++;
    if (/[^A-Za-z0-9]/.test(pw)) s++;
    if (pw.length >= 12) s++;
    return Math.max(0, Math.min(s, 4));
  };
  input.addEventListener('input', () => {
    const pw = input.value;
    if (!pw) { fill.style.width='0'; text.textContent=''; return; }
    const lv = levels[score(pw)];
    fill.style.cssText = `width:${lv.w};background-color:${lv.color};`;
    text.style.color = lv.color;
    text.textContent = lv.label;
  });
}

/* ── Bootstrap ── */
document.addEventListener('DOMContentLoaded', () => {
  initScrollProgress();
  initNavbar();
  initRipple();
  initScrollReveal();
  initThemeToggle();
  initPasswordToggle();
  initCounters();
  initStickyFilters();
  initCoverTilt();
  initChips();
  initPasswordStrength();
  processFlash();
});
