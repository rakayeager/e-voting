# E-Voting Sekolah — Sistem Pemilihan Ketua Organisasi Berbasis Web dan RFID

Aplikasi web **E-Voting Sekolah** yang dibangun menggunakan **PHP Native (PDO)**, **MySQL / MariaDB (`evoting_db`)**, **Bootstrap 5**, **Chart.js**, dan integrasi **RFID Reader USB (keyboard-wedge)** maupun **simulasi UID manual**.

Proyek ini dikembangkan untuk **Ujian Praktik ASAS Ganjil XII RPL 1 — Mata Pelajaran Pemrograman Web**.

---

## 1. Fitur Utama

- **Public Landing Page (`index.php`)**:
  - Hero section modern berlatar siluet gedung sekolah dengan judul pemilihan, status pemilihan real-time, jumlah kandidat aktif, dan kartu identitas sekolah.
  - Bagian **Profil Kandidat** menampilkan seluruh kandidat aktif dengan foto lingkaran, nomor urut (`01`, `02`, `03`), nama, kelas, serta tab interaktif **Visi** dan **Misi** (tanpa membocorkan angka suara).
  - Panduan 4 langkah **Tata Cara Pemilihan**.
- **Autentikasi Terpisah & Aman**:
  - **Login Administrator (`login_admin.php`)**: Verifikasi `password_verify()` (Bcrypt), toggle show/hide password, CSRF protection, dan `session_regenerate_id(true)`.
  - **Login Pemilih (`login_pemilih.php` & `login_rfid.php`)**: Mendukung **Token Unik** dan **Kartu RFID** (indikator status *Menunggu kartu → Kartu terdeteksi → Memverifikasi → Berhasil/Gagal*).
  - **Notifikasi Pemenang Setelah Ditutup**: Jika pemilihan sudah **ditutup** dan pemilih yang **sudah memilih** mencoba login kembali (via Token atau RFID), sistem menampilkan kartu **Kandidat dengan Perolehan Suara Terbanyak** (atau keterangan seri) tanpa membuka akses voting.
- **Modul Administrator (`admin/`)**:
  - **Dashboard (`admin/dashboard.php`)**: Fokus pada monitoring partisipasi real-time (total pemilih, sudah memilih, belum memilih, persentase partisipasi), grafik Chart.js partisipasi & distribusi per kelas, ringkasan kandidat, dan aktivitas suara anonim.
  - **Manajemen Kandidat (`admin/kandidat.php`)**: CRUD kandidat, detail modal, aktif/nonaktif, upload foto aman (JPG/JPEG/PNG/WEBP, validasi MIME via `finfo`, ekstensi, `getimagesize()`, maks 2 MB), serta proteksi hapus fisik jika sudah memiliki suara.
  - **Manajemen Pemilih (`admin/pemilih.php`)**: CRUD pemilih, pencarian, filter kelas & status memilih, pagination, salin token, dan cetak daftar pemilih.
  - **Generator Token (`admin/buat_token.php`)**: Pembuatan token kriptografis unik (`random_bytes()`), generate tunggal & massal, salin token, status penggunaan, dan ekspor CSV.
  - **Registrasi RFID (`admin/daftar_rfid.php`)**: Pendaftaran & pembaruan UID RFID per siswa, validasi UID unik, dukungan reader USB keyboard-wedge & input manual.
  - **Pengaturan Pemilihan (`admin/pengaturan.php`)**:
    - Ubah nama pemilihan dan buka/tutup pemilihan dengan pencatatan waktu & admin pengubah.
    - **Identitas & Logo Aplikasi**: Ubah teks judul aplikasi, subjudul sekolah, dan upload logo kustom (atau kembalikan ke logo default) yang tersimpan di `config/branding.json` & `uploads/branding/`.
    - **Mulai Periode Pemilihan Baru (Reset)**: Fitur aman (hanya saat pemilihan ditutup & wajib konfirmasi password admin) untuk mengarsipkan/mereset `votes` dan mengembalikan `status_memilih = 0` saat berganti pemilihan organisasi lain (misal OSIS → MPK).
  - **Hasil Quick Count (`admin/hasil.php`)**: Terkunci selama pemilihan dibuka; setelah ditutup fokus menampilkan **Banner Suara Terbanyak (Pemenang / Seri)**, **Tabel Rincian Perolehan Suara Kandidat**, grafik Bar & Doughnut Chart.js, ekspor CSV, dan cetak laporan.
  - **Profil Admin (`admin/profile.php`)**: Informasi akun dan fitur ubah password.
- **Modul Pemilih (`pemilih/`) & Sistem Anti-Double Voting 4 Lapis**:
  - **Bilik Suara Digital (`pemilih/kandidat.php`)**: Kartu kandidat modern dengan foto profil lingkaran, pill nomor urut, tab Visi/Misi, dan **Modal Konfirmasi Keamanan** sebelum suara dikirim.
  - **Pencegahan Double Voting 4 Lapis (`pemilih/simpan_suara.php`)**:
    1. Validasi session pemilih (`voter_id` terpisah dari `admin_id`).
    2. Validasi CSRF & status pemilihan (`dibuka`).
    3. Constraint database `UNIQUE(voter_id)` pada tabel `votes`.
    4. Transaksi PDO (`SELECT ... FOR UPDATE` pada `settings` dan `voters`, `INSERT votes`, `UPDATE voters.status_memilih = 1`, `COMMIT` / `ROLLBACK`).

---

## 2. Struktur Folder Project

```text
evoting/
├── index.php
├── koneksi.php
├── login_admin.php
├── login_pemilih.php
├── login_rfid.php
├── logout.php
├── config/
│   ├── app.php
│   ├── branding.json          (dibuat otomatis saat identitas/logo diubah)
│   ├── database.php
│   └── session.php
├── includes/
│   ├── admin_topbar.php
│   ├── alerts.php
│   ├── auth.php
│   ├── bootstrap.php
│   ├── csrf.php
│   ├── footer.php
│   ├── functions.php
│   ├── header.php
│   ├── navbar.php
│   └── sidebar.php
├── admin/
│   ├── buat_token.php
│   ├── daftar_rfid.php
│   ├── dashboard.php
│   ├── hasil.php
│   ├── kandidat.php
│   ├── kandidat_edit.php
│   ├── kandidat_hapus.php
│   ├── kandidat_tambah.php
│   ├── pemilih.php
│   ├── pemilih_edit.php
│   ├── pemilih_hapus.php
│   ├── pemilih_tambah.php
│   ├── pengaturan.php
│   └── profile.php
├── pemilih/
│   ├── dashboard.php
│   ├── kandidat.php
│   ├── simpan_suara.php
│   └── sukses.php
├── actions/
│   ├── admin_login_process.php
│   ├── kandidat_process.php
│   ├── pemilih_process.php
│   ├── rfid_process.php
│   ├── setting_process.php
│   ├── token_process.php
│   ├── voter_login_process.php
│   └── voter_rfid_process.php
├── assets/
│   ├── css/ (style.css, admin.css, voter.css, responsive.css)
│   ├── img/ (logo.png)
│   └── js/  (app.js, admin.js, voter.js, rfid.js, charts.js)
├── uploads/
│   ├── branding/ (.htaccess proteksi anti-eksekusi PHP)
│   └── kandidat/ (.htaccess proteksi anti-eksekusi PHP)
├── database/
│   ├── evoting_schema.sql
│   └── README.md
└── tests/
    └── test_scenarios.md
```

---

## 3. Database yang Digunakan

- **Nama Database**: `evoting_db` (InnoDB, `utf8mb4`, `utf8mb4_unicode_ci`)
- **Konfigurasi Koneksi (`config/database.php`)**:
  - Host: `127.0.0.1`
  - Database: `evoting_db`
  - Username: `root`
  - Password: *(kosong)*
- **Tabel Utama**: `admins`, `candidates`, `voters`, `votes`, `settings` (lihat `database/evoting_schema.sql` dan `database/README.md`).

---

## 4. Cara Menjalankan Aplikasi

1. Pastikan **Apache** dan **MySQL/MariaDB** di XAMPP sudah berjalan.
2. Pastikan database `evoting_db` sudah tersedia dan terisi data awal.
3. Buka browser dan akses:
   - Halaman Utama: `http://localhost/evoting/`
   - Login Pemilih (Token): `http://localhost/evoting/login_pemilih.php`
   - Login Pemilih (RFID): `http://localhost/evoting/login_rfid.php`
   - Login Admin: `http://localhost/evoting/login_admin.php`

---

## 5. Akun Login & Data Pemilih

- **Administrator**:
  - Username: `admin`
  - Password: `Admin123!`
- **Daftar Data Pemilih (10 Siswa)** (dari `voters`):
  1. Ahmad Fauzan (`XII RPL 1`) — Token: `EV001A` | RFID UID: `A1B2C3D4`
  2. Budi Santoso (`XII RPL 1`) — Token: `EV002B` | RFID UID: `B2C3D4E5`
  3. Citra Amelia (`XII RPL 1`) — Token: `EV003C` | RFID UID: `C3D4E5F6`
  4. Dina Putri (`XII RPL 1`) — Token: `EV004D` | RFID UID: `0009388352`
  5. Eko Pratama (`XII RPL 1`) — Token: `EV005E` | RFID UID: *(belum terdaftar)*
  6. Fajar Nugroho (`XII RPL 1`) — Token: `93JRWV4Q` | RFID UID: `D4E5F6A7`
  7. Gita Permata (`XII RPL 1`) — Token: `5R7KM567` | RFID UID: `E5F6A7B8`
  8. Hendra Wijaya (`XII RPL 2`) — Token: `GRJ5UW4U` | RFID UID: `F6A7B8C9`
  9. Intan Maharani (`XII RPL 2`) — Token: `UBL5AK7Q` | RFID UID: *(belum terdaftar)*
  10. Joko Saputra (`XII RPL 2`) — Token: `GF4A26YM` | RFID UID: *(belum terdaftar)*

---

## 6. Panduan Penggunaan & Cara Menguji RFID

### A. Alur Penggunaan Admin
1. Login melalui `http://localhost/evoting/login_admin.php`.
2. Atur identitas sekolah, logo, dan nama pemilihan di **Pengaturan Pemilihan** (`admin/pengaturan.php`).
3. Periksa kandidat di **Manajemen Kandidat** (`admin/kandidat.php`), tambah/edit/unggah foto jika diperlukan.
4. Periksa data siswa di **Manajemen Pemilih** (`admin/pemilih.php`), buat token di **Generator Token** (`admin/buat_token.php`), dan daftarkan kartu di **Registrasi RFID** (`admin/daftar_rfid.php`).
5. Klik **Buka Pemilihan Sekarang** di **Pengaturan Pemilihan**.
6. Pantau partisipasi secara real-time di **Dashboard** (`admin/dashboard.php`).
7. Setelah pemungutan suara selesai, klik **Tutup Pemilihan Sekarang** di **Pengaturan Pemilihan**.
8. Buka **Hasil Quick Count** (`admin/hasil.php`) untuk melihat kandidat suara terbanyak, rincian perolehan suara, grafik, ekspor CSV, atau mencetak laporan.
9. Jika ingin mengadakan pemilihan organisasi baru (misal OSIS → MPK) dengan daftar siswa yang sama, tutup pemilihan, unduh arsip CSV, lalu gunakan fitur **Mulai Periode Pemilihan Baru (Reset)** di **Pengaturan Pemilihan**.

### B. Alur Penggunaan Pemilih & Cara Menguji RFID
1. **Dengan RFID Reader USB (Keyboard-Wedge)**:
   - Buka halaman **Registrasi RFID** (`admin/daftar_rfid.php`) atau **Login RFID** (`login_rfid.php`).
   - Kolom UID akan otomatis fokus (`autofocus`). Tempelkan kartu RFID ke reader; UID akan terketik otomatis dan indikator berubah menjadi *"Kartu Terdeteksi"*.
2. **Tanpa Hardware (Simulasi Manual)**:
   - Buka `http://localhost/evoting/login_pemilih.php` → pilih tab **Login RFID** (atau langsung ke `login_rfid.php`).
   - Pastikan status pemilihan **DIBUKA** oleh admin.
   - Ketik UID terdaftar (misal `A1B2C3D4`) atau gunakan tab **Login Token** (misal `EV001A`) lalu klik masuk.
3. Di **Bilik Suara** (`pemilih/kandidat.php`), pelajari Visi & Misi kandidat, klik **Jatuhkan Pilihan (Vote)**, lalu klik **Ya, Konfirmasi** pada modal konfirmasi.
4. Setelah suara tersimpan, akun otomatis terkunci (`status_memilih = 1`). Jika pemilihan sudah ditutup dan pemilih tersebut login ulang, halaman login akan menampilkan informasi kandidat dengan perolehan suara terbanyak.

---

## 7. Ringkasan Pengujian

Seluruh skenario pengujian fungsional dan keamanan (autentikasi, CRUD, CSRF, validasi upload file, anti-double voting 4 lapis, isolasi hak akses admin/pemilih, dan Quick Count) terdokumentasi di [`tests/test_scenarios.md`](tests/test_scenarios.md).

---

## 8. Daftar Screenshot yang Disarankan untuk Laporan Ujian

1. Halaman Publik dengan Siluet Sekolah & Profil Kandidat (`index.php`).
2. Login Administrator (`login_admin.php`).
3. Dashboard Administrator & Grafik Partisipasi (`admin/dashboard.php`).
4. Manajemen Kandidat & Modal Detail (`admin/kandidat.php`).
5. Manajemen Pemilih & Generator Token (`admin/pemilih.php`, `admin/buat_token.php`).
6. Registrasi RFID (`admin/daftar_rfid.php`).
7. Pengaturan Pemilihan, Identitas/Logo, & Reset Periode (`admin/pengaturan.php`).
8. Login Pemilih Tab Token & Tab RFID (`login_pemilih.php`).
9. Bilik Suara Digital & Modal Konfirmasi (`pemilih/kandidat.php`).
10. Halaman Sukses Voting (`pemilih/sukses.php`) serta pesan penolakan login ulang / info suara terbanyak saat pemilihan ditutup.
11. Hasil Quick Count, Suara Terbanyak, & Grafik (`admin/hasil.php`).
