(function () {
  'use strict';

  let spvPenData = null;

  function fmtRp(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  }

  async function loadSpvPencapaian(forceSync = false) {
    const yr = document.getElementById('spvPenYear')?.value || '2026';
    const spvName = localStorage.getItem('namaSales') || localStorage.getItem('spvSales') || 'Pak Ryan';
    const titleEl = document.getElementById('spvPenTitle');
    const subEl = document.getElementById('spvPenSub');
    if (titleEl) titleEl.textContent = `Pencapaian Tim (${spvName}) — ${yr}`;
    if (subEl) subEl.textContent = `Rekap DO, TCO, OLX Trade-In & Prospek Tim Sendiri (Jan–Des ${yr})`;

    const btn = document.getElementById('btnSyncSpvPen');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memuat...'; }

    try {
      const url = `../api/api_target_all.php?action=pencapaian_team&tahun=${encodeURIComponent(yr)}&spv=${encodeURIComponent(spvName)}${forceSync ? '&sync=1' : ''}`;
      const res = await fetch(url);
      const json = await res.json();
      if (!json || json.status !== 'success') throw new Error('Gagal memuat data');
      spvPenData = json;

      const s = json.summary || {};
      const gap = s.gap_do || 0;
      const hit = !!s.achieved;
      const winRate = s.olx_appraisals > 0 ? ((s.olx_deals / s.olx_appraisals) * 100).toFixed(1) : '0.0';
      const sumGrid = document.getElementById('spvPenSummaryGrid');
      if (sumGrid) {
        sumGrid.innerHTML = `
          <div class="spv-card" style="padding:16px; border-left:4px solid #f59e0b; margin:0;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <span style="font-size:11px; font-weight:800; color:#64748b;">TOTAL DO TIM ${yr}</span>
              <span style="font-size:10px; font-weight:800; padding:2px 8px; border-radius:999px; background:${hit ? '#dcfce7' : '#fee2e2'}; color:${hit ? '#15803d' : '#b91c1c'};">${s.target_do === 0 ? 'No Target' : (hit ? 'TERCAPAI' : 'BELUM TERCAPAI')}</span>
            </div>
            <div style="font-size:22px; font-weight:900; color:#0f172a; margin-top:6px;">${s.actual_do || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">/ ${s.target_do || 0} Unit</span></div>
            <div style="font-size:12px; font-weight:700; color:${gap >= 0 ? '#15803d' : '#b91c1c'}; margin-top:4px;">Gap: ${gap >= 0 ? '+' : ''}${gap} Unit (${s.pct_do || 0}%)</div>
          </div>
          <div class="spv-card" style="padding:16px; border-left:4px solid #10b981; margin:0;">
            <div style="font-size:11px; font-weight:800; color:#64748b;">TCO &amp; MERCH TIM ${yr}</div>
            <div style="font-size:20px; font-weight:900; color:#047857; margin-top:6px;">${fmtRp(s.tco_omzet || 0)}</div>
            <div style="font-size:12px; font-weight:600; color:#64748b; margin-top:4px;">${s.tco_count || 0} Transaksi</div>
          </div>
          <div class="spv-card" style="padding:16px; border-left:4px solid #6366f1; margin:0;">
            <div style="font-size:11px; font-weight:800; color:#64748b;">TRADE-IN OLX TIM ${yr}</div>
            <div style="font-size:22px; font-weight:900; color:#4338ca; margin-top:6px;">${s.olx_deals || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">Deal / ${s.olx_appraisals || 0} App</span></div>
            <div style="font-size:12px; font-weight:600; color:#64748b; margin-top:4px;">Win Rate: ${winRate}%</div>
          </div>
          <div class="spv-card" style="padding:16px; border-left:4px solid #0284c7; margin:0;">
            <div style="font-size:11px; font-weight:800; color:#64748b;">PROSPEK TIM ${yr}</div>
            <div style="font-size:22px; font-weight:900; color:#0369a1; margin-top:6px;">${s.prospek_total || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">Prospek</span></div>
            <div style="font-size:12px; font-weight:600; color:#ea580c; margin-top:4px;">Hot Prospect: ${s.prospek_hot || 0}</div>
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
      return `<tr>
        <td class="num" style="color:#64748b;">${i + 1}</td>
        <td style="font-weight:700;">${r.nama} ${r.is_resigned ? '<span style="font-size:10px;background:#fee2e2;color:#b91c1c;padding:1px 5px;border-radius:4px;">Alumni</span>' : ''}</td>
        <td>${r.category || '-'}</td>
        <td class="num">${r.target_do}</td>
        <td class="num" style="font-weight:800; color:#2563eb;">${r.actual_do}</td>
        <td class="num" style="font-weight:800; color:${gClr};">${r.gap_do >= 0 ? '+' : ''}${r.gap_do}</td>
        <td class="num" style="font-weight:700;">${r.pct_do}%</td>
        <td style="text-align:center;"><span style="font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:999px; background:${stBg}; color:${stClr};">${stTxt}</span></td>
        <td class="num" style="font-weight:700; color:#047857;">${fmtRp(r.tco_omzet)}</td>
        <td class="num" style="font-weight:700; color:#4338ca;">${r.olx_deals}/${r.olx_appraisals}</td>
        <td class="num">${r.prospek_total}</td>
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
