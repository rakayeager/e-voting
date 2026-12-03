<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
require_csrf('admin/pemilih.php');

$action = (string)($_POST['action'] ?? '');

try {
    if ($action === 'create') {
        $nama = trim((string)($_POST['nama'] ?? ''));
        $kelas = trim((string)($_POST['kelas'] ?? ''));
        $rfidRaw = strtoupper(trim((string)($_POST['rfid_uid'] ?? '')));
        $rfidUid = $rfidRaw !== '' ? $rfidRaw : null;

        set_old_input([
            'nama' => $nama,
            'kelas' => $kelas,
            'rfid_uid' => $rfidRaw,
        ]);

        if ($nama === '' || $kelas === '') {
            set_flash('danger', 'Nama dan kelas pemilih wajib diisi.');
            redirect('admin/pemilih_tambah.php');
        }

        if ($rfidUid !== null) {
            $dupRfid = $pdo->prepare('SELECT 1 FROM voters WHERE rfid_uid = ? LIMIT 1');
            $dupRfid->execute([$rfidUid]);
            if ($dupRfid->fetchColumn()) {
                set_flash('danger', 'UID RFID "' . $rfidUid . '" sudah terdaftar pada pemilih lain.');
                redirect('admin/pemilih_tambah.php');
            }
        }

        $token = generate_unique_token($pdo, 8);
        $stmt = $pdo->prepare('
            INSERT INTO voters (nama, kelas, token, rfid_uid, status_memilih)
            VALUES (?, ?, ?, ?, 0)
        ');
        $stmt->execute([$nama, $kelas, $token, $rfidUid]);

        clear_old_input();
        set_flash('success', 'Pemilih "' . $nama . '" berhasil ditambahkan dengan token: ' . $token);
        redirect('admin/pemilih.php');
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nama = trim((string)($_POST['nama'] ?? ''));
        $kelas = trim((string)($_POST['kelas'] ?? ''));
        $rfidRaw = strtoupper(trim((string)($_POST['rfid_uid'] ?? '')));
        $rfidUid = $rfidRaw !== '' ? $rfidRaw : null;

        $existingStmt = $pdo->prepare('SELECT * FROM voters WHERE id = ? LIMIT 1');
        $existingStmt->execute([$id]);
        $existing = $existingStmt->fetch();

        if (!$existing) {
            set_flash('danger', 'Data pemilih tidak ditemukan.');
            redirect('admin/pemilih.php');
        }

        if ($nama === '' || $kelas === '') {
            set_flash('danger', 'Nama dan kelas pemilih wajib diisi.');
            redirect('admin/pemilih_edit.php?id=' . $id);
        }

        if ($rfidUid !== null) {
            $dupRfid = $pdo->prepare('SELECT 1 FROM voters WHERE rfid_uid = ? AND id != ? LIMIT 1');
            $dupRfid->execute([$rfidUid, $id]);
            if ($dupRfid->fetchColumn()) {
                set_flash('danger', 'UID RFID "' . $rfidUid . '" sudah digunakan oleh pemilih lain.');
                redirect('admin/pemilih_edit.php?id=' . $id);
            }
        }

        // Note: status_memilih is intentionally NOT editable here to protect vote integrity
        $stmt = $pdo->prepare('UPDATE voters SET nama = ?, kelas = ?, rfid_uid = ? WHERE id = ?');
        $stmt->execute([$nama, $kelas, $rfidUid, $id]);

        set_flash('success', 'Data pemilih berhasil diperbarui.');
        redirect('admin/pemilih.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT status_memilih FROM voters WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $voter = $stmt->fetch();

        if (!$voter) {
            set_flash('danger', 'Pemilih tidak ditemukan.');
            redirect('admin/pemilih.php');
        }

        $voteCheck = $pdo->prepare('SELECT 1 FROM votes WHERE voter_id = ? LIMIT 1');
        $voteCheck->execute([$id]);

        if ((int)$voter['status_memilih'] === 1 || $voteCheck->fetchColumn()) {
            set_flash('warning', 'Pemilih yang sudah memberikan suara tidak dapat dihapus.');
            redirect('admin/pemilih.php');
        }

        $del = $pdo->prepare('DELETE FROM voters WHERE id = ?');
        $del->execute([$id]);

        set_flash('success', 'Data pemilih berhasil dihapus.');
        redirect('admin/pemilih.php');
    }

    set_flash('danger', 'Aksi pemilih tidak dikenal.');
    redirect('admin/pemilih.php');
} catch (Throwable $e) {
    error_log('Pemilih process error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan saat memproses data pemilih.');
    redirect('admin/pemilih.php');
}
