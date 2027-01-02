<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sales App - Pencapaian</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/target.css">
  <script src="../js/sidebar_desktop.js?v={{ time() }}"></script>
  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#CC0000">
  <style>
    .pencapaian-toolbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 14px 18px;
      margin-bottom: 18px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .pencapaian-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
      align-items: start;
    }
    @media (max-width: 960px) {
      .pencapaian-grid {
        grid-template-columns: 1fr;
      }
    }
    .p-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
      margin: 0;
      transition: box-shadow 0.15s;
    }
    .p-card:hover {
      box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }
    .p-stat-box {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 10px 12px;
    }
    .p-stat-lbl {
      font-size: 11px;
      color: #64748b;
      font-weight: 700;
      margin-bottom: 3px;
    }
    .p-stat-val {
      font-size: 18px;
      font-weight: 900;
      color: #0f172a;
      font-variant-numeric: tabular-nums;
    }
    .p-bar-track {
      height: 7px;
      border-radius: 999px;
      background: #e2e8f0;
      overflow: hidden;
      margin-bottom: 12px;
    }
    .p-bar-fill {
      height: 100%;
      border-radius: 999px;
      transition: width 0.5s ease;
    }
    .p-list-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 9px 10px;
      margin-bottom: 6px;
      background: #f8fafc;
      border: 1px solid #f1f5f9;
      border-radius: 10px;
      font-size: 12px;
      transition: background 0.15s, border-color 0.15s;
    }
    .p-list-item:hover {
      background: #ffffff;
      border-color: #e2e8f0;
    }
    .p-list-item:last-child {
      margin-bottom: 0;
    }
  </style>
</head>

<body>
  <div class="mobile-app">
    <header class="header-page">
      <a href="../index.html"><i class="fa-solid fa-arrow-left"></i></a>
      <h2 id="pHeaderTitle">Pencapaian</h2>
    </header>

    <div class="container" style="margin-top:16px; padding-bottom:40px;">
      <!-- Clean Single Toolbar with Year Selector -->
      <div class="pencapaian-toolbar">
        <div>
          <div style="font-size:15px; font-weight:800; color:#0f172a;" id="p26SalesName">Memuat...</div>
          <div style="font-size:12px; color:#64748b; margin-top:2px;" id="p26SalesMeta">Rekap Pencapaian Tahunan</div>
        </div>
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
          <label for="selectPencapaianYear" style="font-size:12px; font-weight:700; color:#475569;">Tahun:</label>
          <select id="selectPencapaianYear" onchange="loadPencapaian2026(false)" style="padding:7px 12px; border-radius:8px; border:1px solid #cbd5e1; font-size:12.5px; font-weight:700; background:#f8fafc; color:#0f172a; cursor:pointer;">
            <option value="2026" selected>2026</option>
            <option value="2027">2027</option>
          </select>
          <button type="button" id="btnRefreshP26" onclick="loadPencapaian2026(true)" style="background:#eb0a1e; color:#fff; border:none; border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-arrows-rotate"></i> Sinkronkan
          </button>
        </div>
      </div>

      <!-- 2-Column Responsive Grid -->
      <div class="pencapaian-grid">
        <!-- 1. TOTAL DO -->
        <div class="p-card" style="border-left:4px solid #f59e0b;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <span id="pDoTitle" style="font-weight:800; color:#b45309; font-size:14px;"><i class="fa-solid fa-award" style="margin-right:6px;"></i>Total DO Tahun 2026</span>
            <span id="p26DoBadge" style="font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; background:#f1f5f9; color:#64748b;">Memuat...</span>
          </div>
          <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-bottom:12px;">
            <div class="p-stat-box">
              <div class="p-stat-lbl">Aktual DO</div>
              <div id="p26DoActual" class="p-stat-val" style="color:#2563eb;">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Target DO</div>
              <div id="p26DoTarget" class="p-stat-val">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Gap</div>
              <div id="p26DoGap" class="p-stat-val">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Pencapaian</div>
              <div id="p26DoPct" class="p-stat-val" style="color:#b45309;">0%</div>
            </div>
          </div>
          <div class="p-bar-track"><div id="p26DoBarFill" class="p-bar-fill" style="width:0%; background:#f59e0b;"></div></div>
          <div id="pDoMonthsLabel" style="font-size:11.5px; font-weight:700; color:#475569; margin-bottom:6px;">Rincian DO Per Bulan (Jan–Des 2026)</div>
          <div id="p26DoMonthsGrid" style="display:grid; grid-template-columns:repeat(4,1fr); gap:6px;"></div>
          <div id="p26DoModelsWrap" style="margin-top:12px; padding-top:10px; border-top:1px dashed #e2e8f0;"></div>
        </div>

        <!-- 2. PENJUALAN TCO & MERCHANDISE -->
        <div class="p-card" style="border-left:4px solid #10b981;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <span id="pTcoTitle" style="font-weight:800; color:#047857; font-size:14px;"><i class="fa-solid fa-car-tunnel" style="margin-right:6px;"></i>Penjualan TCO &amp; Merchandise 2026</span>
            <span id="p26TcoCount" style="font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; background:#ecfdf5; color:#047857;">0 Transaksi</span>
          </div>
          <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-bottom:12px;">
            <div class="p-stat-box">
              <div class="p-stat-lbl">Total Omzet</div>
              <div id="p26TcoTotal" class="p-stat-val" style="font-size:15px; color:#047857;">Rp 0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">TCO Aksesoris</div>
              <div id="p26TcoOnly" class="p-stat-val" style="font-size:14px;">Rp 0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Merch &amp; Bundling</div>
              <div id="p26MerchOnly" class="p-stat-val" style="font-size:14px;">Rp 0</div>
            </div>
          </div>
          <div id="p26TcoList" style="max-height:240px; overflow-y:auto;"></div>
        </div>

        <!-- 3. TRADE-IN OLX AUTOS -->
        <div class="p-card" style="border-left:4px solid #6366f1;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <span id="pOlxTitle" style="font-weight:800; color:#4338ca; font-size:14px;"><i class="fa-solid fa-repeat" style="margin-right:6px;"></i>Trade-In OLX Autos 2026</span>
            <span id="p26OlxWinRate" style="font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; background:#eef2ff; color:#4338ca;">Win Rate 0%</span>
          </div>
          <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-bottom:12px;">
            <div class="p-stat-box">
              <div class="p-stat-lbl">Total Appraisal</div>
              <div id="p26OlxAppraisals" class="p-stat-val">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Total Deal</div>
              <div id="p26OlxDeals" class="p-stat-val" style="color:#16a34a;">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Nilai Deal</div>
              <div id="p26OlxValue" class="p-stat-val" style="font-size:13.5px; color:#4338ca;">Rp 0</div>
            </div>
          </div>
          <div id="p26OlxList" style="max-height:240px; overflow-y:auto;"></div>
        </div>

        <!-- 4. PROSPEK & KOMPOSISI -->
        <div class="p-card" style="border-left:4px solid #0284c7;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <span id="pProsTitle" style="font-weight:800; color:#0369a1; font-size:14px;"><i class="fa-solid fa-user-plus" style="margin-right:6px;"></i>Prospek &amp; Komposisi Penjualan 2026</span>
          </div>
          <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:8px;">
            <div class="p-stat-box">
              <div class="p-stat-lbl">Total Prospek</div>
              <div id="p26ProsTotal" class="p-stat-val">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Hot Prospect</div>
              <div id="p26ProsHot" class="p-stat-val" style="color:#ea580c;">0</div>
            </div>
            <div class="p-stat-box">
              <div class="p-stat-lbl">Kredit / Tunai (DO)</div>
              <div id="p26DoPayMix" class="p-stat-val" style="font-size:13.5px; color:#0369a1;">0 / 0</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../custom_alert.js"></script>
  <script src="../js/pencapaian_2026.js?v={{ time() }}"></script>
  <script src="../js/pwa-app.js?v=20261021_v20"></script>
</body>

</html>
