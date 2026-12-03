<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
require_csrf('admin/daftar_rfid.php');

$action = (string)($_POST['action'] ?? '');
$voterId = (int)($_POST['voter_id'] ?? 0);

try {
    $stmt = $pdo->prepare('SELECT id, nama FROM voters WHERE id = ? LIMIT 1');
    $stmt->execute([$voterId]);
    $voter = $stmt->fetch();

    if (!$voter) {
        set_flash('danger', 'Siswa tidak ditemukan.');
        redirect('admin/daftar_rfid.php');
    }

    if ($action === 'save_uid') {
        $rfidUid = strtoupper(trim((string)($_POST['rfid_uid'] ?? '')));
        if ($rfidUid === '') {
            set_flash('danger', 'UID RFID wajib diisi.');
            redirect('admin/daftar_rfid.php?voter_id=' . $voterId);
        }

        $dup = $pdo->prepare('SELECT nama FROM voters WHERE rfid_uid = ? AND id != ? LIMIT 1');
        $dup->execute([$rfidUid, $voterId]);
        $owner = $dup->fetchColumn();
        if ($owner) {
            set_flash('danger', 'UID RFID "' . $rfidUid . '" sudah terdaftar atas nama ' . $owner . '.');
            redirect('admin/daftar_rfid.php?voter_id=' . $voterId);
        }

        $upd = $pdo->prepare('UPDATE voters SET rfid_uid = ? WHERE id = ?');
        $upd->execute([$rfidUid, $voterId]);

        set_flash('success', 'UID RFID "' . $rfidUid . '" berhasil didaftarkan untuk ' . $voter['nama'] . '.');
        redirect('admin/daftar_rfid.php');
    }

    if ($action === 'clear_uid') {
        $upd = $pdo->prepare('UPDATE voters SET rfid_uid = NULL WHERE id = ?');
        $upd->execute([$voterId]);

        set_flash('success', 'UID RFID untuk ' . $voter['nama'] . ' berhasil dihapus.');
        redirect('admin/daftar_rfid.php');
    }

    set_flash('danger', 'Aksi RFID tidak dikenal.');
    redirect('admin/daftar_rfid.php');
} catch (Throwable $e) {
    error_log('RFID process error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan saat memproses UID RFID.');
    redirect('admin/daftar_rfid.php');
}
