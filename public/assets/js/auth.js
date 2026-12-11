// ============================================================
// AUTH.JS - Login & Session Management
// ============================================================

// Simpan session di localStorage
function saveSession(user) {
  localStorage.setItem('dlh_user', JSON.stringify(user));
}

function getSession() {
  const raw = localStorage.getItem('dlh_user');
  return raw ? JSON.parse(raw) : null;
}

function clearSession() {
  localStorage.removeItem('dlh_user');
}

// Redirect berdasarkan role
function redirectByRole(role) {
  if (role === 'ksm')   window.location.href = 'dashboard-ksm.html';
  if (role === 'staf')  window.location.href = 'dashboard-staf.html';
  if (role === 'kabid') window.location.href = 'dashboard-kabid.html';
}

// Guard: panggil di setiap dashboard page
function requireAuth(expectedRole) {
  const user = getSession();
  if (!user) {
    window.location.href = 'index.html';
    return null;
  }
  if (expectedRole && user.role !== expectedRole) {
    window.location.href = 'index.html';
    return null;
  }
  return user;
}

// Logout
function logout() {
  clearSession();
  window.location.href = 'index.html';
}

// Isi info user di topbar
function renderUserTopbar(user) {
  const nameEl = document.getElementById('topbar-user-name');
  const roleEl = document.getElementById('topbar-user-role');
  const avatarEl = document.getElementById('topbar-user-avatar');
  if (nameEl) nameEl.textContent = user.nama_lengkap;
  if (roleEl) {
    const roleLabel = { ksm: 'Anggota KSM', staf: 'Staf Operator', kabid: 'Kepala Bidang' };
    roleEl.textContent = roleLabel[user.role] || user.role;
  }
  if (avatarEl) {
    avatarEl.textContent = user.nama_lengkap.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
  }
  // Sidebar user info
  const sideNameEl = document.getElementById('sidebar-user-name');
  const sideRoleEl = document.getElementById('sidebar-user-role');
  if (sideNameEl) sideNameEl.textContent = user.nama_lengkap;
  if (sideRoleEl) {
    const roleLabel = { ksm: 'Anggota KSM', staf: 'Staf Operator', kabid: 'Kepala Bidang' };
    sideRoleEl.textContent = roleLabel[user.role] || user.role;
  }
}

// Sidebar toggle (mobile)
function initSidebarToggle() {
  const toggle = document.getElementById('sidebar-toggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebar-overlay');

  if (toggle && sidebar) {
    toggle.addEventListener('click', () => {
      sidebar.classList.toggle('show');
      overlay.classList.toggle('show');
    });
  }
  if (overlay) {
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('show');
      overlay.classList.remove('show');
    });
  }
}

// Toast notification
function showToast(message, type = 'success') {
  const container = document.getElementById('toast-container') || createToastContainer();
  const id = 'toast-' + Date.now();
  const icons = { success: 'bi-check-circle-fill', danger: 'bi-x-circle-fill', warning: 'bi-exclamation-triangle-fill', info: 'bi-info-circle-fill' };
  const icon = icons[type] || icons.info;
  const html = `
    <div id="${id}" class="toast align-items-center text-bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2">
          <i class="bi ${icon}"></i> ${message}
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>`;
  container.insertAdjacentHTML('beforeend', html);
  const el = document.getElementById(id);
  const toast = new bootstrap.Toast(el);
  toast.show();
  el.addEventListener('hidden.bs.toast', () => el.remove());
}

function createToastContainer() {
  const div = document.createElement('div');
  div.id = 'toast-container';
  div.className = 'toast-container';
  document.body.appendChild(div);
  return div;
}

// Active nav link berdasarkan URL
function highlightActiveNav() {
  const current = window.location.pathname.split('/').pop();
  document.querySelectorAll('#sidebar .nav-link').forEach(link => {
    if (link.getAttribute('href') === current) {
      link.classList.add('active');
    }
  });
}
