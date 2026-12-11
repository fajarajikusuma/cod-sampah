<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('css') ?>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
<ul class="nav flex-column pt-2 flex-grow-1">
  <li class="nav-section-title">Dashboard Eksekutif</li>
  <li class="nav-item">
    <a class="nav-link active" href="#" onclick="showSection('beranda');return false">
      <i class="bi bi-speedometer2"></i> Executive Summary
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('laporan');return false">
      <i class="bi bi-table"></i> Rekapitulasi Laporan
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#" onclick="showSection('analitik');return false">
      <i class="bi bi-graph-up-arrow"></i> Analitik & Tren
    </a>
  </li>
</ul>
<?= $this->endSection() ?>

<?= $this->section('topbar_right') ?>
<!-- Filter Bulan/Tahun -->
<select class="form-select form-select-sm d-none d-md-block" id="filter-bulan" 
        style="width:auto" onchange="onFilterChange()">
  <option value="10">Oktober</option>
  <option value="11" selected>November</option>
</select>
<select class="form-select form-select-sm d-none d-md-block" id="filter-tahun" 
        style="width:auto" onchange="onFilterChange()">
  <option value="2026" selected>2026</option>
</select>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- EXECUTIVE SUMMARY -->
<div id="section-beranda" class="content-area">
  <!-- KPI Cards -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="kpi-card card p-3">
        <div class="d-flex align-items-center gap-3 mb-2">
          <div class="kpi-icon" style="background:linear-gradient(135deg,#2e7d32,#4caf50)">
            <i class="bi bi-currency-dollar text-white"></i>
          </div>
          <div>
            <div class="kpi-value text-success" id="kpi-pendapatan">Rp 0</div>
            <div class="text-muted small">Total Retribusi COD</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-1 small">
          <span class="text-success stat-change" id="kpi-pendapatan-change">
            <i class="bi bi-arrow-up-short"></i>+12%
          </span>
          <span class="text-muted">vs bulan lalu</span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="kpi-card card p-3">
        <div class="d-flex align-items-center gap-3 mb-2">
          <div class="kpi-icon" style="background:linear-gradient(135deg,#1565c0,#42a5f5)">
            <i class="bi bi-truck text-white"></i>
          </div>
          <div>
            <div class="kpi-value text-primary" id="kpi-ritase">0</div>
            <div class="text-muted small">Ritase Selesai</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-1 small">
          <span class="text-primary stat-change" id="kpi-ritase-change">
            <i class="bi bi-arrow-up-short"></i>+3
          </span>
          <span class="text-muted">vs bulan lalu</span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="kpi-card card p-3">
        <div class="d-flex align-items-center gap-3 mb-2">
          <div class="kpi-icon" style="background:linear-gradient(135deg,#e65100,#ffb74d)">
            <i class="bi bi-layers-fill text-white"></i>
          </div>
          <div>
            <div class="kpi-value text-warning" id="kpi-volume">0 m³</div>
            <div class="text-muted small">Volume Sampah</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-1 small">
          <span class="text-warning stat-change" id="kpi-volume-change">
            <i class="bi bi-arrow-up-short"></i>+8%
          </span>
          <span class="text-muted">vs bulan lalu</span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="kpi-card card p-3">
        <div class="d-flex align-items-center gap-3 mb-2">
          <div class="kpi-icon" style="background:linear-gradient(135deg,#6a1b9a,#ba68c8)">
            <i class="bi bi-clock-history text-white"></i>
          </div>
          <div>
            <div class="kpi-value" style="color:#6a1b9a" id="kpi-sla">0%</div>
            <div class="text-muted small">SLA Ketepatan Waktu</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-1 small">
          <span style="color:#6a1b9a" class="stat-change">
            <i class="bi bi-arrow-up-short"></i>+2%
          </span>
          <span class="text-muted">vs bulan lalu</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts Row -->
  <div class="row g-3 mb-4">
    <!-- Line Chart: Tren Harian -->
    <div class="col-12 col-lg-8">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-graph-up me-2 text-success"></i>Tren Pemesanan Harian</span>
        </div>
        <div class="p-3 chart-container" style="min-height:260px">
          <canvas id="chart-tren" style="max-height:240px"></canvas>
        </div>
      </div>
    </div>
    <!-- Donut Chart: Sebaran Kecamatan -->
    <div class="col-12 col-lg-4">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-pie-chart me-2 text-success"></i>Sebaran Kecamatan</span>
        </div>
        <div class="p-3 chart-container d-flex align-items-center justify-content-center" style="min-height:260px">
          <canvas id="chart-kecamatan" style="max-height:220px;max-width:220px"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Bar Chart: Top KSM -->
  <div class="row g-3">
    <div class="col-12 col-lg-7">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-bar-chart me-2 text-success"></i>5 KSM Volume Tertinggi</span>
        </div>
        <div class="p-3 chart-container" style="min-height:260px">
          <canvas id="chart-top-ksm" style="max-height:230px"></canvas>
        </div>
      </div>
    </div>
    <!-- Ringkasan Status -->
    <div class="col-12 col-lg-5">
      <div class="content-card h-100">
        <div class="card-header">
          <span><i class="bi bi-clipboard-data me-2 text-success"></i>Ringkasan Status</span>
        </div>
        <div class="card-body p-3">
          <div id="ringkasan-status-list"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- LAPORAN SECTION -->
<div id="section-laporan" class="content-area d-none">
  <div class="content-card">
    <div class="card-header">
      <span><i class="bi bi-table me-2 text-success"></i>Rekapitulasi Laporan COD</span>
      <div class="d-flex gap-2 flex-wrap">
        <select class="form-select form-select-sm" id="lap-filter-bulan" 
                style="width:auto" onchange="renderLaporan()">
          <option value="">Semua Bulan</option>
          <option value="10">Oktober 2026</option>
          <option value="11" selected>November 2026</option>
        </select>
        <select class="form-select form-select-sm" id="lap-filter-kecamatan" 
                style="width:auto" onchange="renderLaporan()">
          <option value="">Semua Kecamatan</option>
          <option>Pekalongan Barat</option>
          <option>Pekalongan Timur</option>
          <option>Pekalongan Utara</option>
          <option>Pekalongan Selatan</option>
        </select>
        <select class="form-select form-select-sm" id="lap-filter-status" 
                style="width:auto" onchange="renderLaporan()">
          <option value="">Semua Status Bayar</option>
          <option value="pending">Pending</option>
          <option value="disetor">Disetor</option>
          <option value="lunas">Lunas</option>
        </select>
        <button class="btn btn-sm btn-outline-danger" onclick="exportPDF()">
          <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </button>
        <button class="btn btn-sm btn-outline-success" onclick="exportExcel()">
          <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </button>
      </div>
    </div>

    <!-- Summary row -->
    <div class="p-3 border-bottom">
      <div class="row g-2 text-center" id="laporan-summary"></div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>#</th><th>Tgl Layanan</th><th>Nama KSM</th><th>Kecamatan</th>
            <th>Driver</th><th>No. Polisi</th><th>Jenis Sampah</th><th>Volume (m³)</th>
            <th>Retribusi</th><th>Status Jemput</th><th>Status Setoran</th>
          </tr>
        </thead>
        <tbody id="tabel-laporan-body"></tbody>
        <tfoot id="tabel-laporan-foot" class="table-light fw-bold"></tfoot>
      </table>
    </div>
  </div>
</div>

<!-- ANALITIK -->
<div id="section-analitik" class="content-area d-none">
  <div class="row g-3">
    <div class="col-12">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-graph-up-arrow me-2 text-success"></i>Tren Pendapatan Retribusi (2026)</span>
        </div>
        <div class="p-3 chart-container" style="min-height:280px">
          <canvas id="chart-pendapatan-tahunan" style="max-height:260px"></canvas>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-people me-2 text-success"></i>Ritase per KSM (Seluruh Data)</span>
        </div>
        <div class="p-3 chart-container" style="min-height:250px">
          <canvas id="chart-ritase-ksm" style="max-height:230px"></canvas>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6">
      <div class="content-card">
        <div class="card-header">
          <span><i class="bi bi-bar-chart-steps me-2 text-success"></i>Volume per Jenis Armada</span>
        </div>
        <div class="p-3 chart-container" style="min-height:250px">
          <canvas id="chart-armada-volume" style="max-height:230px"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<!-- No modals for Kabid Dashboard -->
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/dashboard-kabid.js') ?>"></script>
<script>
function customInit() {
  // Render beranda saat halaman dimuat
  renderBeranda();
}
</script>
<?= $this->endSection() ?>
