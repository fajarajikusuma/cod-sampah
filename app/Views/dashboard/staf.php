<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('css') ?>
<!-- Additional CSS for Staf Dashboard if needed -->
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
<ul class="nav flex-column pt-2 flex-grow-1">
  <li class="nav-section-title">Operasional</li>
  <li class="nav-item">
    <a class="nav-link active" href="#" onclick="showSection('beranda');return false">
      <i class="bi bi-speedometer2"></i> Beranda
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('jadwal');return false">
      <i class="bi bi-calendar3"></i> Penjadwalan Harian
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('verifikasi');return false">
      <i class="bi bi-patch-check"></i> Verifikasi COD
    </a>
  </li>

  <li class="nav-section-title">Master Data</li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('master-driver');return false">
      <i class="bi bi-truck"></i> Driver & Armada
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('master-ksm');return false">
      <i class="bi bi-people"></i> Data KSM
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('master-tarif');return false">
      <i class="bi bi-tags"></i> Tarif Retribusi
    </a>
  </li>

  <li class="nav-section-title">Log</li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('log');return false">
      <i class="bi bi-journal-text"></i> Log Aktivitas
    </a>
  </li>
</ul>
<?= $this->endSection() ?>

<?= $this->section('topbar_right') ?>
<!-- No additional topbar content for Staf -->
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- BERANDA STAF -->
<div id="section-beranda" class="content-area">
  <!-- Stat Cards Harian -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e8f5e9">
            <i class="bi bi-truck" style="color:#2e7d32"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-armada-aktif">0</div>
            <div class="stat-label">Armada Aktif Hari Ini</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#e3f2fd">
            <i class="bi bi-calendar-check" style="color:#1565c0"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-penjemputan-hari">0</div>
            <div class="stat-label">Penjemputan Hari Ini</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#fff3e0">
            <i class="bi bi-hourglass-split" style="color:#e65100"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-pending-verif">0</div>
            <div class="stat-label">Pending Verifikasi</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="stat-icon" style="background:#f3e5f5">
            <i class="bi bi-cash-stack" style="color:#6a1b9a"></i>
          </div>
          <div>
            <div class="stat-value" id="stat-cod-hari" style="font-size:1.1rem">Rp 0</div>
            <div class="stat-label">COD Terkumpul Hari Ini</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Penjadwalan Hari Ini -->
  <div class="content-card mb-4">
    <div class="card-header">
      <span><i class="bi bi-calendar-day me-2 text-success"></i>Penjadwalan Hari Ini</span>
      <button class="btn btn-sm btn-outline-success" onclick="showSection('jadwal')">Lihat Semua</button>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Tiket</th><th>KSM</th><th>Slot</th><th>Driver</th>
            <th>Volume</th><th>Status</th><th>Bayar</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-hari-ini"></tbody>
      </table>
    </div>
  </div>

  <!-- Log Aktivitas Terbaru -->
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-journal-text me-2 text-success"></i>Aktivitas Terbaru</span>
    </div>
    <ul class="list-group list-group-flush" id="log-terbaru"></ul>
  </div>
</div>

<!-- JADWAL SECTION -->
<div id="section-jadwal" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-calendar3 me-2 text-success"></i>Papan Penjadwalan & Dispatching</span>
      <div class="d-flex gap-2 flex-wrap">
        <input type="date" class="form-control form-control-sm" id="filter-tanggal-jadwal" 
               style="width:auto" value="<?= date('Y-m-d') ?>" onchange="renderJadwal()">
      </div>
    </div>
    <div class="p-3" id="jadwal-content"></div>
  </div>
</div>

<!-- VERIFIKASI COD SECTION -->
<div id="section-verifikasi" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-patch-check me-2 text-success"></i>Verifikasi Pembayaran COD</span>
      <div class="d-flex gap-2 flex-wrap">
        <select class="form-select form-select-sm" id="filter-status-verif" 
                style="width:auto" onchange="renderVerifikasi()">
          <option value="">Semua</option>
          <option value="pending">Pending</option>
          <option value="disetor">Disetor</option>
          <option value="lunas">Lunas</option>
        </select>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Tiket</th><th>KSM</th><th>Tanggal</th><th>Driver</th>
            <th>Nominal</th><th>Status Jemput</th><th>Status Bayar</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-verifikasi"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- MASTER DRIVER SECTION -->
<div id="section-master-driver" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-truck me-2 text-success"></i>Master Driver & Armada</span>
      <button class="btn btn-dlh-primary btn-sm" onclick="openModalTambahDriver()">
        <i class="bi bi-plus-circle me-1"></i> Tambah Driver
      </button>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>#</th><th>Nama Driver</th><th>No. Telepon</th><th>Jenis Armada</th>
            <th>No. Polisi</th><th>Kapasitas</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-master-driver"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- MASTER KSM SECTION -->
<div id="section-master-ksm" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-people me-2 text-success"></i>Master Data KSM</span>
      <button class="btn btn-dlh-primary btn-sm" onclick="showToast('Fitur tambah KSM akan tersedia setelah integrasi backend.','info')">
        <i class="bi bi-plus-circle me-1"></i> Tambah KSM
      </button>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>#</th><th>Nama KSM</th><th>Penanggung Jawab</th><th>Kecamatan</th>
            <th>Kelurahan</th><th>Kontak</th><th>Total Pesanan</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-master-ksm"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- MASTER TARIF SECTION -->
<div id="section-master-tarif" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-tags me-2 text-success"></i>Master Tarif Retribusi</span>
      <button class="btn btn-dlh-primary btn-sm" onclick="showToast('Fitur tambah tarif akan tersedia setelah integrasi backend.','info')">
        <i class="bi bi-plus-circle me-1"></i> Tambah Tarif
      </button>
    </div>
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>#</th><th>Nama Tarif</th><th>Jenis Armada</th>
            <th>Nominal</th><th>Satuan</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-master-tarif"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- LOG SECTION -->
<div id="section-log" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-journal-text me-2 text-success"></i>Log Aktivitas Sistem</span>
    </div>
    <ul class="list-group list-group-flush" id="log-full"></ul>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<!-- Modal Tambah/Edit Driver -->
<div class="modal fade" id="modal-driver" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0" style="border-radius:16px">
      <div class="modal-header border-0 pb-0">
        <h6 class="modal-title fw-bold" id="modal-driver-title">
          <i class="bi bi-truck me-2 text-success"></i>Tambah Driver
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="form-driver" novalidate>
          <input type="hidden" id="driver-edit-id" value="">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Driver <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="input-driver-nama" 
                   placeholder="cth: Wahyu Prasetyo" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">No. Telepon/WA <span class="text-danger">*</span></label>
            <input type="tel" class="form-control" id="input-driver-telp" 
                   placeholder="cth: 082111222333" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Jenis Armada <span class="text-danger">*</span></label>
            <select class="form-select" id="input-driver-jenis" required>
              <option value="">-- Pilih --</option>
              <option value="Roda Tiga (Tossa)">Roda Tiga (Tossa)</option>
              <option value="Dump Truck">Dump Truck</option>
              <option value="Armroll">Armroll</option>
            </select>
          </div>
          <div class="row g-3">
            <div class="col-7">
              <label class="form-label small fw-semibold">No. Polisi <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="input-driver-nopol" 
                     placeholder="cth: G 4521 BD" required>
            </div>
            <div class="col-5">
              <label class="form-label small fw-semibold">Kapasitas (m³)</label>
              <input type="number" class="form-control" id="input-driver-kapasitas" 
                     placeholder="1.5" min="0" step="0.5">
            </div>
          </div>
          <div class="mt-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="input-driver-aktif" checked>
              <label class="form-check-label small" for="input-driver-aktif">Driver Aktif</label>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-dlh-primary btn-sm" onclick="simpanDriver()">
          <i class="bi bi-save me-1"></i> Simpan
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Override Driver -->
<div class="modal fade" id="modal-override" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0" style="border-radius:16px">
      <div class="modal-header border-0 pb-0">
        <h6 class="modal-title fw-bold">
          <i class="bi bi-arrow-left-right me-2 text-warning"></i>Override Driver
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-2">Pilih driver pengganti untuk pesanan ini:</p>
        <input type="hidden" id="override-pesanan-id">
        <select class="form-select" id="override-driver-select">
          <option value="">-- Pilih Driver --</option>
        </select>
        <div class="mt-2">
          <textarea class="form-control form-control-sm" id="override-alasan" 
                    rows="2" placeholder="Alasan penggantian..."></textarea>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-warning btn-sm fw-semibold" onclick="konfirmasiOverride()">
          Ganti Driver
        </button>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/dashboard-staf.js') ?>"></script>
<script>
function customInit() {
  // Render beranda saat halaman dimuat
  renderBeranda();
}
</script>
<?= $this->endSection() ?>
