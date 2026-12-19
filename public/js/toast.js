/**
 * Custom Toast Notification Helper
 * Supports types: success, error, warning, info
 * Supports positions: tr (default), tl, tc, br, bl, bc
 */
(function () {
  const ICONS = {
    success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8.5 12.5l2.5 2.5 5-5.5"/></svg>',
    error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
    warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
    info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
  };

  const TITLES = {
    success: 'Berhasil',
    error: 'Gagal',
    warning: 'Peringatan',
    info: 'Informasi'
  };

  function getContainer(position) {
    const pos = position || 'tr';
    let container = document.querySelector('.toast-container[data-position="' + pos + '"]');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      container.setAttribute('data-position', pos);
      document.body.appendChild(container);
    }
    return container;
  }

  function dismissToast(toast) {
    if (!toast || toast.classList.contains('is-leaving')) return;
    toast.classList.add('is-leaving');
    toast.addEventListener('animationend', function onOut() {
      toast.removeEventListener('animationend', onOut);
      toast.remove();
    });
    setTimeout(function () {
      if (toast.parentNode) toast.remove();
    }, 350);
  }

  window.showToast = function (message, type = 'success', duration = 4000, options = {}) {
    if (!message) return;

    const validTypes = ['success', 'error', 'warning', 'info'];
    const toastType = validTypes.includes(type) ? type : 'info';
    const position = (options && options.position) ? options.position : 'tr';
    const title = (options && options.title) ? options.title : TITLES[toastType];
    const isSticky = !(duration > 0);

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + toastType + (isSticky ? ' is-sticky' : '');
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', toastType === 'error' ? 'assertive' : 'polite');
    toast.setAttribute('aria-atomic', 'true');
    if (!isSticky) {
      toast.style.setProperty('--toast-duration', (duration / 1000) + 's');
    }

    const iconWrap = document.createElement('span');
    iconWrap.className = 'toast-icon';
    iconWrap.setAttribute('aria-hidden', 'true');
    iconWrap.innerHTML = ICONS[toastType];

    const body = document.createElement('div');
    body.className = 'toast-body';

    const titleEl = document.createElement('strong');
    titleEl.className = 'toast-title';
    titleEl.textContent = String(title);

    const msgEl = document.createElement('p');
    msgEl.className = 'toast-message';
    msgEl.textContent = String(message);

    body.appendChild(titleEl);
    body.appendChild(msgEl);

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'toast-close';
    closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
    closeBtn.innerHTML = '&times;';
    closeBtn.addEventListener('click', function () {
      dismissToast(toast);
    });

    const progress = document.createElement('div');
    progress.className = 'toast-progress';
    if (!isSticky) {
      progress.addEventListener('animationend', function () {
        dismissToast(toast);
      });
    }

    toast.appendChild(iconWrap);
    toast.appendChild(body);
    toast.appendChild(closeBtn);
    toast.appendChild(progress);

    const container = getContainer(position);
    container.appendChild(toast);

    return toast;
  };
})();
