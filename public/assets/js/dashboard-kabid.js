// ============================================================
// DASHBOARD KABID - Logic & Charts
// ============================================================

let currentUser = null;
let chartTren = null;
let chartKecamatan = null;
let chartTopKSM = null;
let chartPendapatanTahunan = null;
let chartRitaseKSM = null;
let chartArmadaVolume = null;

document.addEventListener('DOMContentLoaded', function () {
  currentUser = requireAuth('kabid');
  if (!currentUser) return;
  renderUserTopbar(currentUser);
  initSidebarToggle();
  renderBeranda();
});

const SECTION_TITLES = {
  'beranda':  'Dashboard Kepala Bidang',
  'laporan':  'Rekapitulasi Laporan COD',
  'analitik': 'Analitik & Tren',
};

function showSection(name) {
  ['beranda','laporan','analitik'].forEach(s => {
    document.getElementById('section-' + s).classList.toggle('d-none', s !== name);
  });
  document.getElementById('page-title').textContent = SECTION_TITLES[name] || 'Dashboard';

  if (name === 'laporan')  renderLaporan();
  if (name === 'analitik') renderAnalitik();

  document.getElementById('sidebar').classList.remove('show');
  document.getElementById('sidebar-overlay').classList.remove('show');
}

function getFilteredData() {
  const bulan = parseInt(document.getElementById('filter-bulan')?.value || '11');
  const tahun = parseInt(document.getElementById('filter-tahun')?.value || '2026');
  return DUMMY_DATA.pesanan_cod.filter(p => {
    const d = new Date(p.tanggal_layanan);
    return d.getFullYear() === tahun && (d.getMonth() + 1) === bulan;
  });
}

function onFilterChange() {
  renderBeranda();
}

// ---------- BERANDA (Executive Summary) ----------
function renderBeranda() {
  const pesanan = getFilteredData();
  const selesai = pesanan.filter(p => p.status_penjemputan === 'selesai');
  const totalPendapatan = pesanan.filter(p => p.status_bayar === 'lunas').reduce((s,p) => s+p.nominal_retribusi, 0);
  const totalVolume     = pesanan.reduce((s,p) => s+p.estimasi_volume_m3, 0);
  const sla = selesai.length > 0 ? Math.round((selesai.length / pesanan.length) * 100) : 0;

  // Bulan sebelumnya (Oktober)
  const prevPesanan = DUMMY_DATA.pesanan_cod.filter(p => { const d = new Date(p.tanggal_layanan); return d.getFullYear()===2026 && d.getMonth()===9; });
  const prevPendapatan = prevPesanan.filter(p => p.status_bayar === 'lunas').reduce((s,p)=>s+p.nominal_retribusi,0);
  const prevRitase  = prevPesanan.filter(p => p.status_penjemputan==='selesai').length;

  const diffPendapatan = prevPendapatan > 0 ? Math.round(((totalPendapatan - prevPendapatan) / prevPendapatan) * 100) : 0;
  const diffRitase     = selesai.length - prevRitase;

  document.getElementById('kpi-pendapatan').textContent       = formatRupiah(totalPendapatan);
  document.getElementById('kpi-ritase').textContent           = selesai.length;
  document.getElementById('kpi-volume').textContent           = totalVolume.toFixed(1) + ' m³';
  document.getElementById('kpi-sla').textContent              = sla + '%';

  const changeSign = (val) => val >= 0 ? `<i class="bi bi-arrow-up-short"></i>+${val}` : `<i class="bi bi-arrow-down-short"></i>${val}`;
  document.getElementById('kpi-pendapatan-change').innerHTML  = changeSign(diffPendapatan) + '%';
  document.getElementById('kpi-ritase-change').innerHTML      = changeSign(diffRitase);

  renderTrenChart(pesanan);
  renderKecamatanChart(pesanan);
  renderTopKSMChart(pesanan);
  renderRingkasanStatus(pesanan);
}

// ---------- CHARTS ----------
function renderTrenChart(pesanan) {
  const bulan = parseInt(document.getElementById('filter-bulan')?.value || '11');
  const tahun = parseInt(document.getElementById('filter-tahun')?.value || '2026');
  const daysInMonth = new Date(tahun, bulan, 0).getDate();
  const labels = Array.from({length: daysInMonth}, (_, i) => (i+1).toString());
  const data   = labels.map(day => {
    const d = String(day).padStart(2,'0');
    const dateStr = `${tahun}-${String(bulan).padStart(2,'0')}-${d}`;
    return pesanan.filter(p => p.tanggal_layanan === dateStr).length;
  });

  const ctx = document.getElementById('chart-tren').getContext('2d');
  if (chartTren) chartTren.destroy();
  chartTren = new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Jumlah Pesanan',
        data,
        borderColor: '#2e7d32',
        backgroundColor: 'rgba(46,125,50,0.1)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#2e7d32',
        pointRadius: data.map(v => v > 0 ? 5 : 2),
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#f0f0f0' } },
        x: { ticks: { font: { size: 10 } }, grid: { display: false } }
      }
    }
  });
}

function renderKecamatanChart(pesanan) {
  const kecamatanMap = {};
  pesanan.forEach(p => {
    const ksm = getKSM(p.ksm_id);
    if (ksm) {
      kecamatanMap[ksm.kecamatan] = (kecamatanMap[ksm.kecamatan] || 0) + 1;
    }
  });

  const labels  = Object.keys(kecamatanMap).map(k => k.replace('Pekalongan ',''));
  const data    = Object.values(kecamatanMap);
  const colors  = ['#2e7d32','#00796b','#1565c0','#e65100'];

  const ctx = document.getElementById('chart-kecamatan').getContext('2d');
  if (chartKecamatan) chartKecamatan.destroy();
  chartKecamatan = new Chart(ctx, {
    type: 'doughnut',
    data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff' }] },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 8 } }
      },
      cutout: '60%'
    }
  });
}

function renderTopKSMChart(pesanan) {
  const ksmVolume = {};
  pesanan.forEach(p => {
    const ksm = getKSM(p.ksm_id);
    if (ksm) ksmVolume[ksm.nama_ksm] = (ksmVolume[ksm.nama_ksm] || 0) + p.estimasi_volume_m3;
  });

  const sorted  = Object.entries(ksmVolume).sort((a,b) => b[1] - a[1]).slice(0,5);
  const labels  = sorted.map(([k]) => k.replace('KSM ',''));
  const data    = sorted.map(([,v]) => v);

  const ctx = document.getElementById('chart-top-ksm').getContext('2d');
  if (chartTopKSM) chartTopKSM.destroy();
  chartTopKSM = new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Volume (m³)',
        data,
        backgroundColor: ['#2e7d32','#00796b','#1565c0','#e65100','#6a1b9a'].slice(0, data.length),
        borderRadius: 8,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, ticks: { font: { size: 11 } }, grid: { color: '#f0f0f0' } },
        x: { ticks: { font: { size: 11 } }, grid: { display: false } }
      }
    }
  });
}

function renderRingkasanStatus(pesanan) {
  const total    = pesanan.length;
  const selesai  = pesanan.filter(p => p.status_penjemputan === 'selesai').length;
  const berjalan = pesanan.filter(p => ['terjadwal','armada_bergerak'].includes(p.status_penjemputan)).length;
  const lunas    = pesanan.filter(p => p.status_bayar === 'lunas').length;
  const pending  = pesanan.filter(p => p.status_bayar === 'pending').length;

  const container = document.getElementById('ringkasan-status-list');
  const items = [
    { label: 'Total Pesanan', value: total, icon: 'bi-list-ol', color: '#1565c0' },
    { label: 'Penjemputan Selesai', value: selesai, icon: 'bi-check-circle-fill', color: '#2e7d32' },
    { label: 'Sedang Berjalan', value: berjalan, icon: 'bi-truck', color: '#e65100' },
    { label: 'Pembayaran Lunas', value: lunas, icon: 'bi-cash-coin', color: '#00796b' },
    { label: 'Pending Setoran', value: pending, icon: 'bi-hourglass', color: '#e65100' },
    { label: 'SLA %', value: total>0 ? Math.round((selesai/total)*100)+'%' : '—', icon: 'bi-clock-history', color: '#6a1b9a' },
  ];

  container.innerHTML = items.map(item => `
    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <i class="bi ${item.icon}" style="color:${item.color}"></i>
        <span class="small">${item.label}</span>
      </div>
      <span class="fw-bold" style="color:${item.color}">${item.value}</span>
    </div>
  `).join('');
}

// ---------- LAPORAN ----------
function renderLaporan() {
  const filterBulan = document.getElementById('lap-filter-bulan').value;
  const filterKec   = document.getElementById('lap-filter-kecamatan').value;
  const filterStatus = document.getElementById('lap-filter-status').value;

  let pesanan = [...DUMMY_DATA.pesanan_cod].sort((a,b) => new Date(a.tanggal_layanan) - new Date(b.tanggal_layanan));

  if (filterBulan) {
    pesanan = pesanan.filter(p => {
      const d = new Date(p.tanggal_layanan);
      return (d.getMonth() + 1) === parseInt(filterBulan);
    });
  }
  if (filterKec) {
    pesanan = pesanan.filter(p => {
      const ksm = getKSM(p.ksm_id);
      return ksm && ksm.kecamatan === filterKec;
    });
  }
  if (filterStatus) {
    pesanan = pesanan.filter(p => p.status_bayar === filterStatus);
  }

  // Summary
  const totalVol  = pesanan.reduce((s,p) => s+p.estimasi_volume_m3, 0);
  const totalNom  = pesanan.reduce((s,p) => s+p.nominal_retribusi, 0);
  const totalLunas = pesanan.filter(p=>p.status_bayar==='lunas').reduce((s,p)=>s+p.nominal_retribusi,0);

  document.getElementById('laporan-summary').innerHTML = `
    <div class="col-6 col-md-3">
      <div class="p-2 rounded-3" style="background:#e8f5e9">
        <div class="fw-bold text-success">${pesanan.length}</div><div class="small text-muted">Total Pesanan</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="p-2 rounded-3" style="background:#e3f2fd">
        <div class="fw-bold text-primary">${totalVol.toFixed(1)} m³</div><div class="small text-muted">Total Volume</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="p-2 rounded-3" style="background:#fff3e0">
        <div class="fw-bold text-warning" style="font-size:0.95rem">${formatRupiah(totalNom)}</div><div class="small text-muted">Total Retribusi</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="p-2 rounded-3" style="background:#e8f5e9">
        <div class="fw-bold text-success" style="font-size:0.95rem">${formatRupiah(totalLunas)}</div><div class="small text-muted">Total Lunas</div>
      </div>
    </div>
  `;

  const tbody = document.getElementById('tabel-laporan-body');
  if (pesanan.length === 0) {
    tbody.innerHTML = '<tr><td colspan="11" class="text-center py-4 text-muted">Tidak ada data.</td></tr>';
    document.getElementById('tabel-laporan-foot').innerHTML = '';
    return;
  }

  tbody.innerHTML = pesanan.map((p, i) => {
    const ksm    = getKSM(p.ksm_id);
    const driver = getDriver(p.driver_id);
    const bp  = getBadgePenjemputan(p.status_penjemputan);
    const bb  = getBadgeBayar(p.status_bayar);
    const jenis = p.jenis_sampah.map(j => j.charAt(0).toUpperCase()+j.slice(1)).join(', ');
    return `<tr>
      <td class="text-muted small">${i+1}</td>
      <td class="small text-nowrap">${formatTanggal(p.tanggal_layanan)}</td>
      <td class="small">${ksm ? ksm.nama_ksm : '—'}</td>
      <td class="small">${ksm ? ksm.kecamatan : '—'}</td>
      <td class="small">${driver ? driver.nama_driver : '—'}</td>
      <td class="small"><span class="badge bg-light text-dark border font-monospace">${driver ? driver.no_polisi : '—'}</span></td>
      <td class="small">${jenis}</td>
      <td class="small text-end">${p.estimasi_volume_m3}</td>
      <td class="small text-nowrap fw-semibold text-success">${formatRupiah(p.nominal_retribusi)}</td>
      <td><span class="badge ${bp.cls}">${bp.label}</span></td>
      <td><span class="badge ${bb.cls}">${bb.label}</span></td>
    </tr>`;
  }).join('');

  document.getElementById('tabel-laporan-foot').innerHTML = `
    <tr>
      <td colspan="7" class="text-end">TOTAL</td>
      <td class="text-end">${totalVol.toFixed(1)}</td>
      <td class="text-nowrap text-success">${formatRupiah(totalNom)}</td>
      <td colspan="2"></td>
    </tr>
  `;
}

// ---------- EXPORT PDF ----------
function exportPDF() {
  const filterBulan = document.getElementById('lap-filter-bulan').value;
  const BULAN_NAMES = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const bulanLabel = filterBulan ? BULAN_NAMES[parseInt(filterBulan)] + ' 2026' : 'Semua Periode';

  let pesanan = [...DUMMY_DATA.pesanan_cod].sort((a,b) => new Date(a.tanggal_layanan) - new Date(b.tanggal_layanan));
  if (filterBulan) pesanan = pesanan.filter(p => (new Date(p.tanggal_layanan).getMonth()+1)===parseInt(filterBulan));

  const totalVol = pesanan.reduce((s,p)=>s+p.estimasi_volume_m3,0);
  const totalNom = pesanan.reduce((s,p)=>s+p.nominal_retribusi,0);
  const totalLunas = pesanan.filter(p=>p.status_bayar==='lunas').reduce((s,p)=>s+p.nominal_retribusi,0);

  const rows = pesanan.map((p,i) => {
    const ksm = getKSM(p.ksm_id); const driver = getDriver(p.driver_id);
    return `<tr>
      <td>${i+1}</td><td>${formatTanggal(p.tanggal_layanan)}</td>
      <td>${ksm?.nama_ksm||'—'}</td><td>${ksm?.kecamatan||'—'}</td>
      <td>${driver?.nama_driver||'—'}</td><td>${driver?.no_polisi||'—'}</td>
      <td>${p.estimasi_volume_m3} m³</td>
      <td>Rp ${Number(p.nominal_retribusi).toLocaleString('id-ID')}</td>
      <td>${p.status_penjemputan}</td><td>${p.status_bayar}</td>
    </tr>`;
  }).join('');

  const win = window.open('', '_blank');
  win.document.write(`<!DOCTYPE html><html lang="id">
  <head><meta charset="UTF-8"><title>Laporan COD Sampah</title>
  <style>
    @page { size: A4 landscape; margin: 15mm; }
    body { font-family: Arial, sans-serif; font-size: 10pt; color: #000; }
    .kop { text-align: center; border-bottom: 3px solid #000; padding-bottom: 8px; margin-bottom: 12px; }
    .kop h2 { margin:0; font-size: 13pt; text-transform: uppercase; }
    .kop h3 { margin:0; font-size: 11pt; }
    .kop p  { margin:2px 0; font-size: 9pt; }
    .subtitle { text-align: center; margin-bottom: 12px; font-weight: bold; text-transform: uppercase; font-size: 11pt; }
    .filter-info { margin-bottom: 8px; font-size: 9pt; }
    table { width: 100%; border-collapse: collapse; font-size: 9pt; }
    th { background: #2e7d32; color: #fff; padding: 5px 4px; text-align: left; }
    td { padding: 4px; border-bottom: 1px solid #ddd; }
    tr:nth-child(even) td { background: #f9f9f9; }
    tfoot td { font-weight: bold; border-top: 2px solid #000; }
    .summary { display: flex; gap: 16px; margin-bottom: 12px; }
    .summary-box { border: 1px solid #ccc; border-radius: 6px; padding: 6px 12px; text-align: center; }
    .summary-box .val { font-size: 12pt; font-weight: bold; color: #2e7d32; }
    .ttd { margin-top: 30px; text-align: right; }
    .ttd .pejabat { margin-top: 60px; text-decoration: underline; font-weight: bold; }
    @media print { .no-print { display: none; } }
  </style>
  </head><body>
  <div class="kop">
    <h2>Pemerintah Kota Pekalongan</h2>
    <h3>Dinas Lingkungan Hidup</h3>
    <p>Jl. Veteran No. 11 Pekalongan, Jawa Tengah | Telp. (0285) 421015</p>
  </div>
  <div class="subtitle">Laporan Rekapitulasi Layanan Pengambilan Sampah COD</div>
  <div class="filter-info">Periode: <strong>${bulanLabel}</strong> &nbsp;|&nbsp; Dicetak: ${new Date().toLocaleDateString('id-ID',{weekday:'long',year:'numeric',month:'long',day:'numeric'})}</div>
  <div class="summary">
    <div class="summary-box"><div class="val">${pesanan.length}</div><div>Total Pesanan</div></div>
    <div class="summary-box"><div class="val">${totalVol.toFixed(1)} m³</div><div>Total Volume</div></div>
    <div class="summary-box"><div class="val">Rp ${Number(totalNom).toLocaleString('id-ID')}</div><div>Total Retribusi</div></div>
    <div class="summary-box"><div class="val">Rp ${Number(totalLunas).toLocaleString('id-ID')}</div><div>Sudah Lunas</div></div>
  </div>
  <table>
    <thead><tr><th>No</th><th>Tanggal</th><th>KSM</th><th>Kecamatan</th><th>Driver</th><th>No. Pol</th><th>Volume</th><th>Retribusi</th><th>Status Jemput</th><th>Status Bayar</th></tr></thead>
    <tbody>${rows}</tbody>
    <tfoot><tr><td colspan="6">TOTAL</td><td>${totalVol.toFixed(1)} m³</td><td>Rp ${Number(totalNom).toLocaleString('id-ID')}</td><td colspan="2"></td></tr></tfoot>
  </table>
  <div class="ttd">
    <div>Pekalongan, ${new Date().toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</div>
    <div>Kepala Bidang Pengelolaan Sampah,</div>
    <div class="pejabat">Ir. Hendra Wijaya, M.T.</div>
    <div>NIP. 19770101 200501 1 001</div>
  </div>
  <script>window.onload=()=>{window.print();window.onafterprint=()=>window.close();}<\/script>
  </body></html>`);
  win.document.close();
}

// ---------- EXPORT EXCEL ----------
function exportExcel() {
  const filterBulan = document.getElementById('lap-filter-bulan').value;
  let pesanan = [...DUMMY_DATA.pesanan_cod].sort((a,b) => new Date(a.tanggal_layanan) - new Date(b.tanggal_layanan));
  if (filterBulan) pesanan = pesanan.filter(p => (new Date(p.tanggal_layanan).getMonth()+1)===parseInt(filterBulan));

  const headers = ['No','Kode Booking','Tanggal Layanan','Nama KSM','Kecamatan','Nama Driver','No. Polisi','Jenis Armada','Jenis Sampah','Volume (m3)','Nominal Retribusi','Status Penjemputan','Status Bayar'];
  const rows = pesanan.map((p,i) => {
    const ksm = getKSM(p.ksm_id); const driver = getDriver(p.driver_id);
    return [
      i+1, p.kode_booking, p.tanggal_layanan,
      ksm?.nama_ksm||'', ksm?.kecamatan||'',
      driver?.nama_driver||'', driver?.no_polisi||'', driver?.jenis_armada||'',
      p.jenis_sampah.join(', '), p.estimasi_volume_m3,
      p.nominal_retribusi, p.status_penjemputan, p.status_bayar
    ];
  });

  // Build CSV
  const csvContent = [headers, ...rows].map(row =>
    row.map(cell => `"${String(cell).replace(/"/g,'""')}"`).join(',')
  ).join('\n');

  const BOM = '\uFEFF'; // UTF-8 BOM for Excel compatibility
  const blob = new Blob([BOM + csvContent], { type: 'text/csv;charset=utf-8;' });
  const url  = URL.createObjectURL(blob);
  const a    = document.createElement('a');
  a.href  = url;
  a.download = `Laporan_COD_Sampah_DLH_Pekalongan_${filterBulan ? ('Bulan'+filterBulan+'_2026') : '2026'}.csv`;
  a.click();
  URL.revokeObjectURL(url);
  showToast('File Excel (CSV) berhasil diunduh.', 'success');
}

// ---------- ANALITIK ----------
function renderAnalitik() {
  renderPendapatanTahunan();
  renderRitaseKSM();
  renderArmadaVolume();
}

function renderPendapatanTahunan() {
  const months = Array.from({length:12},(_,i)=>i+1);
  const data   = months.map(m => {
    return DUMMY_DATA.pesanan_cod
      .filter(p => { const d = new Date(p.tanggal_layanan); return d.getFullYear()===2026 && (d.getMonth()+1)===m && p.status_bayar==='lunas'; })
      .reduce((s,p)=>s+p.nominal_retribusi,0);
  });
  const labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];

  const ctx = document.getElementById('chart-pendapatan-tahunan').getContext('2d');
  if (chartPendapatanTahunan) chartPendapatanTahunan.destroy();
  chartPendapatanTahunan = new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Pendapatan (Rp)',
        data,
        backgroundColor: data.map(v => v > 0 ? '#2e7d32' : '#e0e0e0'),
        borderRadius: 8,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: (ctx) => ' ' + formatRupiah(ctx.raw) } }
      },
      scales: {
        y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000) + 'rb', font: { size: 11 } }, grid: { color: '#f0f0f0' } },
        x: { ticks: { font: { size: 11 } }, grid: { display: false } }
      }
    }
  });
}

function renderRitaseKSM() {
  const ksmRitase = {};
  DUMMY_DATA.pesanan_cod.filter(p => p.status_penjemputan==='selesai').forEach(p => {
    const ksm = getKSM(p.ksm_id);
    if (ksm) ksmRitase[ksm.nama_ksm.replace('KSM ','')] = (ksmRitase[ksm.nama_ksm.replace('KSM ','')] || 0) + 1;
  });

  const ctx = document.getElementById('chart-ritase-ksm').getContext('2d');
  if (chartRitaseKSM) chartRitaseKSM.destroy();
  chartRitaseKSM = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: Object.keys(ksmRitase),
      datasets: [{ label: 'Ritase Selesai', data: Object.values(ksmRitase), backgroundColor: '#00796b', borderRadius: 6 }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { stepSize: 1, font:{size:11} } }, x: { ticks: { font:{size:11} } } }
    }
  });
}

function renderArmadaVolume() {
  const armadaVolume = {};
  DUMMY_DATA.pesanan_cod.forEach(p => {
    const driver = getDriver(p.driver_id);
    if (driver) armadaVolume[driver.jenis_armada] = (armadaVolume[driver.jenis_armada] || 0) + p.estimasi_volume_m3;
  });

  const colors = { 'Roda Tiga (Tossa)': '#2e7d32', 'Dump Truck': '#1565c0', 'Armroll': '#e65100' };

  const ctx = document.getElementById('chart-armada-volume').getContext('2d');
  if (chartArmadaVolume) chartArmadaVolume.destroy();
  chartArmadaVolume = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: Object.keys(armadaVolume),
      datasets: [{
        data: Object.values(armadaVolume),
        backgroundColor: Object.keys(armadaVolume).map(k => colors[k] || '#aaa'),
        borderWidth: 3, borderColor: '#fff'
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom', labels: { font:{size:11}, padding: 10 } },
        tooltip: { callbacks: { label: (ctx) => ` ${ctx.label}: ${ctx.raw.toFixed(1)} m³` } }
      },
      cutout: '55%'
    }
  });
}
