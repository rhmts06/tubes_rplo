// Form produk: pratinjau keuntungan dan penyesuaian ukuran foto sesuai frame Kasir (4:3).
(() => {
  const form = document.getElementById('product-form');
  if (!form) return;

  const rp = (n) => (n < 0 ? '-' : '') + 'Rp ' + Math.abs(Math.round(n)).toLocaleString('id-ID');
  const num = (name) => parseInt(form.elements[name]?.value, 10) || 0;
  const unit = document.getElementById('pv-unit');
  const wholesale = document.getElementById('pv-wholesale');
  const wholesaleRow = document.getElementById('pv-wholesale-row');
  const total = document.getElementById('pv-total');

  const updateProfit = () => {
    const cost = num('cost_price');
    const profit = num('sell_price') - cost;
    unit.textContent = rp(profit);
    total.textContent = rp(profit * num('stock'));

    const rawWholesaleCost = form.elements['wholesale_cost_price'] ? form.elements['wholesale_cost_price'].value.trim() : '';
    const rawWholesaleSell = form.elements['wholesale_price'] ? form.elements['wholesale_price'].value.trim() : '';
    if (wholesale && wholesaleRow) {
      if (rawWholesaleSell !== '' || rawWholesaleCost !== '') {
        const wholesaleCost = rawWholesaleCost !== '' ? (parseInt(rawWholesaleCost, 10) || 0) : 0;
        const wholesaleSell = rawWholesaleSell !== '' ? (parseInt(rawWholesaleSell, 10) || 0) : 0;
        wholesale.textContent = rp(wholesaleSell - wholesaleCost);
        wholesaleRow.hidden = false;
      } else {
        wholesaleRow.hidden = true;
      }
    }
  };
  ['stock', 'cost_price', 'sell_price', 'wholesale_cost_price', 'wholesale_price'].forEach((n) => {
    if (form.elements[n]) {
      form.elements[n].addEventListener('input', updateProfit);
    }
  });
  updateProfit();

  // Penyesuaian ukuran & posisi foto produk (Frame Kasir 4:3 = 800x600)
  const CANVAS_W = 800;
  const CANVAS_H = 600;

  const photoInput = form.elements['photo'];
  const croppedInput = document.getElementById('cropped-photo');
  const cropZoomInput = document.getElementById('crop-zoom');
  const cropXInput = document.getElementById('crop-x');
  const cropYInput = document.getElementById('crop-y');
  const box = document.getElementById('photo-preview');
  const adjuster = document.getElementById('photo-adjuster');
  const zoomSlider = document.getElementById('photo-zoom');
  const zoomVal = document.getElementById('photo-zoom-val');
  const zoomInBtn = document.getElementById('photo-zoom-in');
  const zoomOutBtn = document.getElementById('photo-zoom-out');
  const fitContainBtn = document.getElementById('photo-fit-contain');
  const fitCoverBtn = document.getElementById('photo-fit-cover');
  const resetPosBtn = document.getElementById('photo-reset-pos');

  if (!photoInput || !box || !adjuster) return;

  const canvas = document.createElement('canvas');
  canvas.width = CANVAS_W;
  canvas.height = CANVAS_H;
  canvas.className = 'pos-crop-canvas';
  const ctx = canvas.getContext('2d');

  let currentImg = null;
  let containScale = 1;
  let coverScale = 1;
  let zoomPercent = 100; // 100% = containScale
  let offsetX = 0;
  let offsetY = 0;
  let isDirty = false;
  let exportTimer = null;

  function syncMetaInputs() {
    if (cropZoomInput) cropZoomInput.value = String(Math.round(zoomPercent));
    if (cropXInput) cropXInput.value = String(Math.round(offsetX * 100) / 100);
    if (cropYInput) cropYInput.value = String(Math.round(offsetY * 100) / 100);
  }

  function syncExport(immediate = false) {
    syncMetaInputs();
    if (!currentImg || !isDirty || !croppedInput) return;
    clearTimeout(exportTimer);
    const writeDataUrl = () => {
      try {
        croppedInput.value = canvas.toDataURL('image/jpeg', 0.92);
      } catch (_) {
        // Ignore if cross-origin tainted
      }
    };
    if (immediate) {
      writeDataUrl();
    } else {
      exportTimer = setTimeout(writeDataUrl, 100);
    }
  }

  function updateFitButtons() {
    const coverPct = Math.round((coverScale / containScale) * 100);
    const isCentered = Math.abs(offsetX) < 2 && Math.abs(offsetY) < 2;
    fitContainBtn.classList.toggle('is-active', isCentered && Math.abs(zoomPercent - 100) <= 1);
    fitCoverBtn.classList.toggle('is-active', isCentered && Math.abs(zoomPercent - coverPct) <= 1);
  }

  function renderCanvas() {
    if (!currentImg) return;
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, CANVAS_W, CANVAS_H);
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';

    const scale = containScale * (zoomPercent / 100);
    const drawW = currentImg.naturalWidth * scale;
    const drawH = currentImg.naturalHeight * scale;
    const drawX = (CANVAS_W - drawW) / 2 + offsetX;
    const drawY = (CANVAS_H - drawH) / 2 + offsetY;

    ctx.drawImage(currentImg, drawX, drawY, drawW, drawH);

    zoomSlider.value = String(Math.round(zoomPercent));
    zoomVal.textContent = `${Math.round(zoomPercent)}%`;
    updateFitButtons();
    syncExport(false);
  }

  function setZoom(newPct, markDirty = true) {
    const min = Number(zoomSlider.min) || 25;
    const max = Number(zoomSlider.max) || 300;
    zoomPercent = Math.max(min, Math.min(max, Math.round(newPct)));
    if (markDirty) isDirty = true;
    renderCanvas();
  }

  function loadImageSource(src, markInitialDirty, initialState = null) {
    if (!src) return;
    const img = new Image();
    img.onload = () => {
      currentImg = img;
      const w = img.naturalWidth || img.width || 1;
      const h = img.naturalHeight || img.height || 1;
      containScale = Math.min(CANVAS_W / w, CANVAS_H / h);
      coverScale = Math.max(CANVAS_W / w, CANVAS_H / h);

      zoomPercent = initialState && initialState.zoom ? Number(initialState.zoom) : 100;
      offsetX = initialState && initialState.x ? Number(initialState.x) : 0;
      offsetY = initialState && initialState.y ? Number(initialState.y) : 0;
      isDirty = markInitialDirty;

      box.replaceChildren(canvas);
      box.classList.add('is-interactive');
      adjuster.hidden = false;

      renderCanvas();
      if (markInitialDirty) {
        syncExport(true);
      }
    };
    img.src = src;
  }

  // Muat foto baru saat pengguna memilih file
  photoInput.addEventListener('change', () => {
    const file = photoInput.files && photoInput.files[0];
    if (!file) return;
    const objectUrl = URL.createObjectURL(file);
    loadImageSource(objectUrl, true, { zoom: 100, x: 0, y: 0 });
  });

  // Jika sedang mengedit produk yang sudah punya foto, langsung aktifkan editor dengan ukuran & posisi terakhir
  const existingPhotoSrc = box.dataset.initialPhoto || (box.querySelector('img') ? box.querySelector('img').getAttribute('src') : '');
  if (existingPhotoSrc) {
    loadImageSource(existingPhotoSrc, false, {
      zoom: Number(box.dataset.cropZoom) || 100,
      x: Number(box.dataset.cropX) || 0,
      y: Number(box.dataset.cropY) || 0,
    });
  }

  // Kontrol slider & tombol ukuran
  zoomSlider.addEventListener('input', () => {
    setZoom(Number(zoomSlider.value), true);
  });

  zoomOutBtn.addEventListener('click', () => {
    setZoom(zoomPercent - 10, true);
  });

  zoomInBtn.addEventListener('click', () => {
    setZoom(zoomPercent + 10, true);
  });

  fitContainBtn.addEventListener('click', () => {
    offsetX = 0;
    offsetY = 0;
    setZoom(100, true);
  });

  fitCoverBtn.addEventListener('click', () => {
    offsetX = 0;
    offsetY = 0;
    const coverPct = Math.round((coverScale / containScale) * 100);
    setZoom(coverPct, true);
  });

  resetPosBtn.addEventListener('click', () => {
    offsetX = 0;
    offsetY = 0;
    isDirty = true;
    renderCanvas();
  });

  // Geser posisi gambar langsung di dalam frame (Pointer Events untuk mouse & layar sentuh)
  let dragging = false;
  let startClientX = 0;
  let startClientY = 0;
  let startOffsetX = 0;
  let startOffsetY = 0;

  box.addEventListener('pointerdown', (e) => {
    if (!currentImg) return;
    if (e.pointerType === 'mouse' && e.button !== 0) return;
    dragging = true;
    startClientX = e.clientX;
    startClientY = e.clientY;
    startOffsetX = offsetX;
    startOffsetY = offsetY;
    box.classList.add('is-dragging');
    box.setPointerCapture(e.pointerId);
    e.preventDefault();
  });

  box.addEventListener('pointermove', (e) => {
    if (!dragging || !currentImg) return;
    const rect = box.getBoundingClientRect();
    const ratioX = CANVAS_W / (rect.width || 1);
    const ratioY = CANVAS_H / (rect.height || 1);
    offsetX = startOffsetX + (e.clientX - startClientX) * ratioX;
    offsetY = startOffsetY + (e.clientY - startClientY) * ratioY;
    isDirty = true;
    renderCanvas();
  });

  const stopDrag = (e) => {
    if (!dragging) return;
    dragging = false;
    box.classList.remove('is-dragging');
    if (e && e.pointerId !== undefined && box.hasPointerCapture(e.pointerId)) {
      box.releasePointerCapture(e.pointerId);
    }
    syncExport(true);
  };

  box.addEventListener('pointerup', stopDrag);
  box.addEventListener('pointercancel', stopDrag);

  // Scroll roda mouse pada frame untuk zoom cepat
  box.addEventListener('wheel', (e) => {
    if (!currentImg) return;
    e.preventDefault();
    const delta = e.deltaY < 0 ? 6 : -6;
    setZoom(zoomPercent + delta, true);
  }, { passive: false });

  // Pastikan data gambar terbaru tersimpan sebelum form dikirim
  form.addEventListener('submit', () => {
    if (currentImg && isDirty) {
      syncExport(true);
    }
  });
})();
