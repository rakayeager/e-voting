# Dokumentasi Database `evoting_db`

Database menggunakan **MySQL / MariaDB** dengan engine **InnoDB**, charset **utf8mb4**, dan collation **utf8mb4_unicode_ci**.

## Daftar Tabel Utama

1. **`admins`**: Menyimpan akun administrator (`id`, `username` UNIQUE, `password` Bcrypt).
2. **`candidates`**: Menyimpan data kandidat (`nomor_urut` UNIQUE, `nama`, `kelas`, `foto`, `visi`, `misi`, `is_active`).
3. **`voters`**: Menyimpan data pemilih siswa (`nama`, `kelas`, `token` UNIQUE, `rfid_uid` UNIQUE NULL, `status_memilih` 0/1).
4. **`votes`**: Menyimpan suara masuk (`voter_id` UNIQUE FK ke `voters.id`, `candidate_id` FK ke `candidates.id`, `created_at`). Constraint `UNIQUE(voter_id)` mencegah suara ganda di level database.
5. **`settings`**: Konfigurasi singleton (`id = 1`, `nama_pemilihan`, `status_pemilihan` ENUM `'dibuka'`/`'ditutup'`, `waktu_dibuka`, `waktu_ditutup`, `updated_by`).
