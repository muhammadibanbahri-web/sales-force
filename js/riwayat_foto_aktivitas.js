/**
 * js/riwayat_foto_aktivitas.js
 * Modern Clean Continuous Photo Wall Gallery
 */

let allPhotos = [];
let currentFilteredPhotos = [];
let searchQuery = '';
let currentLightboxIndex = 0;
let currentViewDensity = 'compact'; // 'compact' or 'normal'
let fotoTimemarkMeta = {};

(function loadFotoTimemarkMeta() {
  const isNested = /\/(pages|pages_kacab|pages_spv|kacab|spv)\//.test(window.location.pathname);
  const metaUrl = (isNested ? '../data/' : 'data/') + 'foto_timemark_meta.json?v=20261223_v4';
  const overrideUrl = getApiEndpoint('api_save_foto_meta.php');

  Promise.all([
    fetch(metaUrl).then(r => (r.ok ? r.json() : {})).catch(() => ({})),
    fetch(overrideUrl).then(r => (r.ok ? r.json() : null)).catch(() => null)
  ]).then(([baseMeta, ovRes]) => {
    const merged = (baseMeta && typeof baseMeta === 'object') ? { ...baseMeta } : {};
    if (ovRes && ovRes.status === 'success' && ovRes.data && typeof ovRes.data === 'object') {
      Object.entries(ovRes.data).forEach(([k, v]) => {
        if (v && (v.waktu || v.tempat)) merged[k] = v;
        else delete merged[k];
      });
    }
    fotoTimemarkMeta = merged;
    if (allPhotos.length > 0) applyFiltersAndRender();
  }).catch(err => console.warn('[Galeri] gagal memuat foto_timemark_meta.json:', err && err.message ? err.message : err));
})();

function getFotoBaseName(item) {
  if (!item) return '';
  if (item.file_name) return item.file_name;
  if (item.file_url) {
    try {
      return decodeURIComponent(String(item.file_url).split('/').pop().split('?')[0]);
    } catch (e) {
      return String(item.file_url).split('/').pop().split('?')[0];
    }
  }
  return '';
}

function getTimemarkMeta(item) {
  if (!item || !fotoTimemarkMeta) return null;
  const fname = getFotoBaseName(item);
  const m = fotoTimemarkMeta[fname];
  if (!m || (!m.waktu && !m.tempat)) return null;
  return m;
}

window.openEditFotoMeta = function (e) {
  if (e && e.stopPropagation) e.stopPropagation();
  const item = currentFilteredPhotos[currentLightboxIndex];
  if (!item) return;
  const form = document.getElementById('lightboxEditMetaForm');
  const wIn = document.getElementById('editFotoWaktuInput');
  const tIn = document.getElementById('editFotoTempatInput');
  const tm = getTimemarkMeta(item) || {};
  if (wIn) wIn.value = tm.waktu || '';
  if (tIn) tIn.value = tm.tempat || '';
  if (form) form.style.display = form.style.display === 'none' ? 'block' : 'none';
};

window.closeEditFotoMeta = function () {
  const form = document.getElementById('lightboxEditMetaForm');
  if (form) form.style.display = 'none';
};

window.saveEditFotoMeta = async function () {
  const item = currentFilteredPhotos[currentLightboxIndex];
  if (!item) return;
  const fname = getFotoBaseName(item);
  if (!fname) return;
  const waktu = (document.getElementById('editFotoWaktuInput')?.value || '').trim();
  const tempat = (document.getElementById('editFotoTempatInput')?.value || '').trim();

  if (!waktu && !tempat) {
    delete fotoTimemarkMeta[fname];
  } else {
    fotoTimemarkMeta[fname] = { waktu, tempat };
  }

  try {
    await fetch(getApiEndpoint('api_save_foto_meta.php'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ file_name: fname, waktu, tempat })
    });
  } catch (err) {
    console.warn('[Galeri] gagal menyimpan edit foto meta:', err && err.message ? err.message : err);
  }

  closeEditFotoMeta();
  updateLightboxContent();
  applyFiltersAndRender();
};

function getApiEndpoint(endpoint) {
  const isNested = window.location.pathname.includes('/pages/') || 
                   window.location.pathname.includes('/pages_kacab/') || 
                   window.location.pathname.includes('/pages_spv/') || 
                   window.location.pathname.includes('/kacab/') || 
                   window.location.pathname.includes('/spv/');
  return (isNested ? '../api/' : 'api/') + endpoint;
}

function getGalleryImageUrl(relPath) {
  if (!relPath) return '';
  if (relPath.startsWith('http://') || relPath.startsWith('https://') || relPath.startsWith('data:')) {
    return relPath;
  }
  const clean = relPath.replace(/^(\.\.\/)+/, '').replace(/^\//, '');
  const isNested = window.location.pathname.includes('/pages/') || 
                   window.location.pathname.includes('/pages_kacab/') || 
                   window.location.pathname.includes('/pages_spv/') || 
                   window.location.pathname.includes('/kacab/') || 
                   window.location.pathname.includes('/spv/');
  return (isNested ? '../' : '') + clean;
}

let gallerySpvMap = {};
let galleryAllWiraniaga = [];
let gallerySearchQuery = '';
let galleryLocationFilter = '';
let gallerySpvFilter = '';
let gallerySalesFilter = '';
let gallerySessionFilter = '';

function escapeHtml(str) {
  if (!str && str !== 0) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

async function fetchGalleryData() {
  const loading = document.getElementById('galleryLoading');
  try {
    const res = await fetch(getApiEndpoint('api_riwayat_aktivitas_foto.php'));
    const json = await res.json();

    // Fetch wiraniaga list to map sales to SPV for filtering
    fetch(getApiEndpoint('api_wiraniaga.php')).then(r => r.json()).then(wirJson => {
      if (wirJson.status === 'success' && Array.isArray(wirJson.data)) {
        galleryAllWiraniaga = wirJson.data;
        wirJson.data.forEach(s => {
          gallerySpvMap[(s.nama_lengkap || '').trim()] = (s.nama_spv || '').trim();
        });
        buildGalleryDropdowns();
      }
    }).catch(() => {});

    if (json.status === 'success') {
      allPhotos = json.photos || [];

      // Update total counter
      const countEl = document.getElementById('photoTotalCount');
      if (countEl) countEl.textContent = allPhotos.length;

      buildGalleryDropdowns();
      applyFiltersAndRender();

      if (loading) loading.style.display = 'none';
    } else {
      if (loading) loading.innerHTML = '<div style="color: var(--primary-red);"><i class="fa-solid fa-triangle-exclamation"></i> Gagal memuat data foto.</div>';
    }
  } catch (err) {
    console.error("Error fetching gallery:", err);
    if (loading) loading.innerHTML = '<div style="color: var(--primary-red);"><i class="fa-solid fa-link-slash"></i> Gagal menghubungi server.</div>';
  }
}

function buildGalleryDropdowns() {
  const spvSel = document.getElementById('galleryFilterSpv');
  if (spvSel && Object.keys(gallerySpvMap).length > 0) {
    const currentSpv = spvSel.value;
    const spvs = [...new Set(Object.values(gallerySpvMap))].filter(Boolean).sort();
    spvSel.innerHTML = '<option value="">Semua SPV</option>' +
      spvs.map(s => `<option value="${escapeHtml(s)}">${escapeHtml(s)}</option>`).join('');
    if (spvs.includes(currentSpv)) spvSel.value = currentSpv;
  }
  populateGallerySalesDropdown(gallerySpvFilter);
}

function populateGallerySalesDropdown(selectedSpv = '') {
  const salesSel = document.getElementById('galleryFilterSales');
  if (!salesSel) return;
  const currentSales = salesSel.value;

  const salesFromPhotos = allPhotos.map(p => (p.nama_sales || '').trim()).filter(Boolean);
  const salesFromWir = galleryAllWiraniaga.map(w => (w.nama_lengkap || '').trim()).filter(Boolean);
  let combined = [...new Set([...salesFromPhotos, ...salesFromWir])];

  if (selectedSpv) {
    combined = combined.filter(name => (gallerySpvMap[name] || '') === selectedSpv);
  }

  combined.sort((a, b) => a.localeCompare(b));

  let html = '<option value="">Semua Wiraniaga</option>';
  combined.forEach(name => {
    html += `<option value="${escapeHtml(name)}">${escapeHtml(name)}</option>`;
  });
  salesSel.innerHTML = html;
  if (currentSales && combined.includes(currentSales)) salesSel.value = currentSales;
}

function onGallerySpvChange() {
  const spv = document.getElementById('galleryFilterSpv')?.value || '';
  gallerySpvFilter = spv;
  populateGallerySalesDropdown(spv);
  applyFiltersAndRender();
}

function handleGallerySearch(val) {
  gallerySearchQuery = (val || '').toLowerCase().trim();
  applyFiltersAndRender();
}

function applyGalleryDropdownFilters() {
  galleryLocationFilter = (document.getElementById('galleryFilterLocation')?.value || '').toLowerCase().trim();
  gallerySpvFilter = (document.getElementById('galleryFilterSpv')?.value || '').trim();
  gallerySalesFilter = (document.getElementById('galleryFilterSales')?.value || '').trim();
  gallerySessionFilter = (document.getElementById('galleryFilterSession')?.value || '').trim();
  applyFiltersAndRender();
}

function printGalleryReport() {
  window.print();
}

function setViewDensity(mode) {
  currentViewDensity = mode;
  const btnCompact = document.getElementById('btnGridCompact');
  const btnNormal = document.getElementById('btnGridNormal');
  if (btnCompact && btnNormal) {
    if (mode === 'compact') {
      btnCompact.classList.add('active');
      btnNormal.classList.remove('active');
    } else {
      btnNormal.classList.add('active');
      btnCompact.classList.remove('active');
    }
  }
  applyFiltersAndRender();
}

function applyFiltersAndRender() {
  currentFilteredPhotos = allPhotos.filter(item => {
    const tipe = (item.tipe_aktivitas || '').toLowerCase();
    const ket = (item.keterangan || '').toLowerCase();
    const fUrl = (item.file_url || '').toLowerCase();
    const sales = (item.nama_sales || '').trim();
    const spv = gallerySpvMap[sales] || '';

    // Exclude purely online/internal activities unless keterangan shows field work
    const isFieldKet = /visit|kunjungan|canvassing|lapangan|foa|residensial|pameran|event|gathering|test drive|delivery/.test(ket);
    if (!isFieldKet && (tipe.includes('tiktok') || tipe.includes('database') || tipe.includes('digital marketing') || tipe.includes('meeting') || tipe.includes('kebersamaan') || tipe.includes('makan'))) {
      return false;
    }

    const isAllowed = isFieldKet ||
                      /pameran|event|booth|gathering|exhibition|residensial|foa|canvassing|test drive|delivery|fleet|corporate/.test(tipe) ||
                      fUrl.includes('aktivitas');
    if (!isAllowed) return false;

    const tm = getTimemarkMeta(item);
    const tmWaktu = tm && tm.waktu ? tm.waktu.toLowerCase() : '';
    const tmTempat = tm && tm.tempat ? tm.tempat.toLowerCase() : '';

    // Filter Search (ikut mencocokkan waktu & tempat dari teks foto)
    if (gallerySearchQuery) {
      const hay = `${sales} ${ket} ${tipe} ${item.date_formatted || ''} ${item.lokasi || ''} ${item.file_name || ''} ${tmWaktu} ${tmTempat}`.toLowerCase();
      if (!hay.includes(gallerySearchQuery)) return false;
    }

    // Filter Lokasi (ikut mencocokkan tempat dari teks foto)
    if (galleryLocationFilter) {
      const locHay = `${ket} ${tipe} ${item.lokasi || ''} ${item.file_name || ''} ${tmTempat}`.toLowerCase();
      if (!locHay.includes(galleryLocationFilter)) return false;
    }

    // Filter SPV
    if (gallerySpvFilter && spv !== gallerySpvFilter) {
      return false;
    }

    // Filter Sales
    if (gallerySalesFilter && sales !== gallerySalesFilter) {
      return false;
    }

    // Filter Session
    if (gallerySessionFilter && item.session !== gallerySessionFilter) {
      return false;
    }

    return true;
  });

  const countEl = document.getElementById('photoTotalCount');
  if (countEl) countEl.textContent = currentFilteredPhotos.length;

  renderGalleryTimeline(currentFilteredPhotos);
}

let isSelectMode = false;
const selectedPhotoFiles = new Set();

function updateBatchBar() {
  const bar = document.getElementById('galleryBatchBar');
  const toggleBtn = document.getElementById('btnToggleSelectPhotos');
  const countEl = document.getElementById('gallerySelectedCount');
  const delBtn = document.getElementById('btnDeleteSelectedPhotos');
  if (bar) bar.style.display = isSelectMode ? 'flex' : 'none';
  if (toggleBtn) {
    toggleBtn.style.background = isSelectMode ? '#0f172a' : '#ffffff';
    toggleBtn.style.color = isSelectMode ? '#ffffff' : '#0f172a';
    toggleBtn.innerHTML = isSelectMode
      ? '<i class="fa-solid fa-xmark"></i> Selesai Pilih'
      : '<i class="fa-regular fa-square-check"></i> Pilih Foto';
  }
  const n = selectedPhotoFiles.size;
  if (countEl) countEl.textContent = `${n} foto dipilih`;
  if (delBtn) {
    delBtn.disabled = n === 0;
    delBtn.style.opacity = n === 0 ? '0.5' : '1';
    delBtn.innerHTML = `<i class="fa-solid fa-trash-can"></i> Hapus Terpilih (${n})`;
  }
}

function toggleSelectMode() {
  isSelectMode = !isSelectMode;
  if (!isSelectMode) selectedPhotoFiles.clear();
  updateBatchBar();
  renderGalleryTimeline(currentFilteredPhotos);
}

function togglePhotoSelection(index, event) {
  if (event) event.stopPropagation();
  const item = currentFilteredPhotos[index];
  if (!item || !item.file_name) return;
  if (selectedPhotoFiles.has(item.file_name)) {
    selectedPhotoFiles.delete(item.file_name);
  } else {
    selectedPhotoFiles.add(item.file_name);
  }
  updateBatchBar();
  renderGalleryTimeline(currentFilteredPhotos);
}

function selectAllFilteredPhotos() {
  if (!isSelectMode) isSelectMode = true;
  currentFilteredPhotos.forEach(p => { if (p && p.file_name) selectedPhotoFiles.add(p.file_name); });
  updateBatchBar();
  renderGalleryTimeline(currentFilteredPhotos);
}

function clearSelectedPhotos() {
  selectedPhotoFiles.clear();
  isSelectMode = false;
  updateBatchBar();
  renderGalleryTimeline(currentFilteredPhotos);
}

async function deleteSelectedPhotos() {
  const fileNames = Array.from(selectedPhotoFiles);
  if (fileNames.length === 0) return;
  if (!window.confirm(`Hapus ${fileNames.length} foto terpilih dari galeri aktivitas?\n\nFoto yang dihapus tidak akan muncul kembali.`)) return;

  showGalleryToast(`<i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i> Menghapus ${fileNames.length} foto terpilih...`, 'info', 8000);
  try {
    const res = await fetch(getApiEndpoint('api_delete_foto_aktivitas.php'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ file_names: fileNames })
    });
    const json = await res.json();
    if (json && json.status === 'success') {
      const delSet = new Set(fileNames);
      allPhotos = allPhotos.filter(p => !delSet.has(p.file_name));
      selectedPhotoFiles.clear();
      isSelectMode = false;
      updateBatchBar();
      const countEl = document.getElementById('photoTotalCount');
      if (countEl) countEl.textContent = allPhotos.length;
      applyFiltersAndRender();
      showGalleryToast(`<i class="fa-solid fa-circle-check" style="color:#10b981; margin-right:6px;"></i> ${fileNames.length} foto berhasil dihapus.`, 'success', 3000);
    } else {
      showGalleryToast(`<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Gagal menghapus: ${(json && json.message) || 'Terjadi kesalahan'}`, 'error', 4000);
    }
  } catch (err) {
    console.error('Error batch deleting photos:', err);
    showGalleryToast('<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Terjadi gangguan saat menghubungi server.', 'error', 3500);
  }
}

function renderGalleryTimeline(photos) {
  const container = document.getElementById('galleryContainer');
  if (!container) return;

  if (photos.length === 0) {
    container.innerHTML = `
      <div style="text-align:center; padding: 45px 20px; background:#ffffff; border-radius:18px; border:1px dashed #cbd5e1; margin-top:10px;">
        <div style="width:50px; height:50px; border-radius:50%; background:#f1f5f9; color:#94a3b8; display:inline-flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:10px;">
          <i class="fa-solid fa-camera-slash"></i>
        </div>
        <div style="font-size:14px; font-weight:800; color:#1e293b;">Belum Ada Foto Pameran & Event</div>
        <div style="font-size:11.5px; color:#64748b; margin-top:4px;">Foto aktivitas pameran dan event lapangan akan otomatis muncul di sini.</div>
      </div>
    `;
    return;
  }

  const gridStyle = currentViewDensity === 'normal' ? 'grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));' : '';

  let html = `<div class="compact-photo-grid" style="${gridStyle}; margin-top: 10px;">`;

  photos.forEach((item, globalIndex) => {
    const encodedUrl = getGalleryImageUrl(item.file_url);
    const isSelected = isSelectMode && selectedPhotoFiles.has(item.file_name);
    const cardClick = isSelectMode ? `togglePhotoSelection(${globalIndex}, event)` : `openLightbox(${globalIndex})`;
    const cardBorder = isSelected ? 'outline: 3px solid #dc2626; outline-offset: -3px; box-shadow: 0 0 0 3px rgba(220,38,38,0.22);' : '';
    const checkOverlay = isSelectMode
      ? `<div style="position:absolute; top:8px; left:8px; z-index:4; width:24px; height:24px; border-radius:6px; background:${isSelected ? '#dc2626' : 'rgba(255,255,255,0.92)'}; color:${isSelected ? '#ffffff' : '#64748b'}; border:2px solid ${isSelected ? '#dc2626' : '#94a3b8'}; display:flex; align-items:center; justify-content:center; font-size:13px; box-shadow:0 2px 6px rgba(0,0,0,0.2);"><i class="fa-solid fa-check" style="opacity:${isSelected ? '1' : '0.25'};"></i></div>`
      : '';

    html += `
      <div class="gallery-photo-card" onclick="${cardClick}" title="${isSelectMode ? 'Klik untuk pilih/batal pilih' : 'Klik untuk perbesar'}" style="${cardBorder}">
        ${checkOverlay}
        <img src="${encodedUrl}" alt="${escapeHtml(item.tipe_aktivitas || 'Foto Aktivitas')}" loading="lazy">
        <div class="photo-clean-hover" style="${isSelectMode ? 'display:none;' : ''}">
          <div class="hover-expand-circle" title="Perbesar Foto">
            <i class="fa-solid fa-expand"></i>
          </div>
          <button type="button" class="photo-card-delete-btn" onclick="deleteGalleryPhoto(${globalIndex}, event)" title="Hapus Foto">
            <i class="fa-solid fa-trash-can"></i>
          </button>
        </div>
      </div>
    `;
  });

  html += `</div>`;

  container.innerHTML = html;
}

// Lightbox Logic
function openLightbox(index) {
  if (index < 0 || index >= currentFilteredPhotos.length) return;
  currentLightboxIndex = index;
  updateLightboxContent();

  const modal = document.getElementById('galleryLightbox');
  if (modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function updateLightboxContent() {
  const item = currentFilteredPhotos[currentLightboxIndex];
  if (!item) return;

  const encodedUrl = getGalleryImageUrl(item.file_url);
  const imgEl = document.getElementById('lightboxMainImage');
  if (imgEl) imgEl.src = encodedUrl;

  const dateLabel = document.getElementById('lightboxDateLabel');
  if (dateLabel) {
    const tipeTag = item.tipe_aktivitas ? ` • ${item.tipe_aktivitas}` : '';
    dateLabel.textContent = `${item.date_formatted || 'Foto Kegiatan'}${tipeTag}`;
  }
  
  const tagEl = document.getElementById('lightboxSessionTag');
  if (tagEl) tagEl.style.display = 'none';

  const timeLabel = document.getElementById('lightboxTimeLabel');
  if (timeLabel) timeLabel.style.display = 'none';

  const editForm = document.getElementById('lightboxEditMetaForm');
  if (editForm) editForm.style.display = 'none';

  const fnLabel = document.getElementById('lightboxFilenameLabel');
  if (fnLabel) {
    const tm = getTimemarkMeta(item);
    if (tm) {
      const parts = [];
      if (tm.waktu) parts.push(`<span style="display:inline-flex;align-items:center;gap:5px;"><i class="fa-regular fa-clock"></i> ${escapeHtml(tm.waktu)}</span>`);
      if (tm.tempat) parts.push(`<span style="display:inline-flex;align-items:center;gap:5px;"><i class="fa-solid fa-location-dot"></i> ${escapeHtml(tm.tempat)}</span>`);
      fnLabel.innerHTML = `<div style="font-size:12.5px;color:#fde68a;font-weight:600;display:flex;flex-wrap:wrap;gap:14px;">${parts.join('')}</div>`;
    } else {
      fnLabel.innerHTML = '';
    }
  }

  const counterEl = document.getElementById('lightboxIndexCounter');
  if (counterEl) counterEl.textContent = `Foto ${currentLightboxIndex + 1} dari ${currentFilteredPhotos.length}`;

  const downloadBtn = document.getElementById('lightboxDownloadBtn');
  if (downloadBtn) {
    downloadBtn.href = encodedUrl;
    downloadBtn.download = item.file_name || 'aktivitas.jpg';
  }
}

function prevLightboxPhoto(e) {
  if (e && e.stopPropagation) e.stopPropagation();
  if (currentLightboxIndex > 0) {
    currentLightboxIndex--;
  } else {
    currentLightboxIndex = currentFilteredPhotos.length - 1;
  }
  updateLightboxContent();
}

function nextLightboxPhoto(e) {
  if (e && e.stopPropagation) e.stopPropagation();
  if (currentLightboxIndex < currentFilteredPhotos.length - 1) {
    currentLightboxIndex++;
  } else {
    currentLightboxIndex = 0;
  }
  updateLightboxContent();
}

function closeGalleryLightbox() {
  const modal = document.getElementById('galleryLightbox');
  if (modal) {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }
}

let toastTimer = null;
function showGalleryToast(htmlContent, type = 'info', duration = 3500) {
  const toast = document.getElementById('galleryToast');
  if (!toast) return;
  if (toastTimer) clearTimeout(toastTimer);
  toast.innerHTML = htmlContent;
  toast.classList.add('show');
  if (duration > 0) {
    toastTimer = setTimeout(() => {
      toast.classList.remove('show');
    }, duration);
  }
}

async function deleteGalleryPhoto(index, event) {
  if (event && event.stopPropagation) {
    event.stopPropagation();
  }

  const item = currentFilteredPhotos[index];
  if (!item) return;

  const fileName = item.file_name;
  const aktivitasId = item.id || 0;
  const salesName = item.nama_sales ? ` (${item.nama_sales})` : '';

  const confirmMsg = `Apakah Anda yakin ingin menghapus foto aktivitas ini${salesName}?\n\nBerkas foto "${fileName}" akan dihapus permanen dari server dan database.`;
  if (!window.confirm(confirmMsg)) {
    return;
  }

  showGalleryToast('<i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i> Menghapus foto dari server...', 'info', 0);

  try {
    const formData = new FormData();
    formData.append('file_name', fileName);
    if (aktivitasId) {
      formData.append('aktivitas_id', aktivitasId);
    }

    const res = await fetch(getApiEndpoint('api_delete_foto_aktivitas.php'), {
      method: 'POST',
      body: formData
    });

    const json = await res.json();
    if (json.status === 'success') {
      showGalleryToast('<i class="fa-solid fa-circle-check" style="color:#10b981; margin-right:6px;"></i> Foto kegiatan berhasil dihapus.', 'success', 3500);

      // Tutup lightbox jika sedang terbuka
      closeGalleryLightbox();

      // Hapus item dari data memori
      allPhotos = allPhotos.filter(p => p.file_name !== fileName);
      currentFilteredPhotos = currentFilteredPhotos.filter(p => p.file_name !== fileName);

      // Perbarui total counter
      const countEl = document.getElementById('photoTotalCount');
      if (countEl) countEl.textContent = currentFilteredPhotos.length;

      // Re-render
      applyFiltersAndRender();
    } else {
      showGalleryToast(`<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Gagal menghapus: ${json.message || 'Terjadi kesalahan'}`, 'error', 4000);
    }
  } catch (err) {
    console.error('Error deleting photo:', err);
    showGalleryToast('<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Terjadi gangguan saat menghubungi server.', 'error', 3500);
  }
}

function deleteCurrentLightboxPhoto(event) {
  if (event && event.stopPropagation) event.stopPropagation();
  deleteGalleryPhoto(currentLightboxIndex, event);
}

async function confirmDeleteAllPhotos() {
  if (!allPhotos || allPhotos.length === 0) {
    showGalleryToast('<i class="fa-solid fa-circle-info" style="color:#38bdf8; margin-right:6px;"></i> Tidak ada foto aktivitas di galeri untuk dihapus.', 'info', 3000);
    return;
  }

  const isFiltered = currentFilteredPhotos.length < allPhotos.length;
  let deleteMode = 'all';

  if (isFiltered && currentFilteredPhotos.length > 0) {
    const confirmFiltered = window.confirm(
      `⚠️ KONFIRMASI PENGHAPUSAN:\n\nSaat ini sedang terfilter ${currentFilteredPhotos.length} foto dari total ${allPhotos.length} foto.\n\nKlik [OK] untuk MENGHAPUS ${currentFilteredPhotos.length} FOTO yang sedang tampil ini secara permanen dari server & database.\nKlik [Batal] untuk membatalkan.`
    );
    if (!confirmFiltered) return;
    deleteMode = 'filtered';
  } else {
    const confirmAll = window.confirm(
      `⚠️ PERINGATAN BESAR:\n\nApakah Anda benar-benar yakin ingin MENGHAPUS SEMUA ${allPhotos.length} FOTO dari sistem?\n\nSeluruh berkas fisik foto dan referensi di database akan DIHAPUS PERMANEN!\nTindakan ini tidak dapat dibatalkan.`
    );
    if (!confirmAll) return;

    const doubleCheck = window.prompt(`Ketik "HAPUS" (huruf kapital) untuk mengonfirmasi penghapusan seluruh ${allPhotos.length} foto:`);
    if (doubleCheck !== 'HAPUS') {
      showGalleryToast('<i class="fa-solid fa-circle-info" style="color:#38bdf8; margin-right:6px;"></i> Penghapusan dibatalkan.', 'info', 2500);
      return;
    }
    deleteMode = 'all';
  }

  showGalleryToast('<i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i> Menghapus foto dari server & database...', 'info', 0);

  try {
    const formData = new FormData();
    if (deleteMode === 'all') {
      formData.append('mode', 'all');
    } else {
      const fileNames = currentFilteredPhotos.map(p => p.file_name);
      formData.append('file_names', JSON.stringify(fileNames));
    }

    const res = await fetch(getApiEndpoint('api_delete_foto_aktivitas.php'), {
      method: 'POST',
      body: formData
    });

    const json = await res.json();
    if (json.status === 'success') {
      showGalleryToast('<i class="fa-solid fa-circle-check" style="color:#10b981; margin-right:6px;"></i> ' + (json.message || 'Foto berhasil dihapus.'), 'success', 4000);

      closeGalleryLightbox();

      if (deleteMode === 'all') {
        allPhotos = [];
        currentFilteredPhotos = [];
      } else {
        const deletedSet = new Set(currentFilteredPhotos.map(p => p.file_name));
        allPhotos = allPhotos.filter(p => !deletedSet.has(p.file_name));
        currentFilteredPhotos = [];
      }

      const countEl = document.getElementById('photoTotalCount');
      if (countEl) countEl.textContent = allPhotos.length;

      applyFiltersAndRender();
    } else {
      showGalleryToast(`<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Gagal menghapus: ${json.message || 'Terjadi kesalahan'}`, 'error', 4000);
    }
  } catch (err) {
    console.error('Error bulk deleting photos:', err);
    showGalleryToast('<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Terjadi gangguan saat menghubungi server.', 'error', 3500);
  }
}

function convertBlobToPng(blob) {
  return new Promise((resolve) => {
    if (blob.type === 'image/png') {
      return resolve(blob);
    }
    const img = new Image();
    const url = URL.createObjectURL(blob);
    img.onload = () => {
      URL.revokeObjectURL(url);
      const canvas = document.createElement('canvas');
      canvas.width = img.naturalWidth || img.width;
      canvas.height = img.naturalHeight || img.height;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(img, 0, 0);
      canvas.toBlob((pngBlob) => {
        resolve(pngBlob || blob);
      }, 'image/png');
    };
    img.onerror = () => {
      URL.revokeObjectURL(url);
      resolve(blob);
    };
    img.src = url;
  });
}

async function shareCurrentPhoto() {
  const item = currentFilteredPhotos[currentLightboxIndex];
  if (!item) return;

  const btn = document.getElementById('lightboxShareWABtn');
  if (btn) btn.disabled = true;

  showGalleryToast('<i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i> Menyiapkan foto untuk WhatsApp...', 'info', 0);

  try {
    const encodedUrl = getGalleryImageUrl(item.file_url);
    const res = await fetch(encodedUrl);
    if (!res.ok) throw new Error('Gagal mengunduh file foto.');
    
    const blob = await res.blob();
    const mimeType = blob.type || 'image/jpeg';
    const filename = item.file_name || 'foto_aktivitas.jpeg';
    const photoFile = new File([blob], filename, { type: mimeType });

    // 1. Kirim BERKAS FOTO LANGSUNG via Web Share API (Didukung penuh di HP Android & iOS)
    let canShareFile = false;
    try {
      canShareFile = navigator.canShare && navigator.canShare({ files: [photoFile] });
    } catch (e) {
      canShareFile = false;
    }

    if (canShareFile) {
      hideGalleryToast();
      await navigator.share({
        files: [photoFile],
        title: 'Foto Aktivitas Tunas Toyota'
      });
      if (btn) btn.disabled = false;
      return;
    }

    // 2. Fallback untuk Desktop / Komputer / Browser Tanpa Web Share File:
    // Salin foto langsung ke Clipboard agar bisa langsung di-Paste (Ctrl+V) di chat WhatsApp
    let copiedToClipboard = false;
    try {
      const pngBlob = await convertBlobToPng(blob);
      if (navigator.clipboard && window.ClipboardItem) {
        await navigator.clipboard.write([
          new ClipboardItem({ 'image/png': pngBlob })
        ]);
        copiedToClipboard = true;
      }
    } catch (clipErr) {
      console.warn('Clipboard write image failed:', clipErr);
    }

    // Unduh otomatis file foto agar siap di-drag/lampirkan
    const dlLink = document.createElement('a');
    dlLink.href = URL.createObjectURL(blob);
    dlLink.download = filename;
    document.body.appendChild(dlLink);
    dlLink.click();
    document.body.removeChild(dlLink);

    // Buka WhatsApp Web
    window.open('https://web.whatsapp.com/', '_blank');

    if (copiedToClipboard) {
      showGalleryToast('<i class="fa-solid fa-circle-check" style="color:#10b981; margin-right:6px;"></i> Foto telah disalin! Tekan <b>Ctrl + V</b> (Paste) langsung di chat WhatsApp.', 'success', 5000);
    } else {
      showGalleryToast('<i class="fa-solid fa-circle-check" style="color:#10b981; margin-right:6px;"></i> Foto telah diunduh! Silakan lampirkan langsung ke chat WhatsApp.', 'success', 5000);
    }

  } catch (err) {
    console.error('Error sharing photo:', err);
    if (err.name === 'AbortError') {
      // User membatalkan dialog share
      hideGalleryToast();
    } else {
      showGalleryToast('<i class="fa-solid fa-triangle-exclamation" style="color:#ef4444; margin-right:6px;"></i> Gagal membagikan foto.', 'error', 3000);
    }
  } finally {
    if (btn) btn.disabled = false;
  }
}

// Keyboard shortcuts for lightbox navigation
document.addEventListener('keydown', (e) => {
  const modal = document.getElementById('galleryLightbox');
  if (modal && modal.classList.contains('active')) {
    const tag = e.target ? e.target.tagName : '';
    const isEditing = tag === 'INPUT' || tag === 'TEXTAREA' || (e.target && e.target.isContentEditable);
    if (isEditing) {
      if (e.key === 'Escape') closeEditFotoMeta();
      return;
    }
    if (e.key === 'ArrowLeft') prevLightboxPhoto();
    if (e.key === 'ArrowRight') nextLightboxPhoto();
    if (e.key === 'Escape') closeGalleryLightbox();
  }
});

document.addEventListener('DOMContentLoaded', () => {
  fetchGalleryData();
});
