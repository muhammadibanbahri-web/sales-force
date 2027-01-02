(function () {
  'use strict';

  let spvPenData = null;

  function fmtRp(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  }

  const MONTH_NAMES = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

  async function loadSpvPencapaian(forceSync = false) {
    const yr = document.getElementById('spvPenYear')?.value || '2026';
    const mo = parseInt(document.getElementById('spvPenMonth')?.value || '0', 10);
    const periodText = mo >= 1 && mo <= 12 ? `${MONTH_NAMES[mo]} ${yr}` : `Jan–Des ${yr}`;
    const cardTag = mo >= 1 && mo <= 12 ? `${MONTH_NAMES[mo].toUpperCase()} ${yr}` : yr;
    const spvName = localStorage.getItem('namaSales') || localStorage.getItem('spvSales') || 'Pak Ryan';
    const titleEl = document.getElementById('spvPenTitle');
    const subEl = document.getElementById('spvPenSub');
    if (titleEl) titleEl.textContent = `Pencapaian Tim (${spvName}) — ${periodText}`;
    if (subEl) subEl.textContent = `Rekap DO, TCO, OLX Trade-In & Prospek Tim Sendiri (${periodText})`;

    const btn = document.getElementById('btnSyncSpvPen');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memuat...'; }

    try {
      const url = `../api/api_target_all.php?action=pencapaian_team&tahun=${encodeURIComponent(yr)}&bulan=${encodeURIComponent(mo)}&spv=${encodeURIComponent(spvName)}${forceSync ? '&sync=1' : ''}`;
      const res = await fetch(url);
      const json = await res.json();
      if (!json || json.status !== 'success') throw new Error('Gagal memuat data');
      spvPenData = json;

      const s = json.summary || {};
      const gap = s.gap_do || 0;
      const hit = !!s.achieved;
      const pctDo = Math.min(100, Math.max(0, Number(s.pct_do || 0)));
      const winRate = s.olx_appraisals > 0 ? ((s.olx_deals / s.olx_appraisals) * 100).toFixed(1) : '0.0';
      const winRatePct = Math.min(100, Math.max(0, Number(winRate)));
      const sumGrid = document.getElementById('spvPenSummaryGrid');
      if (sumGrid) {
        sumGrid.innerHTML = `
          <div class="pen-kpi-card" style="border-top:3px solid #f59e0b;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
              <div>
                <div style="font-size:11px; font-weight:800; color:#64748b; letter-spacing:0.03em;">TOTAL DO TIM ${cardTag}</div>
                <div style="font-size:24px; font-weight:900; color:#0f172a; margin-top:6px;">${s.actual_do || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">/ ${s.target_do || 0} Unit</span></div>
              </div>
              <div class="pen-kpi-icon" style="background:#fef3c7; color:#d97706;"><i class="fa-solid fa-award"></i></div>
            </div>
            <div class="pen-bar-track"><div class="pen-bar-fill" style="width:${pctDo}%; background:${hit ? '#10b981' : '#f59e0b'};"></div></div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
              <span style="font-size:12px; font-weight:700; color:${gap >= 0 ? '#15803d' : '#b91c1c'};">Gap: ${gap >= 0 ? '+' : ''}${gap} Unit (${s.pct_do || 0}%)</span>
              <span class="pen-pill" style="background:${hit ? '#dcfce7' : '#fee2e2'}; color:${hit ? '#15803d' : '#b91c1c'};">${s.target_do === 0 ? 'No Target' : (hit ? 'TERCAPAI' : 'BELUM')}</span>
            </div>
          </div>
          <div class="pen-kpi-card" style="border-top:3px solid #10b981;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
              <div>
                <div style="font-size:11px; font-weight:800; color:#64748b; letter-spacing:0.03em;">TCO &amp; MERCH TIM ${cardTag}</div>
                <div style="font-size:21px; font-weight:900; color:#047857; margin-top:6px;">${fmtRp(s.tco_omzet || 0)}</div>
              </div>
              <div class="pen-kpi-icon" style="background:#dcfce7; color:#059669;"><i class="fa-solid fa-car-side"></i></div>
            </div>
            <div class="pen-bar-track"><div class="pen-bar-fill" style="width:${(s.tco_count || 0) > 0 ? 100 : 0}%; background:#10b981;"></div></div>
            <div style="font-size:12px; font-weight:600; color:#64748b; margin-top:8px;">${s.tco_count || 0} Transaksi Tercatat</div>
          </div>
          <div class="pen-kpi-card" style="border-top:3px solid #6366f1;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
              <div>
                <div style="font-size:11px; font-weight:800; color:#64748b; letter-spacing:0.03em;">TRADE-IN OLX TIM ${cardTag}</div>
                <div style="font-size:24px; font-weight:900; color:#4338ca; margin-top:6px;">${s.olx_deals || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">Deal / ${s.olx_appraisals || 0} App</span></div>
              </div>
              <div class="pen-kpi-icon" style="background:#e0e7ff; color:#4f46e5;"><i class="fa-solid fa-repeat"></i></div>
            </div>
            <div class="pen-bar-track"><div class="pen-bar-fill" style="width:${winRatePct}%; background:#6366f1;"></div></div>
            <div style="font-size:12px; font-weight:700; color:#4338ca; margin-top:8px;">Win Rate: ${winRate}%</div>
          </div>
          <div class="pen-kpi-card" style="border-top:3px solid #0284c7;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
              <div>
                <div style="font-size:11px; font-weight:800; color:#64748b; letter-spacing:0.03em;">PROSPEK TIM ${cardTag}</div>
                <div style="font-size:24px; font-weight:900; color:#0369a1; margin-top:6px;">${s.prospek_total || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">Prospek</span></div>
              </div>
              <div class="pen-kpi-icon" style="background:#e0f2fe; color:#0284c7;"><i class="fa-solid fa-users"></i></div>
            </div>
            <div class="pen-bar-track"><div class="pen-bar-fill" style="width:${(s.prospek_total || 0) > 0 ? Math.min(100, Math.round(((s.prospek_hot || 0) / s.prospek_total) * 100)) : 0}%; background:#f97316;"></div></div>
            <div style="font-size:12px; font-weight:700; color:#ea580c; margin-top:8px;"><i class="fa-solid fa-fire"></i> Hot Prospect: ${s.prospek_hot || 0}</div>
          </div>
        `;
      }
      renderSpvPencapaianTable();
    } catch (e) {
      console.error(e);
    } finally {
      if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-arrows-rotate"></i> Sinkronkan'; }
    }
  }

  function renderSpvPencapaianTable() {
    const bodyEl = document.getElementById('spvPenBody');
    if (!bodyEl || !spvPenData) return;
    const q = (document.getElementById('spvPenSearch')?.value || '').toLowerCase().trim();
    const rows = (spvPenData.sales_list || []).filter(r => !q || String(r.nama || '').toLowerCase().includes(q));
    if (rows.length === 0) {
      bodyEl.innerHTML = '<tr><td colspan="11" style="text-align:center; padding:20px; color:#64748b;">Tidak ada data sales.</td></tr>';
      return;
    }
    bodyEl.innerHTML = rows.map((r, i) => {
      const gClr = r.gap_do >= 0 ? '#15803d' : '#b91c1c';
      const stBg = r.achieved ? '#dcfce7' : '#fee2e2';
      const stClr = r.achieved ? '#15803d' : '#b91c1c';
      const stTxt = r.target_do === 0 ? 'No Target' : (r.achieved ? 'Tercapai' : 'Belum');
      const initials = String(r.nama || '?').trim().split(/\s+/).slice(0, 2).map(w => w[0] || '').join('').toUpperCase();
      return `<tr>
        <td class="num" style="color:#64748b; font-weight:600;">${i + 1}</td>
        <td>
          <div style="display:flex; align-items:center; gap:9px;">
            <span class="pen-avatar">${initials}</span>
            <span style="font-weight:700; color:#0f172a;">${r.nama}</span>
            ${r.is_resigned ? '<span class="pen-pill" style="font-size:9.5px; background:#fee2e2; color:#b91c1c; padding:1px 6px;">Alumni</span>' : ''}
          </div>
        </td>
        <td><span class="pen-pill" style="background:#f1f5f9; color:#334155;">${r.category || '-'}</span></td>
        <td class="num" style="color:#475569;">${r.target_do}</td>
        <td class="num" style="font-weight:800; color:#2563eb;">${r.actual_do}</td>
        <td class="num" style="font-weight:800; color:${gClr};">${r.gap_do >= 0 ? '+' : ''}${r.gap_do}</td>
        <td class="num" style="font-weight:700;">${r.pct_do}%</td>
        <td style="text-align:center;"><span class="pen-pill" style="background:${stBg}; color:${stClr};">${stTxt}</span></td>
        <td class="num" style="font-weight:700; color:#047857;">${fmtRp(r.tco_omzet)}</td>
        <td class="num" style="font-weight:700; color:#4338ca;">${r.olx_deals}/${r.olx_appraisals}</td>
        <td class="num" style="font-weight:600;">${r.prospek_total}</td>
      </tr>`;
    }).join('');
  }

  window.loadSpvPencapaian = loadSpvPencapaian;
  window.renderSpvPencapaianTable = renderSpvPencapaianTable;
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof guardSPV === 'function') guardSPV();
    loadSpvPencapaian(false);
  });
})();
