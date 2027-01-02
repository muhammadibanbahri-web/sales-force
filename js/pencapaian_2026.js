(function () {
  'use strict';

  function fmtRp(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  }

  async function loadPencapaian2026(forceSync = false) {
    const nama = localStorage.getItem('namaSales') || 'Sales';
    const username = localStorage.getItem('usernameSales') || '';
    const spv = localStorage.getItem('spvSales') || '';

    const yr = (document.getElementById('selectPencapaianYear')?.value) || '2026';
    const nameEl = document.getElementById('p26SalesName');
    const metaEl = document.getElementById('p26SalesMeta');
    const hdrEl = document.getElementById('pHeaderTitle');
    if (nameEl) nameEl.textContent = nama;
    if (metaEl) metaEl.textContent = `SPV: ${spv || '-'} • Rekap Pencapaian Januari – Desember ${yr}`;
    if (hdrEl) hdrEl.textContent = `Pencapaian ${yr}`;
    const setHtml = (id, h) => { const el = document.getElementById(id); if (el) el.innerHTML = h; };
    setHtml('pDoTitle', `<i class="fa-solid fa-award" style="margin-right:6px;"></i>Total DO Tahun ${yr}`);
    setHtml('pDoMonthsLabel', `Rincian DO Per Bulan (Jan–Des ${yr})`);
    setHtml('pTcoTitle', `<i class="fa-solid fa-car-tunnel" style="margin-right:6px;"></i>Penjualan TCO &amp; Merchandise ${yr}`);
    setHtml('pOlxTitle', `<i class="fa-solid fa-repeat" style="margin-right:6px;"></i>Trade-In OLX Autos ${yr}`);
    setHtml('pProsTitle', `<i class="fa-solid fa-user-plus" style="margin-right:6px;"></i>Prospek &amp; Komposisi Penjualan ${yr}`);

    const btn = document.getElementById('btnRefreshP26');
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memuat...';
    }

    try {
      const url = `../api/api_target_all.php?action=pencapaian_sales_2026&tahun=${encodeURIComponent(yr)}&nama=${encodeURIComponent(nama)}&username=${encodeURIComponent(username)}${forceSync ? '&sync=1' : ''}`;
      const res = await fetch(url);
      const d = await res.json();
      if (!d || d.status !== 'success') throw new Error('Data gagal dimuat');

      // 1. DO 2026
      const d26 = d.do_2026 || {};
      const tgt = d26.target || 0;
      const act = d26.actual || 0;
      const gap = d26.gap || 0;
      const pct = d26.pct || 0;
      const ach = !!d26.achieved;

      const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
      setTxt('p26DoActual', act + ' Unit');
      setTxt('p26DoTarget', tgt + ' Unit');
      setTxt('p26DoGap', (gap >= 0 ? '+' : '') + gap + ' Unit');
      setTxt('p26DoPct', pct + '%');
      const gapEl = document.getElementById('p26DoGap');
      if (gapEl) gapEl.style.color = gap >= 0 ? '#16a34a' : '#dc2626';

      const badge = document.getElementById('p26DoBadge');
      if (badge) {
        badge.textContent = tgt === 0 ? 'Tanpa Target' : (ach ? 'TERCAPAI' : 'BELUM TERCAPAI');
        badge.style.background = tgt === 0 ? '#f1f5f9' : (ach ? '#dcfce7' : '#fee2e2');
        badge.style.color = tgt === 0 ? '#64748b' : (ach ? '#15803d' : '#b91c1c');
      }
      const barFill = document.getElementById('p26DoBarFill');
      if (barFill) {
        barFill.style.width = `${Math.min(100, Math.max(0, Number(pct || 0)))}%`;
        barFill.style.background = ach ? '#10b981' : '#f59e0b';
      }

      const mNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
      const mGrid = document.getElementById('p26DoMonthsGrid');
      if (mGrid) {
        mGrid.innerHTML = mNames.map((mn, i) => {
          const md = (d26.months && d26.months[i + 1]) || { target: null, actual: 0 };
          const t = md.target === null || md.target === undefined ? '-' : md.target;
          const a = md.actual || 0;
          const hit = md.target !== null && md.target > 0 && a >= md.target;
          const bg = md.target === null ? '#f8fafc' : (hit ? '#ecfdf5' : '#fef2f2');
          const clr = md.target === null ? '#64748b' : (hit ? '#15803d' : '#b91c1c');
          return `<div style="background:${bg}; border:1px solid #e2e8f0; border-radius:8px; padding:6px; text-align:center;">
            <div style="font-size:10px; font-weight:700; color:#64748b;">${mn}</div>
            <div style="font-size:12px; font-weight:800; color:${clr};">${a}/${t}</div>
          </div>`;
        }).join('');
      }

      const modelsWrap = document.getElementById('p26DoModelsWrap');
      if (modelsWrap) {
        const entries = Object.entries(d.do_models || {});
        if (entries.length === 0) {
          modelsWrap.innerHTML = '<div style="font-size:11.5px; color:#64748b;">Tidak ada rincian model DO 2026.</div>';
        } else {
          modelsWrap.innerHTML = `<div style="font-size:11.5px; font-weight:700; color:#475569; margin-bottom:6px;">Model Terjual (DO 2026)</div>
            <div style="display:flex; flex-wrap:wrap; gap:6px;">
              ${entries.map(([m, q]) => `<span style="font-size:11px; font-weight:700; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:3px 9px; border-radius:999px;">${m}: ${q}</span>`).join('')}
            </div>`;
        }
      }

      // 2. TCO & Merchandise 2026
      const tco = d.tco_2026 || {};
      setTxt('p26TcoCount', `${tco.count || 0} Transaksi`);
      setTxt('p26TcoTotal', fmtRp(tco.total_omzet || 0));
      setTxt('p26TcoOnly', fmtRp(tco.tco_omzet || 0));
      setTxt('p26MerchOnly', fmtRp((tco.merch_omzet || 0) + (tco.bundling_omzet || 0)));

      const tcoList = document.getElementById('p26TcoList');
      if (tcoList) {
        const items = tco.items || [];
        if (items.length === 0) {
          tcoList.innerHTML = '<div style="font-size:12px; color:#64748b;">Belum ada transaksi TCO/Merchandise di 2026.</div>';
        } else {
          tcoList.innerHTML = items.map(it => `
            <div class="p-list-item">
              <div>
                <div style="font-weight:700; color:#0f172a;">${it.part} <span style="font-size:10px; color:#64748b;">(${it.type})</span></div>
                <div style="font-size:11px; color:#64748b; margin-top:2px;">${it.customer} &bull; ${it.bulan}</div>
              </div>
              <div style="font-weight:800; color:#047857; white-space:nowrap;">${fmtRp(it.harga)}</div>
            </div>`).join('');
        }
      }

      // 3. OLX Trade-In 2026
      const olx = d.olx_2026 || {};
      setTxt('p26OlxWinRate', `Win Rate ${olx.win_rate || 0}%`);
      setTxt('p26OlxAppraisals', olx.appraisals || 0);
      setTxt('p26OlxDeals', olx.deals || 0);
      setTxt('p26OlxValue', fmtRp(olx.deal_value || 0));

      const olxList = document.getElementById('p26OlxList');
      if (olxList) {
        const items = olx.items || [];
        if (items.length === 0) {
          olxList.innerHTML = '<div style="font-size:12px; color:#64748b;">Belum ada data Trade-In OLX di 2026.</div>';
        } else {
          olxList.innerHTML = items.map(it => {
            const isDeal = it.status === 'DEAL';
            return `<div class="p-list-item">
              <div>
                <div style="font-weight:700; color:#0f172a;">${it.merk} ${it.type} (${it.tahun})</div>
                <div style="font-size:11px; color:#64748b; margin-top:2px;">${it.bulan} &bull; ${fmtRp(it.harga)}</div>
              </div>
              <span style="font-size:10.5px; font-weight:800; padding:3px 9px; border-radius:999px; background:${isDeal ? '#dcfce7' : '#f1f5f9'}; color:${isDeal ? '#15803d' : '#64748b'};">${it.status}</span>
            </div>`;
          }).join('');
        }
      }

      // 4. Prospek & Payment Mix 2026
      const pros = d.prospek_2026 || {};
      const pay = d.do_payment || {};
      setTxt('p26ProsTotal', pros.total || 0);
      setTxt('p26ProsHot', pros.hot || 0);
      setTxt('p26DoPayMix', `${pay.credit || 0} Kredit / ${pay.cash || 0} Tunai`);

    } catch (e) {
      console.error(e);
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-arrows-rotate"></i> Sinkronkan';
      }
    }
  }

  window.loadPencapaian2026 = loadPencapaian2026;
  document.addEventListener('DOMContentLoaded', () => loadPencapaian2026(false));
})();
