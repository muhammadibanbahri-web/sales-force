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
  <style>
    .pen-topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 16px 20px;
      margin-bottom: 18px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .pen-ctrl-group {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .pen-select, .pen-input {
      padding: 8px 12px;
      border-radius: 9px;
      border: 1px solid #cbd5e1;
      font-size: 12.5px;
      font-weight: 600;
      color: #0f172a;
      background: #fff;
      outline: none;
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    .pen-select:focus, .pen-input:focus {
      border-color: #eb0a1e;
      box-shadow: 0 0 0 3px rgba(235, 10, 30, 0.1);
    }
    .pen-btn-sync {
      background: linear-gradient(135deg, #eb0a1e 0%, #c80818 100%);
      color: #fff;
      border: none;
      border-radius: 9px;
      padding: 8px 15px;
      font-size: 12.5px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      box-shadow: 0 2px 6px rgba(235, 10, 30, 0.25);
      transition: transform 0.12s, box-shadow 0.12s;
    }
    .pen-btn-sync:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(235, 10, 30, 0.3); }
    .pen-btn-sync:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
    .pen-kpi-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 16px 18px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
      transition: transform 0.15s, box-shadow 0.15s;
      margin: 0;
    }
    .pen-kpi-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
    }
    .pen-kpi-icon {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      flex-shrink: 0;
    }
    .pen-bar-track {
      height: 7px;
      border-radius: 999px;
      background: #e2e8f0;
      overflow: hidden;
      margin-top: 10px;
    }
    .pen-bar-fill {
      height: 100%;
      border-radius: 999px;
      transition: width 0.5s ease;
    }
    .pen-table-wrap {
      overflow-x: auto;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
    }
    .pen-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-size: 12.5px;
      font-variant-numeric: tabular-nums;
    }
    .pen-table thead th {
      background: #f8fafc;
      color: #475569;
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      padding: 12px 14px;
      border-bottom: 1px solid #e2e8f0;
      white-space: nowrap;
      text-align: left;
    }
    .pen-table thead th.num {
      text-align: right;
    }
    .pen-table tbody td {
      padding: 12px 14px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
      color: #0f172a;
    }
    .pen-table tbody td.num {
      text-align: right;
    }
    .pen-table tbody tr:last-child td {
      border-bottom: none;
    }
    .pen-table tbody tr:hover td {
      background: #f8fafc;
    }
    .pen-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 10.5px;
      font-weight: 800;
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
      flex-shrink: 0;
    }
    .pen-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 10.5px;
      font-weight: 800;
      padding: 3px 9px;
      border-radius: 999px;
      white-space: nowrap;
    }
  </style>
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
      <div class="pen-topbar">
        <div>
          <h2 id="spvPenTitle" style="margin:0; font-size:19px; font-weight:900; color:#0f172a; letter-spacing:-0.01em;">Pencapaian Tim 2026</h2>
          <p class="page-sub" id="spvPenSub" style="margin:3px 0 0; font-size:12.5px; color:#64748b;">Rekap DO, TCO, OLX Trade-In &amp; Prospek Tim Sendiri</p>
        </div>
        <div class="pen-ctrl-group">
          <label for="spvPenMonth" style="font-size:12px; font-weight:700; color:#475569;">Bulan:</label>
          <select id="spvPenMonth" class="pen-select" onchange="loadSpvPencapaian(false)">
            <option value="0" selected>Semua Bulan (Jan–Des)</option>
            <option value="1">Januari</option>
            <option value="2">Februari</option>
            <option value="3">Maret</option>
            <option value="4">April</option>
            <option value="5">Mei</option>
            <option value="6">Juni</option>
            <option value="7">Juli</option>
            <option value="8">Agustus</option>
            <option value="9">September</option>
            <option value="10">Oktober</option>
            <option value="11">November</option>
            <option value="12">Desember</option>
          </select>
          <label for="spvPenYear" style="font-size:12px; font-weight:700; color:#475569;">Tahun:</label>
          <select id="spvPenYear" class="pen-select" onchange="loadSpvPencapaian(false)">
            <option value="2026" selected>2026</option>
            <option value="2027">2027</option>
          </select>
          <button type="button" id="btnSyncSpvPen" class="pen-btn-sync" onclick="loadSpvPencapaian(true)">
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
          <input type="text" id="spvPenSearch" class="pen-input" oninput="renderSpvPencapaianTable()" placeholder="Cari nama sales..." style="min-width:210px;">
        </div>

        <div class="pen-table-wrap">
          <table class="pen-table">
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
