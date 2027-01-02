<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sales App - Pencapaian Tahun 2026</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/target.css">
  <script src="../js/sidebar_desktop.js?v={{ time() }}"></script>
  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#CC0000">
</head>

<body>
  <div class="mobile-app">
    <header class="header-page">
      <a href="../index.html"><i class="fa-solid fa-arrow-left"></i></a>
      <h2>Pencapaian Tahun 2026</h2>
    </header>

    <div class="container" style="margin-top:18px; padding-bottom:40px;">
      <!-- Header Banner -->
      <div class="card" style="padding:16px 18px; margin-bottom:16px; background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%); color:#fff; border:none;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
          <div>
            <div style="font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.5px;">Arsip Performa Tahun Lalu</div>
            <h3 id="p26SalesName" style="margin:3px 0 0; font-size:18px; font-weight:900; color:#fff;">Memuat...</h3>
            <p id="p26SalesMeta" style="margin:2px 0 0; font-size:12px; color:#cbd5e1;">Januari – Desember 2026</p>
          </div>
          <button type="button" id="btnRefreshP26" onclick="loadPencapaian2026(true)" style="background:#eb0a1e; color:#fff; border:none; border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-arrows-rotate"></i> Sinkronkan
          </button>
        </div>
      </div>

      <!-- 1. TOTAL DO 2026 -->
      <div class="card target-card" style="padding:18px; margin-bottom:16px; border-left:4px solid #f59e0b;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <span style="font-weight:800; color:#b45309; font-size:14px;"><i class="fa-solid fa-award" style="margin-right:6px;"></i>Total DO Tahun 2026</span>
          <span id="p26DoBadge" style="font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; background:#f1f5f9; color:#64748b;">Memuat...</span>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(110px,1fr)); gap:10px; margin-bottom:12px;">
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Aktual DO</div>
            <div id="p26DoActual" style="font-size:20px; font-weight:900; color:#2563eb;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Target DO</div>
            <div id="p26DoTarget" style="font-size:20px; font-weight:900; color:#0f172a;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Gap</div>
            <div id="p26DoGap" style="font-size:20px; font-weight:900; color:#0f172a;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Pencapaian</div>
            <div id="p26DoPct" style="font-size:20px; font-weight:900; color:#b45309;">0%</div>
          </div>
        </div>
        <div style="font-size:11.5px; font-weight:700; color:#475569; margin-bottom:6px;">Rincian DO Per Bulan (Jan–Des 2026)</div>
        <div id="p26DoMonthsGrid" style="display:grid; grid-template-columns:repeat(4,1fr); gap:6px;"></div>
        <div id="p26DoModelsWrap" style="margin-top:12px; padding-top:10px; border-top:1px dashed #e2e8f0;"></div>
      </div>

      <!-- 2. PENJUALAN TCO & MERCHANDISE 2026 -->
      <div class="card" style="padding:18px; margin-bottom:16px; border-left:4px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <span style="font-weight:800; color:#047857; font-size:14px;"><i class="fa-solid fa-car-tunnel" style="margin-right:6px;"></i>Penjualan TCO &amp; Merchandise 2026</span>
          <span id="p26TcoCount" style="font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; background:#ecfdf5; color:#047857;">0 Transaksi</span>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(130px,1fr)); gap:10px; margin-bottom:12px;">
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Total Omzet</div>
            <div id="p26TcoTotal" style="font-size:16px; font-weight:900; color:#047857;">Rp 0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">TCO Aksesoris</div>
            <div id="p26TcoOnly" style="font-size:15px; font-weight:800; color:#0f172a;">Rp 0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Merchandise &amp; Bundling</div>
            <div id="p26MerchOnly" style="font-size:15px; font-weight:800; color:#0f172a;">Rp 0</div>
          </div>
        </div>
        <div id="p26TcoList" style="max-height:220px; overflow-y:auto;"></div>
      </div>

      <!-- 3. TRADE-IN OLX AUTOS 2026 -->
      <div class="card" style="padding:18px; margin-bottom:16px; border-left:4px solid #6366f1;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <span style="font-weight:800; color:#4338ca; font-size:14px;"><i class="fa-solid fa-repeat" style="margin-right:6px;"></i>Trade-In OLX Autos 2026</span>
          <span id="p26OlxWinRate" style="font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; background:#eef2ff; color:#4338ca;">Win Rate 0%</span>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(110px,1fr)); gap:10px; margin-bottom:12px;">
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Total Appraisal</div>
            <div id="p26OlxAppraisals" style="font-size:18px; font-weight:900; color:#0f172a;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Total Deal</div>
            <div id="p26OlxDeals" style="font-size:18px; font-weight:900; color:#16a34a;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Nilai Deal</div>
            <div id="p26OlxValue" style="font-size:14px; font-weight:900; color:#4338ca;">Rp 0</div>
          </div>
        </div>
        <div id="p26OlxList" style="max-height:220px; overflow-y:auto;"></div>
      </div>

      <!-- 4. PROSPEK & LAINNYA 2026 -->
      <div class="card" style="padding:18px; margin-bottom:16px; border-left:4px solid #0284c7;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <span style="font-weight:800; color:#0369a1; font-size:14px;"><i class="fa-solid fa-user-plus" style="margin-right:6px;"></i>Prospek &amp; Komposisi Penjualan 2026</span>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(110px,1fr)); gap:10px;">
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Total Prospek</div>
            <div id="p26ProsTotal" style="font-size:18px; font-weight:900; color:#0f172a;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Hot Prospect</div>
            <div id="p26ProsHot" style="font-size:18px; font-weight:900; color:#ea580c;">0</div>
          </div>
          <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px;">
            <div style="font-size:11px; color:#64748b; font-weight:700;">Kredit / Tunai (DO)</div>
            <div id="p26DoPayMix" style="font-size:14px; font-weight:900; color:#0369a1;">0 / 0</div>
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
