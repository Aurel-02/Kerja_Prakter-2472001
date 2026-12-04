/**
 * Generate a clean labeled PNG QR card (owner name, optional subtitle, QR image without border, and QR code text).
 * Returns a Promise<string> resolving to a PNG data URL.
 */
window.buildQrCardDataUrl = function (options) {
  const {
    qrImgSrc,
    ownerName = '-',
    subText = '',
    qrCodeText = ''
  } = options || {};

  return new Promise((resolve) => {
    if (!qrImgSrc) {
      resolve('');
      return;
    }

    const img = new Image();
    if (qrImgSrc.startsWith('http')) {
      img.crossOrigin = 'anonymous';
    }

    img.onload = function () {
      try {
        const width = 420;
        const height = subText ? 445 : 420;
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');

        // Background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);

        // Owner name
        ctx.fillStyle = '#0f172a';
        ctx.textAlign = 'center';
        ctx.font = 'bold 21px "Plus Jakarta Sans", Arial, sans-serif';
        const nameStr = String(ownerName || '-');
        const displayName = nameStr.length > 28 ? nameStr.slice(0, 27) + '...' : nameStr;
        ctx.fillText(displayName, width / 2, 46);

        // Optional subtitle (e.g. Orang Tua / Wali (Nama Anak))
        if (subText) {
          ctx.fillStyle = '#475569';
          ctx.font = '600 13.5px "Plus Jakarta Sans", Arial, sans-serif';
          const subStr = String(subText);
          const displaySub = subStr.length > 44 ? subStr.slice(0, 43) + '...' : subStr;
          ctx.fillText(displaySub, width / 2, 72);
        }

        // QR image (no border)
        const qrSize = 250;
        const qrX = (width - qrSize) / 2;
        const qrY = subText ? 96 : 72;

        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(img, qrX, qrY, qrSize, qrSize);

        // QR Code Text at bottom
        if (qrCodeText) {
          const pillY = qrY + qrSize + 44;
          ctx.fillStyle = '#f1f5f9';
          ctx.fillRect(45, pillY - 20, width - 90, 32);

          ctx.fillStyle = '#334155';
          ctx.font = 'bold 13px Consolas, monospace';
          ctx.fillText(String(qrCodeText), width / 2, pillY);
        }

        resolve(canvas.toDataURL('image/png'));
      } catch (err) {
        resolve(qrImgSrc);
      }
    };

    img.onerror = function () {
      resolve(qrImgSrc);
    };

    img.src = qrImgSrc;
  });
};
