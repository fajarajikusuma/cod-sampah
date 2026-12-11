// ============================================================
// DASHBOARD STAF - Logic
// ============================================================

let currentUser = null;

document.addEventListener('DOMContentLoaded', function () {
  currentUser = requireAuth('staf');
  if (!currentUser) return;
  renderUserTopbar(currentUser);
  initSidebarToggle();
  renderBeranda();
});

const SECTIONS = ['beranda','jadwal','verifikasi','master-driver','master-ksm','master-tarif','log'];
const SECTION_TITLES = {
  'beranda': 'Dashboard Staf Operasional',
  'jadwal': 'Penjadwalan Harian',
  'verifikasi': 'Verifikasi Pembayaran COD',
  'master-driver': 'Master Driver & Armada',
  'master-ksm': 'Master Data KSM',
  'master-tarif': 'Tarif Retribusi',
  'log': 'Log Aktivitas',
};

function showSection(name) {
  SECTIONS.forEach(s => {
    document.getElementById('section-' + s).classList.toggle('d-none', s !== name);
  });
  document.getElementById('page-title').textContent = SECTION_TITLES[name] || 'Dashboard';

  // Update active nav link
  document.querySelectorAll('#sidebar .nav-link').forEach(link => link.classList.remove('active'));

  if (name === 'jadwal')         renderJadwal();
  if (name === 'verifikasi')     renderVerifikasi();
  if (name === 'master-driver')  renderMasterDriver();
  if (name === 'master-ksm')     renderMasterKSM();
  if (name === 'master-tarif')   renderMasterTarif();
  if (name === 'log')            renderLog();

  document.getElementById('sidebar').classList.remove('show');
  document.getElementById('sidebar-overlay').classList.remove('show');
}

// ---------- BERANDA ----------
function renderBeranda() {
  const today = '2026-11-03';
  const pesananHariIni = DUMMY_DATA.pesanan_cod.filter(p => p.tanggal_layanan === today);
  const pendingVerif   = DUMMY_DATA.pesanan_cod.filter(p => p.status_bayar === 'pending' && p.status_penjemputan === 'selesai');
  const codHariIni     = pesananHariIni.filter(p => p.status_bayar === 'lunas').reduce((s, p) => s + p.nominal_retribusi, 0);
  const armadaAktif    = DUMMY_DATA.drivers.filter(d => d.status_aktif).length;

  document.getElementById('stat-armada-aktif').textContent   = armadaAktif;
  document.getElementById('stat-penjemputan-hari').textContent = pesananHariIni.length;
  document.getElementById('stat-pending-verif').textContent  = pendingVerif.length;
  document.getElementById('stat-cod-hari').textContent       = formatRupiah(codHariIni);

  // Tabel hari ini
  const tbody = document.getElementById('tabel-hari-ini');
  if (pesananHariIni.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center py-4 text-muted">
      <i class="bi bi-calendar-x d-block fs-3 mb-2"></i>Tidak ada penjemputan hari ini
    </td></tr>`;
  } else {
    tbody.innerHTML = pesananHariIni.map(p => {
      const ksm    = getKSM(p.ksm_id);
      const driver = getDriver(p.driver_id);
      const bp = getBadgePenjemputan(p.status_penjemputan);
      const bb = getBadgeBayar(p.status_bayar);
      return `<tr>
        <td><code class="small">${p.kode_booking}</code></td>
        <td class="small">${ksm ? ksm.nama_ksm : '—'}</td>
        <td><span class="badge bg-light text-dark border">${p.slot_waktu}</span></td>
        <td class="small">${driver ? driver.nama_driver : '—'}</td>
        <td class="small">${p.estimasi_volume_m3} m³</td>
        <td><span class="badge ${bp.cls}">${bp.label}</span></td>
        <td><span class="badge ${bb.cls}">${bb.label}</span></td>
        <td>
          <div class="d-flex gap-1">
            <button class="btn btn-sm btn-outline-warning py-0 px-2" title="Override Driver" onclick="openOverride(${p.id})"><i class="bi bi-arrow-left-right"></i></button>
            <button class="btn btn-sm btn-outline-success py-0 px-2" title="Update Status" onclick="updateStatus(${p.id})"><i class="bi bi-arrow-up-circle"></i></button>
          </div>
        </td>
      </tr>`;
    }).join('');
  }

  // Log terbaru
  const logEl = document.getElementById('log-terbaru');
  const logs  = [...DUMMY_DATA.activity_logs].sort((a,b) => new Date(b.created_at) - new Date(a.created_at)).slice(0,4);
  logEl.innerHTML = logs.map(l => {
    const user = DUMMY_DATA.users.find(u => u.id === l.user_id);
    return `<li class="list-group-item py-2 px-4">
      <div class="d-flex align-items-start gap-2">
        <i class="bi bi-activity text-success mt-1"></i>
        <div>
          <div class="small fw-semibold">${l.aksi}</div>
          <div class="text-muted" style="font-size:0.78rem">${l.detail}</div>
          <div class="text-muted" style="font-size:0.73rem">${user ? user.nama_lengkap : '—'} • ${l.created_at}</div>
        </div>
      </div>
    </li>`;
  }).join('');
}

// ---------- JADWAL ----------
function renderJadwal() {
  const tanggal = document.getElementById('filter-tanggal-jadwal').value;
  const pesanan = DUMMY_DATA.pesanan_cod.filter(p => p.tanggal_layanan === tanggal);
  const container = document.getElementById('jadwal-content');

  const slots = ['09:00-11:00','11:00-13:00','13:00-15:00'];
  const slotLabels = ['Slot 1 (09:00 – 11:00 WIB)','Slot 2 (11:00 – 13:00 WIB)','Slot 3 (13:00 – 15:00 WIB)'];

  if (pesanan.length === 0) {
    container.innerHTML = `<div class="empty-state">
      <i class="bi bi-calendar-x"></i>
      <p>Tidak ada penjemputan terjadwal pada tanggal ini.</p>
    </div>`;
    return;
  }

  container.innerHTML = slots.map((slot, idx) => {
    const slotPesanan = pesanan.filter(p => p.slot_waktu === slot);
    const activeDrivers = DUMMY_DATA.drivers.filter(d => d.status_aktif);

    const driverRows = activeDrivers.map(d => {
      const p = slotPesanan.find(x => x.driver_id === d.id);
      if (p) {
        const ksm = getKSM(p.ksm_id);
        const bp  = getBadgePenjemputan(p.status_penjemputan);
        return `<div class="calendar-slot occupied">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
            <div>
              <div class="fw-semibold small">${d.nama_driver} <span class="text-muted">(${d.no_polisi})</span></div>
              <div class="text-muted" style="font-size:0.75rem"><i class="bi bi-geo-alt me-1"></i>${ksm ? ksm.nama_ksm : '—'}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge ${bp.cls}">${bp.label}</span>
              <button class="btn btn-sm btn-outline-warning py-0 px-2" onclick="openOverride(${p.id})"><i class="bi bi-arrow-left-right"></i></button>
            </div>
          </div>
        </div>`;
      } else {
        return `<div class="calendar-slot">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-circle text-muted"></i>
            <span class="text-muted small">${d.nama_driver} — <em>Tersedia</em></span>
          </div>
        </div>`;
      }
    }).join('');

    return `<div class="mb-4">
      <h6 class="fw-bold text-success mb-2"><i class="bi bi-clock me-1"></i>${slotLabels[idx]}</h6>
      ${driverRows || '<div class="text-muted small ps-2">Tidak ada driver aktif.</div>'}
    </div>`;
  }).join('');
}

// ---------- VERIFIKASI ----------
function renderVerifikasi() {
  const filterStatus = document.getElementById('filter-status-verif').value;
  let pesanan = [...DUMMY_DATA.pesanan_cod].sort((a,b) => new Date(b.waktu_pesan) - new Date(a.waktu_pesan));
  if (filterStatus) pesanan = pesanan.filter(p => p.status_bayar === filterStatus);

  const tbody = document.getElementById('tabel-verifikasi');
  if (pesanan.length === 0) {
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data.</td></tr>';
    return;
  }

  tbody.innerHTML = pesanan.map(p => {
    const ksm    = getKSM(p.ksm_id);
    const driver = getDriver(p.driver_id);
    const bp = getBadgePenjemputan(p.status_penjemputan);
    const bb = getBadgeBayar(p.status_bayar);
    const canVerif = (p.status_bayar === 'pending' && p.status_penjemputan === 'selesai') || p.status_bayar === 'disetor';

    return `<tr>
      <td><code class="small">${p.kode_booking}</code></td>
      <td class="small">${ksm ? ksm.nama_ksm : '—'}</td>
      <td class="small">${formatTanggal(p.tanggal_layanan)}</td>
      <td class="small">${driver ? driver.nama_driver : '—'}</td>
      <td class="small fw-semibold text-success">${formatRupiah(p.nominal_retribusi)}</td>
      <td><span class="badge ${bp.cls}">${bp.label}</span></td>
      <td><span class="badge ${bb.cls}">${bb.label}</span></td>
      <td>
        ${p.status_bayar === 'lunas'
          ? '<span class="text-success small"><i class="bi bi-check-circle-fill me-1"></i>Terverifikasi</span>'
          : `<button class="btn btn-sm btn-success py-0 px-2" onclick="approvePayment(${p.id})" ${!canVerif ? 'disabled' : ''}>
              <i class="bi bi-patch-check me-1"></i>Approve
            </button>`}
      </td>
    </tr>`;
  }).join('');
}

function approvePayment(pesananId) {
  const p = DUMMY_DATA.pesanan_cod.find(x => x.id === pesananId);
  if (!p) return;
  p.status_bayar = 'lunas';
  if (p.status_penjemputan !== 'selesai') p.status_penjemputan = 'selesai';

  // Log aktivitas
  DUMMY_DATA.activity_logs.unshift({
    id: DUMMY_DATA.activity_logs.length + 1,
    user_id: currentUser.id,
    aksi: 'Verifikasi pembayaran COD',
    detail: `Pesanan ${p.kode_booking} ditandai Lunas`,
    created_at: new Date().toISOString().replace('T',' ').substring(0,19),
  });

  showToast(`Pembayaran <strong>${p.kode_booking}</strong> berhasil diverifikasi sebagai Lunas.`, 'success');
  renderVerifikasi();
  renderBeranda();
}

// ---------- MASTER DRIVER ----------
function renderMasterDriver() {
  const tbody = document.getElementById('tabel-master-driver');
  tbody.innerHTML = DUMMY_DATA.drivers.map((d, i) => {
    const jenisIcon = { 'Roda Tiga (Tossa)': 'bi-bicycle', 'Dump Truck': 'bi-truck-front-fill', 'Armroll': 'bi-truck' };
    return `<tr>
      <td class="text-muted small">${i + 1}</td>
      <td class="fw-semibold small">${d.nama_driver}</td>
      <td class="small">${d.no_telepon}</td>
      <td class="small"><i class="bi ${jenisIcon[d.jenis_armada] || 'bi-truck'} me-1 text-success"></i>${d.jenis_armada}</td>
      <td><span class="badge bg-light text-dark border font-monospace">${d.no_polisi}</span></td>
      <td class="small">${d.kapasitas_kubikasi} m³</td>
      <td>
        <div class="form-check form-switch mb-0">
          <input class="form-check-input" type="checkbox" ${d.status_aktif ? 'checked' : ''} onchange="toggleStatusDriver(${d.id}, this.checked)">
        </div>
      </td>
      <td>
        <div class="d-flex gap-1">
          <button class="btn btn-sm btn-outline-primary py-0 px-2" onclick="openModalEditDriver(${d.id})"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-outline-danger py-0 px-2" onclick="hapusDriver(${d.id})"><i class="bi bi-trash"></i></button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

function openModalTambahDriver() {
  document.getElementById('modal-driver-title').innerHTML = '<i class="bi bi-truck me-2 text-success"></i>Tambah Driver';
  document.getElementById('driver-edit-id').value = '';
  document.getElementById('form-driver').reset();
  document.getElementById('input-driver-aktif').checked = true;
  new bootstrap.Modal(document.getElementById('modal-driver')).show();
}

function openModalEditDriver(id) {
  const d = DUMMY_DATA.drivers.find(x => x.id === id);
  if (!d) return;
  document.getElementById('modal-driver-title').innerHTML = '<i class="bi bi-pencil me-2 text-primary"></i>Edit Driver';
  document.getElementById('driver-edit-id').value     = d.id;
  document.getElementById('input-driver-nama').value  = d.nama_driver;
  document.getElementById('input-driver-telp').value  = d.no_telepon;
  document.getElementById('input-driver-jenis').value = d.jenis_armada;
  document.getElementById('input-driver-nopol').value = d.no_polisi;
  document.getElementById('input-driver-kapasitas').value = d.kapasitas_kubikasi;
  document.getElementById('input-driver-aktif').checked = d.status_aktif;
  new bootstrap.Modal(document.getElementById('modal-driver')).show();
}

function simpanDriver() {
  const editId    = document.getElementById('driver-edit-id').value;
  const nama      = document.getElementById('input-driver-nama').value.trim();
  const telp      = document.getElementById('input-driver-telp').value.trim();
  const jenis     = document.getElementById('input-driver-jenis').value;
  const nopol     = document.getElementById('input-driver-nopol').value.trim();
  const kapasitas = parseFloat(document.getElementById('input-driver-kapasitas').value) || 0;
  const aktif     = document.getElementById('input-driver-aktif').checked;

  if (!nama || !telp || !jenis || !nopol) {
    showToast('Mohon lengkapi semua field yang wajib diisi.', 'warning');
    return;
  }

  if (editId) {
    const d = DUMMY_DATA.drivers.find(x => x.id === parseInt(editId));
    if (d) {
      d.nama_driver = nama; d.no_telepon = telp; d.jenis_armada = jenis;
      d.no_polisi = nopol; d.kapasitas_kubikasi = kapasitas; d.status_aktif = aktif;
      DUMMY_DATA.activity_logs.unshift({ id: DUMMY_DATA.activity_logs.length+1, user_id: currentUser.id, aksi: 'Edit data driver', detail: `Data driver ${nama} (${nopol}) diperbarui`, created_at: new Date().toISOString().replace('T',' ').substring(0,19) });
      showToast(`Data driver <strong>${nama}</strong> berhasil diperbarui.`, 'success');
    }
  } else {
    const newId = Math.max(...DUMMY_DATA.drivers.map(d=>d.id)) + 1;
    DUMMY_DATA.drivers.push({ id: newId, nama_driver: nama, no_telepon: telp, jenis_armada: jenis, no_polisi: nopol, kapasitas_kubikasi: kapasitas, status_aktif: aktif, created_at: new Date().toISOString().replace('T',' ').substring(0,19) });
    DUMMY_DATA.activity_logs.unshift({ id: DUMMY_DATA.activity_logs.length+1, user_id: currentUser.id, aksi: 'Tambah driver baru', detail: `Driver ${nama} (${nopol}) didaftarkan`, created_at: new Date().toISOString().replace('T',' ').substring(0,19) });
    showToast(`Driver <strong>${nama}</strong> berhasil ditambahkan.`, 'success');
  }

  bootstrap.Modal.getInstance(document.getElementById('modal-driver')).hide();
  renderMasterDriver();
}

function toggleStatusDriver(id, status) {
  const d = DUMMY_DATA.drivers.find(x => x.id === id);
  if (!d) return;
  d.status_aktif = status;
  const aksi = status ? 'Aktifkan driver' : 'Nonaktifkan driver';
  DUMMY_DATA.activity_logs.unshift({ id: DUMMY_DATA.activity_logs.length+1, user_id: currentUser.id, aksi, detail: `${d.nama_driver} (${d.no_polisi}) ${status ? 'diaktifkan' : 'dinonaktifkan'}`, created_at: new Date().toISOString().replace('T',' ').substring(0,19) });
  showToast(`Driver ${d.nama_driver} berhasil ${status ? 'diaktifkan' : 'dinonaktifkan'}.`, status ? 'success' : 'warning');
}

function hapusDriver(id) {
  const d = DUMMY_DATA.drivers.find(x => x.id === id);
  if (!d) return;
  const hasPesanan = DUMMY_DATA.pesanan_cod.some(p => p.driver_id === id && ['terjadwal','armada_bergerak'].includes(p.status_penjemputan));
  if (hasPesanan) {
    showToast('Driver masih memiliki pesanan aktif. Nonaktifkan terlebih dahulu.', 'danger');
    return;
  }
  if (!confirm(`Hapus driver "${d.nama_driver}"? Tindakan ini tidak dapat dibatalkan.`)) return;
  const idx = DUMMY_DATA.drivers.findIndex(x => x.id === id);
  DUMMY_DATA.drivers.splice(idx, 1);
  showToast('Driver berhasil dihapus.', 'success');
  renderMasterDriver();
}

// ---------- MASTER KSM ----------
function renderMasterKSM() {
  const tbody = document.getElementById('tabel-master-ksm');
  tbody.innerHTML = DUMMY_DATA.ksm_profiles.map((k, i) => {
    const totalPesanan = DUMMY_DATA.pesanan_cod.filter(p => p.ksm_id === k.id).length;
    return `<tr>
      <td class="text-muted small">${i + 1}</td>
      <td class="fw-semibold small">${k.nama_ksm}</td>
      <td class="small">${k.penanggung_jawab}</td>
      <td class="small">${k.kecamatan}</td>
      <td class="small">${k.kelurahan}</td>
      <td class="small">${k.kontak}</td>
      <td><span class="badge bg-light text-dark border">${totalPesanan} pesanan</span></td>
      <td>
        <div class="d-flex gap-1">
          <button class="btn btn-sm btn-outline-primary py-0 px-2" onclick="showToast('Edit KSM akan tersedia setelah integrasi backend.','info')"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-outline-info py-0 px-2" onclick="showDetailKSM(${k.id})"><i class="bi bi-eye"></i></button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

function showDetailKSM(id) {
  const k = DUMMY_DATA.ksm_profiles.find(x => x.id === id);
  if (!k) return;
  const pesanan = DUMMY_DATA.pesanan_cod.filter(p => p.ksm_id === id);
  const totalRetribusi = pesanan.reduce((s,p) => s + p.nominal_retribusi, 0);
  alert(`Nama KSM: ${k.nama_ksm}\nPenanggung Jawab: ${k.penanggung_jawab}\nAlamat: ${k.alamat_lengkap}\nKecamatan: ${k.kecamatan}\nTotal Pesanan: ${pesanan.length}\nTotal Retribusi: ${formatRupiah(totalRetribusi)}`);
}

// ---------- MASTER TARIF ----------
function renderMasterTarif() {
  const tbody = document.getElementById('tabel-master-tarif');
  tbody.innerHTML = DUMMY_DATA.tarif.map((t, i) => `<tr>
    <td class="text-muted small">${i + 1}</td>
    <td class="fw-semibold small">${t.nama_tarif}</td>
    <td class="small">${t.jenis_armada}</td>
    <td class="small fw-semibold text-success">${formatRupiah(t.nominal)}</td>
    <td class="small">per ${t.satuan}</td>
    <td>
      <span class="badge ${t.status_aktif ? 'bg-success' : 'bg-secondary'}">
        ${t.status_aktif ? 'Aktif' : 'Nonaktif'}
      </span>
    </td>
    <td>
      <button class="btn btn-sm btn-outline-primary py-0 px-2" onclick="showToast('Edit tarif akan tersedia setelah integrasi backend.','info')">
        <i class="bi bi-pencil"></i>
      </button>
    </td>
  </tr>`).join('');
}

// ---------- OVERRIDE DRIVER ----------
function openOverride(pesananId) {
  const p = DUMMY_DATA.pesanan_cod.find(x => x.id === pesananId);
  if (!p) return;
  document.getElementById('override-pesanan-id').value = pesananId;
  document.getElementById('override-alasan').value = '';

  const select = document.getElementById('override-driver-select');
  select.innerHTML = '<option value="">-- Pilih Driver Pengganti --</option>';
  DUMMY_DATA.drivers.filter(d => d.status_aktif && d.id !== p.driver_id).forEach(d => {
    const booked = isDriverBooked(d.id, p.tanggal_layanan, p.slot_waktu);
    const opt = document.createElement('option');
    opt.value = d.id;
    opt.textContent = `${d.nama_driver} (${d.no_polisi}) – ${d.jenis_armada}${booked ? ' [BOOKED]' : ''}`;
    opt.disabled = booked;
    select.appendChild(opt);
  });

  new bootstrap.Modal(document.getElementById('modal-override')).show();
}

function konfirmasiOverride() {
  const pesananId   = parseInt(document.getElementById('override-pesanan-id').value);
  const newDriverId = parseInt(document.getElementById('override-driver-select').value);
  const alasan      = document.getElementById('override-alasan').value.trim();

  if (!newDriverId) { showToast('Pilih driver pengganti.', 'warning'); return; }

  const p = DUMMY_DATA.pesanan_cod.find(x => x.id === pesananId);
  const oldDriver = getDriver(p.driver_id);
  const newDriver = getDriver(newDriverId);

  p.driver_id = newDriverId;
  DUMMY_DATA.activity_logs.unshift({
    id: DUMMY_DATA.activity_logs.length + 1,
    user_id: currentUser.id,
    aksi: 'Override penugasan driver',
    detail: `Pesanan ${p.kode_booking}: ${oldDriver?.nama_driver} → ${newDriver?.nama_driver}. Alasan: ${alasan || 'Tidak disebutkan'}`,
    created_at: new Date().toISOString().replace('T',' ').substring(0,19),
  });

  bootstrap.Modal.getInstance(document.getElementById('modal-override')).hide();
  showToast(`Driver pesanan <strong>${p.kode_booking}</strong> berhasil diganti ke <strong>${newDriver?.nama_driver}</strong>.`, 'success');
  renderBeranda();
}

// ---------- UPDATE STATUS ----------
function updateStatus(pesananId) {
  const p = DUMMY_DATA.pesanan_cod.find(x => x.id === pesananId);
  if (!p) return;
  const flow = { 'terjadwal': 'armada_bergerak', 'armada_bergerak': 'selesai' };
  const next = flow[p.status_penjemputan];
  if (!next) { showToast('Status tidak dapat diperbarui.', 'warning'); return; }
  p.status_penjemputan = next;
  const labels = { armada_bergerak: 'Armada Bergerak', selesai: 'Selesai' };
  showToast(`Status pesanan <strong>${p.kode_booking}</strong> diperbarui ke <strong>${labels[next]}</strong>.`, 'success');
  renderBeranda();
}

// ---------- LOG AKTIVITAS ----------
function renderLog() {
  const logs = [...DUMMY_DATA.activity_logs].sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
  const logEl = document.getElementById('log-full');
  logEl.innerHTML = logs.map(l => {
    const user = DUMMY_DATA.users.find(u => u.id === l.user_id);
    return `<li class="list-group-item py-3 px-4">
      <div class="d-flex align-items-start gap-3">
        <div style="width:36px;height:36px;border-radius:50%;background:#e8f5e9;display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <i class="bi bi-activity text-success"></i>
        </div>
        <div class="flex-grow-1">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
            <div class="fw-semibold small">${l.aksi}</div>
            <div class="text-muted" style="font-size:0.73rem">${l.created_at}</div>
          </div>
          <div class="text-muted small mt-1">${l.detail}</div>
          <div class="mt-1"><span class="badge bg-light text-success border border-success" style="font-size:0.7rem">${user ? user.nama_lengkap : '—'}</span></div>
        </div>
      </div>
    </li>`;
  }).join('');
}
