<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
require_csrf('admin/pengaturan.php');

$action = (string)($_POST['action'] ?? '');
$adminId = (int)$_SESSION['admin_id'];

try {
    if ($action === 'update_name') {
        $nama = trim((string)($_POST['nama_pemilihan'] ?? ''));
        if ($nama === '') {
            set_flash('danger', 'Nama pemilihan wajib diisi.');
            redirect('admin/pengaturan.php');
        }

        $pdo->beginTransaction();
        $lock = $pdo->query('SELECT id FROM settings WHERE id = 1 FOR UPDATE')->fetch();
        if ($lock) {
            $stmt = $pdo->prepare('UPDATE settings SET nama_pemilihan = ?, updated_by = ? WHERE id = 1');
            $stmt->execute([$nama, $adminId]);
        }
        $pdo->commit();

        set_flash('success', 'Nama pemilihan berhasil diperbarui.');
        redirect('admin/pengaturan.php');
    }

    if ($action === 'toggle_status') {
        $targetStatus = (string)($_POST['target_status'] ?? '');
        if (!in_array($targetStatus, ['dibuka', 'ditutup'], true)) {
            set_flash('danger', 'Status pemilihan tidak valid.');
            redirect('admin/pengaturan.php');
        }

        if ($targetStatus === 'dibuka') {
            $activeCandCount = (int)$pdo->query('SELECT COUNT(*) FROM candidates WHERE is_active = 1')->fetchColumn();
            if ($activeCandCount === 0) {
                set_flash('warning', 'Tidak dapat membuka pemilihan karena belum ada kandidat aktif.');
                redirect('admin/pengaturan.php');
            }
        }

        $pdo->beginTransaction();
        $pdo->query('SELECT id FROM settings WHERE id = 1 FOR UPDATE')->fetch();

        if ($targetStatus === 'dibuka') {
            $stmt = $pdo->prepare('UPDATE settings SET status_pemilihan = "dibuka", waktu_dibuka = NOW(), updated_by = ? WHERE id = 1');
            $stmt->execute([$adminId]);
        } else {
            $stmt = $pdo->prepare('UPDATE settings SET status_pemilihan = "ditutup", waktu_ditutup = NOW(), updated_by = ? WHERE id = 1');
            $stmt->execute([$adminId]);
        }
        $pdo->commit();

        set_flash('success', 'Status pemilihan berhasil diubah menjadi ' . strtoupper($targetStatus) . '.');
        redirect('admin/pengaturan.php');
    }

    if ($action === 'update_branding') {
        $appName = trim((string)($_POST['app_name'] ?? ''));
        $appSchool = trim((string)($_POST['app_school'] ?? ''));

        if ($appName === '' || $appSchool === '') {
            set_flash('danger', 'Teks judul aplikasi dan subjudul sekolah wajib diisi.');
            redirect('admin/pengaturan.php');
        }

        $current = get_branding();
        $newLogo = $current['logo'];

        if (isset($_FILES['app_logo']) && $_FILES['app_logo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = handle_branding_logo_upload($_FILES['app_logo'], $current['logo']);
            if (!$upload['success']) {
                set_flash('danger', $upload['error']);
                redirect('admin/pengaturan.php');
            }
            $newLogo = $upload['filename'];
        }

        if (!save_branding([
            'app_name'   => $appName,
            'app_school' => $appSchool,
            'logo'       => $newLogo,
        ])) {
            set_flash('danger', 'Gagal menyimpan pengaturan identitas aplikasi.');
            redirect('admin/pengaturan.php');
        }

        set_flash('success', 'Identitas dan logo aplikasi berhasil diperbarui.');
        redirect('admin/pengaturan.php');
    }

    if ($action === 'reset_logo') {
        $current = get_branding();
        if (!empty($current['logo'])) {
            $oldPath = BASE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'branding' . DIRECTORY_SEPARATOR . basename($current['logo']);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }
        save_branding([
            'app_name'   => $current['app_name'],
            'app_school' => $current['app_school'],
            'logo'       => null,
        ]);

        set_flash('success', 'Logo berhasil dikembalikan ke logo default.');
        redirect('admin/pengaturan.php');
    }

    if ($action === 'reset_election') {
        $adminPassword = (string)($_POST['admin_password'] ?? '');
        $newElectionName = trim((string)($_POST['new_election_name'] ?? ''));
        $deactivateCandidates = isset($_POST['deactivate_candidates']);

        if ($adminPassword === '') {
            set_flash('danger', 'Password administrator wajib diisi untuk mengonfirmasi reset pemilihan.');
            redirect('admin/pengaturan.php');
        }

        $admStmt = $pdo->prepare('SELECT password FROM admins WHERE id = ? LIMIT 1');
        $admStmt->execute([$adminId]);
        $admHash = $admStmt->fetchColumn();

        if (!$admHash || !password_verify($adminPassword, (string)$admHash)) {
            set_flash('danger', 'Password administrator salah. Reset pemilihan dibatalkan.');
            redirect('admin/pengaturan.php');
        }

        $pdo->beginTransaction();
        $lock = $pdo->query('SELECT status_pemilihan FROM settings WHERE id = 1 FOR UPDATE')->fetch();
        if (!$lock || $lock['status_pemilihan'] !== 'ditutup') {
            $pdo->rollBack();
            set_flash('warning', 'Pemilihan harus berstatus DITUTUP sebelum melakukan reset periode.');
            redirect('admin/pengaturan.php');
        }

        // Clear votes, reset voter status_memilih, optionally deactivate old candidates
        $pdo->exec('DELETE FROM votes');
        $pdo->exec('UPDATE voters SET status_memilih = 0');
        if ($deactivateCandidates) {
            $pdo->exec('UPDATE candidates SET is_active = 0');
        }

        if ($newElectionName !== '') {
            $updSet = $pdo->prepare('UPDATE settings SET nama_pemilihan = ?, waktu_dibuka = NULL, waktu_ditutup = NULL, updated_by = ? WHERE id = 1');
            $updSet->execute([$newElectionName, $adminId]);
        } else {
            $updSet = $pdo->prepare('UPDATE settings SET waktu_dibuka = NULL, waktu_ditutup = NULL, updated_by = ? WHERE id = 1');
            $updSet->execute([$adminId]);
        }

        $pdo->commit();

        set_flash('success', 'Periode pemilihan berhasil direset. Seluruh siswa dapat memilih kembali pada periode baru.');
        redirect('admin/pengaturan.php');
    }

    set_flash('danger', 'Aksi pengaturan tidak dikenal.');
    redirect('admin/pengaturan.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Setting process error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan saat menyimpan pengaturan pemilihan.');
    redirect('admin/pengaturan.php');
}
