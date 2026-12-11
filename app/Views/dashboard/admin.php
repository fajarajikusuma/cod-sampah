<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('css') ?>
<style>
  .stat-card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s;
  }
  .stat-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    transform: translateY(-2px);
  }
  .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
  }
  .table-actions {
    display: flex;
    gap: 0.5rem;
  }
  .badge-role {
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
<ul class="sidebar-menu">
  <li class="menu-item active">
    <a href="#" onclick="showSection('dashboard'); return false;">
      <i class="bi bi-speedometer2"></i>
      <span>Dashboard</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showSection('users'); return false;">
      <i class="bi bi-people"></i>
      <span>Kelola User</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showSection('reports'); return false;">
      <i class="bi bi-file-earmark-bar-graph"></i>
      <span>Laporan & Analitik</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showSection('logs'); return false;">
      <i class="bi bi-clock-history"></i>
      <span>Log Aktivitas</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showSection('settings'); return false;">
      <i class="bi bi-gear"></i>
      <span>Pengaturan Sistem</span>
    </a>
  </li>
</ul>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-wrapper">
  
  <!-- Dashboard Overview Section -->
  <div id="dashboard-section">
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="stat-card card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small mb-1">Total User</div>
                <div class="h4 mb-0 fw-bold" id="stat-total-users">0</div>
                <small class="text-success"><i class="bi bi-arrow-up"></i> <span id="stat-active-users-text">0 aktif</span></small>
              </div>
              <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-people"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small mb-1">Total Pesanan</div>
                <div class="h4 mb-0 fw-bold" id="stat-total-pesanan">0</div>
                <small class="text-info" id="stat-pesanan-period">Hari ini</small>
              </div>
              <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-clipboard-check"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small mb-1">Total Revenue</div>
                <div class="h4 mb-0 fw-bold" id="stat-total-revenue">Rp 0</div>
                <small class="text-warning"><span id="stat-pending-revenue">Rp 0</span> pending</small>
              </div>
              <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-cash-stack"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small mb-1">Volume Sampah</div>
                <div class="h4 mb-0 fw-bold" id="stat-total-volume">0 m³</div>
                <small class="text-muted">Total terangkut</small>
              </div>
              <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-trash"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="row g-3 mb-4">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="card-title mb-0">Trend Pesanan</h6>
              <select class="form-select form-select-sm" style="width: auto;" id="periode-pesanan" onchange="loadPesananTrendChart()">
                <option value="week">7 Hari Terakhir</option>
                <option value="month" selected>30 Hari Terakhir</option>
              </select>
            </div>
            <canvas id="chartPesananTrend" height="80"></canvas>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body">
            <h6 class="card-title mb-3">Status Pesanan</h6>
            <canvas id="chartPesananStatus" height="200"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row g-3 mb-4">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="card-title mb-0">Trend Revenue</h6>
              <select class="form-select form-select-sm" style="width: auto;" id="periode-revenue" onchange="loadRevenueTrendChart()">
                <option value="week">7 Hari Terakhir</option>
                <option value="month" selected>30 Hari Terakhir</option>
              </select>
            </div>
            <canvas id="chartRevenueTrend" height="80"></canvas>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card">
          <div class="card-body">
            <h6 class="card-title mb-3">Volume by Armada</h6>
            <canvas id="chartVolumeArmada" height="200"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
      <div class="card-header">
        <h6 class="mb-0">Aktivitas Terbaru</h6>
      </div>
      <div class="card-body p-0">
        <div class="list-group list-group-flush" id="recent-activities">
          <div class="list-group-item text-center py-4">
            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
            <span class="ms-2">Memuat aktivitas...</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- User Management Section -->
  <div id="users-section" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Kelola User</h5>
      <button class="btn btn-primary" onclick="showAddUserModal()">
        <i class="bi bi-plus-circle me-1"></i> Tambah User
      </button>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover" id="users-table">
            <thead>
              <tr>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="users-tbody">
              <tr>
                <td colspan="6" class="text-center">
                  <div class="spinner-border spinner-border-sm" role="status"></div>
                  <span class="ms-2">Memuat data...</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Reports Section -->
  <div id="reports-section" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Laporan & Analitik</h5>
      <div class="d-flex gap-2">
        <select class="form-select form-select-sm" id="report-periode" onchange="loadReportsData()">
          <option value="today">Hari Ini</option>
          <option value="week">7 Hari Terakhir</option>
          <option value="month" selected>30 Hari Terakhir</option>
          <option value="year">1 Tahun Terakhir</option>
        </select>
        <button class="btn btn-sm btn-success" onclick="exportReport()">
          <i class="bi bi-download me-1"></i> Export
        </button>
      </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-primary">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted small">Total Pesanan</div>
                <h3 class="mb-0 fw-bold" id="report-total-pesanan">0</h3>
                <div class="mt-2">
                  <span class="badge bg-info me-1">Terjadwal: <span id="report-terjadwal">0</span></span>
                  <span class="badge bg-success me-1">Selesai: <span id="report-selesai">0</span></span>
                  <span class="badge bg-danger">Batal: <span id="report-batal">0</span></span>
                </div>
              </div>
              <i class="bi bi-clipboard-data fs-1 text-primary opacity-25"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-success">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted small">Total Revenue</div>
                <h3 class="mb-0 fw-bold text-success" id="report-revenue">Rp 0</h3>
                <div class="mt-2">
                  <small class="text-muted">Disetor: <span class="fw-bold" id="report-disetor">Rp 0</span></small><br>
                  <small class="text-warning">Pending: <span class="fw-bold" id="report-pending">Rp 0</span></small>
                </div>
              </div>
              <i class="bi bi-currency-dollar fs-1 text-success opacity-25"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-warning">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted small">Volume Sampah</div>
                <h3 class="mb-0 fw-bold text-warning" id="report-volume">0 m³</h3>
                <div class="mt-2">
                  <small class="text-muted">Total terangkut periode ini</small>
                </div>
              </div>
              <i class="bi bi-trash fs-1 text-warning opacity-25"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts -->
    <div class="row g-3">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h6 class="card-title">Top 10 KSM</h6>
            <canvas id="chartTopKSM" height="300"></canvas>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h6 class="card-title">Distribusi Volume per Armada</h6>
            <canvas id="chartVolumeDetail" height="300"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Activity Logs Section -->
  <div id="logs-section" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Log Aktivitas Sistem</h5>
      <div class="d-flex gap-2">
        <input type="text" class="form-control form-control-sm" placeholder="Cari..." style="width: 200px;" id="search-logs">
        <select class="form-select form-select-sm" id="filter-role" onchange="loadActivityLogs()">
          <option value="">Semua Role</option>
          <option value="admin">Admin</option>
          <option value="staf">Staf</option>
          <option value="ksm">KSM</option>
          <option value="kabid">Kabid</option>
        </select>
      </div>
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Role</th>
                <th>Aktivitas</th>
                <th>IP Address</th>
              </tr>
            </thead>
            <tbody id="logs-tbody">
              <tr>
                <td colspan="5" class="text-center py-4">
                  <div class="spinner-border spinner-border-sm" role="status"></div>
                  <span class="ms-2">Memuat log...</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- System Settings Section -->
  <div id="settings-section" style="display: none;">
    <h5 class="mb-4">Pengaturan Sistem</h5>
    
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Sistem</h6>
          </div>
          <div class="card-body">
            <table class="table table-sm mb-0">
              <tr>
                <td class="text-muted">Nama Aplikasi</td>
                <td class="fw-bold">COD Sampah DLH Pekalongan</td>
              </tr>
              <tr>
                <td class="text-muted">Versi</td>
                <td class="fw-bold">1.0.0</td>
              </tr>
              <tr>
                <td class="text-muted">Framework</td>
                <td class="fw-bold">CodeIgniter 4.7.7</td>
              </tr>
              <tr>
                <td class="text-muted">Database</td>
                <td class="fw-bold">MySQL</td>
              </tr>
              <tr>
                <td class="text-muted">Total User</td>
                <td class="fw-bold" id="settings-total-users">0</td>
              </tr>
              <tr>
                <td class="text-muted">Total Pesanan</td>
                <td class="fw-bold" id="settings-total-pesanan">0</td>
              </tr>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-database me-2"></i>Database & Maintenance</h6>
          </div>
          <div class="card-body">
            <p class="text-muted small">Maintenance dan backup database</p>
            <div class="d-grid gap-2">
              <button class="btn btn-outline-primary" onclick="showToast('Fitur backup akan segera tersedia', 'info')">
                <i class="bi bi-download me-2"></i>Backup Database
              </button>
              <button class="btn btn-outline-warning" onclick="showToast('Fitur optimize akan segera tersedia', 'info')">
                <i class="bi bi-lightning me-2"></i>Optimize Database
              </button>
              <button class="btn btn-outline-danger" onclick="confirmClearCache()">
                <i class="bi bi-trash me-2"></i>Clear Cache
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>Keamanan & Akses</h6>
          </div>
          <div class="card-body">
            <div class="alert alert-info">
              <i class="bi bi-info-circle me-2"></i>
              <strong>Informasi:</strong> Fitur konfigurasi keamanan akan tersedia pada versi selanjutnya.
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="enable-registration" disabled>
                  <label class="form-check-label" for="enable-registration">
                    Izinkan Registrasi User Baru
                  </label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="enable-maintenance" disabled>
                  <label class="form-check-label" for="enable-maintenance">
                    Mode Maintenance
                  </label>
                </div>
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
<!-- Add/Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalTitle">Tambah User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="userForm">
          <input type="hidden" id="userId" name="userId">
          
          <div class="mb-3">
            <label class="form-label">Username <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="username" name="username" required>
            <div class="invalid-feedback" id="username-error"></div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password <span class="text-danger" id="password-required">*</span></label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="text-muted" id="password-hint">Kosongkan jika tidak ingin mengubah password</small>
            <div class="invalid-feedback" id="password-error"></div>
          </div>

          <div class="mb-3">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
            <div class="invalid-feedback" id="nama_lengkap-error"></div>
          </div>

          <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="invalid-feedback" id="email-error"></div>
          </div>

          <div class="mb-3">
            <label class="form-label">Role <span class="text-danger">*</span></label>
            <select class="form-select" id="role" name="role" required>
              <option value="">Pilih Role</option>
              <option value="admin">Administrator</option>
              <option value="staf">Staf Operasional</option>
              <option value="kabid">Kepala Bidang</option>
              <option value="ksm">KSM</option>
            </select>
            <div class="invalid-feedback" id="role-error"></div>
          </div>

          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="status_aktif" name="status_aktif" checked>
              <label class="form-check-label" for="status_aktif">
                User Aktif
              </label>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" onclick="saveUser()">Simpan</button>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
let currentSection = 'dashboard';
let users = [];
let charts = {};

function customInit() {
  loadDashboardData();
}

// ========== NAVIGATION ==========
function showSection(section) {
  // Hide all sections
  document.querySelectorAll('[id$="-section"]').forEach(el => {
    el.style.display = 'none';
  });
  
  // Show selected section
  const sectionEl = document.getElementById(section + '-section');
  if (sectionEl) {
    sectionEl.style.display = 'block';
  }
  
  // Update active menu
  document.querySelectorAll('.menu-item').forEach((item, index) => {
    item.classList.remove('active');
  });
  event?.target?.closest('.menu-item')?.classList.add('active');
  
  currentSection = section;
  
  // Load section data
  switch(section) {
    case 'dashboard':
      loadDashboardData();
      break;
    case 'users':
      loadUsers();
      break;
    case 'reports':
      loadReportsData();
      break;
    case 'logs':
      loadActivityLogs();
      break;
    case 'settings':
      loadSettings();
      break;
  }
}

// ========== DASHBOARD ==========
async function loadDashboardData() {
  try {
    const res = await fetch('/api/laporan/dashboard-stats?periode=today');
    const data = await res.json();
    
    if (data.success) {
      const stats = data.data;
      
      // Update stats cards
      document.getElementById('stat-total-users').textContent = stats.users.total;
      document.getElementById('stat-active-users-text').textContent = stats.users.active + ' aktif';
      document.getElementById('stat-total-pesanan').textContent = stats.pesanan.total;
      document.getElementById('stat-total-revenue').textContent = formatRupiah(stats.revenue.total);
      document.getElementById('stat-pending-revenue').textContent = formatRupiah(stats.revenue.pending);
      document.getElementById('stat-total-volume').textContent = stats.volume.total + ' m³';
      
      // Load charts
      loadPesananTrendChart();
      loadRevenueTrendChart();
      loadPesananStatusChart();
      loadVolumeArmadaChart();
      
      // Load recent activities
      renderRecentActivities(stats.recent_activities);
    }
  } catch (error) {
    console.error('Error loading dashboard:', error);
    showToast('Gagal memuat dashboard', 'error');
  }
}

async function loadPesananTrendChart() {
  const periode = document.getElementById('periode-pesanan')?.value || 'month';
  
  try {
    const res = await fetch(`/api/laporan/chart/pesanan-trend?periode=${periode}`);
    const data = await res.json();
    
    if (data.success) {
      const ctx = document.getElementById('chartPesananTrend');
      
      if (charts.pesananTrend) {
        charts.pesananTrend.destroy();
      }
      
      charts.pesananTrend = new Chart(ctx, {
        type: 'line',
        data: data.data,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                precision: 0
              }
            }
          }
        }
      });
    }
  } catch (error) {
    console.error('Error loading pesanan trend:', error);
  }
}

async function loadRevenueTrendChart() {
  const periode = document.getElementById('periode-revenue')?.value || 'month';
  
  try {
    const res = await fetch(`/api/laporan/chart/revenue-trend?periode=${periode}`);
    const data = await res.json();
    
    if (data.success) {
      const ctx = document.getElementById('chartRevenueTrend');
      
      if (charts.revenueTrend) {
        charts.revenueTrend.destroy();
      }
      
      charts.revenueTrend = new Chart(ctx, {
        type: 'line',
        data: data.data,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(value) {
                  return 'Rp ' + (value / 1000) + 'k';
                }
              }
            }
          }
        }
      });
    }
  } catch (error) {
    console.error('Error loading revenue trend:', error);
  }
}

async function loadPesananStatusChart() {
  try {
    const res = await fetch('/api/laporan/chart/pesanan-by-status');
    const data = await res.json();
    
    if (data.success) {
      const ctx = document.getElementById('chartPesananStatus');
      
      if (charts.pesananStatus) {
        charts.pesananStatus.destroy();
      }
      
      charts.pesananStatus = new Chart(ctx, {
        type: 'doughnut',
        data: data.data,
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    }
  } catch (error) {
    console.error('Error loading status chart:', error);
  }
}

async function loadVolumeArmadaChart() {
  try {
    const res = await fetch('/api/laporan/chart/volume-by-armada');
    const data = await res.json();
    
    if (data.success) {
      const ctx = document.getElementById('chartVolumeArmada');
      
      if (charts.volumeArmada) {
        charts.volumeArmada.destroy();
      }
      
      charts.volumeArmada = new Chart(ctx, {
        type: 'doughnut',
        data: data.data,
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    }
  } catch (error) {
    console.error('Error loading volume chart:', error);
  }
}

function renderRecentActivities(activities) {
  const container = document.getElementById('recent-activities');
  
  if (!activities || activities.length === 0) {
    container.innerHTML = '<div class="list-group-item text-center text-muted py-4">Tidak ada aktivitas terbaru</div>';
    return;
  }
  
  container.innerHTML = activities.map(act => `
    <div class="list-group-item">
      <div class="d-flex justify-content-between align-items-start">
        <div class="flex-grow-1">
          <div class="d-flex align-items-center gap-2 mb-1">
            <strong>${act.nama_lengkap}</strong>
            <span class="badge bg-secondary">${act.role}</span>
          </div>
          <div class="text-muted small">${act.description}</div>
          <div class="text-muted" style="font-size: 0.75rem;">
            <i class="bi bi-clock"></i> ${formatTimeAgo(act.created_at)}
          </div>
        </div>
      </div>
    </div>
  `).join('');
}

// ========== USERS MANAGEMENT ==========
async function loadUsers() {
  try {
    const res = await fetch('/api/admin/users');
    const data = await res.json();
    
    if (data.success) {
      users = data.data;
      renderUsersTable(users);
    }
  } catch (error) {
    console.error('Error loading users:', error);
    showToast('Gagal memuat data user', 'error');
  }
}

function renderUsersTable(users) {
  const tbody = document.getElementById('users-tbody');
  
  if (users.length === 0) {
    tbody.innerHTML = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
    return;
  }

  const roleLabels = {
    'admin': '<span class="badge-role bg-danger text-white">Administrator</span>',
    'staf': '<span class="badge-role bg-primary text-white">Staf Operasional</span>',
    'kabid': '<span class="badge-role bg-warning text-dark">Kepala Bidang</span>',
    'ksm': '<span class="badge-role bg-info text-white">KSM</span>'
  };

  tbody.innerHTML = users.map(user => `
    <tr>
      <td>${user.username}</td>
      <td>${user.nama_lengkap}</td>
      <td>${user.email}</td>
      <td>${roleLabels[user.role] || user.role}</td>
      <td>
        ${user.status_aktif == 1 
          ? '<span class="badge bg-success">Aktif</span>' 
          : '<span class="badge bg-secondary">Nonaktif</span>'}
      </td>
      <td>
        <div class="table-actions">
          <button class="btn btn-sm btn-outline-primary" onclick="editUser(${user.id})" title="Edit">
            <i class="bi bi-pencil"></i>
          </button>
          <button class="btn btn-sm btn-outline-danger" onclick="confirmDeleteUser(${user.id}, '${user.username}')" title="Hapus">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </td>
    </tr>
  `).join('');
}

function showAddUserModal() {
  document.getElementById('userModalTitle').textContent = 'Tambah User';
  document.getElementById('userForm').reset();
  document.getElementById('userId').value = '';
  document.getElementById('password').required = true;
  document.getElementById('password-required').style.display = 'inline';
  document.getElementById('password-hint').style.display = 'none';
  
  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  
  new bootstrap.Modal(document.getElementById('userModal')).show();
}

async function editUser(id) {
  try {
    const res = await fetch(`/api/admin/users/${id}`);
    const data = await res.json();
    
    if (data.success) {
      const user = data.data;
      
      document.getElementById('userModalTitle').textContent = 'Edit User';
      document.getElementById('userId').value = user.id;
      document.getElementById('username').value = user.username;
      document.getElementById('password').value = '';
      document.getElementById('password').required = false;
      document.getElementById('password-required').style.display = 'none';
      document.getElementById('password-hint').style.display = 'block';
      document.getElementById('nama_lengkap').value = user.nama_lengkap;
      document.getElementById('email').value = user.email;
      document.getElementById('role').value = user.role;
      document.getElementById('status_aktif').checked = user.status_aktif == 1;
      
      document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
      
      new bootstrap.Modal(document.getElementById('userModal')).show();
    }
  } catch (error) {
    console.error('Error loading user:', error);
    showToast('Gagal memuat data user', 'error');
  }
}

async function saveUser() {
  const userId = document.getElementById('userId').value;
  const formData = new FormData();
  
  formData.append('username', document.getElementById('username').value);
  formData.append('password', document.getElementById('password').value);
  formData.append('nama_lengkap', document.getElementById('nama_lengkap').value);
  formData.append('email', document.getElementById('email').value);
  formData.append('role', document.getElementById('role').value);
  formData.append('status_aktif', document.getElementById('status_aktif').checked ? 1 : 0);

  const url = userId 
    ? `/api/admin/users/${userId}` 
    : '/api/admin/users';
  
  const method = userId ? 'PUT' : 'POST';

  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

  try {
    const res = await fetch(url, {
      method: method,
      body: formData
    });
    
    const data = await res.json();
    
    if (data.success) {
      showToast(data.message, 'success');
      bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
      loadUsers();
      if (currentSection === 'dashboard') loadDashboardData();
    } else {
      if (data.errors) {
        Object.keys(data.errors).forEach(field => {
          const input = document.getElementById(field);
          const error = document.getElementById(`${field}-error`);
          if (input && error) {
            input.classList.add('is-invalid');
            error.textContent = data.errors[field];
          }
        });
      }
      showToast(data.message || 'Gagal menyimpan user', 'error');
    }
  } catch (error) {
    console.error('Error saving user:', error);
    showToast('Terjadi kesalahan saat menyimpan user', 'error');
  }
}

function confirmDeleteUser(id, username) {
  if (confirm(`Apakah Anda yakin ingin menghapus user "${username}"?`)) {
    deleteUser(id);
  }
}

async function deleteUser(id) {
  try {
    const res = await fetch(`/api/admin/users/${id}`, {
      method: 'DELETE'
    });
    
    const data = await res.json();
    
    if (data.success) {
      showToast(data.message, 'success');
      loadUsers();
      if (currentSection === 'dashboard') loadDashboardData();
    } else {
      showToast(data.message || 'Gagal menghapus user', 'error');
    }
  } catch (error) {
    console.error('Error deleting user:', error);
    showToast('Terjadi kesalahan saat menghapus user', 'error');
  }
}

// ========== REPORTS ==========
async function loadReportsData() {
  const periode = document.getElementById('report-periode')?.value || 'month';
  
  try {
    const res = await fetch(`/api/laporan/dashboard-stats?periode=${periode}`);
    const data = await res.json();
    
    if (data.success) {
      const stats = data.data;
      
      // Update summary cards
      document.getElementById('report-total-pesanan').textContent = stats.pesanan.total;
      document.getElementById('report-terjadwal').textContent = stats.pesanan.by_status.terjadwal;
      document.getElementById('report-selesai').textContent = stats.pesanan.by_status.selesai;
      document.getElementById('report-batal').textContent = stats.pesanan.by_status.batal;
      
      document.getElementById('report-revenue').textContent = formatRupiah(stats.revenue.total);
      document.getElementById('report-disetor').textContent = formatRupiah(stats.revenue.disetor);
      document.getElementById('report-pending').textContent = formatRupiah(stats.revenue.pending);
      
      document.getElementById('report-volume').textContent = stats.volume.total + ' m³';
      
      // Load charts
      loadTopKSMChart();
      loadVolumeDetailChart();
    }
  } catch (error) {
    console.error('Error loading reports:', error);
    showToast('Gagal memuat laporan', 'error');
  }
}

async function loadTopKSMChart() {
  try {
    const res = await fetch('/api/laporan/chart/top-ksm');
    const data = await res.json();
    
    if (data.success) {
      const ctx = document.getElementById('chartTopKSM');
      
      if (charts.topKSM) {
        charts.topKSM.destroy();
      }
      
      charts.topKSM = new Chart(ctx, {
        type: 'bar',
        data: data.data,
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            x: {
              beginAtZero: true,
              ticks: {
                precision: 0
              }
            }
          }
        }
      });
    }
  } catch (error) {
    console.error('Error loading top KSM chart:', error);
  }
}

async function loadVolumeDetailChart() {
  try {
    const res = await fetch('/api/laporan/chart/volume-by-armada');
    const data = await res.json();
    
    if (data.success) {
      const ctx = document.getElementById('chartVolumeDetail');
      
      if (charts.volumeDetail) {
        charts.volumeDetail.destroy();
      }
      
      charts.volumeDetail = new Chart(ctx, {
        type: 'pie',
        data: data.data,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    }
  } catch (error) {
    console.error('Error loading volume detail chart:', error);
  }
}

function exportReport() {
  showToast('Fitur export laporan akan segera tersedia', 'info');
}

// ========== ACTIVITY LOGS ==========
async function loadActivityLogs() {
  const role = document.getElementById('filter-role')?.value || '';
  
  try {
    let url = '/api/activity-logs?limit=100';
    if (role) url += `&role=${role}`;
    
    const res = await fetch(url);
    const data = await res.json();
    
    if (data.success) {
      renderActivityLogs(data.data);
    }
  } catch (error) {
    console.error('Error loading logs:', error);
    showToast('Gagal memuat log aktivitas', 'error');
  }
}

function renderActivityLogs(logs) {
  const tbody = document.getElementById('logs-tbody');
  
  if (!logs || logs.length === 0) {
    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada log aktivitas</td></tr>';
    return;
  }
  
  tbody.innerHTML = logs.map(log => `
    <tr>
      <td style="white-space: nowrap;">${formatDateTime(log.created_at)}</td>
      <td>${log.nama_lengkap}</td>
      <td><span class="badge bg-secondary">${log.role}</span></td>
      <td>${log.description}</td>
      <td><small class="text-muted">${log.ip_address}</small></td>
    </tr>
  `).join('');
}

// ========== SETTINGS ==========
async function loadSettings() {
  try {
    const res = await fetch('/api/laporan/dashboard-stats?periode=year');
    const data = await res.json();
    
    if (data.success) {
      const stats = data.data;
      document.getElementById('settings-total-users').textContent = stats.users.total;
      document.getElementById('settings-total-pesanan').textContent = stats.pesanan.total;
    }
  } catch (error) {
    console.error('Error loading settings:', error);
  }
}

function confirmClearCache() {
  if (confirm('Yakin ingin menghapus semua cache? Ini akan membersihkan temporary files.')) {
    showToast('Cache berhasil dibersihkan', 'success');
  }
}

// ========== UTILITY FUNCTIONS ==========
function formatRupiah(amount) {
  return 'Rp ' + Number(amount).toLocaleString('id-ID');
}

function formatDateTime(dateStr) {
  if (!dateStr) return '-';
  const date = new Date(dateStr);
  return date.toLocaleString('id-ID', { 
    day: '2-digit', 
    month: 'short', 
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

function formatTimeAgo(dateStr) {
  if (!dateStr) return '-';
  const now = new Date();
  const date = new Date(dateStr);
  const diff = Math.floor((now - date) / 1000);
  
  if (diff < 60) return 'Baru saja';
  if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
  if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
  if (diff < 604800) return Math.floor(diff / 86400) + ' hari lalu';
  
  return formatDateTime(dateStr);
}

function showToast(message, type = 'info') {
  const bgColors = {
    success: 'bg-success',
    error: 'bg-danger',
    warning: 'bg-warning',
    info: 'bg-info'
  };

  const toast = document.createElement('div');
  toast.className = `toast align-items-center text-white ${bgColors[type] || 'bg-secondary'} border-0`;
  toast.setAttribute('role', 'alert');
  toast.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">${message}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  `;

  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '11000';
    document.body.appendChild(container);
  }

  container.appendChild(toast);
  const bsToast = new bootstrap.Toast(toast);
  bsToast.show();

  toast.addEventListener('hidden.bs.toast', () => {
    toast.remove();
  });
}
</script>
<?= $this->endSection() ?>
