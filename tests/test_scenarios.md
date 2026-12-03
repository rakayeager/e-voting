# Skenario & Hasil Pengujian — E-Voting Sekolah

Pengujian dilakukan terhadap aplikasi yang berjalan di `http://localhost/evoting/` (`Apache` + `PHP 8.0.30` + `MariaDB evoting_db`) melalui skrip uji otomatis end-to-end HTTP + database serta verifikasi kode sumber.

## Hasil Pengujian 35 Skenario Wajib

| No | Nama Pengujian | Langkah Singkat | Hasil yang Diharapkan | Status | Catatan / Bukti |
|---|---|---|---|---|---|
| 1 | Login admin berhasil | Buka `login_admin.php`, isi `admin` / `Admin123!`, submit | Redirect ke `admin/dashboard.php` | PASS | Terverifikasi HTTP + session `admin_id` |
| 2 | Login admin gagal jika password salah | Submit `admin` / `WrongPassword123` | Tetap di `login_admin.php` dengan pesan error | PASS | `password_verify()` menolak hash |
| 3 | Dashboard admin tampil | Akses `admin/dashboard.php` setelah login | Statistik real-time & grafik Chart.js tampil | PASS | Data diambil langsung dari `evoting_db` |
| 4 | Kandidat dapat ditambahkan | Submit form di `admin/kandidat_tambah.php` | Data kandidat tersimpan di `candidates` | PASS | Terverifikasi di DB |
| 5 | Kandidat dapat diedit | Submit perubahan di `admin/kandidat_edit.php` | Nama, kelas, visi, misi terbarui | PASS | Terverifikasi di DB |
| 6 | Kandidat dapat dinonaktifkan | Toggle status / edit `is_active = 0` | `is_active` menjadi `0` | PASS | Terverifikasi di DB |
| 7 | Foto kandidat dapat diunggah | Upload file `.png` valid pada form kandidat | File tersimpan di `uploads/kandidat/` dengan nama acak | PASS | Nama file `cand_<hex>.png` tersimpan |
| 8 | Pemilih dapat ditambahkan | Submit form di `admin/pemilih_tambah.php` | Data pemilih masuk ke `voters` | PASS | Token otomatis dibuat |
| 9 | Pemilih dapat diedit | Submit perubahan di `admin/pemilih_edit.php` | Nama, kelas, RFID terbarui; `status_memilih` tetap aman | PASS | Terverifikasi di `actions/pemilih_process.php` |
| 10 | Token unik berhasil dibuat | Tambah pemilih / akses `admin/buat_token.php` | Token acak unik dibuat via `random_bytes()` | PASS | Panjang 8 karakter kriptografis |
| 11 | UID RFID berhasil didaftarkan | Pilih siswa & simpan UID di `admin/daftar_rfid.php` | Kolom `rfid_uid` terisi di `voters` | PASS | UID `TESTUID99` tersimpan |
| 12 | UID RFID tidak boleh duplikat | Daftarkan UID yang sama untuk siswa lain | Ditolak dengan pesan duplikasi | PASS | Terverifikasi validasi + `UNIQUE KEY` |
| 13 | Login menggunakan token berhasil | Input token valid di `login_pemilih.php` saat pemilihan dibuka | Redirect ke `pemilih/dashboard.php` | PASS | Session `voter_id` terbentuk |
| 14 | Login menggunakan RFID berhasil | Input UID valid di `login_rfid.php` saat pemilihan dibuka | Redirect ke `pemilih/dashboard.php` | PASS | Identitas pemilih sama dengan login token |
| 15 | Token tidak terdaftar ditolak | Input `INVALID999` pada tab Token | Ditolak dengan pesan error jelas | PASS | Tidak ada kebocoran data |
| 16 | UID tidak terdaftar ditolak | Input `NO_SUCH_CARD` pada tab RFID | Ditolak dengan pesan error jelas | PASS | Terverifikasi |
| 17 | Pemilih dapat melihat kandidat | Buka `pemilih/kandidat.php` | Kandidat aktif tampil berurutan | PASS | Hanya kandidat `is_active = 1` |
| 18 | Pemilih dapat memilih satu kandidat | Klik tombol Pilih pada satu kandidat | Modal konfirmasi tampil | PASS | Diatur oleh `assets/js/voter.js` |
| 19 | Konfirmasi voting bekerja | Klik Konfirmasi pada modal | Mengirim POST ke `pemilih/simpan_suara.php` | PASS | Form POST dengan CSRF token |
| 20 | Suara masuk ke database | Submit voting | 1 baris baru masuk ke tabel `votes` | PASS | `SELECT COUNT(*) FROM votes` = 1 |
| 21 | Status pemilih berubah menjadi 1 | Setelah commit transaksi voting | `voters.status_memilih` menjadi `1` | PASS | Terverifikasi di DB |
| 22 | Pemilih tidak dapat memilih dua kali | Kirim POST kedua ke `pemilih/simpan_suara.php` | Ditolak, jumlah baris `votes` tetap `1` | PASS | Dilindungi transaksi + `UNIQUE(voter_id)` |
| 23 | Login ulang token setelah memilih ditolak | Logout lalu login lagi dengan token yang sama | Ditolak: *"Anda sudah menggunakan hak pilih..."* | PASS | Terverifikasi |
| 24 | Login ulang RFID setelah memilih ditolak | Login lagi dengan UID RFID siswa yang sama | Ditolak: *"Anda sudah menggunakan hak pilih..."* | PASS | Terverifikasi |
| 25 | Pemilih tidak dapat voting saat pemilihan ditutup | Login saat `status_pemilihan = 'ditutup'` | Login & voting ditolak | PASS | Terverifikasi |
| 26 | Quick Count tidak tersedia saat pemilihan dibuka | Admin buka `admin/hasil.php` saat status `dibuka` | Menampilkan pesan terkunci, tanpa angka suara | PASS | Terverifikasi |
| 27 | Quick Count tersedia setelah pemilihan ditutup | Admin tutup pemilihan lalu buka `admin/hasil.php` | Menampilkan hasil lengkap, persentase, & pemenang | PASS | Terverifikasi |
| 28 | Grafik menampilkan data aktual | Cek `admin/dashboard.php` & `admin/hasil.php` | Data JS Chart.js diisi dari query PDO aktual | PASS | Menggunakan `LEFT JOIN` agar 0 suara tetap tampil |
| 29 | Pemilih tidak dapat mengakses dashboard admin | Akses `admin/dashboard.php` dengan cookie pemilih | Redirect ke `login_admin.php` | PASS | Session `admin_id` terpisah dari `voter_id` |
| 30 | Admin tidak dapat mengakses endpoint voting tanpa session pemilih | POST ke `pemilih/simpan_suara.php` dengan cookie admin | Redirect ke `login_pemilih.php` | PASS | `require_voter()` memblokir |
| 31 | CSRF token divalidasi | Kirim POST dengan `csrf_token` palsu | Permintaan ditolak dengan pesan CSRF | PASS | `hash_equals()` di `includes/csrf.php` |
| 32 | Upload file tidak aman ditolak | Upload file `.php` ke form kandidat | Ditolak sebelum dipindah ke `uploads/kandidat/` | PASS | Validasi MIME (`finfo`), ekstensi, & `getimagesize()` |
| 33 | Database tetap konsisten jika voting gagal | Simulasi gagal / duplikat pada transaksi voting | Rollback penuh, `status_memilih` tidak berubah | PASS | PDO transaction + `try/catch` |
| 34 | Dua request voting bersamaan tidak hasilkan suara ganda | `SELECT ... FOR UPDATE` + `UNIQUE(voter_id)` | Hanya 1 suara yang dapat masuk | PASS | Row-level locking InnoDB + `uq_vote_voter` |
| 35 | Logout mengakhiri session | Akses `logout.php` lalu akses halaman terproteksi | Session dihapus, akses terproteksi ditolak | PASS | `session_destroy()` + hapus cookie |

## Catatan Pengujian Hardware RFID
- Pengujian RFID dijalankan menggunakan simulasi input UID keyboard-wedge melalui HTTP POST (`TESTUID99`, `TESTUID88`) karena pembaca kartu RFID fisik tidak terpasang di lingkungan server pengujian. Pada perangkat USB RFID Reader tipe keyboard-wedge nyata, reader mengetikkan UID langsung ke input yang sudah di-`autofocus` dan menekan `Enter` secara otomatis.
