<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('css') ?>
<!-- Additional CSS for KSM Dashboard if needed -->
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
<ul class="nav flex-column pt-2 flex-grow-1">
  <li class="nav-section-title">Menu Utama</li>
  <li class="nav-item">
    <a class="nav-link active" href="#" onclick="showSection('beranda');return false">
      <i class="bi bi-speedometer2"></i> Beranda
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('booking');return false">
      <i class="bi bi-calendar-plus"></i> Pesan Penjemputan
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('riwayat');return false">
      <i class="bi bi-clock-history"></i> Riwayat Pesanan
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('profil');return false">
      <i class="bi bi-person-circle"></i> Profil KSM
    </a>
  </li>
</ul>
<?= $this->endSection() ?>

<?= $this->section('topbar_right') ?>
<!-- No additional topbar content for KSM -->
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- BERANDA KSM -->
<div id="section-beranda" class="content-area">
  <!-- Profil Card KSM -->
  <div class="ksm-profile-card mb-4">
    <div class="row align-items-center g-3">
      <div class="col-auto">
        <div style="width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;font-size:1.5rem">
          <i class="bi bi-people-fill text-white"></i>
        </div>
      </div>
      <div class="col">
        <h5 class="fw-bold mb-0" id="ksm-nama"><?= $ksm_profile['nama_ksm'] ?? 'KSM' ?></h5>
        <p class="mb-0 opacity-75 small" id="ksm-pj">
          <i class="bi bi-person me-1"></i><?= $ksm_profile['penanggung_jawab'] ?? '-' ?>
        </p>
        <p class="mb-0 opacity-75 small" id="ksm-lokasi">
          <i class="bi bi-geo-alt me-1"></i><?= $ksm_profile['kelurahan'] ?? '-' ?>, <?= $ksm_profile['kecamatan'] ?? '-' ?>
        </p>
      </div>
      <div class="col-12 col-sm-auto">
        <button class="btn btn-light btn-sm fw-semibold" onclick="showSection('booking')">
          <i class="bi bi-plus-circle me-1"></i> Pesan Sekarang
        </button>
      </div>
    </div>
  </div>

  <!-- Stat Cards -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e8f5e9">
            <i class="bi bi-truck" style="color:#2e7d32"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-aktif">0</div>
            <div class="stat-label">Pesanan Aktif</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e3f2fd">
            <i class="bi bi-check-circle" style="color:#1565c0"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-ritase">0</div>
            <div class="stat-label">Ritase Bulan Ini</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fff3e0">
            <i class="bi bi-currency-dollar" style="color:#e65100"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-retribusi" style="font-size:1.1rem">Rp 0</div>
            <div class="stat-label">Retribusi Bulan Ini</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#f3e5f5">
            <i class="bi bi-layers" style="color:#6a1b9a"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-volume">0 m³</div>
            <div class="stat-label">Volume Bulan Ini</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pesanan Terbaru -->
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-clock-history me-2 text-success"></i>Pesanan Terbaru</span>
      <a href="#" class="btn btn-sm btn-outline-success" onclick="showSection('riwayat'); return false;">Lihat Semua</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>No. Tiket</th><th>Tanggal</th><th>Slot</th><th>Driver</th>
            <th>Volume</th><th>Status</th><th>Bayar</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-pesanan-terbaru"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- BOOKING SECTION -->
<div id="section-booking" class="content-area d-none">
  <div class="row justify-content-center">
    <div class="col-12 col-xl-9">
      <!-- Step Indicator -->
      <div class="step-indicator mb-4">
        <div class="step-item active" id="step1-item">
          <div class="step-circle" id="step1-circle">1</div>
          <div class="step-label">Jadwal & Slot</div>
        </div>
        <div class="step-item" id="step2-item">
          <div class="step-circle" id="step2-circle">2</div>
          <div class="step-label">Pilih Driver</div>
        </div>
        <div class="step-item" id="step3-item">
          <div class="step-circle" id="step3-circle">3</div>
          <div class="step-label">Detail Sampah</div>
        </div>
        <div class="step-item" id="step4-item">
          <div class="step-circle" id="step4-circle">4</div>
          <div class="step-label">Konfirmasi</div>
        </div>
      </div>

      <div class="booking-form-card p-4">
        <form id="booking-form" novalidate>
          <!-- STEP 1: Jadwal -->
          <div id="booking-step-1">
            <h6 class="fw-bold mb-3 text-success">
              <i class="bi bi-calendar3 me-2"></i>Langkah 1: Pilih Jadwal Penjemputan
            </h6>
            <div class="alert alert-info small py-2">
              <i class="bi bi-info-circle me-1"></i>
              Pemesanan hanya dapat dilakukan <strong>H-1 sebelum pukul 15:00 WIB</strong> untuk layanan hari berikutnya.
            </div>
            <div class="row g-3 mt-1">
              <div class="col-12 col-sm-6">
                <label class="form-label">Tanggal Penjemputan <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="booking-tanggal" required>
                <div class="form-text">Pilih tanggal H+1 s/d H+7</div>
              </div>
              <div class="col-12 col-sm-6">
                <label class="form-label">Jendela Waktu <span class="text-danger">*</span></label>
                <select class="form-select" id="booking-slot" required>
                  <option value="">-- Pilih Slot Waktu --</option>
                  <option value="09:00-11:00">Slot 1 — 09:00 – 11:00 WIB</option>
                  <option value="11:00-13:00">Slot 2 — 11:00 – 13:00 WIB</option>
                  <option value="13:00-15:00">Slot 3 — 13:00 – 15:00 WIB</option>
                </select>
              </div>
            </div>
            <div class="d-flex justify-content-end mt-4">
              <button type="button" class="btn btn-dlh-primary px-4" onclick="nextBookingStep(2)">
                Lanjutkan <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>

          <!-- STEP 2: Pilih Driver -->
          <div id="booking-step-2" class="d-none">
            <h6 class="fw-bold mb-3 text-success">
              <i class="bi bi-truck me-2"></i>Langkah 2: Pilih Driver & Armada
            </h6>
            <p class="text-muted small">
              Driver berstatus <span class="badge bg-secondary">Sudah Dipesan</span> tidak dapat dipilih pada slot waktu ini.
            </p>
            <div id="driver-list-booking"></div>
            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-outline-secondary px-4" onclick="nextBookingStep(1)">
                <i class="bi bi-arrow-left me-1"></i> Kembali
              </button>
              <button type="button" class="btn btn-dlh-primary px-4" onclick="nextBookingStep(3)">
                Lanjutkan <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>

          <!-- STEP 3: Detail Sampah -->
          <div id="booking-step-3" class="d-none">
            <h6 class="fw-bold mb-3 text-success">
              <i class="bi bi-trash3 me-2"></i>Langkah 3: Detail Sampah
            </h6>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Kategori Sampah <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-3 mt-1">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="organik" 
                           id="jenis-organik" name="jenis_sampah">
                    <label class="form-check-label" for="jenis-organik">
                      <i class="bi bi-leaf text-success me-1"></i>Organik
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="anorganik" 
                           id="jenis-anorganik" name="jenis_sampah">
                    <label class="form-check-label" for="jenis-anorganik">
                      <i class="bi bi-recycle text-primary me-1"></i>Daur Ulang / Anorganik
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="residu" 
                           id="jenis-residu" name="jenis_sampah">
                    <label class="form-check-label" for="jenis-residu">
                      <i class="bi bi-trash text-danger me-1"></i>Residu
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6">
                <label class="form-label">Estimasi Volume (m³) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="number" class="form-control" id="booking-volume" 
                         min="0.1" max="15" step="0.1" placeholder="cth: 1.5" required>
                  <span class="input-group-text">m³</span>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label">Catatan Patokan Lokasi</label>
                <textarea class="form-control" id="booking-catatan" rows="2" 
                          placeholder="cth: Depan pos ronda RT 04, sebelah kanan gang..."></textarea>
                <div class="form-text">Titik jemput default: lokasi KSM terdaftar.</div>
              </div>
            </div>
            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-outline-secondary px-4" onclick="nextBookingStep(2)">
                <i class="bi bi-arrow-left me-1"></i> Kembali
              </button>
              <button type="button" class="btn btn-dlh-primary px-4" onclick="nextBookingStep(4)">
                Review Pesanan <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>

          <!-- STEP 4: Konfirmasi -->
          <div id="booking-step-4" class="d-none">
            <h6 class="fw-bold mb-3 text-success">
              <i class="bi bi-check2-circle me-2"></i>Langkah 4: Konfirmasi Pesanan
            </h6>
            <div class="alert alert-warning small py-2 mb-3">
              <i class="bi bi-exclamation-triangle me-1"></i>
              Harap periksa kembali detail pesanan sebelum konfirmasi. Pembayaran dilakukan secara <strong>tunai (COD)</strong> saat penjemputan.
            </div>
            <div class="card border-0" style="background:#f8f9fa;border-radius:12px">
              <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                  <tbody>
                    <tr><th class="text-muted small" style="width:40%">Tanggal Layanan</th>
                        <td class="fw-semibold" id="review-tanggal">—</td></tr>
                    <tr><th class="text-muted small">Slot Waktu</th>
                        <td class="fw-semibold" id="review-slot">—</td></tr>
                    <tr><th class="text-muted small">Driver</th>
                        <td class="fw-semibold" id="review-driver">—</td></tr>
                    <tr><th class="text-muted small">Armada</th>
                        <td class="fw-semibold" id="review-armada">—</td></tr>
                    <tr><th class="text-muted small">No. Polisi</th>
                        <td class="fw-semibold" id="review-nopol">—</td></tr>
                    <tr><th class="text-muted small">Jenis Sampah</th>
                        <td class="fw-semibold" id="review-jenis">—</td></tr>
                    <tr><th class="text-muted small">Est. Volume</th>
                        <td class="fw-semibold" id="review-volume">—</td></tr>
                    <tr><th class="text-muted small">Catatan Lokasi</th>
                        <td class="fw-semibold" id="review-catatan">—</td></tr>
                    <tr class="border-top"><th class="text-muted small">Estimasi Retribusi</th>
                        <td class="fw-bold text-success fs-6" id="review-retribusi">—</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-outline-secondary px-4" onclick="nextBookingStep(3)">
                <i class="bi bi-arrow-left me-1"></i> Edit
              </button>
              <button type="button" class="btn btn-dlh-primary px-4 fw-semibold" onclick="submitBooking()">
                <i class="bi bi-send me-1"></i> Konfirmasi Pemesanan
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- RIWAYAT SECTION -->
<div id="section-riwayat" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-clock-history me-2 text-success"></i>Riwayat Semua Pesanan</span>
      <div class="d-flex gap-2 flex-wrap">
        <select class="form-select form-select-sm" id="filter-status-riwayat" 
                style="width:auto" onchange="renderRiwayat()">
          <option value="">Semua Status</option>
          <option value="terjadwal">Terjadwal</option>
          <option value="armada_bergerak">Armada Bergerak</option>
          <option value="selesai">Selesai</option>
          <option value="dibatalkan">Dibatalkan</option>
        </select>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>No. Tiket</th><th>Tanggal</th><th>Slot</th><th>Driver</th><th>Jenis</th>
            <th>Volume</th><th>Biaya COD</th><th>Status Jemput</th><th>Status Bayar</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-riwayat-full"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- PROFIL SECTION -->
<div id="section-profil" class="content-area d-none">
  <div class="row g-4">
    <div class="col-12 col-md-5">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-person-circle me-2 text-success"></i>Profil KSM</span>
        </div>
        <div class="card-body p-4">
          <div class="text-center mb-3">
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#2e7d32,#00796b);display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2rem;color:#fff">
              <i class="bi bi-people-fill"></i>
            </div>
          </div>
          <table class="table table-borderless table-sm">
            <tbody>
              <tr><th class="text-muted small">Nama KSM</th>
                  <td class="fw-semibold" id="profil-nama-ksm">—</td></tr>
              <tr><th class="text-muted small">Penanggung Jawab</th>
                  <td id="profil-pj">—</td></tr>
              <tr><th class="text-muted small">No. Kontak</th>
                  <td id="profil-kontak">—</td></tr>
              <tr><th class="text-muted small">Kelurahan</th>
                  <td id="profil-kelurahan">—</td></tr>
              <tr><th class="text-muted small">Kecamatan</th>
                  <td id="profil-kecamatan">—</td></tr>
              <tr><th class="text-muted small">Alamat</th>
                  <td id="profil-alamat" class="small">—</td></tr>
              <tr><th class="text-muted small">Koordinat GPS</th>
                  <td id="profil-gps" class="small font-monospace">—</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-7">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-bar-chart me-2 text-success"></i>Statistik Layanan Saya</span>
        </div>
        <div class="card-body p-3">
          <div class="row g-3">
            <div class="col-6">
              <div class="p-3 rounded-3 text-center" style="background:#e8f5e9">
                <div class="fw-bold fs-4 text-success" id="profil-total-ritase">0</div>
                <div class="small text-muted">Total Ritase</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 rounded-3 text-center" style="background:#e3f2fd">
                <div class="fw-bold fs-4 text-primary" id="profil-total-volume">0 m³</div>
                <div class="small text-muted">Total Volume</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 rounded-3 text-center" style="background:#fff3e0">
                <div class="fw-bold text-warning" id="profil-total-retribusi" style="font-size:1.1rem">Rp 0</div>
                <div class="small text-muted">Total Retribusi</div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 rounded-3 text-center" style="background:#f3e5f5">
                <div class="fw-bold fs-4" id="profil-lunas" style="color:#6a1b9a">0</div>
                <div class="small text-muted">Pesanan Lunas</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<!-- Modal Detail Pesanan -->
<div class="modal fade" id="modal-detail-pesanan" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0" style="border-radius:16px">
      <div class="modal-header border-0 pb-0">
        <h6 class="modal-title fw-bold">
          <i class="bi bi-file-text me-2 text-success"></i>Detail Pesanan
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modal-detail-body"></div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-dlh-primary btn-sm" onclick="cetakNota()">
          <i class="bi bi-printer me-1"></i>Cetak Nota
        </button>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/dashboard-ksm.js') ?>"></script>
<script>
// Pass KSM profile data to JavaScript
window.ksmProfile = <?= json_encode($ksm_profile ?? []) ?>;

function customInit() {
  // Set min date for booking
  setMinDateBooking();
  // Render beranda saat halaman dimuat
  renderBeranda();
}
</script>
<?= $this->endSection() ?>
