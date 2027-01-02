<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SPV Desktop - Pencapaian Tim</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style_spv.css?v=20260915_layout_perfect">
  <link rel="stylesheet" href="../css/spv_target.css">
  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#CC0000">
</head>

<body>
  <div class="spv-shell">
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
          <a href="pencapaian.html" id="navPencapaian" class="active"><i class="fa-solid fa-award"></i>Pencapaian</a>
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
    <main class="spv-main">
      <div class="spv-topbar">
        <div>
          <h2 id="spvPenTitle">Pencapaian Tim 2026</h2>
          <p class="page-sub" id="spvPenSub">Rekap DO, TCO, OLX Trade-In &amp; Prospek Tim Sendiri</p>
        </div>
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
          <label for="spvPenYear" style="font-size:12px; font-weight:700; color:#475569;">Tahun:</label>
          <select id="spvPenYear" onchange="loadSpvPencapaian(false)" style="padding:7px 12px; border-radius:8px; border:1px solid #cbd5e1; font-size:12.5px; font-weight:700; background:#fff;">
            <option value="2026" selected>2026</option>
            <option value="2027">2027</option>
          </select>
          <button type="button" id="btnSyncSpvPen" onclick="loadSpvPencapaian(true)" style="background:#eb0a1e; color:#fff; border:none; border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-arrows-rotate"></i> Sinkronkan
          </button>
        </div>
      </div>

      <!-- Summary Cards (SPV Own Team) -->
      <div id="spvPenSummaryGrid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px,1fr)); gap:14px; margin-bottom:18px;"></div>

      <!-- Table Per Sales (Tim Sendiri) -->
      <section class="spv-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
          <div>
            <h3 style="margin:0; font-size:15px; font-weight:800; color:#0f172a;">Pencapaian Per Wiraniaga (Tim Sendiri)</h3>
            <p style="margin:2px 0 0; font-size:12px; color:#64748b;" id="spvPenTableSub">Menampilkan seluruh sales di tim Anda</p>
          </div>
          <input type="text" id="spvPenSearch" oninput="renderSpvPencapaianTable()" placeholder="Cari nama sales..." style="padding:7px 12px; border-radius:8px; border:1px solid #cbd5e1; font-size:12px; min-width:200px;">
        </div>

        <div style="overflow-x:auto;">
          <table class="spv-table" style="width:100%;">
            <thead>
              <tr>
                <th style="width:40px;">No</th>
                <th>Nama Sales</th>
                <th>Kategori</th>
                <th class="num">Target DO</th>
                <th class="num">Aktual DO</th>
                <th class="num">Gap</th>
                <th class="num">%</th>
                <th style="text-align:center;">Status DO</th>
                <th class="num">Omzet TCO/Merch</th>
                <th class="num">OLX Deal/App</th>
                <th class="num">Prospek</th>
              </tr>
            </thead>
            <tbody id="spvPenBody">
              <tr><td colspan="11" style="text-align:center; padding:24px; color:#64748b;">Memuat data pencapaian tim...</td></tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <script src="../custom_alert.js"></script>
  <script src="../js/spv_global.js?v=20261209_v4"></script>
  <script src="../js/spv_pencapaian.js?v={{ time() }}"></script>
  <script src="../js/pwa-app.js?v=20261021_v20"></script>
</body>

</html>
