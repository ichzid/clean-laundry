# Rencana Pengembangan Aplikasi Laundry (Laundry App)

## 1. Deskripsi Proyek
Aplikasi berbasis web untuk memudahkan manajemen operasional bisnis laundry. Aplikasi ini akan mengelola data pelanggan, jenis layanan (cuci basah, cuci kering, setrika, dll.), pencatatan transaksi pesanan, pelacakan status cucian, serta pembuatan laporan keuangan.

## 2. Fitur Utama
* **Manajemen Pengguna (Role Management):**
  * Admin: Akses penuh ke semua fitur, laporan, dan pengaturan sistem.
  * Kasir: Akses untuk membuat transaksi, mengelola status pesanan, dan menerima pembayaran.
* **Manajemen Pelanggan:**
  * Pencatatan data pelanggan (Nama, No. HP, Alamat).
  * Riwayat transaksi pelanggan.
* **Manajemen Layanan/Paket:**
  * Kategori layanan (Kiloan, Satuan).
  * Penentuan harga dan estimasi waktu selesai.
* **Manajemen Transaksi (Order):**
  * Pembuatan pesanan baru dengan rincian layanan dan berat/jumlah.
  * Pelacakan status pesanan (Baru, Sedang Dicuci, Selesai, Diambil).
  * Sistem pembayaran dan cetak struk/nota.
* **Laporan & Dashboard:**
  * Ringkasan pendapatan harian/bulanan.
  * Jumlah pesanan yang masuk dan selesai.

## 3. Teknologi yang Direkomendasikan
Mengingat direktori proyek berada di dalam `Herd` (lingkungan pengembangan lokal untuk PHP/Laravel di macOS), stack berikut sangat disarankan:
* **Backend:** PHP dengan Framework Laravel.
* **Frontend:** Laravel Blade dengan Tailwind CSS / Bootstrap, atau bisa menggunakan TALL stack (Tailwind, Alpine.js, Laravel, Livewire).
* **Database:** MySQL / SQLite.

## 4. Tahapan Pengembangan (Roadmap)

### Fase 1: Persiapan & Desain Database
- [x] Inisialisasi proyek Laravel (jika belum).
- [x] Desain skema database (Tabel: `users`, `customers`, `services`, `transactions`, `transaction_details`).
- [x] Pembuatan Migration dan Seeder (untuk data dummy).

### Fase 2: Autentikasi & Otorisasi
- [x] Implementasi sistem login/logout.
- [x] Pengaturan Role (Admin dan Kasir).

### Fase 3: Modul Master Data
- [x] CRUD Data Pelanggan.
- [x] CRUD Data Layanan/Paket Laundry beserta harganya.

### Fase 4: Modul Transaksi (Core Feature)
- [x] Halaman pembuatan pesanan (Input pelanggan, pilih layanan, input berat/jumlah).
- [x] Fitur update status pesanan (Proses -> Selesai -> Diambil).
- [x] Fitur pembayaran dan pencetakan nota/struk sederhana.

### Fase 5: Dashboard & Laporan
- [x] Pembuatan tampilan Dashboard dengan metrik ringkasan (Total pesanan, Total pendapatan).
- [x] Pembuatan laporan pendapatan yang bisa difilter berdasarkan tanggal.

### Fase 6: Testing & Penyelesaian
- [x] Uji coba fungsionalitas secara keseluruhan.
- [x] Perbaikan bug (Bug fixing).
- [ ] Deployment (Opsional jika ingin di-online-kan).
