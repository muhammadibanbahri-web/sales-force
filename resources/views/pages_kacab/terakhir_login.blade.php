<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kacab Desktop - Terakhir Login (SPV &amp; Sales)</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/css/style_kacab.css?v={{ time() }}">
  <link rel="manifest" href="../manifest.json">
  <meta name="theme-color" content="#0f172a">
  <style>
    .login-kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 18px; }
    .login-kpi-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; box-shadow: 0 2px 8px rgba(15,23,42,0.04); }
    .login-kpi-label { font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 6px; }
    .login-kpi-val { font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.1; }
    .login-kpi-sub { font-size: 11.5px; color: #64748b; margin-top: 5px; }
    .login-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; margin-bottom: 14px; background: #ffffff; padding: 12px 14px; border-radius: 12px; border: 1px solid #e2e8f0; }
    .login-filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .login-filters select, .login-filters input { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #f8fafc; color: #0f172a; }
    .role-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .role-spv { background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe; }
    .role-sales { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
    .status-online { background: #dcfce7; color: #15803d; }
    .status-offline { background: #f1f5f9; color: #475569; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
  </style>
</head>

<body>
  <div class="kcb-shell">
    <aside class="kcb-sidebar">
      <div class="kcb-brand-container">
        <div class="kcb-brand-logo">
          <img
            src="https://static.wixstatic.com/media/bce131_784db0a25e784dd7a840402d11e94630~mv2.png/v1/fill/w_680,h_72,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/Logo%20Tunas%20Toyota.png"
            alt="Tunas Toyota Logo" class="tunas-logo">
        </div>
        <div class="kcb-brand-title">
          <span class="panel-tag"><i class="fa-solid fa-building-user"></i> KACAB PANEL</span>
          <p class="panel-sub">Kepala Cabang</p>
        </div>
      </div>

      <div class="kcb-search-wrap">
        <div class="kcb-search-box">
          <i class="fa-solid fa-magnifying-glass kcb-search-icon"></i>
          <input type="text" class="kcb-search-input" id="kcbSearchInput" placeholder="Cari menu &amp; fitur..." autocomplete="off" spellcheck="false">
          <button type="button" class="kcb-search-clear" id="kcbSearchClear" style="display:none;" title="Bersihkan pencarian">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>

      <nav class="kcb-nav">
        <div class="kcb-nav-category">
          <span class="kcb-category-title"><i class="fa-solid fa-database"></i> Database &amp; Stok Unit</span>
          <a href="followup_database.html" id="navFollowup"><i class="fa-solid fa-bullhorn"></i> Database Follow-Up (CRM)</a>
          <a href="inventory.html" id="navStock"><i class="fa-solid fa-warehouse"></i> Live Stok Unit</a>
        </div>
        <div class="kcb-nav-category">
          <span class="kcb-category-title"><i class="fa-solid fa-map"></i> Polreg &amp; Wilayah Pameran</span>
          <a href="polreg.html" id="navPolreg"><i class="fa-solid fa-map"></i> Market Mapping</a>
        </div>
        <div class="kcb-nav-category">
          <span class="kcb-category-title"><i class="fa-solid fa-robot"></i> Laporan &amp; Otomasi WA</span>
          <a href="monitoring_spv.html" id="navMonitoring"><i class="fa-solid fa-sitemap"></i> Monitoring Tim SPV</a>
          <a href="pencapaian.html" id="navPencapaian"><i class="fa-solid fa-award"></i>Pencapaian</a>
          <a href="aktivitas.html" id="navAktivitas"><i class="fa-solid fa-list-check"></i> Monitoring Aktivitas Sales</a>
          <a href="ai_sentinel.html" id="navSentinel"><i class="fa-solid fa-shield-halved"></i> AI Sentinel (SPK &amp; DO)</a>
          <a href="terakhir_login" id="navTerakhirLogin" class="active"><i class="fa-solid fa-clock-rotate-left"></i> Terakhir Login</a>
        </div>
      </nav>

      <div class="sidebar-footer">
        <button class="btn btn-danger" style="width:100%;" onclick="logoutUser()">
          <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </button>
      </div>
    </aside>

    <main class="kcb-main">
      <div class="kcb-topbar">
        <div>
          <div class="kcb-breadcrumb">
            <span class="kcb-breadcrumb-item"><i class="fa-solid fa-clock-rotate-left"></i> Monitoring Tim &amp; Sales</span>
            <span class="kcb-breadcrumb-sep">/</span>
            <span class="kcb-breadcrumb-item active">Terakhir Login</span>
          </div>
          <h2>Terakhir Login Sales Force (SPV &amp; Sales)</h2>
          <p class="page-sub">Memantau waktu login/aktif terakhir akun <strong>SPV</strong> dan <strong>Sales</strong> Cabang Kiaracondong (akun Kacab tidak dihitung).</p>
        </div>
        <div class="kcb-user">
          <div class="avatar-status">
            <div class="kcb-avatar" id="userAvatar">DH</div>
            <div>
              <div style="font-weight:700; font-size:13px;" id="userName">Dendi Holius</div>
              <div style="font-size:11px; color:#64748b;">Kepala Cabang</div>
            </div>
          </div>
        </div>
      </div>

      <div class="login-kpi-grid">
        <div class="login-kpi-card">
          <div class="login-kpi-label">Total Akun (SPV + Sales)</div>
          <div class="login-kpi-val" id="kpiTotalAcc">-</div>
          <div class="login-kpi-sub" id="kpiTotalSub">Memuat data...</div>
        </div>
        <div class="login-kpi-card">
          <div class="login-kpi-label">Online Sekarang</div>
          <div class="login-kpi-val" style="color:#16a34a;" id="kpiOnlineNow">-</div>
          <div class="login-kpi-sub">Aktif dalam 5 menit terakhir</div>
        </div>
        <div class="login-kpi-card">
          <div class="login-kpi-label">Login Hari Ini</div>
          <div class="login-kpi-val" style="color:#2563eb;" id="kpiToday">-</div>
          <div class="login-kpi-sub">SPV &amp; Sales aktif hari ini</div>
        </div>
        <div class="login-kpi-card">
          <div class="login-kpi-label">Belum Pernah Login</div>
          <div class="login-kpi-val" style="color:#dc2626;" id="kpiNever">-</div>
          <div class="login-kpi-sub">Belum ada riwayat login</div>
        </div>
      </div>

      <div class="login-toolbar">
        <div class="login-filters">
          <select id="filterRole">
            <option value="all">Semua Role (SPV &amp; Sales)</option>
            <option value="SPV">SPV Saja</option>
            <option value="Sales">Sales Saja</option>
          </select>
          <select id="filterSpv">
            <option value="all">Semua Tim SPV</option>
            <option value="Pak Ryan">Tim Pak Ryan</option>
            <option value="Pak Alvin">Tim Pak Alvin</option>
          </select>
          <input type="text" id="filterSearch" placeholder="Cari nama atau username..." style="min-width:220px;">
        </div>
        <button type="button" class="btn btn-primary" id="btnRefreshLastLogin" style="padding:8px 14px; border-radius:8px; font-weight:700; cursor:pointer;">
          <i class="fa-solid fa-rotate"></i> Segarkan Data
        </button>
      </div>

      <div class="kcb-card" style="background:#fff; border-radius:14px; border:1px solid #e2e8f0; overflow:hidden;">
        <div style="overflow-x:auto;">
          <table class="kcb-table" style="width:100%; border-collapse:collapse;">
            <thead>
              <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0; text-align:left;">
                <th style="padding:12px 14px; width:50px;">No</th>
                <th style="padding:12px 14px;">Nama Lengkap</th>
                <th style="padding:12px 14px;">Role</th>
                <th style="padding:12px 14px;">Username</th>
                <th style="padding:12px 14px;">Tim SPV / Level</th>
                <th style="padding:12px 14px;">Status</th>
                <th style="padding:12px 14px;">Terakhir Login</th>
              </tr>
            </thead>
            <tbody id="tbodyLastLogin">
              <tr><td colspan="7" style="text-align:center; padding:30px; color:#64748b;">Memuat data terakhir login...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <script src="/js/kacab_global.js?v={{ time() }}"></script>
  <script>
    (function () {
      let allRows = [];

      function esc(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      }

      function renderTable() {
        const roleVal = document.getElementById('filterRole').value;
        const spvVal = document.getElementById('filterSpv').value;
        const q = (document.getElementById('filterSearch').value || '').trim().toLowerCase();

        const filtered = allRows.filter(r => {
          if (roleVal !== 'all' && r.role !== roleVal) return false;
          if (spvVal !== 'all' && (r.spv || '') !== spvVal) return false;
          if (q) {
            const hay = `${r.nama_lengkap} ${r.username} ${r.spv} ${r.role}`.toLowerCase();
            if (!hay.includes(q)) return false;
          }
          return true;
        });

        const tbody = document.getElementById('tbodyLastLogin');
        if (!filtered.length) {
          tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:28px; color:#94a3b8;">Tidak ada data yang cocok dengan filter.</td></tr>';
          return;
        }

        tbody.innerHTML = filtered.map((r, i) => {
          const roleHtml = r.role === 'SPV'
            ? '<span class="role-badge role-spv"><i class="fa-solid fa-user-tie"></i> SPV</span>'
            : '<span class="role-badge role-sales"><i class="fa-solid fa-user"></i> Sales</span>';
          const statusHtml = r.is_online
            ? '<span class="status-pill status-online"><span class="status-dot" style="background:#16a34a;"></span> Online</span>'
            : '<span class="status-pill status-offline"><span class="status-dot" style="background:#94a3b8;"></span> Offline</span>';
          const exactTime = r.last_active ? `<div style="font-size:11px; color:#64748b;">${esc(r.last_active)}</div>` : '';
          return `
            <tr style="border-bottom:1px solid #f1f5f9;">
              <td style="padding:11px 14px; font-weight:700; color:#64748b;">${i + 1}</td>
              <td style="padding:11px 14px; font-weight:700; color:#0f172a;">${esc(r.nama_lengkap)}</td>
              <td style="padding:11px 14px;">${roleHtml}</td>
              <td style="padding:11px 14px; font-family:monospace; color:#334155;">${esc(r.username)}</td>
              <td style="padding:11px 14px; color:#334155;">${esc(r.spv)} <span style="font-size:11px; color:#94a3b8;">(${esc(r.tingkatan)})</span></td>
              <td style="padding:11px 14px;">${statusHtml}</td>
              <td style="padding:11px 14px; font-weight:700; color:${r.last_active ? '#0f172a' : '#dc2626'};">
                ${esc(r.last_active_formatted)}
                ${exactTime}
              </td>
            </tr>
          `;
        }).join('');
      }

      async function loadData() {
        const btn = document.getElementById('btnRefreshLastLogin');
        if (btn) btn.disabled = true;
        try {
          const res = await fetch('/api/api_last_login.php?t=' + Date.now(), { cache: 'no-store' });
          const json = await res.json();
          if (json && json.ok) {
            allRows = json.data || [];
            const s = json.summary || {};
            document.getElementById('kpiTotalAcc').textContent = s.total_accounts ?? allRows.length;
            document.getElementById('kpiTotalSub').textContent = `${s.total_spv || 0} SPV • ${s.total_sales || 0} Sales (Kacab tidak dihitung)`;
            document.getElementById('kpiOnlineNow').textContent = s.online_now ?? 0;
            document.getElementById('kpiToday').textContent = s.logged_in_today ?? 0;
            document.getElementById('kpiNever').textContent = s.never_logged_in ?? 0;
            renderTable();
          }
        } catch (e) {
          document.getElementById('tbodyLastLogin').innerHTML = '<tr><td colspan="7" style="text-align:center; padding:28px; color:#dc2626;">Gagal memuat data terakhir login.</td></tr>';
        } finally {
          if (btn) btn.disabled = false;
        }
      }

      document.getElementById('filterRole').addEventListener('change', renderTable);
      document.getElementById('filterSpv').addEventListener('change', renderTable);
      document.getElementById('filterSearch').addEventListener('input', renderTable);
      document.getElementById('btnRefreshLastLogin').addEventListener('click', loadData);

      loadData();
    })();
  </script>
</body>

</html>
