# Panduan Implementasi Lengkap - COD Sampah DLH Pekalongan

## Status Implementasi

### ✅ SUDAH SELESAI

#### 1. **Role & Authentication**
- ✅ Migration dengan 4 role (admin, staf, ksm, kabid)
- ✅ Seeder dengan user default
- ✅ Login system
- ✅ Dashboard routing berdasarkan role
- ✅ Auth filter

#### 2. **Admin Dashboard**
- ✅ Dashboard overview dengan statistik
- ✅ CRUD User lengkap (API + UI)
- ✅ Activity logging
- ✅ User management interface

#### 3. **API Controllers**
- ✅ PesananController (CRUD + verifikasi + statistik)
- ✅ DriverController (CRUD + toggle status + available)
- ✅ KsmController (Read only dengan statistik)
- ✅ TarifController (CRUD lengkap)
- ✅ ActivityLogController (Read logs)
- ✅ Admin/UserManagement (CRUD users)

#### 4. **UI/UX**
- ✅ Font Poppins di seluruh aplikasi
- ✅ Responsive design
- ✅ Modern sidebar & topbar
- ✅ Toast notifications
- ✅ Card-based layout

#### 5. **Routes API**
- ✅ All REST API endpoints configured
- ✅ Auth filter applied
- ✅ Proper HTTP methods (GET, POST, PUT, DELETE)

### 📋 YANG PERLU DILENGKAPI

#### 1. **Dashboard Staf (60% Complete)**

**Yang Sudah Ada:**
- ✅ View structure (staf.php)
- ✅ JavaScript (dashboard-staf.js)
- ✅ API endpoints ready
- ✅ Beranda, Jadwal, Verifikasi sections
- ✅ Master Driver (CRUD working)
- ✅ Master KSM (Read only)
- ✅ Master Tarif (Read only)

**Yang Perlu Ditambahkan:**
- 📋 Form create/edit pesanan
- 📋 Modal assign/reassign driver
- 📋 Modal verifikasi pembayaran dengan input nominal
- 📋 Detail view untuk pesanan
- 📋 Export laporan ke Excel/PDF
- 📋 Filter advanced (date range, multi-status)

**File Lokasi:**
- View: `app/Views/dashboard/staf.php`
- JavaScript: `public/js/dashboard-staf.js`

#### 2. **Dashboard KSM (40% Complete)**

**Yang Sudah Ada:**
- ✅ View structure (ksm.php)
- ✅ Profil KSM card
- ✅ API endpoints ready

**Yang Perlu Ditambahkan:**
- 📋 JavaScript file: `public/js/dashboard-ksm.js`
- 📋 Form booking penjemputan
  - Pilih tanggal
  - Pilih slot waktu (08:00-10:00, 10:00-12:00, 13:00-15:00, 15:00-17:00)
  - Input estimasi volume
  - Pilih tarif/jenis armada
  - Catatan tambahan
- 📋 Riwayat pesanan KSM
  - Table dengan filter status
  - Detail pesanan
  - Track status real-time
- 📋 Statistik KSM
  - Total ritase bulan ini
  - Total retribusi dibayar
  - Volume sampah terangkut
- 📋 Update profil KSM

**File Yang Perlu Dibuat:**
```javascript
// public/js/dashboard-ksm.js
let pesananKSM = [];
let ksmProfile = {};

function customInit() {
    loadKSMProfile();
    loadStatistik();
    renderBeranda();
}

async function loadKSMProfile() {
    // Load profil KSM dari API
}

async function buatPesanan() {
    // Form submit booking penjemputan
}

async function loadRiwayatPesanan() {
    // Load riwayat dengan filter
}

function trackPesanan(id) {
    // Show tracking modal dengan status timeline
}
```

#### 3. **Dashboard Kabid (20% Complete)**

**Yang Sudah Ada:**
- ✅ View structure (kabid.php)

**Yang Perlu Ditambahkan:**
- 📋 JavaScript file: `public/js/dashboard-kabid.js`
- 📋 Dashboard KPI dengan grafik:
  - Total ritase per bulan (line chart)
  - Retribusi terkumpul (bar chart)
  - Performa KSM (table ranking)
  - Utilisasi armada (donut chart)
  - Volume sampah per kecamatan (bar chart)
- 📋 Laporan executive summary
- 📋 Approval workflow (jika diperlukan)
- 📋 Export dashboard ke PDF
- 📋 Filter periode (hari ini, minggu ini, bulan ini, custom)

**Library Grafik:**
Gunakan Chart.js: `https://cdn.jsdelivr.net/npm/chart.js`

**File Yang Perlu Dibuat:**
```javascript
// public/js/dashboard-kabid.js
let chartRitase, chartRetribusi, chartVolume;

function customInit() {
    loadDashboardKPI();
    initCharts();
}

function initCharts() {
    // Initialize Chart.js charts
    chartRitase = new Chart(...);
    chartRetribusi = new Chart(...);
    chartVolume = new Chart(...);
}

async function loadDashboardKPI() {
    // Load data untuk KPI
}

async function exportDashboard() {
    // Export to PDF menggunakan jsPDF atau server-side
}
```

## Struktur Database

### Tables Overview

1. **users** - User accounts
2. **ksm_profiles** - KSM profile data
3. **drivers** - Driver & armada data
4. **pesanan_cod** - COD orders/pesanan
5. **tarif** - Tarif retribusi
6. **activity_logs** - System activity logs

### Relationship
```
users (1) <----> (1) ksm_profiles
pesanan_cod (N) ----> (1) ksm_profiles
pesanan_cod (N) ----> (1) drivers
pesanan_cod (N) ----> (1) tarif
activity_logs (N) ----> (1) users
```

## API Endpoints Reference

### Authentication
```
POST /login              - Login user
GET  /logout             - Logout user
```

### Admin - User Management
```
GET    /api/admin/users          - Get all users
GET    /api/admin/users/:id      - Get single user
POST   /api/admin/users          - Create user
PUT    /api/admin/users/:id      - Update user
DELETE /api/admin/users/:id      - Delete user
```

### Pesanan COD
```
GET    /api/pesanan                   - Get all pesanan (with filters)
GET    /api/pesanan/statistics        - Get statistics
POST   /api/pesanan                   - Create pesanan
GET    /api/pesanan/:id               - Get single pesanan
PUT    /api/pesanan/:id               - Update pesanan
POST   /api/pesanan/:id/status        - Update status
POST   /api/pesanan/:id/verifikasi    - Verifikasi pembayaran
DELETE /api/pesanan/:id               - Delete pesanan
```

### Driver
```
GET    /api/driver                    - Get all drivers
GET    /api/driver/available          - Get available drivers (with date/time filter)
POST   /api/driver                    - Create driver
GET    /api/driver/:id                - Get single driver
PUT    /api/driver/:id                - Update driver
DELETE /api/driver/:id                - Delete driver
POST   /api/driver/:id/toggle-status  - Toggle active status
```

### KSM
```
GET    /api/ksm         - Get all KSM
GET    /api/ksm/:id     - Get single KSM with statistics
```

### Tarif
```
GET    /api/tarif       - Get all tarif
POST   /api/tarif       - Create tarif
GET    /api/tarif/:id   - Get single tarif
PUT    /api/tarif/:id   - Update tarif
DELETE /api/tarif/:id   - Delete tarif
```

### Activity Logs
```
GET    /api/activity-logs  - Get activity logs (with filters)
```

## Status & Enums

### Status Jemput (pesanan_cod.status_jemput)
- `terjadwal` - Pesanan sudah dijadwalkan
- `dalam_perjalanan` - Driver sedang dalam perjalanan
- `selesai` - Penjemputan selesai
- `batal` - Pesanan dibatalkan

### Status Pembayaran (pesanan_cod.status_pembayaran)
- `pending` - Belum dibayar/disetor
- `disetor` - Sudah disetor ke staf
- `lunas` - Sudah lunas/terverifikasi

### Role
- `admin` - Administrator sistem (full access)
- `staf` - Staf operasional DLH
- `ksm` - Kelompok Swadaya Masyarakat
- `kabid` - Kepala Bidang (view only, approval)

## Form Validations

### Create Pesanan
```javascript
{
    ksm_id: required, numeric,
    tanggal_jemput: required, valid_date, >= today,
    slot_waktu: required, enum ['08:00-10:00', '10:00-12:00', '13:00-15:00', '15:00-17:00'],
    estimasi_volume: required, decimal, > 0,
    tarif_id: required, numeric,
    driver_id: optional, numeric,
    catatan: optional, max 500 chars
}
```

### Create Driver
```javascript
{
    nama_driver: required, max 100 chars,
    no_telepon: required, max 20 chars,
    jenis_armada: required, enum ['Roda Tiga (Tossa)', 'Dump Truck', 'Armroll'],
    no_polisi: required, max 20 chars, uppercase,
    kapasitas_kubikasi: optional, decimal,
    status_aktif: boolean, default true
}
```

### Verifikasi Pembayaran
```javascript
{
    status_pembayaran: required, enum ['disetor', 'lunas'],
    nominal_disetor: required, numeric, > 0,
    keterangan_bayar: optional, max 200 chars
}
```

## JavaScript Utilities

Sudah tersedia di `dashboard-staf.js`:

```javascript
formatRupiah(amount)         // Format ke Rupiah
formatDate(dateStr)          // Format tanggal
formatDateTime(dateStr)      // Format tanggal + waktu
formatTimeAgo(dateStr)       // Format relative time
getStatusBadge(status)       // Get badge HTML untuk status jemput
getStatusBayarBadge(status)  // Get badge HTML untuk status bayar
showToast(message, type)     // Show toast notification
```

## Workflow Pesanan

1. **KSM** membuat pesanan (booking)
   - Pilih tanggal & slot waktu
   - Input estimasi volume
   - Pilih jenis armada/tarif
   - Submit → Status: `terjadwal`, Bayar: `pending`

2. **Staf** verifikasi & assign driver
   - Review pesanan
   - Assign driver ke pesanan
   - Driver melihat jadwal di mobile app (future)

3. **Driver** eksekusi penjemputan
   - Update status → `dalam_perjalanan`
   - Jemput sampah
   - Input volume aktual
   - Collect payment (COD)
   - Update status → `selesai`

4. **Staf** verifikasi pembayaran
   - Terima setoran dari driver
   - Input nominal disetor
   - Update status bayar → `disetor` atau `lunas`

5. **Kabid** monitoring & approval
   - View dashboard KPI
   - Review laporan
   - Approve/reject (optional)

## Development Priority

### Sprint 1 (High Priority)
1. ✅ Admin Dashboard - DONE
2. 📋 Staf: Form Create Pesanan
3. 📋 Staf: Modal Assign Driver
4. 📋 Staf: Verifikasi Pembayaran
5. 📋 KSM: Form Booking
6. 📋 KSM: Riwayat Pesanan

### Sprint 2 (Medium Priority)
1. 📋 Kabid: Dashboard KPI dengan Chart.js
2. 📋 Kabid: Laporan Export PDF
3. 📋 Staf: Advanced Filters
4. 📋 KSM: Track Status Real-time
5. 📋 All: Detail View Pesanan

### Sprint 3 (Low Priority)
1. 📋 Email Notifications
2. 📋 WhatsApp Integration
3. 📋 Mobile App untuk Driver
4. 📋 Backup & Restore
5. 📋 Multi-language Support

## Testing Checklist

### Admin
- [ ] Login sebagai admin
- [ ] Create user (semua role)
- [ ] Edit user
- [ ] Delete user
- [ ] View statistik dashboard
- [ ] Check activity logs

### Staf
- [ ] Login sebagai staf
- [ ] View beranda dengan stats
- [ ] Create pesanan COD
- [ ] Assign driver ke pesanan
- [ ] Update status pesanan
- [ ] Verifikasi pembayaran
- [ ] CRUD Driver
- [ ] View KSM list
- [ ] View Tarif list
- [ ] View activity logs

### KSM
- [ ] Login sebagai KSM
- [ ] View profil KSM
- [ ] Create booking penjemputan
- [ ] View riwayat pesanan
- [ ] Track status pesanan
- [ ] View statistik (ritase, retribusi)

### Kabid
- [ ] Login sebagai kabid
- [ ] View dashboard KPI
- [ ] View grafik/chart
- [ ] Filter by periode
- [ ] Export laporan PDF
- [ ] View all pesanan (read-only)

## Security Checklist

- [x] Password hashing (bcrypt)
- [x] CSRF protection
- [x] XSS protection (output escaping)
- [x] SQL injection protection (Query Builder)
- [x] Session-based authentication
- [x] Role-based access control
- [ ] Rate limiting (future)
- [ ] Input sanitization (additional)
- [ ] File upload validation (future)
- [ ] API authentication token (future)

## Performance Optimization

### Database
- [ ] Add indexes on foreign keys
- [ ] Add indexes on commonly filtered columns (tanggal_jemput, status_jemput, etc)
- [ ] Optimize JOIN queries
- [ ] Use database caching

### Frontend
- [x] Lazy load sections
- [ ] Debounce search inputs
- [ ] Pagination for large tables
- [ ] Virtual scrolling for logs
- [ ] Image optimization (if any)

### Caching
- [ ] Cache tarif data (rarely changes)
- [ ] Cache KSM list
- [ ] Cache driver list
- [ ] Use Redis for session (optional)

## Deployment Checklist

### Pre-Deployment
- [ ] Update .env dengan production settings
- [ ] Set CI_ENVIRONMENT = production
- [ ] Enable CSRF protection
- [ ] Disable debug mode
- [ ] Configure proper database credentials
- [ ] Set secure session settings
- [ ] Configure email settings
- [ ] Test all features in staging

### Production
- [ ] Deploy to server
- [ ] Run migrations
- [ ] Run seeders (or manual data entry)
- [ ] Configure web server (Apache/Nginx)
- [ ] SSL certificate (HTTPS)
- [ ] Configure backups
- [ ] Monitor logs
- [ ] Performance testing

## Support & Maintenance

### Regular Tasks
- Daily: Check error logs
- Weekly: Database backup
- Monthly: Performance review
- Quarterly: Security audit
- Yearly: Major updates

### Monitoring
- Server uptime
- Database size
- API response times
- Error rates
- User activity

---

## Quick Start untuk Development

```bash
# 1. Pastikan database sudah setup
# 2. Run migrations
php spark migrate

# 3. Run seeder
php spark db:seed DatabaseSeeder

# 4. Start development server
php spark serve

# 5. Login credentials
# Admin:  admin / admin123
# Staf:   staf / password
# Kabid:  kabid / password
# KSM:    ksm1 / password
```

## File Structure

```
app/
├── Controllers/
│   ├── Admin/
│   │   └── UserManagement.php ✅
│   ├── Api/
│   │   ├── PesananController.php ✅
│   │   ├── DriverController.php ✅
│   │   ├── KsmController.php ✅
│   │   ├── TarifController.php ✅
│   │   └── ActivityLogController.php ✅
│   ├── Auth.php ✅
│   └── Dashboard.php ✅
├── Models/
│   ├── UserModel.php ✅
│   ├── KsmProfileModel.php ✅
│   ├── DriverModel.php ✅
│   ├── PesananCodModel.php ✅
│   ├── TarifModel.php ✅
│   └── ActivityLogModel.php ✅
├── Views/
│   ├── dashboard/
│   │   ├── admin.php ✅
│   │   ├── staf.php ✅ (needs JS completion)
│   │   ├── ksm.php 📋 (needs JS file)
│   │   └── kabid.php 📋 (needs JS file + charts)
│   ├── layouts/
│   │   └── dashboard.php ✅
│   └── auth/
│       └── login.php ✅
└── Config/
    ├── Routes.php ✅
    └── Database.php ✅

public/
├── js/
│   ├── dashboard-staf.js ✅
│   ├── dashboard-ksm.js 📋 (needs creation)
│   ├── dashboard-kabid.js 📋 (needs creation)
│   └── auth.js ✅
└── assets/
    └── css/
        └── style.css ✅

Docs/
├── ADMIN_README.md ✅
└── IMPLEMENTATION_GUIDE.md ✅ (this file)
```

---

**Last Updated:** 2024-12-11  
**Version:** 1.0.0  
**Maintainer:** Development Team
