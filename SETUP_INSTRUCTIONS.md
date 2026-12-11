# Setup Instructions - COD Sampah DLH Pekalongan

## Persyaratan Sistem

- PHP 8.1 atau lebih baru
- MySQL 5.7+ atau MariaDB 10.3+
- Composer
- Apache/Nginx dengan mod_rewrite enabled

## Langkah-Langkah Setup

### 1. Konfigurasi Database

Edit file `.env` (copy dari `env` jika belum ada):

```bash
cp env .env
```

Edit konfigurasi database di `.env`:

```ini
#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------

database.default.hostname = localhost
database.default.database = cod_sampah
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

### 2. Buat Database

Buat database baru di MySQL/MariaDB:

```sql
CREATE DATABASE cod_sampah DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Jalankan Migration

Buat tabel database menggunakan migration:

```bash
php spark migrate
```

### 5. Jalankan Seeder

Isi database dengan data demo:

```bash
php spark db:seed DatabaseSeeder
```

Atau jalankan file SQL manual:

```bash
mysql -u root -p cod_sampah < database_setup.sql
```

### 6. Set Base URL

Edit file `.env` dan set base URL:

```ini
app.baseURL = 'http://localhost:8080/'
```

### 7. Jalankan Development Server

```bash
php spark serve
```

Atau gunakan XAMPP/WAMP dan akses melalui:
```
http://localhost/cod-sampah/codeigniter4-framework-d88bbbd/public/
```

### 8. Akses Aplikasi

Buka browser dan akses:
```
http://localhost:8080/login
```

## Login Credentials Demo

Gunakan username dan password berikut untuk testing:

| Role | Username | Password | Deskripsi |
|------|----------|----------|-----------|
| Staf | `staf` | `password` | Staf Operasional DLH |
| Kabid | `kabid` | `password` | Kepala Bidang |
| KSM | `ksm1` | `password` | Kelompok Swadaya Masyarakat 1 |
| KSM | `ksm2` | `password` | Kelompok Swadaya Masyarakat 2 |

## Struktur Folder

```
codeigniter4-framework-d88bbbd/
├── app/
│   ├── Config/
│   │   ├── Filters.php          # Filter configuration (Auth)
│   │   └── Routes.php            # Routes definition
│   ├── Controllers/
│   │   ├── Auth.php              # Authentication controller
│   │   └── Dashboard.php         # Dashboard controller
│   ├── Database/
│   │   ├── Migrations/           # Database migrations
│   │   └── Seeds/                # Database seeders
│   ├── Filters/
│   │   └── AuthFilter.php        # Authentication filter
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── KsmProfileModel.php
│   │   ├── DriverModel.php
│   │   ├── PesananCodModel.php
│   │   ├── TarifModel.php
│   │   └── ActivityLogModel.php
│   └── Views/
│       ├── auth/
│       │   └── login.php         # Login page
│       ├── dashboard/
│       │   ├── staf.php          # Dashboard Staf
│       │   ├── ksm.php           # Dashboard KSM
│       │   └── kabid.php         # Dashboard Kabid
│       └── layouts/
│           └── dashboard.php     # Main layout template
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css         # Custom styles
│   │   └── js/
│   │       ├── auth.js           # Auth functions
│   │       ├── data-dummy.js     # Dummy data for development
│   │       ├── dashboard-staf.js
│   │       ├── dashboard-ksm.js
│   │       └── dashboard-kabid.js
│   └── index.php                 # Front controller
└── writable/                     # Cache, logs, sessions
```

## Fitur Aplikasi

### Dashboard Staf Operasional
- Monitor operasional harian
- Penjadwalan & dispatching driver
- Verifikasi pembayaran COD
- Master data driver & armada
- Master data KSM
- Master data tarif retribusi
- Log aktivitas sistem

### Dashboard KSM
- Dashboard profil KSM
- Formulir pemesanan penjemputan (multi-step)
- Riwayat pesanan
- Profil & statistik layanan

### Dashboard Kepala Bidang
- Executive summary (KPI cards)
- Chart & grafik analitik
- Rekapitulasi laporan
- Export laporan (PDF & Excel)
- Analitik & tren

## Development Notes

### Menggunakan Data Dummy

Saat ini aplikasi menggunakan `data-dummy.js` untuk development. Data ini akan diganti dengan API calls ke backend CodeIgniter 4.

### Migrasi ke API

Untuk mengganti data dummy dengan data real dari database:

1. Buat API Controller di `app/Controllers/Api/`
2. Update JavaScript files untuk fetch data dari API endpoint
3. Ganti `DUMMY_DATA.pesanan_cod` dengan `fetch('/api/pesanan')`

Contoh:

```javascript
// Before (dummy data)
const pesanan = DUMMY_DATA.pesanan_cod.filter(p => p.ksm_id === ksmProfile.id);

// After (API call)
const response = await fetch('/api/pesanan?ksm_id=' + ksmProfile.id);
const pesanan = await response.json();
```

## Troubleshooting

### Error: Class 'App\Filters\AuthFilter' not found

Pastikan filter sudah terdaftar di `app/Config/Filters.php`:

```php
public array $aliases = [
    // ...
    'authfilter' => \App\Filters\AuthFilter::class,
];
```

### Error: CSRF Token Mismatch

Jika testing dengan Postman/API client, disable CSRF di `.env`:

```ini
security.csrfProtection = 'session'
# atau
security.csrfProtection = 'cookie'
```

### Assets (CSS/JS) tidak load

Pastikan base_url sudah di-set dengan benar di `.env` dan sesuai dengan lokasi folder public Anda.

### Database Connection Error

Periksa konfigurasi database di `.env` dan pastikan MySQL service sudah running.

## Deployment ke Production

1. Set environment ke production di `.env`:
   ```ini
   CI_ENVIRONMENT = production
   ```

2. Disable debug mode:
   ```ini
   app.debug = false
   ```

3. Set base URL sesuai domain production

4. Ganti data dummy dengan data real melalui API

5. Setup SSL/HTTPS

6. Optimize autoloader:
   ```bash
   composer dump-autoload -o
   ```

## Support

Untuk pertanyaan atau issue, silakan buat issue di repository atau hubungi tim development.

## License

Aplikasi ini dikembangkan untuk Dinas Lingkungan Hidup Kota Pekalongan.
