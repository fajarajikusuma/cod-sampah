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
    <a href="<?= base_url('dashboard/admin') ?>">
      <i class="bi bi-speedometer2"></i>
      <span>Dashboard</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showUsersSection(); return false;">
      <i class="bi bi-people"></i>
      <span>Kelola User</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showSystemSettings(); return false;">
      <i class="bi bi-gear"></i>
      <span>Pengaturan Sistem</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showActivityLogs(); return false;">
      <i class="bi bi-clock-history"></i>
      <span>Log Aktivitas</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="#" onclick="showReports(); return false;">
      <i class="bi bi-file-earmark-bar-graph"></i>
      <span>Laporan</span>
    </a>
  </li>
</ul>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-wrapper">
  
  <!-- Dashboard Overview Section -->
  <div id="dashboard-overview">
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="stat-card card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="text-muted small mb-1">Total User</div>
                <div class="h4 mb-0 fw-bold" id="stat-total-users">0</div>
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
                <div class="text-muted small mb-1">User Aktif</div>
                <div class="h4 mb-0 fw-bold" id="stat-active-users">0</div>
              </div>
              <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-person-check"></i>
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
                <div class="text-muted small mb-1">KSM Terdaftar</div>
                <div class="h4 mb-0 fw-bold" id="stat-ksm-count">0</div>
              </div>
              <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-building"></i>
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
                <div class="text-muted small mb-1">Staf & Kabid</div>
                <div class="h4 mb-0 fw-bold" id="stat-staff-count">0</div>
              </div>
              <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-person-badge"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-3">Selamat Datang, Administrator!</h5>
        <p class="text-muted mb-0">Kelola sistem COD Sampah DLH Kota Pekalongan. Gunakan menu di sidebar untuk mengakses fitur-fitur administrasi.</p>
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

  <!-- System Settings Section -->
  <div id="settings-section" style="display: none;">
    <h5 class="mb-3">Pengaturan Sistem</h5>
    <div class="card">
      <div class="card-body">
        <p class="text-muted">Fitur pengaturan sistem akan segera tersedia.</p>
      </div>
    </div>
  </div>

  <!-- Activity Logs Section -->
  <div id="logs-section" style="display: none;">
    <h5 class="mb-3">Log Aktivitas</h5>
    <div class="card">
      <div class="card-body">
        <p class="text-muted">Fitur log aktivitas akan segera tersedia.</p>
      </div>
    </div>
  </div>

  <!-- Reports Section -->
  <div id="reports-section" style="display: none;">
    <h5 class="mb-3">Laporan</h5>
    <div class="card">
      <div class="card-body">
        <p class="text-muted">Fitur laporan akan segera tersedia.</p>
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
<script>
let currentSection = 'dashboard';
let users = [];

function customInit() {
  loadDashboardStats();
}

// Navigation functions
function showUsersSection() {
  hideAllSections();
  document.getElementById('users-section').style.display = 'block';
  currentSection = 'users';
  updateActiveMenu(1);
  loadUsers();
}

function showSystemSettings() {
  hideAllSections();
  document.getElementById('settings-section').style.display = 'block';
  currentSection = 'settings';
  updateActiveMenu(2);
}

function showActivityLogs() {
  hideAllSections();
  document.getElementById('logs-section').style.display = 'block';
  currentSection = 'logs';
  updateActiveMenu(3);
}

function showReports() {
  hideAllSections();
  document.getElementById('reports-section').style.display = 'block';
  currentSection = 'reports';
  updateActiveMenu(4);
}

function hideAllSections() {
  document.getElementById('dashboard-overview').style.display = 'none';
  document.getElementById('users-section').style.display = 'none';
  document.getElementById('settings-section').style.display = 'none';
  document.getElementById('logs-section').style.display = 'none';
  document.getElementById('reports-section').style.display = 'none';
}

function updateActiveMenu(index) {
  const menuItems = document.querySelectorAll('.menu-item');
  menuItems.forEach((item, i) => {
    item.classList.toggle('active', i === index);
  });
}

// Load dashboard statistics
function loadDashboardStats() {
  fetch('<?= base_url('api/admin/users') ?>')
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const users = data.data;
        const activeUsers = users.filter(u => u.status_aktif == 1).length;
        const ksmCount = users.filter(u => u.role === 'ksm').length;
        const staffCount = users.filter(u => u.role === 'staf' || u.role === 'kabid').length;

        document.getElementById('stat-total-users').textContent = users.length;
        document.getElementById('stat-active-users').textContent = activeUsers;
        document.getElementById('stat-ksm-count').textContent = ksmCount;
        document.getElementById('stat-staff-count').textContent = staffCount;
      }
    })
    .catch(err => console.error('Error loading stats:', err));
}

// Load users
function loadUsers() {
  fetch('<?= base_url('api/admin/users') ?>')
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        users = data.data;
        renderUsersTable(users);
      }
    })
    .catch(err => {
      console.error('Error loading users:', err);
      showToast('error', 'Gagal memuat data user');
    });
}

// Render users table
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

// Show add user modal
function showAddUserModal() {
  document.getElementById('userModalTitle').textContent = 'Tambah User';
  document.getElementById('userForm').reset();
  document.getElementById('userId').value = '';
  document.getElementById('password').required = true;
  document.getElementById('password-required').style.display = 'inline';
  document.getElementById('password-hint').style.display = 'none';
  
  // Clear errors
  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  
  new bootstrap.Modal(document.getElementById('userModal')).show();
}

// Edit user
function editUser(id) {
  fetch(`<?= base_url('api/admin/users') ?>/${id}`)
    .then(res => res.json())
    .then(data => {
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
        
        // Clear errors
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        new bootstrap.Modal(document.getElementById('userModal')).show();
      }
    })
    .catch(err => {
      console.error('Error loading user:', err);
      showToast('error', 'Gagal memuat data user');
    });
}

// Save user
function saveUser() {
  const userId = document.getElementById('userId').value;
  const formData = new FormData();
  
  formData.append('username', document.getElementById('username').value);
  formData.append('password', document.getElementById('password').value);
  formData.append('nama_lengkap', document.getElementById('nama_lengkap').value);
  formData.append('email', document.getElementById('email').value);
  formData.append('role', document.getElementById('role').value);
  formData.append('status_aktif', document.getElementById('status_aktif').checked ? 1 : 0);

  const url = userId 
    ? `<?= base_url('api/admin/users') ?>/${userId}` 
    : '<?= base_url('api/admin/users') ?>';
  
  const method = userId ? 'PUT' : 'POST';

  // Clear previous errors
  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

  fetch(url, {
    method: method,
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      showToast('success', data.message);
      bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
      loadUsers();
      loadDashboardStats();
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
      showToast('error', data.message || 'Gagal menyimpan user');
    }
  })
  .catch(err => {
    console.error('Error saving user:', err);
    showToast('error', 'Terjadi kesalahan saat menyimpan user');
  });
}

// Confirm delete user
function confirmDeleteUser(id, username) {
  if (confirm(`Apakah Anda yakin ingin menghapus user "${username}"?`)) {
    deleteUser(id);
  }
}

// Delete user
function deleteUser(id) {
  fetch(`<?= base_url('api/admin/users') ?>/${id}`, {
    method: 'DELETE'
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      showToast('success', data.message);
      loadUsers();
      loadDashboardStats();
    } else {
      showToast('error', data.message || 'Gagal menghapus user');
    }
  })
  .catch(err => {
    console.error('Error deleting user:', err);
    showToast('error', 'Terjadi kesalahan saat menghapus user');
  });
}

// Show toast notification
function showToast(type, message) {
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

  document.getElementById('toast-container').appendChild(toast);
  const bsToast = new bootstrap.Toast(toast);
  bsToast.show();

  toast.addEventListener('hidden.bs.toast', () => {
    toast.remove();
  });
}
</script>
<?= $this->endSection() ?>
