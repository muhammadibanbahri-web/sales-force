(function () {
  'use strict';

  let kacabPenData = null;

  function fmtRp(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  }

  async function loadKacabPencapaian(forceSync = false) {
    const yr = document.getElementById('kacabPenYear')?.value || '2026';
    const titleEl = document.getElementById('kacabPenTitle');
    const subEl = document.getElementById('kacabPenSub');
    if (titleEl) titleEl.textContent = `Pencapaian Cabang — ${yr}`;
    if (subEl) subEl.textContent = `Rekap DO, TCO, OLX Trade-In & Prospek Cabang, Tim SPV & Per Sales (Jan–Des ${yr})`;

    const btn = document.getElementById('btnSyncKacabPen');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memuat...'; }

    try {
      const url = `../api/api_target_all.php?action=pencapaian_team&tahun=${encodeURIComponent(yr)}${forceSync ? '&sync=1' : ''}`;
      const res = await fetch(url);
      const json = await res.json();
      if (!json || json.status !== 'success') throw new Error('Gagal memuat data');
      kacabPenData = json;

      const s = json.summary || {};
      const gap = s.gap_do || 0;
      const hit = !!s.achieved;
      const winRate = s.olx_appraisals > 0 ? ((s.olx_deals / s.olx_appraisals) * 100).toFixed(1) : '0.0';
      const sumGrid = document.getElementById('kacabPenSummaryGrid');
      if (sumGrid) {
        sumGrid.innerHTML = `
          <div class="kcb-card" style="padding:16px; border-left:4px solid #f59e0b; margin:0;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <span style="font-size:11px; font-weight:800; color:#64748b;">TOTAL DO CABANG ${yr}</span>
              <span style="font-size:10px; font-weight:800; padding:2px 8px; border-radius:999px; background:${hit ? '#dcfce7' : '#fee2e2'}; color:${hit ? '#15803d' : '#b91c1c'};">${s.target_do === 0 ? 'No Target' : (hit ? 'TERCAPAI' : 'BELUM TERCAPAI')}</span>
            </div>
            <div style="font-size:22px; font-weight:900; color:#0f172a; margin-top:6px;">${s.actual_do || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">/ ${s.target_do || 0} Unit</span></div>
            <div style="font-size:12px; font-weight:700; color:${gap >= 0 ? '#15803d' : '#b91c1c'}; margin-top:4px;">Gap: ${gap >= 0 ? '+' : ''}${gap} Unit (${s.pct_do || 0}%)</div>
          </div>
          <div class="kcb-card" style="padding:16px; border-left:4px solid #10b981; margin:0;">
            <div style="font-size:11px; font-weight:800; color:#64748b;">TCO &amp; MERCH CABANG ${yr}</div>
            <div style="font-size:20px; font-weight:900; color:#047857; margin-top:6px;">${fmtRp(s.tco_omzet || 0)}</div>
            <div style="font-size:12px; font-weight:600; color:#64748b; margin-top:4px;">${s.tco_count || 0} Transaksi</div>
          </div>
          <div class="kcb-card" style="padding:16px; border-left:4px solid #6366f1; margin:0;">
            <div style="font-size:11px; font-weight:800; color:#64748b;">TRADE-IN OLX CABANG ${yr}</div>
            <div style="font-size:22px; font-weight:900; color:#4338ca; margin-top:6px;">${s.olx_deals || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">Deal / ${s.olx_appraisals || 0} App</span></div>
            <div style="font-size:12px; font-weight:600; color:#64748b; margin-top:4px;">Win Rate: ${winRate}%</div>
          </div>
          <div class="kcb-card" style="padding:16px; border-left:4px solid #0284c7; margin:0;">
            <div style="font-size:11px; font-weight:800; color:#64748b;">PROSPEK CABANG ${yr}</div>
            <div style="font-size:22px; font-weight:900; color:#0369a1; margin-top:6px;">${s.prospek_total || 0} <span style="font-size:13px; color:#64748b; font-weight:600;">Prospek</span></div>
            <div style="font-size:12px; font-weight:600; color:#ea580c; margin-top:4px;">Hot Prospect: ${s.prospek_hot || 0}</div>
          </div>
        `;
      }

      const spvGrid = document.getElementById('kacabPenSpvGrid');
      if (spvGrid) {
        spvGrid.innerHTML = (json.spv_teams || []).map(t => {
          const tGap = t.gap_do || 0;
          const tHit = !!t.achieved;
          return `<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
              <span style="font-weight:800; font-size:13px; color:#0f172a;">TIM ${String(t.spv || '').toUpperCase()}</span>
              <span style="font-size:10px; font-weight:800; padding:2px 8px; border-radius:999px; background:${tHit ? '#dcfce7' : '#fee2e2'}; color:${tHit ? '#15803d' : '#b91c1c'};">${t.target_do === 0 ? 'No Target' : (tHit ? 'TERCAPAI' : 'BELUM TERCAPAI')}</span>
            </div>
            <div style="font-size:18px; font-weight:900; color:#0f172a;">${t.actual_do} <span style="font-size:12px; color:#64748b; font-weight:600;">/ ${t.target_do} DO (${t.pct_do}%)</span></div>
            <div style="font-size:11.5px; font-weight:700; color:${tGap >= 0 ? '#15803d' : '#b91c1c'}; margin-top:3px;">Gap: ${tGap >= 0 ? '+' : ''}${tGap} Unit</div>
            <div style="font-size:11px; color:#475569; margin-top:6px; padding-top:6px; border-top:1px dashed #cbd5e1;">
              TCO: <strong>${fmtRp(t.tco_omzet)}</strong> &bull; OLX: <strong>${t.olx_deals}/${t.olx_appraisals}</strong> &bull; Prospek: <strong>${t.prospek_total}</strong>
            </div>
          </div>`;
        }).join('');
      }

      renderKacabPencapaianTable();
    } catch (e) {
      console.error(e);
    } finally {
      if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-arrows-rotate"></i> Sinkronkan'; }
    }
  }

  function renderKacabPencapaianTable() {
    const bodyEl = document.getElementById('kacabPenBody');
    if (!bodyEl || !kacabPenData) return;
    const spvVal = (document.getElementById('kacabPenSpvFilter')?.value || 'Semua').toLowerCase();
    const q = (document.getElementById('kacabPenSearch')?.value || '').toLowerCase().trim();

    const rows = (kacabPenData.sales_list || []).filter(r => {
      if (spvVal !== 'semua' && !String(r.spv || '').toLowerCase().includes(spvVal)) return false;
      if (q && !String(r.nama || '').toLowerCase().includes(q) && !String(r.spv || '').toLowerCase().includes(q)) return false;
      return true;
    });

    if (rows.length === 0) {
      bodyEl.innerHTML = '<tr><td colspan="12" style="text-align:center; padding:20px; color:#64748b;">Tidak ada data sales yang sesuai filter.</td></tr>';
      return;
    }

    bodyEl.innerHTML = rows.map((r, i) => {
      const gClr = r.gap_do >= 0 ? '#15803d' : '#b91c1c';
      const stBg = r.achieved ? '#dcfce7' : '#fee2e2';
      const stClr = r.achieved ? '#15803d' : '#b91c1c';
      const stTxt = r.target_do === 0 ? 'No Target' : (r.achieved ? 'Tercapai' : 'Belum');
      return `<tr>
        <td style="color:#64748b;">${i + 1}</td>
        <td style="font-weight:700;">${r.nama} ${r.is_resigned ? '<span style="font-size:10px;background:#fee2e2;color:#b91c1c;padding:1px 5px;border-radius:4px;">Alumni</span>' : ''}</td>
        <td>${r.spv}</td>
        <td>${r.category || '-'}</td>
        <td style="text-align:right;">${r.target_do}</td>
        <td style="text-align:right; font-weight:800; color:#2563eb;">${r.actual_do}</td>
        <td style="text-align:right; font-weight:800; color:${gClr};">${r.gap_do >= 0 ? '+' : ''}${r.gap_do}</td>
        <td style="text-align:right; font-weight:700;">${r.pct_do}%</td>
        <td style="text-align:center;"><span style="font-size:10.5px; font-weight:800; padding:2px 8px; border-radius:999px; background:${stBg}; color:${stClr};">${stTxt}</span></td>
        <td style="text-align:right; font-weight:700; color:#047857;">${fmtRp(r.tco_omzet)}</td>
        <td style="text-align:right; font-weight:700; color:#4338ca;">${r.olx_deals}/${r.olx_appraisals}</td>
        <td style="text-align:right;">${r.prospek_total}</td>
      </tr>`;
    }).join('');
  }

  window.loadKacabPencapaian = loadKacabPencapaian;
  window.renderKacabPencapaianTable = renderKacabPencapaianTable;
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof guardKacab === 'function') guardKacab();
    if (typeof renderKacabUser === 'function') renderKacabUser();
    loadKacabPencapaian(false);
  });
})();
