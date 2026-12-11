// ============================================================
// DATA DUMMY - Sistem COD Sampah DLH Kota Pekalongan
// ============================================================

const DUMMY_DATA = {

  // --- USERS (untuk simulasi login) ---
  users: [
    { id: 1, username: 'ksm_tirta', password: 'ksm123', role: 'ksm', nama_lengkap: 'Siti Rahayu', no_hp: '081234567890', ksm_id: 1 },
    { id: 2, username: 'ksm_maju', password: 'ksm123', role: 'ksm', nama_lengkap: 'Budi Santoso', no_hp: '081234567891', ksm_id: 2 },
    { id: 3, username: 'staf_dlh', password: 'staf123', role: 'staf', nama_lengkap: 'Ahmad Fauzi', no_hp: '081234567892' },
    { id: 4, username: 'kabid_dlh', password: 'kabid123', role: 'kabid', nama_lengkap: 'Ir. Hendra Wijaya, M.T.', no_hp: '081234567893' },
  ],

  // --- PROFIL KSM ---
  ksm_profiles: [
    { id: 1, user_id: 1, nama_ksm: 'KSM Tirta Bersih', penanggung_jawab: 'Siti Rahayu', alamat_lengkap: 'Jl. Veteran No. 12, Bendan Kergon', kelurahan: 'Bendan Kergon', kecamatan: 'Pekalongan Barat', latitude: -6.8982, longitude: 109.6647, kontak: '081234567890' },
    { id: 2, user_id: 2, nama_ksm: 'KSM Maju Jaya', penanggung_jawab: 'Budi Santoso', alamat_lengkap: 'Jl. Diponegoro No. 45, Kauman', kelurahan: 'Kauman', kecamatan: 'Pekalongan Timur', latitude: -6.8890, longitude: 109.6754, kontak: '081234567891' },
    { id: 3, user_id: null, nama_ksm: 'KSM Hijau Lestari', penanggung_jawab: 'Wulandari', alamat_lengkap: 'Jl. Sriwijaya No. 8, Panjang Baru', kelurahan: 'Panjang Baru', kecamatan: 'Pekalongan Utara', latitude: -6.8756, longitude: 109.6698, kontak: '081234567893' },
    { id: 4, user_id: null, nama_ksm: 'KSM Sejahtera Mandiri', penanggung_jawab: 'Haryanto', alamat_lengkap: 'Jl. Ahmad Yani No. 22, Noyontaansari', kelurahan: 'Noyontaansari', kecamatan: 'Pekalongan Selatan', latitude: -6.9024, longitude: 109.6712, kontak: '081234567894' },
    { id: 5, user_id: null, nama_ksm: 'KSM Barokah', penanggung_jawab: 'Nuryati', alamat_lengkap: 'Jl. Kaligarang No. 5, Pekalongan Barat', kelurahan: 'Kramatsari', kecamatan: 'Pekalongan Barat', latitude: -6.9015, longitude: 109.6589, kontak: '081234567895' },
    { id: 6, user_id: null, nama_ksm: 'KSM Berkah Jaya', penanggung_jawab: 'Supriyadi', alamat_lengkap: 'Jl. Perintis No. 17, Klego', kelurahan: 'Klego', kecamatan: 'Pekalongan Timur', latitude: -6.8801, longitude: 109.6821, kontak: '081234567896' },
  ],

  // --- MASTER DRIVER & ARMADA ---
  drivers: [
    { id: 1, nama_driver: 'Wahyu Prasetyo', no_telepon: '082111222333', jenis_armada: 'Roda Tiga (Tossa)', no_polisi: 'G 4521 BD', kapasitas_kubikasi: 1.5, status_aktif: true },
    { id: 2, nama_driver: 'Eko Purnomo', no_telepon: '082111222344', jenis_armada: 'Dump Truck', no_polisi: 'G 1234 AB', kapasitas_kubikasi: 6.0, status_aktif: true },
    { id: 3, nama_driver: 'Sutrisno Wibowo', no_telepon: '082111222355', jenis_armada: 'Roda Tiga (Tossa)', no_polisi: 'G 7890 CD', kapasitas_kubikasi: 1.5, status_aktif: true },
    { id: 4, nama_driver: 'Agus Hermawan', no_telepon: '082111222366', jenis_armada: 'Dump Truck', no_polisi: 'G 5678 EF', kapasitas_kubikasi: 8.0, status_aktif: true },
    { id: 5, nama_driver: 'Rudi Santoso', no_telepon: '082111222377', jenis_armada: 'Armroll', no_polisi: 'G 3456 GH', kapasitas_kubikasi: 10.0, status_aktif: false },
    { id: 6, nama_driver: 'Mulyono', no_telepon: '082111222388', jenis_armada: 'Roda Tiga (Tossa)', no_polisi: 'G 2109 IJ', kapasitas_kubikasi: 1.5, status_aktif: true },
  ],

  // --- MASTER TARIF RETRIBUSI ---
  tarif: [
    { id: 1, nama_tarif: 'Tarif Tossa Roda 3 (per ritase)', jenis_armada: 'Roda Tiga (Tossa)', nominal: 50000, satuan: 'ritase', status_aktif: true },
    { id: 2, nama_tarif: 'Tarif Dump Truck (per ritase)', jenis_armada: 'Dump Truck', nominal: 150000, satuan: 'ritase', status_aktif: true },
    { id: 3, nama_tarif: 'Tarif Armroll (per ritase)', jenis_armada: 'Armroll', nominal: 200000, satuan: 'ritase', status_aktif: true },
    { id: 4, nama_tarif: 'Tarif Per Kubikasi (m³)', jenis_armada: 'Semua', nominal: 35000, satuan: 'm³', status_aktif: false },
  ],

  // --- PESANAN COD ---
  pesanan_cod: [
    // Bulan Oktober 2026
    { id: 1, kode_booking: 'COD-20261001-001', ksm_id: 1, driver_id: 1, tanggal_layanan: '2026-10-01', slot_waktu: '09:00-11:00', jenis_sampah: ['organik', 'anorganik'], estimasi_volume_m3: 1.2, catatan_lokasi: 'Depan pos ronda RT 04', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-09-30 10:00:00' },
    { id: 2, kode_booking: 'COD-20261003-002', ksm_id: 2, driver_id: 2, tanggal_layanan: '2026-10-03', slot_waktu: '11:00-13:00', jenis_sampah: ['residu'], estimasi_volume_m3: 5.5, catatan_lokasi: 'Samping masjid Al-Ikhlas', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-02 09:15:00' },
    { id: 3, kode_booking: 'COD-20261005-003', ksm_id: 3, driver_id: 3, tanggal_layanan: '2026-10-05', slot_waktu: '13:00-15:00', jenis_sampah: ['organik'], estimasi_volume_m3: 0.8, catatan_lokasi: 'Belakang pasar Panjang', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-04 08:30:00' },
    { id: 4, kode_booking: 'COD-20261007-004', ksm_id: 4, driver_id: 4, tanggal_layanan: '2026-10-07', slot_waktu: '09:00-11:00', jenis_sampah: ['anorganik', 'residu'], estimasi_volume_m3: 7.0, catatan_lokasi: 'Pertigaan Jl. Ahmad Yani', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-06 11:00:00' },
    { id: 5, kode_booking: 'COD-20261010-005', ksm_id: 5, driver_id: 1, tanggal_layanan: '2026-10-10', slot_waktu: '11:00-13:00', jenis_sampah: ['organik', 'residu'], estimasi_volume_m3: 1.0, catatan_lokasi: 'Pintu masuk gang Barokah', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-09 13:00:00' },
    { id: 6, kode_booking: 'COD-20261012-006', ksm_id: 6, driver_id: 2, tanggal_layanan: '2026-10-12', slot_waktu: '09:00-11:00', jenis_sampah: ['anorganik'], estimasi_volume_m3: 4.5, catatan_lokasi: 'Dekat taman RT 06', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'disetor', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-11 09:00:00' },
    { id: 7, kode_booking: 'COD-20261015-007', ksm_id: 1, driver_id: 3, tanggal_layanan: '2026-10-15', slot_waktu: '13:00-15:00', jenis_sampah: ['organik', 'anorganik'], estimasi_volume_m3: 1.3, catatan_lokasi: 'Depan pos ronda RT 04', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-14 10:00:00' },
    { id: 8, kode_booking: 'COD-20261018-008', ksm_id: 2, driver_id: 4, tanggal_layanan: '2026-10-18', slot_waktu: '11:00-13:00', jenis_sampah: ['residu'], estimasi_volume_m3: 6.0, catatan_lokasi: 'Samping masjid Al-Ikhlas', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-17 08:00:00' },
    { id: 9, kode_booking: 'COD-20261020-009', ksm_id: 3, driver_id: 6, tanggal_layanan: '2026-10-20', slot_waktu: '09:00-11:00', jenis_sampah: ['organik'], estimasi_volume_m3: 1.0, catatan_lokasi: 'Belakang pasar Panjang', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-19 10:30:00' },
    { id: 10, kode_booking: 'COD-20261022-010', ksm_id: 4, driver_id: 2, tanggal_layanan: '2026-10-22', slot_waktu: '13:00-15:00', jenis_sampah: ['anorganik', 'residu'], estimasi_volume_m3: 7.5, catatan_lokasi: 'Pertigaan Jl. Ahmad Yani', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-21 09:00:00' },
    { id: 11, kode_booking: 'COD-20261025-011', ksm_id: 5, driver_id: 3, tanggal_layanan: '2026-10-25', slot_waktu: '09:00-11:00', jenis_sampah: ['organik', 'anorganik'], estimasi_volume_m3: 1.1, catatan_lokasi: 'Pintu masuk gang Barokah', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-24 14:00:00' },
    { id: 12, kode_booking: 'COD-20261028-012', ksm_id: 6, driver_id: 4, tanggal_layanan: '2026-10-28', slot_waktu: '11:00-13:00', jenis_sampah: ['residu'], estimasi_volume_m3: 5.0, catatan_lokasi: 'Dekat taman RT 06', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-27 11:00:00' },
    // Bulan November 2026 (bulan berjalan)
    { id: 13, kode_booking: 'COD-20261101-013', ksm_id: 1, driver_id: 1, tanggal_layanan: '2026-11-01', slot_waktu: '09:00-11:00', jenis_sampah: ['organik'], estimasi_volume_m3: 1.0, catatan_lokasi: 'Depan pos ronda RT 04', nominal_retribusi: 50000, status_penjemputan: 'selesai', status_bayar: 'lunas', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-10-31 09:00:00' },
    { id: 14, kode_booking: 'COD-20261102-014', ksm_id: 2, driver_id: 2, tanggal_layanan: '2026-11-02', slot_waktu: '11:00-13:00', jenis_sampah: ['anorganik'], estimasi_volume_m3: 5.0, catatan_lokasi: 'Samping masjid Al-Ikhlas', nominal_retribusi: 150000, status_penjemputan: 'selesai', status_bayar: 'disetor', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-11-01 08:00:00' },
    { id: 15, kode_booking: 'COD-20261103-015', ksm_id: 3, driver_id: 3, tanggal_layanan: '2026-11-03', slot_waktu: '13:00-15:00', jenis_sampah: ['organik', 'residu'], estimasi_volume_m3: 0.9, catatan_lokasi: 'Belakang pasar Panjang', nominal_retribusi: 50000, status_penjemputan: 'armada_bergerak', status_bayar: 'pending', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-11-02 10:00:00' },
    { id: 16, kode_booking: 'COD-20261104-016', ksm_id: 4, driver_id: 4, tanggal_layanan: '2026-11-04', slot_waktu: '09:00-11:00', jenis_sampah: ['residu'], estimasi_volume_m3: 6.5, catatan_lokasi: 'Pertigaan Jl. Ahmad Yani', nominal_retribusi: 150000, status_penjemputan: 'terjadwal', status_bayar: 'pending', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-11-02 14:00:00' },
    { id: 17, kode_booking: 'COD-20261104-017', ksm_id: 5, driver_id: 6, tanggal_layanan: '2026-11-04', slot_waktu: '11:00-13:00', jenis_sampah: ['organik'], estimasi_volume_m3: 1.2, catatan_lokasi: 'Pintu masuk gang Barokah', nominal_retribusi: 50000, status_penjemputan: 'terjadwal', status_bayar: 'pending', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-11-03 08:30:00' },
    { id: 18, kode_booking: 'COD-20261105-018', ksm_id: 6, driver_id: 1, tanggal_layanan: '2026-11-05', slot_waktu: '09:00-11:00', jenis_sampah: ['anorganik'], estimasi_volume_m3: 4.0, catatan_lokasi: 'Dekat taman RT 06', nominal_retribusi: 50000, status_penjemputan: 'terjadwal', status_bayar: 'pending', foto_bukti_timbang: null, foto_kuitansi: null, waktu_pesan: '2026-11-04 13:00:00' },
  ],

  // --- LOG AKTIVITAS ---
  activity_logs: [
    { id: 1, user_id: 3, aksi: 'Override penugasan driver', detail: 'Driver ID 5 diganti ke Driver ID 3 pada pesanan COD-20261020-009 karena armada rusak', created_at: '2026-10-19 07:30:00' },
    { id: 2, user_id: 3, aksi: 'Verifikasi pembayaran COD', detail: 'Pesanan COD-20261001-001 ditandai Lunas', created_at: '2026-10-01 16:30:00' },
    { id: 3, user_id: 3, aksi: 'Tambah driver baru', detail: 'Driver Mulyono (G 2109 IJ) didaftarkan ke sistem', created_at: '2026-09-28 09:00:00' },
    { id: 4, user_id: 3, aksi: 'Verifikasi pembayaran COD', detail: 'Pesanan COD-20261101-013 ditandai Lunas', created_at: '2026-11-01 16:45:00' },
    { id: 5, user_id: 3, aksi: 'Nonaktifkan driver', detail: 'Driver Rudi Santoso (G 3456 GH) dinonaktifkan sementara karena armada dalam perbaikan', created_at: '2026-10-30 10:00:00' },
  ],

};

// Helper: Format tanggal Indonesia
function formatTanggal(dateStr) {
  const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  const d = new Date(dateStr);
  return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

// Helper: Format currency Rupiah
function formatRupiah(nominal) {
  return 'Rp ' + Number(nominal).toLocaleString('id-ID');
}

// Helper: Get KSM by ID
function getKSM(id) {
  return DUMMY_DATA.ksm_profiles.find(k => k.id === id);
}

// Helper: Get Driver by ID
function getDriver(id) {
  return DUMMY_DATA.drivers.find(d => d.id === id);
}

// Helper: Get user by username
function getUserByCredential(username, password) {
  return DUMMY_DATA.users.find(u => u.username === username && u.password === password);
}

// Helper: Badge status penjemputan
function getBadgePenjemputan(status) {
  const map = {
    'menunggu':        { cls: 'bg-secondary', label: 'Menunggu' },
    'terjadwal':       { cls: 'bg-info text-dark', label: 'Terjadwal' },
    'armada_bergerak': { cls: 'bg-warning text-dark', label: 'Armada Bergerak' },
    'selesai':         { cls: 'bg-success', label: 'Selesai' },
    'dibatalkan':      { cls: 'bg-danger', label: 'Dibatalkan' },
  };
  return map[status] || { cls: 'bg-secondary', label: status };
}

// Helper: Badge status bayar
function getBadgeBayar(status) {
  const map = {
    'pending':  { cls: 'bg-warning text-dark', label: 'Pending' },
    'disetor':  { cls: 'bg-info text-dark', label: 'Disetor' },
    'lunas':    { cls: 'bg-success', label: 'Lunas' },
  };
  return map[status] || { cls: 'bg-secondary', label: status };
}

// Helper: Cek driver sudah dipesan pada tanggal & slot tertentu
function isDriverBooked(driver_id, tanggal, slot) {
  return DUMMY_DATA.pesanan_cod.some(p =>
    p.driver_id === driver_id &&
    p.tanggal_layanan === tanggal &&
    p.slot_waktu === slot &&
    p.status_penjemputan !== 'dibatalkan'
  );
}
