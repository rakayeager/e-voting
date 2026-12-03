<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
require_csrf('admin/buat_token.php');

$action = (string)($_POST['action'] ?? '');

try {
    if ($action === 'generate_single') {
        $voterId = (int)($_POST['voter_id'] ?? 0);
        $stmt = $pdo->prepare('SELECT id, nama, status_memilih FROM voters WHERE id = ? LIMIT 1');
        $stmt->execute([$voterId]);
        $voter = $stmt->fetch();

        if (!$voter) {
            set_flash('danger', 'Pemilih tidak ditemukan.');
            redirect('admin/buat_token.php');
        }

        if ((int)$voter['status_memilih'] === 1) {
            set_flash('warning', 'Token tidak dapat diubah karena pemilih sudah menggunakan hak pilihnya.');
            redirect('admin/buat_token.php');
        }

        $newToken = generate_unique_token($pdo, 8);
        $upd = $pdo->prepare('UPDATE voters SET token = ? WHERE id = ? AND status_memilih = 0');
        $upd->execute([$newToken, $voterId]);

        set_flash('success', 'Token baru untuk ' . $voter['nama'] . ' berhasil dibuat: ' . $newToken);
        redirect('admin/buat_token.php');
    }

    if ($action === 'generate_bulk_unvoted') {
        $unvotedIds = $pdo->query('SELECT id FROM voters WHERE status_memilih = 0')->fetchAll(PDO::FETCH_COLUMN);
        if (empty($unvotedIds)) {
            set_flash('info', 'Tidak ada pemilih yang berstatus belum memilih.');
            redirect('admin/buat_token.php');
        }

        $upd = $pdo->prepare('UPDATE voters SET token = ? WHERE id = ? AND status_memilih = 0');
        $count = 0;
        $pdo->beginTransaction();
        foreach ($unvotedIds as $vid) {
            $newToken = generate_unique_token($pdo, 8);
            $upd->execute([$newToken, (int)$vid]);
            $count++;
        }
        $pdo->commit();

        set_flash('success', 'Berhasil membuat token kriptografis baru untuk ' . $count . ' pemilih.');
        redirect('admin/buat_token.php');
    }

    set_flash('danger', 'Aksi generator token tidak dikenal.');
    redirect('admin/buat_token.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Token process error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan saat memproses token.');
    redirect('admin/buat_token.php');
}
