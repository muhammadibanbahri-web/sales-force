<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SPV Desktop - Galeri Foto Aktivitas</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style_spv.css?v=20260915_layout_perfect">
  <link rel="stylesheet" href="../css/riwayat_foto_aktivitas.css?v={{ time() }}">

  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#CC0000">
  <style>
    .spv-gallery-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
    }
    .gallery-top-hero {
      background: #0f172a !important;
      border: 1px solid #1e293b;
    }
    .view-mode-btn:hover, .view-mode-btn.active {
      background: #eb0a1e !important;
      color: #ffffff !important;
      border-color: #eb0a1e !important;
    }
    @media print {
      .spv-sidebar, .spv-topbar, .gallery-filter-toolbar, .view-mode-btn, .hero-right-actions, #galleryLightbox, .gallery-toast-notification {
        display: none !important;
      }
      .spv-shell {
        display: block !important;
      }
      .spv-main {
        margin: 0 !important;
        padding: 0 !important;
      }
      .spv-gallery-card {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
      }
      .gallery-top-hero {
        background: #0f172a !important;
        color: #ffffff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        margin-bottom: 20px !important;
      }
      .compact-photo-grid {
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 10px !important;
      }
      .gallery-photo-card {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
        height: 180px !important;
      }
    }
  </style>
</head>

<body>
  <div class="spv-shell">
    <!-- SIDEBAR -->
    <aside class="spv-sidebar">
      <div class="spv-brand-container">
        <div class="spv-brand-logo">
          <img
            src="https://static.wixstatic.com/media/bce131_784db0a25e784dd7a840402d11e94630~mv2.png/v1/fill/w_680,h_72,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/Logo%20Tunas%20Toyota.png"
            alt="Tunas Toyota Logo" class="tunas-logo">
        </div>
        <div class="spv-brand-title">
          <span class="panel-tag"><i class="fa-solid fa-user-tie"></i> SPV PANEL</span>
          <p class="panel-sub">Desktop Supervisor</p>
        </div>
      </div>

      <div class="spv-search-wrap">
        <div class="spv-search-box">
          <i class="fa-solid fa-magnifying-glass spv-search-icon"></i>
          <input type="text" class="spv-search-input" id="spvSearchInput" placeholder="Cari menu & fitur..." autocomplete="off" spellcheck="false">
          <button type="button" class="spv-search-clear" id="spvSearchClear" style="display:none;" title="Bersihkan pencarian">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>

      <nav class="spv-nav">
        <!-- Kategori 1: Database & Stok Unit -->
        <div class="spv-nav-category">
          <span class="spv-category-title"><i class="fa-solid fa-database"></i> Database &amp; Stok Unit</span>
          <a href="followup_database.html" id="navFollowup"><i class="fa-solid fa-bullhorn"></i>Database Follow-Up (CRM)</a>
          <a href="inventory.html" id="navInventory"><i class="fa-solid fa-warehouse"></i>Live Stok Unit</a>
        </div>

        <!-- Kategori 2: Polreg & Wilayah Pameran -->
        <div class="spv-nav-category">
          <span class="spv-category-title"><i class="fa-solid fa-map"></i> Polreg &amp; Wilayah Pameran</span>
          <a href="polreg.html" id="navPolreg"><i class="fa-solid fa-map"></i>Market Mapping</a>
        </div>

        <!-- Kategori 3: Tim & Target Sales -->
        <div class="spv-nav-category">
          <span class="spv-category-title"><i class="fa-solid fa-users-gear"></i> Tim &amp; Target Sales</span>
          <a href="wiraniaga.html" id="navWiraniaga"><i class="fa-solid fa-users"></i>Data Wiraniaga</a>
          <a href="target.html" id="navTarget"><i class="fa-solid fa-bullseye"></i>Target DO &amp; SPK Sales</a>
          <a href="pencapaian.html" id="navPencapaian"><i class="fa-solid fa-award"></i>Pencapaian</a>
          <a href="aktivitas.html" id="navAktivitas"><i class="fa-solid fa-list-check"></i>Monitoring Aktivitas Sales</a>
          <a href="riwayat_foto_aktivitas.html" id="navFotoAktivitas"><i class="fa-solid fa-images"></i>Histori Foto Aktivitas</a>
        </div>

        <div class="spv-search-empty" id="spvSearchEmpty" style="display:none;">
          <i class="fa-solid fa-magnifying-glass"></i>
          <p>Menu tidak ditemukan</p>
          <span>Coba gunakan kata kunci lain</span>
        </div>
      </nav>

      <div class="sidebar-footer">
        <button class="btn btn-danger" style="width:100%;" onclick="logoutUser()">
          <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </button>
      </div>
    </aside>

    <!-- MAIN BODY -->
    <main class="spv-main">
      <div class="spv-topbar">
        <div>
          <div style="display: flex; align-items: center; gap: 8px; font-size: 11.5px; color: #64748b; font-weight: 600; margin-bottom: 4px;">
            <span><i class="fa-solid fa-users-gear"></i> Supervisi Tim Sales</span>
            <span>/</span>
            <span style="color: #eb0a1e; font-weight: 700;">Galeri Foto Aktivitas</span>
          </div>
          <h2 id="pageTitle" style="margin: 0; font-size: 20px; font-weight: 800; color: #1e293b;">Galeri Foto Aktivitas</h2>
          <p class="page-sub" style="margin: 3px 0 0; font-size: 12.5px; color: #64748b;">Dokumentasi foto kegiatan pameran, event, dan aktivitas lapangan seluruh tim sales</p>
        </div>
        <div class="spv-user">
          <div class="avatar-status">
            <img id="spvAvatar" src="" alt="Avatar">
            <span class="dot"></span>
          </div>
          <div class="meta">
            <span class="name" id="spvNama">Memuat...</span>
            <span class="role" id="spvRole">Memuat...</span>
          </div>
        </div>
      </div>

      <div class="spv-gallery-card">
        <!-- Top Hero Header Bar -->
        <div class="gallery-top-hero">
          <div class="hero-left">
            <h1>
              <i class="fa-solid fa-images" style="color: #eb0a1e;"></i>
              Galeri Dokumentasi Foto Aktivitas
            </h1>
            <p>Khusus dokumentasi foto kegiatan pameran, event &amp; operasional lapangan cabang</p>
          </div>

          <div class="hero-right-actions">
            <div style="background: rgba(255,255,255,0.15); padding: 6px 14px; border-radius: 20px; font-size: 11.5px; font-weight: 800; color: #ffffff; border: 1px solid rgba(216,164,55,0.3);">
              <i class="fa-solid fa-camera"></i> <span id="photoTotalCount">...</span> Foto
            </div>
            <button type="button" class="view-mode-btn active" id="btnGridCompact" onclick="setViewDensity('compact')" title="Grid Rapat (Banyak Foto Sekaligus)">
              <i class="fa-solid fa-grip"></i>
            </button>
            <button type="button" class="view-mode-btn" id="btnGridNormal" onclick="setViewDensity('normal')" title="Grid Sedang">
              <i class="fa-solid fa-table-cells-large"></i>
            </button>
          </div>
        </div>

        <!-- Toolbar Filter Galeri Foto SPV -->
        <div class="gallery-filter-toolbar" style="margin-top: 14px; margin-bottom: 14px; display: flex; flex-wrap: wrap; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px; align-items: center;">
          <div class="search-box" style="min-width: 220px; flex: 1.5; display: flex; align-items: center; gap: 8px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px 12px;">
            <i class="fa-solid fa-magnifying-glass" style="color: #94a3b8;"></i>
            <input type="text" id="gallerySearchInput" placeholder="Cari foto sales, keterangan, lokasi..." oninput="handleGallerySearch(this.value)" style="border:none; outline:none; font-size:12.5px; width:100%; color:#1e293b;">
          </div>

          <div class="select-box" style="display: flex; align-items: center; gap: 6px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px;">
            <i class="fa-solid fa-location-dot" style="color: #c8102e; font-size: 12px;"></i>
            <select id="galleryFilterLocation" onchange="applyGalleryDropdownFilters()" style="border:none; outline:none; font-size:12px; font-weight:600; color:#1e293b; background:transparent; cursor:pointer;">
              <option value="">Semua Lokasi Pameran</option>
              <option value="tsm">MALL TSM</option>
              <option value="paskal">MALL PASKAL 23</option>
              <option value="citylink">FESTIVAL CITYLINK</option>
              <option value="miko">MIKO MALL</option>
              <option value="borma">BORMA MARGACINTA / KIRCON</option>
              <option value="kings">THE KINGS</option>
              <option value="cimall">CIMAHI MALL</option>
            </select>
          </div>

          <div class="select-box" style="display: flex; align-items: center; gap: 6px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px;">
            <i class="fa-solid fa-user-tie" style="color: #d97706; font-size: 12px;"></i>
            <select id="galleryFilterSpv" onchange="onGallerySpvChange()" style="border:none; outline:none; font-size:12px; font-weight:600; color:#1e293b; background:transparent; cursor:pointer;">
              <option value="">Semua SPV</option>
            </select>
          </div>

          <div class="select-box" style="display: flex; align-items: center; gap: 6px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px; min-width: 160px;">
            <i class="fa-solid fa-users" style="color: #2563eb; font-size: 12px;"></i>
            <select id="galleryFilterSales" onchange="applyGalleryDropdownFilters()" style="border:none; outline:none; font-size:12px; font-weight:600; color:#1e293b; background:transparent; cursor:pointer; width:100%;">
              <option value="">Semua Wiraniaga</option>
            </select>
          </div>

          <div class="select-box" style="display: flex; align-items: center; gap: 6px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px;">
            <i class="fa-solid fa-clock" style="color: #059669; font-size: 12px;"></i>
            <select id="galleryFilterSession" onchange="applyGalleryDropdownFilters()" style="border:none; outline:none; font-size:12px; font-weight:600; color:#1e293b; background:transparent; cursor:pointer;">
              <option value="">Semua Sesi</option>
              <option value="Pagi">Pagi</option>
              <option value="Siang">Siang</option>
              <option value="Sore">Sore</option>
              <option value="Malam">Malam</option>
            </select>
          </div>

          <div style="display: flex; gap: 8px; align-items: center; margin-left: auto; flex-wrap: wrap;">
            <button type="button" id="btnToggleSelectPhotos" onclick="toggleSelectMode()" style="background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; font-weight: 700; font-size: 12px; border-radius: 8px; padding: 7px 14px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
              <i class="fa-regular fa-square-check"></i> Pilih Foto
            </button>
            <button type="button" onclick="printGalleryReport()" style="background: #0f172a; color: #ffffff; border: 1px solid #334155; font-weight: 600; font-size: 12px; border-radius: 8px; padding: 7px 14px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
              <i class="fa-solid fa-print"></i> Cetak Rekap PDF
            </button>
            <button type="button" onclick="confirmDeleteAllPhotos()" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-weight: 700; font-size: 12px; border-radius: 8px; padding: 7px 14px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.2s;" title="Hapus seluruh foto dokumentasi aktivitas dari galeri">
              <i class="fa-solid fa-trash-can"></i> Hapus Semua Foto
            </button>
          </div>
        </div>

        <!-- Batch Selection Bar -->
        <div id="galleryBatchBar" style="display: none; margin-bottom: 12px; padding: 10px 14px; background: #fff1f2; border: 1px solid #fecdd3; border-radius: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
          <div style="display: flex; align-items: center; gap: 10px; font-size: 12.5px; font-weight: 700; color: #9f1239;">
            <i class="fa-solid fa-circle-check"></i>
            <span id="gallerySelectedCount">0 foto dipilih</span>
          </div>
          <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <button type="button" onclick="selectAllFilteredPhotos()" style="background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; font-weight: 700; font-size: 11.5px; border-radius: 8px; padding: 6px 12px; cursor: pointer;">
              Pilih Semua (Terfilter)
            </button>
            <button type="button" onclick="clearSelectedPhotos()" style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; font-weight: 700; font-size: 11.5px; border-radius: 8px; padding: 6px 12px; cursor: pointer;">
              Batal
            </button>
            <button type="button" id="btnDeleteSelectedPhotos" onclick="deleteSelectedPhotos()" disabled style="background: #dc2626; color: #ffffff; border: none; font-weight: 700; font-size: 11.5px; border-radius: 8px; padding: 6px 14px; cursor: pointer; opacity: 0.5;">
              <i class="fa-solid fa-trash-can"></i> Hapus Terpilih
            </button>
          </div>
        </div>

        <!-- Loading State -->
        <div id="galleryLoading" style="text-align:center; padding: 50px 20px; font-size: 13px; color: var(--text-muted);">
          <i class="fa-solid fa-circle-notch fa-spin" style="font-size: 30px; margin-bottom: 12px; color: #eb0a1e;"></i><br>
          Memuat seluruh foto aktivitas cabang...
        </div>

        <!-- Timeline & Photo Wall Container -->
        <div id="galleryContainer"></div>
      </div>
    </main>
  </div>

  <!-- Fullscreen Lightbox Modal -->
  <div id="galleryLightbox" class="gallery-lightbox-modal">
    <div class="lightbox-top-bar">
      <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span style="font-size: 13px; font-weight: 800;" id="lightboxDateLabel">Foto Aktivitas</span>
      </div>
      <div style="display: flex; gap: 10px; align-items: center;">
        <button type="button" id="lightboxShareWABtn" style="background: #25D366; border: none; color: #fff; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; box-shadow: 0 2px 8px rgba(37,211,102,0.4);" onclick="shareCurrentPhoto()" title="Kirim Foto ke WhatsApp">
          <i class="fa-brands fa-whatsapp"></i>
        </button>
        <a id="lightboxDownloadBtn" href="#" download style="background: rgba(255,255,255,0.15); border: none; color: #fff; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; text-decoration: none;" title="Unduh Foto">
          <i class="fa-solid fa-download"></i>
        </a>
        <button type="button" id="lightboxEditMetaBtn" onclick="openEditFotoMeta(event)" style="background: rgba(37, 99, 235, 0.92); border: none; color: #fff; height: 34px; padding: 0 12px; border-radius: 999px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700;" title="Edit Waktu &amp; Tempat Foto">
          <i class="fa-solid fa-pen-to-square"></i> Edit
        </button>
        <button type="button" id="lightboxDeleteBtn" style="background: rgba(220, 38, 38, 0.9); border: none; color: #fff; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; box-shadow: 0 2px 8px rgba(220,38,38,0.4);" onclick="deleteCurrentLightboxPhoto(event)" title="Hapus Foto">
          <i class="fa-solid fa-trash-can"></i>
        </button>
        <button type="button" style="background: rgba(100, 116, 139, 0.85); border: none; color: #fff; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px;" onclick="closeGalleryLightbox()" title="Tutup">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    </div>

    <div class="lightbox-img-stage">
      <button type="button" class="lightbox-nav-btn prev" onclick="prevLightboxPhoto(event)">
        <i class="fa-solid fa-chevron-left"></i>
      </button>
      
      <img id="lightboxMainImage" src="" alt="Foto Aktivitas Sales">

      <button type="button" class="lightbox-nav-btn next" onclick="nextLightboxPhoto(event)">
        <i class="fa-solid fa-chevron-right"></i>
      </button>
    </div>

    <div class="lightbox-bottom-info" style="flex-wrap:wrap; gap:10px;">
      <div style="flex:1; min-width:240px;">
        <div style="font-size: 12px; opacity: 0.9;" id="lightboxFilenameLabel">Foto Kegiatan</div>
        <div id="lightboxEditMetaForm" onclick="event.stopPropagation()" style="display:none; margin-top:8px; background:rgba(15,23,42,0.94); border:1px solid rgba(148,163,184,0.35); border-radius:10px; padding:10px 12px;">
          <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
            <input type="text" id="editFotoWaktuInput" placeholder="Waktu &amp; Tanggal (cth: 20:49 • Selasa, 06 Oktober 2026)" style="flex:1; min-width:200px; padding:6px 10px; border-radius:7px; border:1px solid #475569; background:#1e293b; color:#fff; font-size:12px;">
            <input type="text" id="editFotoTempatInput" placeholder="Tempat / Alamat (cth: Jl. Batununggal Indah Raya No.165...)" style="flex:1.5; min-width:240px; padding:6px 10px; border-radius:7px; border:1px solid #475569; background:#1e293b; color:#fff; font-size:12px;">
            <button type="button" onclick="saveEditFotoMeta()" style="padding:6px 14px; border-radius:7px; border:none; background:#16a34a; color:#fff; font-size:12px; font-weight:700; cursor:pointer;">Simpan</button>
            <button type="button" onclick="closeEditFotoMeta()" style="padding:6px 12px; border-radius:7px; border:1px solid #64748b; background:transparent; color:#cbd5e1; font-size:12px; font-weight:600; cursor:pointer;">Batal</button>
          </div>
        </div>
      </div>
      <div style="font-size: 12px; font-weight: 700; opacity: 0.9;" id="lightboxIndexCounter">
        Foto 1 dari 121
      </div>
    </div>
  </div>

  <!-- Floating Gallery Toast Notification -->
  <div id="galleryToast" class="gallery-toast-notification"></div>

  <!-- Modal Bulk Upload Foto Aktivitas -->
  @include('pages_kacab.modal_upload_banyak_foto')

  <script src="../custom_alert.js"></script>
  <script src="../js/spv_global.js?v=20261209_v4"></script>
  <script src="../js/riwayat_foto_aktivitas.js?v=20261221_edit2"></script>
  <script src="../js/kacab_bulk_upload.js?v={{ time() }}"></script>
  <script src="../js/pwa-app.js?v=20261021_v20"></script>
</body>

</html>

