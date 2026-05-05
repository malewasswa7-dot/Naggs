/* Naggalama Islamic Institute - upgraded site interactions
   Works with PHP pages on XAMPP. No library required. */
(function () {
  'use strict';

  const qs = (selector, root = document) => root.querySelector(selector);
  const qsa = (selector, root = document) => Array.from(root.querySelectorAll(selector));

  // Add JS-only helper styles so the script works even on pages with embedded CSS.
  const style = document.createElement('style');
  style.textContent = `
    .js-menu-btn{display:none;background:#087a34;color:#fff;border:0;border-radius:6px;padding:12px 16px;font-weight:700;cursor:pointer;margin:10px auto;}
    nav a.active{outline:2px solid #fff;outline-offset:6px;border-radius:4px;}
    .js-back-top{position:fixed;right:18px;bottom:18px;border:0;border-radius:999px;background:#087a34;color:#fff;width:46px;height:46px;font-size:22px;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,0,.25);display:none;z-index:9999;}
    .js-back-top.show{display:block;}
    .field-error{color:#087a34;font-size:13px;margin-top:4px;font-weight:700;}
    input.invalid,textarea.invalid,select.invalid{border:2px solid #087a34!important;background:#fff!important;}
    .char-count{font-size:12px;color:#111;text-align:right;margin-top:4px;}
    .preview-box img,.preview-box video{max-width:220px;max-height:160px;margin-top:10px;border-radius:8px;display:block;}
    .lightbox{position:fixed;inset:0;background:rgba(0,0,0,.88);display:none;align-items:center;justify-content:center;z-index:10000;padding:25px;}
    .lightbox.open{display:flex;}
    .lightbox img{max-width:95%;max-height:88vh;border-radius:10px;background:#fff;}
    .lightbox button{position:absolute;top:18px;right:20px;background:#087a34;color:#fff;border:0;border-radius:6px;padding:10px 14px;font-weight:700;cursor:pointer;}
    .toast{position:fixed;top:20px;right:20px;background:#087a34;color:#fff;padding:14px 18px;border-radius:8px;box-shadow:0 3px 12px rgba(0,0,0,.25);z-index:10001;display:none;}
    .toast.show{display:block;}
    @media(max-width:768px){.js-menu-btn{display:block;} nav{display:none!important;flex-direction:column!important;text-align:center!important;} nav.open{display:flex!important;}}
  `;
  document.head.appendChild(style);

  function setupActiveNav() {
    const current = location.pathname.split('/').pop() || 'index.php';
    qsa('nav a').forEach((link) => {
      const href = link.getAttribute('href');
      if (href === current) link.classList.add('active');
    });
  }

  function setupMobileMenu() {
    const nav = qs('nav');
    if (!nav || qs('.js-menu-btn')) return;
    const btn = document.createElement('button');
    btn.className = 'js-menu-btn';
    btn.type = 'button';
    btn.textContent = 'Menu';
    btn.setAttribute('aria-expanded', 'false');
    nav.parentNode.insertBefore(btn, nav);
    btn.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(open));
      btn.textContent = open ? 'Close Menu' : 'Menu';
    });
  }

  function setupBackToTop() {
    const btn = document.createElement('button');
    btn.className = 'js-back-top';
    btn.type = 'button';
    btn.title = 'Back to top';
    btn.textContent = '↑';
    document.body.appendChild(btn);
    window.addEventListener('scroll', () => {
      btn.classList.toggle('show', window.scrollY > 350);
    });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  function setupFormValidation() {
    qsa('form').forEach((form) => {
      form.setAttribute('novalidate', 'novalidate');
      form.addEventListener('submit', (event) => {
        let valid = true;
        qsa('.field-error', form).forEach((el) => el.remove());
        qsa('input, textarea, select', form).forEach((field) => field.classList.remove('invalid'));

        qsa('[required]', form).forEach((field) => {
          if (!String(field.value || '').trim()) {
            valid = false;
            showFieldError(field, 'This field is required.');
          }
        });

        qsa('input[type="email"]', form).forEach((field) => {
          const value = String(field.value || '').trim();
          if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            valid = false;
            showFieldError(field, 'Please enter a valid email address.');
          }
        });

        const phone = qs('input[name="phone"]', form);
        if (phone && phone.value.trim() && !/^[0-9+()\-\s]{7,20}$/.test(phone.value.trim())) {
          valid = false;
          showFieldError(phone, 'Please enter a valid phone number.');
        }

        if (!valid) {
          event.preventDefault();
          const firstError = qs('.invalid', form);
          if (firstError) firstError.focus();
          showToast('Please correct the highlighted fields.');
        }
      });
    });
  }

  function showFieldError(field, message) {
    field.classList.add('invalid');
    const error = document.createElement('div');
    error.className = 'field-error';
    error.textContent = message;
    field.insertAdjacentElement('afterend', error);
  }

  function setupCharacterCounters() {
    qsa('textarea').forEach((textarea) => {
      if (textarea.nextElementSibling && textarea.nextElementSibling.classList.contains('char-count')) return;
      const counter = document.createElement('div');
      counter.className = 'char-count';
      textarea.insertAdjacentElement('afterend', counter);
      const update = () => { counter.textContent = textarea.value.length + ' characters'; };
      textarea.addEventListener('input', update);
      update();
    });
  }

  function setupUploadPreviews() {
    qsa('input[type="file"]').forEach((input) => {
      const preview = document.createElement('div');
      preview.className = 'preview-box';
      input.insertAdjacentElement('afterend', preview);
      input.addEventListener('change', () => {
        preview.innerHTML = '';
        const file = input.files && input.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        const media = file.type.startsWith('video/') ? document.createElement('video') : document.createElement('img');
        if (media.tagName === 'VIDEO') media.controls = true;
        media.src = url;
        preview.appendChild(media);
      });
    });
  }

  function setupGalleryLightbox() {
    const images = qsa('.grid .card img, .news-card img, .principal img');
    if (!images.length) return;
    const box = document.createElement('div');
    box.className = 'lightbox';
    box.innerHTML = '<button type="button">Close</button><img alt="Preview">';
    document.body.appendChild(box);
    const boxImg = qs('img', box);
    qs('button', box).addEventListener('click', () => box.classList.remove('open'));
    box.addEventListener('click', (event) => {
      if (event.target === box) box.classList.remove('open');
    });
    images.forEach((img) => {
      img.style.cursor = 'pointer';
      img.addEventListener('click', () => {
        boxImg.src = img.src;
        box.classList.add('open');
      });
    });
  }

  function setupConfirmations() {
    qsa('a[href*="delete"], button[name*="delete"], .delete-btn').forEach((el) => {
      el.addEventListener('click', (event) => {
        if (!confirm('Are you sure you want to continue?')) event.preventDefault();
      });
    });
  }

  function showToast(message) {
    let toast = qs('.toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'toast';
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
  }

  document.addEventListener('DOMContentLoaded', () => {
    setupActiveNav();
    setupMobileMenu();
    setupBackToTop();
    setupFormValidation();
    setupCharacterCounters();
    setupUploadPreviews();
    setupGalleryLightbox();
    setupConfirmations();
  });
})();
