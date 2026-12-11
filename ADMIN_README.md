# Dokumentasi Role Administrator

## Informasi Login Admin

**Username:** `admin`  
**Password:** `admin123`

## Fitur Administrator

Role Administrator memiliki akses penuh untuk mengelola sistem COD Sampah DLH Kota Pekalongan dengan fitur-fitur berikut:

### 1. **Kelola User** ✅ (Sudah Implementasi)
- **CRUD User Lengkap**
  - Tambah user baru (admin, staf, kabid, ksm)
  - Edit user existing
  - Hapus user
  - Aktifkan/Non-aktifkan user
- **Manajemen Password**
  - Set password saat create user
  - Reset password user
- **Validasi Data**
  - Username unik
  - Email valid dan unik
  - Password minimal 6 karakter

### 2. **Dashboard Overview** ✅ (Sudah Implementasi)
- Statistik real-time:
  - Total User
  - User Aktif
  - Jumlah KSM Terdaftar
  - Jumlah Staf & Kabid
- Interface yang clean dan responsif

### 3. **Pengaturan Sistem** (Planned)
Fitur yang akan dikembangkan:
- **Konfigurasi Aplikasi**
  - Pengaturan umum sistem
  - Logo dan branding
  - Informasi kontak DLH
- **Manajemen Tarif**
  - CRUD tarif layanan
  - Pengaturan harga per jenis armada
- **Jadwal Operasional**
  - Atur hari dan jam operasional
  - Atur libur nasional
- **Notifikasi**
  - Konfigurasi email
  - Template notifikasi
  - Pengaturan WhatsApp (jika ada)

### 4. **Log Aktivitas** (Planned)
Fitur monitoring yang akan dikembangkan:
- **Activity Logs**
  - Riwayat login user
  - Riwayat perubahan data
  - Riwayat CRUD operations
  - IP Address dan User Agent tracking
- **Filter & Search**
  - Filter berdasarkan user
  - Filter berdasarkan action
  - Filter berdasarkan tanggal
  - Export ke Excel/PDF

### 5. **Laporan & Analitik** (Planned)
Dashboard analitik lengkap:
- **Laporan Pesanan**
  - Total pesanan per periode
  - Pesanan by status
  - Pesanan by KSM
  - Revenue summary
- **Laporan Driver**
  - Utilisasi armada
  - Performa driver
  - Ritase per driver
- **Laporan KSM**
  - Pesanan per KSM
  - Top performing KSM
  - KSM yang perlu perhatian
- **Export Data**
  - Export ke Excel
  - Export ke PDF
  - Scheduled reports (email otomatis)

### 6. **Manajemen Master Data** (Planned)
- **Kelola Driver & Armada**
  - CRUD driver
  - CRUD armada
  - Assignment driver ke armada
- **Kelola KSM**
  - Approval KSM baru
  - Edit profil KSM
  - Non-aktifkan KSM
- **Kelola Wilayah**
  - Master kelurahan
  - Master kecamatan
  - Mapping area layanan

### 7. **Backup & Restore** (Planned)
- Database backup otomatis
- Manual backup
- Restore dari backup
- Export/Import data

## Hierarki Role

1. **Admin** (Highest Authority)
   - Full access ke semua fitur
   - Kelola semua user
   - Konfigurasi sistem
   - View all data
   - Tidak bisa dihapus oleh user lain

2. **Kepala Bidang (Kabid)**
   - View laporan dan dashboard
   - Approve/reject pesanan
   - View semua data operasional
   - Tidak bisa edit master data

3. **Staf Operasional**
   - Input pesanan COD
   - Assign driver
   - Update status pesanan
   - View data operasional

4. **KSM (Kelompok Swadaya Masyarakat)**
   - Ajukan permintaan COD
   - View status pesanan sendiri
   - View riwayat pesanan
   - Update profil KSM

## Keamanan

- Password di-hash menggunakan PASSWORD_DEFAULT (bcrypt)
- Session-based authentication
- CSRF protection (CodeIgniter built-in)
- XSS protection (output escaping)
- SQL injection protection (Query Builder)
- Role-based access control (RBAC)

## API Endpoints Admin

### User Management
```
GET    /api/admin/users          - Get all users
GET    /api/admin/users/:id      - Get single user
POST   /api/admin/users          - Create user
PUT    /api/admin/users/:id      - Update user
DELETE /api/admin/users/:id      - Delete user
```

## UI/UX Improvements

### Font Poppins ✅
Seluruh aplikasi sekarang menggunakan font **Poppins** yang lebih modern dan clean:
- Font weight: 300, 400, 500, 600, 700
- Loaded dari Google Fonts
- Fallback ke system fonts

### Design Features
- Gradient sidebar dengan efek modern
- Hover effects pada semua interactive elements
- Smooth transitions
- Responsive design (mobile-friendly)
- Clean card-based layout
- Icon-rich interface menggunakan Bootstrap Icons

## Development Roadmap

### Phase 1: ✅ DONE
- [x] Migration dengan role admin
- [x] User CRUD API
- [x] Dashboard admin
- [x] User management UI
- [x] Font Poppins integration
- [x] Statistik dashboard

### Phase 2: In Progress
- [ ] Activity logs implementation
- [ ] System settings page
- [ ] Master data management (tarif, driver, armada)
- [ ] Approval workflow untuk KSM baru

### Phase 3: Planned
- [ ] Advanced reports & analytics
- [ ] Export functionality
- [ ] Backup & restore
- [ ] Email notifications
- [ ] WhatsApp integration (optional)

## Testing

Untuk testing fitur admin:

1. Login sebagai admin:
   ```
   Username: admin
   Password: admin123
   ```

2. Test CRUD User:
   - Klik menu "Kelola User"
   - Tambah user baru
   - Edit user existing
   - Hapus user (tidak bisa hapus diri sendiri)

3. Test Dashboard:
   - View statistik real-time
   - Navigasi antar menu

## Notes

- Admin tidak bisa menghapus akun sendiri (self-protection)
- Password bisa dikosongkan saat edit user (tidak akan diubah)
- Email dan username harus unik
- User bisa di non-aktifkan tanpa dihapus

## Support

Untuk pertanyaan atau issue terkait role admin, silakan hubungi developer.

---

**Updated:** 2024-12-11  
**Version:** 1.0.0
