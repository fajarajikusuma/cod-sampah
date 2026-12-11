/**
 * Dashboard Staf Operasional - COD Sampah DLH Pekalongan
 * JavaScript Functions
 */

let pesananData = [];
let driverData = [];
let ksmData = [];
let tarifData = [];
let activityLogs = [];

// ========== INITIALIZATION ==========
function customInit() {
    console.log('Initializing Staf Dashboard...');
    renderBeranda();
}

// ========== NAVIGATION ==========
function showSection(section) {
    // Hide all sections
    document.querySelectorAll('[id^="section-"]').forEach(el => {
        el.classList.add('d-none');
    });
    
    // Show selected section
    document.getElementById('section-' + section)?.classList.remove('d-none');
    
    // Update active menu
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    event.target.closest('.nav-link')?.classList.add('active');
    
    // Load section data
    switch(section) {
        case 'beranda':
            renderBeranda();
            break;
        case 'jadwal':
            renderJadwal();
            break;
        case 'verifikasi':
            renderVerifikasi();
            break;
        case 'master-driver':
            loadMasterDriver();
            break;
        case 'master-ksm':
            loadMasterKSM();
            break;
        case 'master-tarif':
            loadMasterTarif();
            break;
        case 'log':
            loadActivityLogs();
            break;
    }
}

// ========== BERANDA ==========
async function renderBeranda() {
    try {
        // Load statistics
        const statsRes = await fetch('/api/pesanan/statistics');
        const statsData = await statsRes.json();
        
        if (statsData.success) {
            const stats = statsData.data;
            document.getElementById('stat-armada-aktif').textContent = stats.total_hari_ini || 0;
            document.getElementById('stat-penjemputan-hari').textContent = stats.dalam_perjalanan || 0;
            document.getElementById('stat-pending-verif').textContent = stats.pending_verifikasi || 0;
            document.getElementById('stat-cod-hari').textContent = formatRupiah(stats.total_cod || 0);
        }
        
        // Load today's orders
        const today = new Date().toISOString().split('T')[0];
        const pesananRes = await fetch(`/api/pesanan?tanggal=${today}`);
        const pesananData = await pesananRes.json();
        
        if (pesananData.success) {
            renderTableHariIni(pesananData.data);
        }
        
        // Load recent activity logs
        const logsRes = await fetch('/api/activity-logs?limit=10');
        const logsData = await logsRes.json();
        
        if (logsData.success) {
            renderLogTerbaru(logsData.data);
        }
        
    } catch (error) {
        console.error('Error loading beranda:', error);
        showToast('Gagal memuat data beranda', 'error');
    }
}

function renderTableHariIni(data) {
    const tbody = document.getElementById('tabel-hari-ini');
    
    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada penjadwalan hari ini</td></tr>';
        return;
    }
    
    tbody.innerHTML = data.slice(0, 5).map(p => `
        <tr>
            <td><span class="badge bg-secondary">${p.nomor_tiket}</span></td>
            <td>${p.nama_ksm || '-'}</td>
            <td><span class="badge bg-info">${p.slot_waktu}</span></td>
            <td>${p.nama_driver || '<i class="text-muted">Belum assign</i>'}</td>
            <td>${p.estimasi_volume} m³</td>
            <td>${getStatusBadge(p.status_jemput)}</td>
            <td>${getStatusBayarBadge(p.status_pembayaran)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="detailPesanan(${p.id})" title="Detail">
                    <i class="bi bi-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function renderLogTerbaru(logs) {
    const container = document.getElementById('log-terbaru');
    
    if (!logs || logs.length === 0) {
        container.innerHTML = '<li class="list-group-item text-muted">Tidak ada aktivitas terbaru</li>';
        return;
    }
    
    container.innerHTML = logs.map(log => `
        <li class="list-group-item">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <strong>${log.nama_lengkap}</strong>
                    <div class="text-muted small">${log.description}</div>
                </div>
                <small class="text-muted">${formatTimeAgo(log.created_at)}</small>
            </div>
        </li>
    `).join('');
}

// ========== JADWAL ==========
async function renderJadwal() {
    const tanggal = document.getElementById('filter-tanggal-jadwal').value || new Date().toISOString().split('T')[0];
    
    try {
        const res = await fetch(`/api/pesanan?tanggal=${tanggal}`);
        const data = await res.json();
        
        if (data.success) {
            pesananData = data.data;
            renderJadwalTable(pesananData);
        }
    } catch (error) {
        console.error('Error loading jadwal:', error);
        showToast('Gagal memuat jadwal', 'error');
    }
}

function renderJadwalTable(data) {
    const container = document.getElementById('jadwal-content');
    
    if (!data || data.length === 0) {
        container.innerHTML = '<div class="text-center text-muted py-5">Tidak ada jadwal untuk tanggal ini</div>';
        return;
    }
    
    // Group by slot
    const slots = ['08:00-10:00', '10:00-12:00', '13:00-15:00', '15:00-17:00'];
    
    let html = '<div class="table-responsive"><table class="table table-bordered">';
    html += '<thead><tr><th>Slot Waktu</th><th>Pesanan</th><th>Aksi</th></tr></thead><tbody>';
    
    slots.forEach(slot => {
        const orders = data.filter(p => p.slot_waktu === slot);
        html += `<tr>
            <td class="fw-bold">${slot}</td>
            <td>`;
        
        if (orders.length === 0) {
            html += '<span class="text-muted"><i>Tidak ada pesanan</i></span>';
        } else {
            html += orders.map(p => `
                <div class="border rounded p-2 mb-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-secondary me-2">${p.nomor_tiket}</span>
                            <strong>${p.nama_ksm}</strong>
                            <div class="small text-muted">Driver: ${p.nama_driver || '<i>Belum assign</i>'}</div>
                            <div class="small">Volume: ${p.estimasi_volume} m³ | ${getStatusBadge(p.status_jemput)}</div>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="editPesanan(${p.id})" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-info" onclick="assignDriver(${p.id})" title="Assign Driver">
                                <i class="bi bi-truck"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }
        
        html += `</td>
            <td class="text-center">
                <button class="btn btn-sm btn-success" onclick="tambahPesananSlot('${slot}')" title="Tambah Pesanan">
                    <i class="bi bi-plus-circle"></i>
                </button>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

// ========== VERIFIKASI ==========
async function renderVerifikasi() {
    const statusFilter = document.getElementById('filter-status-verif').value;
    
    try {
        let url = '/api/pesanan?';
        if (statusFilter) url += `status=${statusFilter}`;
        
        const res = await fetch(url);
        const data = await res.json();
        
        if (data.success) {
            renderVerifikasiTable(data.data);
        }
    } catch (error) {
        console.error('Error loading verifikasi:', error);
        showToast('Gagal memuat data verifikasi', 'error');
    }
}

function renderVerifikasiTable(data) {
    const tbody = document.getElementById('tabel-verifikasi');
    
    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data</td></tr>';
        return;
    }
    
    tbody.innerHTML = data.map(p => `
        <tr>
            <td><span class="badge bg-secondary">${p.nomor_tiket}</span></td>
            <td>${p.nama_ksm}</td>
            <td>${formatDate(p.tanggal_jemput)}</td>
            <td>${p.nama_driver || '-'}</td>
            <td class="fw-bold">${formatRupiah(p.nominal_cod || 0)}</td>
            <td>${getStatusBadge(p.status_jemput)}</td>
            <td>${getStatusBayarBadge(p.status_pembayaran)}</td>
            <td>
                ${p.status_jemput === 'selesai' && p.status_pembayaran === 'pending' ? `
                    <button class="btn btn-sm btn-success" onclick="verifikasiPembayaran(${p.id})" title="Verifikasi">
                        <i class="bi bi-check-circle"></i>
                    </button>
                ` : '-'}
            </td>
        </tr>
    `).join('');
}

// ========== MASTER DRIVER ==========
async function loadMasterDriver() {
    try {
        const res = await fetch('/api/driver');
        const data = await res.json();
        
        if (data.success) {
            driverData = data.data;
            renderMasterDriver(driverData);
        }
    } catch (error) {
        console.error('Error loading drivers:', error);
        showToast('Gagal memuat data driver', 'error');
    }
}

function renderMasterDriver(data) {
    const tbody = document.getElementById('tabel-master-driver');
    
    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada driver</td></tr>';
        return;
    }
    
    tbody.innerHTML = data.map((d, idx) => `
        <tr>
            <td>${idx + 1}</td>
            <td>${d.nama_driver}</td>
            <td>${d.no_telepon}</td>
            <td><span class="badge bg-info">${d.jenis_armada}</span></td>
            <td><strong>${d.no_polisi}</strong></td>
            <td>${d.kapasitas_kubikasi} m³</td>
            <td>
                ${d.status_aktif == 1 
                    ? '<span class="badge bg-success">Aktif</span>' 
                    : '<span class="badge bg-secondary">Nonaktif</span>'}
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="editDriver(${d.id})" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-outline-warning" onclick="toggleDriverStatus(${d.id})" title="Toggle Status">
                        <i class="bi bi-power"></i>
                    </button>
                    <button class="btn btn-outline-danger" onclick="hapusDriver(${d.id})" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function openModalTambahDriver() {
    document.getElementById('modal-driver-title').innerHTML = '<i class="bi bi-truck me-2 text-success"></i>Tambah Driver';
    document.getElementById('form-driver').reset();
    document.getElementById('driver-edit-id').value = '';
    new bootstrap.Modal(document.getElementById('modal-driver')).show();
}

async function editDriver(id) {
    try {
        const res = await fetch(`/api/driver/${id}`);
        const data = await res.json();
        
        if (data.success) {
            const d = data.data;
            document.getElementById('modal-driver-title').innerHTML = '<i class="bi bi-truck me-2 text-success"></i>Edit Driver';
            document.getElementById('driver-edit-id').value = d.id;
            document.getElementById('input-driver-nama').value = d.nama_driver;
            document.getElementById('input-driver-telp').value = d.no_telepon;
            document.getElementById('input-driver-jenis').value = d.jenis_armada;
            document.getElementById('input-driver-nopol').value = d.no_polisi;
            document.getElementById('input-driver-kapasitas').value = d.kapasitas_kubikasi;
            document.getElementById('input-driver-aktif').checked = d.status_aktif == 1;
            
            new bootstrap.Modal(document.getElementById('modal-driver')).show();
        }
    } catch (error) {
        console.error('Error loading driver:', error);
        showToast('Gagal memuat data driver', 'error');
    }
}

async function simpanDriver() {
    const form = document.getElementById('form-driver');
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }
    
    const id = document.getElementById('driver-edit-id').value;
    const formData = new FormData();
    formData.append('nama_driver', document.getElementById('input-driver-nama').value);
    formData.append('no_telepon', document.getElementById('input-driver-telp').value);
    formData.append('jenis_armada', document.getElementById('input-driver-jenis').value);
    formData.append('no_polisi', document.getElementById('input-driver-nopol').value);
    formData.append('kapasitas_kubikasi', document.getElementById('input-driver-kapasitas').value);
    formData.append('status_aktif', document.getElementById('input-driver-aktif').checked ? 1 : 0);
    
    try {
        const url = id ? `/api/driver/${id}` : '/api/driver';
        const method = id ? 'PUT' : 'POST';
        
        const res = await fetch(url, {
            method: method,
            body: formData
        });
        
        const data = await res.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modal-driver')).hide();
            loadMasterDriver();
        } else {
            showToast(data.message || 'Gagal menyimpan driver', 'error');
        }
    } catch (error) {
        console.error('Error saving driver:', error);
        showToast('Terjadi kesalahan saat menyimpan driver', 'error');
    }
}

async function toggleDriverStatus(id) {
    if (!confirm('Yakin ingin mengubah status driver ini?')) return;
    
    try {
        const res = await fetch(`/api/driver/${id}/toggle-status`, {
            method: 'POST'
        });
        
        const data = await res.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            loadMasterDriver();
        } else {
            showToast(data.message || 'Gagal mengubah status', 'error');
        }
    } catch (error) {
        console.error('Error toggling status:', error);
        showToast('Terjadi kesalahan', 'error');
    }
}

async function hapusDriver(id) {
    if (!confirm('Yakin ingin menghapus driver ini? Data tidak dapat dikembalikan!')) return;
    
    try {
        const res = await fetch(`/api/driver/${id}`, {
            method: 'DELETE'
        });
        
        const data = await res.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            loadMasterDriver();
        } else {
            showToast(data.message || 'Gagal menghapus driver', 'error');
        }
    } catch (error) {
        console.error('Error deleting driver:', error);
        showToast('Terjadi kesalahan', 'error');
    }
}

// ========== MASTER KSM ==========
async function loadMasterKSM() {
    try {
        const res = await fetch('/api/ksm');
        const data = await res.json();
        
        if (data.success) {
            ksmData = data.data;
            renderMasterKSM(ksmData);
        }
    } catch (error) {
        console.error('Error loading KSM:', error);
        showToast('Gagal memuat data KSM', 'error');
    }
}

function renderMasterKSM(data) {
    const tbody = document.getElementById('tabel-master-ksm');
    
    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada KSM</td></tr>';
        return;
    }
    
    tbody.innerHTML = data.map((k, idx) => `
        <tr>
            <td>${idx + 1}</td>
            <td><strong>${k.nama_ksm}</strong></td>
            <td>${k.penanggung_jawab}</td>
            <td>${k.kecamatan}</td>
            <td>${k.kelurahan}</td>
            <td>${k.kontak}</td>
            <td><span class="badge bg-info">${k.total_pesanan || 0}</span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="detailKSM(${k.id})" title="Detail">
                    <i class="bi bi-eye"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// ========== MASTER TARIF ==========
async function loadMasterTarif() {
    try {
        const res = await fetch('/api/tarif');
        const data = await res.json();
        
        if (data.success) {
            tarifData = data.data;
            renderMasterTarif(tarifData);
        }
    } catch (error) {
        console.error('Error loading tarif:', error);
        showToast('Gagal memuat data tarif', 'error');
    }
}

function renderMasterTarif(data) {
    const tbody = document.getElementById('tabel-master-tarif');
    
    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada tarif</td></tr>';
        return;
    }
    
    tbody.innerHTML = data.map((t, idx) => `
        <tr>
            <td>${idx + 1}</td>
            <td>${t.nama_tarif}</td>
            <td><span class="badge bg-info">${t.jenis_armada}</span></td>
            <td class="fw-bold">${formatRupiah(t.nominal)}</td>
            <td>${t.satuan}</td>
            <td>
                ${t.status_aktif == 1 
                    ? '<span class="badge bg-success">Aktif</span>' 
                    : '<span class="badge bg-secondary">Nonaktif</span>'}
            </td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="showToast('Fitur edit tarif coming soon', 'info')">
                    <i class="bi bi-pencil"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// ========== ACTIVITY LOGS ==========
async function loadActivityLogs() {
    try {
        const res = await fetch('/api/activity-logs?limit=100');
        const data = await res.json();
        
        if (data.success) {
            activityLogs = data.data;
            renderActivityLogs(activityLogs);
        }
    } catch (error) {
        console.error('Error loading logs:', error);
        showToast('Gagal memuat log aktivitas', 'error');
    }
}

function renderActivityLogs(logs) {
    const container = document.getElementById('log-full');
    
    if (!logs || logs.length === 0) {
        container.innerHTML = '<li class="list-group-item text-muted">Tidak ada log aktivitas</li>';
        return;
    }
    
    container.innerHTML = logs.map(log => `
        <li class="list-group-item">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <strong>${log.nama_lengkap}</strong>
                        <span class="badge bg-secondary">${log.role}</span>
                    </div>
                    <div class="text-muted small mt-1">${log.description}</div>
                    <div class="text-muted" style="font-size: 0.75rem">
                        <i class="bi bi-clock"></i> ${formatDateTime(log.created_at)} | 
                        <i class="bi bi-geo-alt"></i> ${log.ip_address}
                    </div>
                </div>
            </div>
        </li>
    `).join('');
}

// ========== UTILITY FUNCTIONS ==========
function getStatusBadge(status) {
    const badges = {
        'terjadwal': '<span class="badge bg-info">Terjadwal</span>',
        'dalam_perjalanan': '<span class="badge bg-warning text-dark">Dalam Perjalanan</span>',
        'selesai': '<span class="badge bg-success">Selesai</span>',
        'batal': '<span class="badge bg-danger">Batal</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">-</span>';
}

function getStatusBayarBadge(status) {
    const badges = {
        'pending': '<span class="badge bg-warning text-dark">Pending</span>',
        'disetor': '<span class="badge bg-info">Disetor</span>',
        'lunas': '<span class="badge bg-success">Lunas</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">-</span>';
}

function formatRupiah(amount) {
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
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
    const diff = Math.floor((now - date) / 1000); // seconds
    
    if (diff < 60) return 'Baru saja';
    if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
    if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
    if (diff < 604800) return Math.floor(diff / 86400) + ' hari lalu';
    
    return formatDate(dateStr);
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

// Placeholder functions untuk fitur yang belum lengkap
function detailPesanan(id) {
    showToast('Fitur detail pesanan akan segera tersedia', 'info');
}

function editPesanan(id) {
    showToast('Fitur edit pesanan akan segera tersedia', 'info');
}

function assignDriver(id) {
    showToast('Fitur assign driver akan segera tersedia', 'info');
}

function tambahPesananSlot(slot) {
    showToast(`Fitur tambah pesanan untuk slot ${slot} akan segera tersedia`, 'info');
}

function verifikasiPembayaran(id) {
    showToast('Fitur verifikasi pembayaran akan segera tersedia', 'info');
}

function detailKSM(id) {
    showToast('Fitur detail KSM akan segera tersedia', 'info');
}
