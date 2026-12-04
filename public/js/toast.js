/**
 * Bootstrap Toast Notification Helper (Green Website Theme)
 */
(function () {
  function getContainer() {
    let container = document.getElementById('toastNotificationContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toastNotificationContainer';
      container.style.cssText = [
        'position: fixed',
        'top: 20px',
        'right: 20px',
        'z-index: 99999',
        'display: flex',
        'flex-direction: column',
        'gap: 10px'
      ].join(';');
      document.body.appendChild(container);
    }
    return container;
  }

  window.showToast = function (message, type = 'success', duration = 4000) {
    if (!message) return;

    const bgColors = {
      success: '#16a34a',
      error: '#dc2626',
      info: '#0284c7'
    };
    const bgColor = bgColors[type] || bgColors.success;

    const toast = document.createElement('div');
    toast.className = 'toast align-items-center text-white border-0';
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    toast.style.cssText = [
      'background-color: ' + bgColor,
      'flex: 0 0 auto',
      'height: auto',
      'min-width: 280px',
      'max-width: 360px',
      'border-radius: 10px',
      'box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15)'
    ].join(';');

    const flexWrap = document.createElement('div');
    flexWrap.className = 'd-flex align-items-center';

    const body = document.createElement('div');
    body.className = 'toast-body';
    body.style.cssText = 'font-size: 13.5px; font-weight: 600; flex: 1;';
    body.textContent = String(message);

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'close text-white mr-3 ml-2 my-auto';
    closeBtn.setAttribute('data-dismiss', 'toast');
    closeBtn.setAttribute('aria-label', 'Close');
    closeBtn.style.cssText = 'opacity: 0.9; outline: none; text-shadow: none; font-size: 20px; line-height: 1;';
    closeBtn.innerHTML = '<span aria-hidden="true">&times;</span>';

    flexWrap.appendChild(body);
    flexWrap.appendChild(closeBtn);
    toast.appendChild(flexWrap);

    const container = getContainer();
    container.appendChild(toast);

    if (typeof window.jQuery !== 'undefined' && typeof window.jQuery(toast).toast === 'function') {
      window.jQuery(toast)
        .toast({ autohide: duration > 0, delay: duration })
        .on('hidden.bs.toast', function () {
          toast.remove();
        })
        .toast('show');
    } else {
      toast.classList.add('show');
      closeBtn.addEventListener('click', function () {
        toast.remove();
      });
      if (duration > 0) {
        setTimeout(function () {
          toast.remove();
        }, duration);
      }
    }
  };
})();
