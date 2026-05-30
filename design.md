# Panduan Desain UI/UX Aplikasi Laundry

Dokumen ini berisi panduan desain (UI/UX) untuk memastikan aplikasi laundry tampil modern, profesional, dan tetap bersih (clean).

## 1. Konsep Visual Utama
*   **Gaya Desain:** Clean, Minimalist, Modern Admin Dashboard.
*   **Fokus:** Memudahkan kasir dan admin membaca data dengan cepat (scanning) dan meminimalisir kesalahan input.
*   **Ruang Kosong (White Space):** Penggunaan margin dan padding yang lega agar antarmuka tidak terlihat padat.

## 2. Palet Warna (Color Palette)
Menggunakan warna yang merepresentasikan kebersihan (air/sabun) dan profesionalisme:
*   **Primary (Utama):** `#3B82F6` (Biru) atau `#0EA5E9` (Biru Muda/Cyan) - Memberikan kesan bersih, profesional, dan dapat dipercaya.
*   **Secondary (Sekunder):** `#64748B` (Slate/Abu-abu kebiruan) - Untuk teks sekunder dan elemen pendukung.
*   **Background (Latar Belakang):** `#F8FAFC` (Abu-abu sangat terang) - Untuk latar belakang aplikasi utama agar konten (putih) menonjol.
*   **Surface (Kartu/Kontainer):** `#FFFFFF` (Putih) - Latar belakang untuk tabel, form, dan kartu.
*   **Status / Accent:**
    *   *Success (Selesai/Diambil):* `#10B981` (Hijau)
    *   *Warning (Sedang Dicuci):* `#F59E0B` (Kuning/Orange)
    *   *Danger (Dibatalkan/Telat):* `#EF4444` (Merah)
    *   *Info (Pesanan Baru):* `#3B82F6` (Biru)

## 3. Tipografi (Typography)
Pemilihan font yang modern dan mudah dibaca di layar digital.
*   **Font Utama:** *Inter*, *Poppins*, atau *Roboto*. (Direkomendasikan: *Inter* karena terlihat sangat bersih dan profesional untuk dashboard).
*   **Ukuran Font:**
    *   Heading 1 (Judul Halaman): 24px (Bold)
    *   Heading 2 (Judul Kartu/Seksi): 18px (Semi-Bold)
    *   Body (Teks Biasa): 14px (Regular)
    *   Small (Keterangan kecil): 12px (Light/Regular)

## 4. Struktur Layout (Dashboard Template)
Struktur layout menggunakan standar aplikasi web modern (Admin Panel):

### A. Sidebar (Navigasi Kiri)
*   Berisi menu navigasi utama (Dashboard, Transaksi, Pelanggan, Layanan, Laporan, Pengaturan).
*   Latar belakang bisa berwarna putih murni dengan teks abu-abu gelap, atau biru gelap dengan teks putih.
*   Ikon yang konsisten (misal menggunakan *Heroicons* atau *Phosphor Icons*).

### B. Top Navbar (Header)
*   Berada di atas konten utama.
*   Berisi: Tombol *toggle* sidebar, Pencarian global (nomor resi/nama pelanggan), Notifikasi, dan Profil Pengguna (Admin/Kasir).
*   Tampil bersih dengan border bawah yang sangat tipis.

### C. Main Content Area (Area Konten Utama)
*   Latar belakang abu-abu terang (`#F8FAFC`).
*   Konten dibungkus dalam bentuk "Cards" (kartu) berwarna putih dengan bayangan (shadow) yang sangat lembut dan sudut melengkung (*rounded-lg* atau *rounded-xl*).

## 5. Komponen UI (UI Components)
*   **Buttons (Tombol):** Ujung agak melengkung (`rounded-md` atau `rounded-lg`). Hindari bayangan tebal pada tombol, gunakan warna solid saat normal dan sedikit menggelap saat di-*hover*.
*   **Forms (Input):** Border abu-abu tipis, akan berubah warna menjadi biru (warna Primary) dengan efek *ring/glow* saat aktif (fokus).
*   **Tabel:** 
    *   Desain bersih tanpa garis vertikal.
    *   Hanya gunakan garis horizontal tipis untuk memisahkan antar baris.
    *   *Hover effect* pada baris tabel (sedikit abu-abu) untuk memudahkan membaca data per baris.
*   **Badges/Pill (Label Status):** Digunakan untuk status pesanan. Berupa kotak membulat dengan teks kecil. Warna latar belakang cerah transparan (misal hijau muda) dengan teks warna gelap (hijau tua).

## 6. Rekomendasi Framework UI
Untuk mencapai desain ini dengan cepat dan konsisten di Laravel, sangat disarankan menggunakan:
*   **Tailwind CSS:** Untuk penataan gaya yang cepat, bersih, dan modern.
*   **Alpine.js:** (Jika tidak menggunakan Livewire/Inertia) untuk interaksi UI ringan seperti dropdown, modal, dan sidebar toggle.
*   **Template Referensi (Opsional):** Jika tidak membangun dari nol, bisa terinspirasi dari template seperti *TailAdmin* atau *Sakai (PrimeVue/PrimeReact versi Tailwind)*.
