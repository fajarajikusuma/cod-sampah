// ============================================================
// DASHBOARD KSM - Logic
// ============================================================

let currentUser = null;
let ksmProfile = null;
let selectedDriverId = null;
let selectedBookingPesananId = null; // untuk modal detail

document.addEventListener('DOMContentLoaded', function () {
  currentUser = requireAuth('ksm');
  if (!currentUser) return;

  ksmProfile = DUMMY_DATA.ksm_profiles.find(k => k.user_id === currentUser.id);
  if (!ksmProfile) {
    document.body.innerHTML = '<div class="p-5 text-center text-danger">Profil KSM tidak ditemukan. Hubungi staf DLH.</div>';
    return;
  }

  renderUserTopbar(currentUser);
  initSidebarToggle();
  highlightActiveNav();
  renderBeranda();
  setMinDateBooking();
});

// ---------- SECTION NAVIGATION ----------
function showSection(name) {
  ['beranda', 'booking', 'riwayat', 'profil'].forEach(s => {
    document.getElementById('section-' + s).classList.toggle('d-none', s !== name);
  });
  const titles = {
    beranda: 'Dashboard KSM',
    booking: 'Pesan Penjemputan',
    riwayat: 'Riwayat Pesanan',
    profil:  'Profil KSM',
  };
  document.getElementById('page-title').textContent = titles[name] || 'Dashboard';

  if (name === 'riwayat') renderRiwayat();
  if (name === 'profil')  renderProfil();
  if (name === 'booking') { resetBookingForm(); setStepIndicator(1); }

  // Close sidebar on mobile
  document.getElementById('sidebar').classList.remove('show');
  document.getElementById('sidebar-overlay').classList.remove('show');
}

// ---------- BERANDA ----------
function renderBeranda() {
  // Profil Header
  document.getElementById('ksm-nama').textContent = ksmProfile.nama_ksm;
  document.getElementById('ksm-pj').innerHTML = `<i class="bi bi-person me-1"></i>${ksmProfile.penanggung_jawab}`;
  document.getElementById('ksm-lokasi').innerHTML = `<i class="bi bi-geo-alt me-1"></i>${ksmProfile.kelurahan}, ${ksmProfile.kecamatan}`;

  const myPesanan = DUMMY_DATA.pesanan_cod.filter(p => p.ksm_id === ksmProfile.id);
  const now = new Date('2026-11-03');
  const bulanIni = myPesanan.filter(p => {
    const d = new Date(p.tanggal_layanan);
    return d.getFullYear() === 2026 && d.getMonth() === 10; // November = 10
  });

  const pesananAktif = myPesanan.filter(p => ['terjadwal', 'armada_bergerak', 'menunggu'].includes(p.status_penjemputan));

  document.getElementById('stat-aktif').textContent     = pesananAktif.length;
  document.getElementById('stat-ritase').textContent    = bulanIni.filter(p => p.status_penjemputan === 'selesai').length;
  document.getElementById('stat-retribusi').textContent = formatRupiah(bulanIni.reduce((s, p) => s + (p.status_bayar === 'lunas' ? p.nominal_retribusi : 0), 0));
  document.getElementById('stat-volume').textContent    = bulanIni.reduce((s, p) => s + p.estimasi_volume_m3, 0).toFixed(1) + ' m³';

  // Tabel 5 terbaru
  const sorted = [...myPesanan].sort((a, b) => new Date(b.waktu_pesan) - new Date(a.waktu_pesan)).slice(0, 5);
  const tbody = document.getElementById('tabel-pesanan-terbaru');
  if (sorted.length === 0) {
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pesanan</td></tr>';
    return;
  }
  tbody.innerHTML = sorted.map(p => {
    const driver = getDriver(p.driver_id);
    const bp = getBadgePenjemputan(p.status_penjemputan);
    const bb = getBadgeBayar(p.status_bayar);
    return `<tr>
      <td><code class="small">${p.kode_booking}</code></td>
      <td class="small">${formatTanggal(p.tanggal_layanan)}</td>
      <td><span class="badge bg-light text-dark border">${p.slot_waktu}</span></td>
      <td class="small">${driver ? driver.nama_driver : '—'}</td>
      <td class="small">${p.estimasi_volume_m3} m³</td>
      <td><span class="badge ${bp.cls}">${bp.label}</span></td>
      <td><span class="badge ${bb.cls}">${bb.label}</span></td>
      <td>
        <button class="btn btn-sm btn-outline-success py-0 px-2" onclick="openDetailModal(${p.id})">
          <i class="bi bi-eye"></i>
        </button>
      </td>
    </tr>`;
  }).join('');
}

// ---------- RIWAYAT ----------
function renderRiwayat() {
  const filterStatus = document.getElementById('filter-status-riwayat').value;
  let pesanan = DUMMY_DATA.pesanan_cod.filter(p => p.ksm_id === ksmProfile.id);
  if (filterStatus) pesanan = pesanan.filter(p => p.status_penjemputan === filterStatus);
  pesanan.sort((a, b) => new Date(b.waktu_pesan) - new Date(a.waktu_pesan));

  const tbody = document.getElementById('tabel-riwayat-full');
  if (pesanan.length === 0) {
    tbody.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Tidak ada pesanan ditemukan</td></tr>';
    return;
  }
  tbody.innerHTML = pesanan.map(p => {
    const driver = getDriver(p.driver_id);
    const bp = getBadgePenjemputan(p.status_penjemputan);
    const bb = getBadgeBayar(p.status_bayar);
    const jenis = p.jenis_sampah.map(j => j.charAt(0).toUpperCase() + j.slice(1)).join(', ');
    return `<tr>
      <td><code class="small">${p.kode_booking}</code></td>
      <td class="small">${formatTanggal(p.tanggal_layanan)}</td>
      <td><span class="badge bg-light text-dark border">${p.slot_waktu}</span></td>
      <td class="small">${driver ? driver.nama_driver : '—'}</td>
      <td class="small">${jenis}</td>
      <td class="small">${p.estimasi_volume_m3} m³</td>
      <td class="small text-nowrap">${formatRupiah(p.nominal_retribusi)}</td>
      <td><span class="badge ${bp.cls}">${bp.label}</span></td>
      <td><span class="badge ${bb.cls}">${bb.label}</span></td>
      <td>
        <button class="btn btn-sm btn-outline-success py-0 px-2" onclick="openDetailModal(${p.id})">
          <i class="bi bi-eye"></i>
        </button>
      </td>
    </tr>`;
  }).join('');
}

// ---------- PROFIL ----------
function renderProfil() {
  document.getElementById('profil-nama-ksm').textContent  = ksmProfile.nama_ksm;
  document.getElementById('profil-pj').textContent        = ksmProfile.penanggung_jawab;
  document.getElementById('profil-kontak').textContent    = ksmProfile.kontak;
  document.getElementById('profil-kelurahan').textContent = ksmProfile.kelurahan;
  document.getElementById('profil-kecamatan').textContent = ksmProfile.kecamatan;
  document.getElementById('profil-alamat').textContent    = ksmProfile.alamat_lengkap;
  document.getElementById('profil-gps').textContent       = `${ksmProfile.latitude}, ${ksmProfile.longitude}`;

  const semua = DUMMY_DATA.pesanan_cod.filter(p => p.ksm_id === ksmProfile.id);
  document.getElementById('profil-total-ritase').textContent   = semua.filter(p => p.status_penjemputan === 'selesai').length;
  document.getElementById('profil-total-volume').textContent   = semua.reduce((s, p) => s + p.estimasi_volume_m3, 0).toFixed(1) + ' m³';
  document.getElementById('profil-total-retribusi').textContent = formatRupiah(semua.reduce((s, p) => s + p.nominal_retribusi, 0));
  document.getElementById('profil-lunas').textContent          = semua.filter(p => p.status_bayar === 'lunas').length;
}

// ---------- BOOKING FORM ----------
let bookingStep = 1;

function setMinDateBooking() {
  const today = new Date('2026-11-03');
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const maxDate = new Date(today);
  maxDate.setDate(maxDate.getDate() + 7);

  const input = document.getElementById('booking-tanggal');
  input.min = tomorrow.toISOString().split('T')[0];
  input.max = maxDate.toISOString().split('T')[0];
}

function resetBookingForm() {
  bookingStep = 1;
  selectedDriverId = null;
  document.getElementById('booking-form').reset();
  ['booking-step-1','booking-step-2','booking-step-3','booking-step-4'].forEach(id => {
    document.getElementById(id).classList.toggle('d-none', id !== 'booking-step-1');
  });
}

function setStepIndicator(step) {
  for (let i = 1; i <= 4; i++) {
    const item   = document.getElementById(`step${i}-item`);
    const circle = document.getElementById(`step${i}-circle`);
    item.classList.remove('active', 'done');
    circle.innerHTML = i;
    if (i < step) {
      item.classList.add('done');
      circle.innerHTML = '<i class="bi bi-check2"></i>';
    } else if (i === step) {
      item.classList.add('active');
    }
  }
}

function nextBookingStep(targetStep) {
  // Validasi per step
  if (targetStep === 2) {
    const tanggal = document.getElementById('booking-tanggal').value;
    const slot    = document.getElementById('booking-slot').value;
    if (!tanggal || !slot) {
      showToast('Pilih tanggal dan slot waktu terlebih dahulu.', 'warning');
      return;
    }
    renderDriverList(tanggal, slot);
  }

  if (targetStep === 3) {
    if (!selectedDriverId) {
      showToast('Pilih driver terlebih dahulu.', 'warning');
      return;
    }
  }

  if (targetStep === 4) {
    const jenis = [...document.querySelectorAll('input[name="jenis_sampah"]:checked')].map(i => i.value);
    const volume = parseFloat(document.getElementById('booking-volume').value);
    if (jenis.length === 0) {
      showToast('Pilih minimal satu kategori sampah.', 'warning');
      return;
    }
    if (!volume || volume <= 0) {
      showToast('Masukkan estimasi volume yang valid.', 'warning');
      return;
    }
    renderReview();
  }

  for (let i = 1; i <= 4; i++) {
    document.getElementById(`booking-step-${i}`).classList.toggle('d-none', i !== targetStep);
  }
  setStepIndicator(targetStep);
  bookingStep = targetStep;
}

function renderDriverList(tanggal, slot) {
  const container = document.getElementById('driver-list-booking');
  const aktifDrivers = DUMMY_DATA.drivers.filter(d => d.status_aktif);

  container.innerHTML = aktifDrivers.map(d => {
    const booked = isDriverBooked(d.id, tanggal, slot);
    const isSelected = selectedDriverId === d.id;
    const icons = { 'Roda Tiga (Tossa)': 'bi-bicycle', 'Dump Truck': 'bi-truck-front-fill', 'Armroll': 'bi-truck' };
    return `
    <div class="driver-option ${booked ? 'disabled' : ''} ${isSelected && !booked ? 'selected' : ''}"
         onclick="${booked ? '' : `selectDriver(${d.id})`}" id="driver-opt-${d.id}">
      <div class="driver-avatar">
        <i class="bi ${icons[d.jenis_armada] || 'bi-truck'}"></i>
      </div>
      <div class="flex-grow-1">
        <div class="fw-semibold small">${d.nama_driver}</div>
        <div class="text-muted" style="font-size:0.78rem">${d.jenis_armada} • ${d.no_polisi}</div>
        <div class="text-muted" style="font-size:0.75rem">Kapasitas: ${d.kapasitas_kubikasi} m³</div>
      </div>
      ${booked
        ? '<span class="badge bg-secondary">Sudah Dipesan</span>'
        : (isSelected
          ? '<span class="badge bg-success"><i class="bi bi-check2"></i> Dipilih</span>'
          : '<span class="badge bg-success bg-opacity-25 text-success">Tersedia</span>')}
    </div>`;
  }).join('');

  if (aktifDrivers.length === 0) {
    container.innerHTML = '<div class="empty-state"><i class="bi bi-truck-flatbed"></i><p>Tidak ada driver aktif.</p></div>';
  }
}

function selectDriver(driverId) {
  selectedDriverId = driverId;
  const tanggal = document.getElementById('booking-tanggal').value;
  const slot    = document.getElementById('booking-slot').value;
  renderDriverList(tanggal, slot);
}

function renderReview() {
  const tanggal  = document.getElementById('booking-tanggal').value;
  const slot     = document.getElementById('booking-slot').value;
  const jenis    = [...document.querySelectorAll('input[name="jenis_sampah"]:checked')].map(i => i.value);
  const volume   = parseFloat(document.getElementById('booking-volume').value);
  const catatan  = document.getElementById('booking-catatan').value || ksmProfile.alamat_lengkap;
  const driver   = getDriver(selectedDriverId);

  // Hitung tarif berdasarkan armada
  const tarif = DUMMY_DATA.tarif.find(t =>
    t.status_aktif && (t.jenis_armada === driver.jenis_armada || t.jenis_armada === 'Semua')
  );
  const nominal = tarif ? tarif.nominal : 50000;

  document.getElementById('review-tanggal').textContent  = formatTanggal(tanggal);
  document.getElementById('review-slot').textContent     = slot + ' WIB';
  document.getElementById('review-driver').textContent   = driver ? driver.nama_driver : '—';
  document.getElementById('review-armada').textContent   = driver ? driver.jenis_armada : '—';
  document.getElementById('review-nopol').textContent    = driver ? driver.no_polisi : '—';
  document.getElementById('review-jenis').textContent    = jenis.map(j => j.charAt(0).toUpperCase() + j.slice(1)).join(', ');
  document.getElementById('review-volume').textContent   = volume + ' m³';
  document.getElementById('review-catatan').textContent  = catatan;
  document.getElementById('review-retribusi').textContent = formatRupiah(nominal);
}

function submitBooking() {
  const tanggal  = document.getElementById('booking-tanggal').value;
  const slot     = document.getElementById('booking-slot').value;
  const jenis    = [...document.querySelectorAll('input[name="jenis_sampah"]:checked')].map(i => i.value);
  const volume   = parseFloat(document.getElementById('booking-volume').value);
  const catatan  = document.getElementById('booking-catatan').value || ksmProfile.alamat_lengkap;
  const driver   = getDriver(selectedDriverId);

  if (!driver) { showToast('Driver tidak valid.', 'danger'); return; }

  // Cek race condition (double check)
  if (isDriverBooked(selectedDriverId, tanggal, slot)) {
    showToast('Driver sudah dipesan oleh KSM lain. Silakan pilih driver atau slot lain.', 'danger');
    nextBookingStep(2);
    return;
  }

  const tarif = DUMMY_DATA.tarif.find(t => t.status_aktif && (t.jenis_armada === driver.jenis_armada || t.jenis_armada === 'Semua'));
  const nominal = tarif ? tarif.nominal : 50000;

  const newId = DUMMY_DATA.pesanan_cod.length + 1;
  const kode  = 'COD-' + tanggal.replace(/-/g,'') + '-' + String(newId).padStart(3,'0');

  const newPesanan = {
    id: newId, kode_booking: kode, ksm_id: ksmProfile.id, driver_id: selectedDriverId,
    tanggal_layanan: tanggal, slot_waktu: slot, jenis_sampah: jenis,
    estimasi_volume_m3: volume, catatan_lokasi: catatan, nominal_retribusi: nominal,
    status_penjemputan: 'terjadwal', status_bayar: 'pending',
    foto_bukti_timbang: null, foto_kuitansi: null,
    waktu_pesan: new Date().toISOString().replace('T', ' ').substring(0, 19),
  };

  DUMMY_DATA.pesanan_cod.push(newPesanan);

  showToast(`Pesanan <strong>${kode}</strong> berhasil dibuat! Driver akan menjemput pada ${formatTanggal(tanggal)} pukul ${slot} WIB.`, 'success');
  showSection('beranda');
  renderBeranda();
}

// ---------- MODAL DETAIL ----------
function openDetailModal(pesananId) {
  selectedBookingPesananId = pesananId;
  const p = DUMMY_DATA.pesanan_cod.find(x => x.id === pesananId);
  if (!p) return;
  const driver = getDriver(p.driver_id);
  const ksm    = getKSM(p.ksm_id);
  const bp = getBadgePenjemputan(p.status_penjemputan);
  const bb = getBadgeBayar(p.status_bayar);
  const jenis = p.jenis_sampah.map(j => j.charAt(0).toUpperCase() + j.slice(1)).join(', ');

  const statusSteps = ['menunggu','terjadwal','armada_bergerak','selesai'];
  const currentStepIdx = statusSteps.indexOf(p.status_penjemputan);

  document.getElementById('modal-detail-body').innerHTML = `
    <div class="mb-3 p-3 rounded-3" style="background:#f8f9fa">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <code class="fs-6 fw-bold text-success">${p.kode_booking}</code>
          <div class="small text-muted mt-1">Dipesan: ${p.waktu_pesan}</div>
        </div>
        <span class="badge ${bp.cls} fs-6">${bp.label}</span>
      </div>
    </div>
    <table class="table table-borderless table-sm">
      <tbody>
        <tr><th class="text-muted small w-40" style="width:38%">Tanggal Layanan</th><td class="fw-semibold">${formatTanggal(p.tanggal_layanan)}</td></tr>
        <tr><th class="text-muted small">Slot Waktu</th><td>${p.slot_waktu} WIB</td></tr>
        <tr><th class="text-muted small">Driver</th><td>${driver ? driver.nama_driver : '—'}</td></tr>
        <tr><th class="text-muted small">Armada / No. Pol</th><td>${driver ? driver.jenis_armada + ' / ' + driver.no_polisi : '—'}</td></tr>
        <tr><th class="text-muted small">Jenis Sampah</th><td>${jenis}</td></tr>
        <tr><th class="text-muted small">Est. Volume</th><td>${p.estimasi_volume_m3} m³</td></tr>
        <tr><th class="text-muted small">Lokasi Jemput</th><td class="small">${p.catatan_lokasi || ksm?.alamat_lengkap || '—'}</td></tr>
        <tr><th class="text-muted small">Nominal COD</th><td class="fw-bold text-success">${formatRupiah(p.nominal_retribusi)}</td></tr>
        <tr><th class="text-muted small">Status Bayar</th><td><span class="badge ${bb.cls}">${bb.label}</span></td></tr>
      </tbody>
    </table>
    <div class="mt-2">
      <div class="d-flex gap-2 justify-content-around">
        ${['Terjadwal','Armada Bergerak','Selesai'].map((label, i) => {
          const step = i + 1;
          const done = currentStepIdx >= step;
          const active = currentStepIdx === step;
          return `<div class="text-center">
            <div style="width:36px;height:36px;border-radius:50%;background:${done ? '#2e7d32' : '#dee2e6'};display:flex;align-items:center;justify-content:center;margin:0 auto;color:${done?'#fff':'#adb5bd'}">
              <i class="bi ${done ? 'bi-check2' : 'bi-circle'}"></i>
            </div>
            <div style="font-size:0.7rem;margin-top:4px;color:${done?'#2e7d32':'#adb5bd'}">${label}</div>
          </div>`;
        }).join('<div style="flex:1;height:2px;background:#dee2e6;margin-top:18px"></div>')}
      </div>
    </div>
  `;

  new bootstrap.Modal(document.getElementById('modal-detail-pesanan')).show();
}

function cetakNota() {
  if (!selectedBookingPesananId) return;
  const p = DUMMY_DATA.pesanan_cod.find(x => x.id === selectedBookingPesananId);
  const driver = getDriver(p.driver_id);
  const win = window.open('', '_blank', 'width=400,height=600');
  win.document.write(`
    <html><head><title>Nota COD - ${p.kode_booking}</title>
    <style>body{font-family:monospace;padding:20px;max-width:380px}hr{border-top:1px dashed #333}
    .center{text-align:center}.bold{font-weight:bold}.row{display:flex;justify-content:space-between;margin:4px 0}
    </style></head><body>
    <div class="center bold">DINAS LINGKUNGAN HIDUP</div>
    <div class="center">KOTA PEKALONGAN</div>
    <div class="center">NOTA LAYANAN COD SAMPAH</div>
    <hr>
    <div class="row"><span>No. Tiket</span><span>${p.kode_booking}</span></div>
    <div class="row"><span>Tanggal</span><span>${formatTanggal(p.tanggal_layanan)}</span></div>
    <div class="row"><span>Slot</span><span>${p.slot_waktu} WIB</span></div>
    <div class="row"><span>Driver</span><span>${driver?.nama_driver || '—'}</span></div>
    <div class="row"><span>Armada</span><span>${driver?.no_polisi || '—'}</span></div>
    <div class="row"><span>Volume</span><span>${p.estimasi_volume_m3} m³</span></div>
    <hr>
    <div class="row bold"><span>TOTAL RETRIBUSI</span><span>${formatRupiah(p.nominal_retribusi)}</span></div>
    <hr>
    <div class="center" style="font-size:12px;margin-top:12px">Bayar tunai saat penjemputan.<br>Terima kasih telah menggunakan layanan COD Sampah DLH Pekalongan.</div>
    <script>window.print(); window.onafterprint=()=>window.close();<\/script>
    </body></html>
  `);
}
