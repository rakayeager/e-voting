<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
require_csrf('admin/kandidat.php');

$action = (string)($_POST['action'] ?? '');

try {
    if ($action === 'create') {
        $nomorUrut = (int)($_POST['nomor_urut'] ?? 0);
        $nama = trim((string)($_POST['nama'] ?? ''));
        $kelas = trim((string)($_POST['kelas'] ?? ''));
        $visi = trim((string)($_POST['visi'] ?? ''));
        $misi = trim((string)($_POST['misi'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        set_old_input([
            'nomor_urut' => $nomorUrut > 0 ? (string)$nomorUrut : '',
            'nama' => $nama,
            'kelas' => $kelas,
            'visi' => $visi,
            'misi' => $misi,
        ]);

        if ($nomorUrut <= 0 || $nama === '' || $kelas === '' || $visi === '' || $misi === '') {
            set_flash('danger', 'Semua field wajib diisi dan nomor urut harus lebih dari 0.');
            redirect('admin/kandidat_tambah.php');
        }

        $dup = $pdo->prepare('SELECT 1 FROM candidates WHERE nomor_urut = ? LIMIT 1');
        $dup->execute([$nomorUrut]);
        if ($dup->fetchColumn()) {
            set_flash('danger', 'Nomor urut ' . $nomorUrut . ' sudah digunakan kandidat lain.');
            redirect('admin/kandidat_tambah.php');
        }

        $upload = handle_candidate_photo_upload($_FILES['foto'] ?? []);
        if (!$upload['success']) {
            set_flash('danger', $upload['error']);
            redirect('admin/kandidat_tambah.php');
        }

        $stmt = $pdo->prepare('
            INSERT INTO candidates (nomor_urut, nama, kelas, foto, visi, misi, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$nomorUrut, $nama, $kelas, $upload['filename'], $visi, $misi, $isActive]);

        clear_old_input();
        set_flash('success', 'Kandidat berhasil ditambahkan.');
        redirect('admin/kandidat.php');
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $nomorUrut = (int)($_POST['nomor_urut'] ?? 0);
        $nama = trim((string)($_POST['nama'] ?? ''));
        $kelas = trim((string)($_POST['kelas'] ?? ''));
        $visi = trim((string)($_POST['visi'] ?? ''));
        $misi = trim((string)($_POST['misi'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $hapusFoto = isset($_POST['hapus_foto']);

        $existingStmt = $pdo->prepare('SELECT * FROM candidates WHERE id = ? LIMIT 1');
        $existingStmt->execute([$id]);
        $existing = $existingStmt->fetch();

        if (!$existing) {
            set_flash('danger', 'Kandidat tidak ditemukan.');
            redirect('admin/kandidat.php');
        }

        if ($nomorUrut <= 0 || $nama === '' || $kelas === '' || $visi === '' || $misi === '') {
            set_flash('danger', 'Semua field wajib diisi dan nomor urut harus lebih dari 0.');
            redirect('admin/kandidat_edit.php?id=' . $id);
        }

        $dup = $pdo->prepare('SELECT 1 FROM candidates WHERE nomor_urut = ? AND id != ? LIMIT 1');
        $dup->execute([$nomorUrut, $id]);
        if ($dup->fetchColumn()) {
            set_flash('danger', 'Nomor urut ' . $nomorUrut . ' sudah digunakan kandidat lain.');
            redirect('admin/kandidat_edit.php?id=' . $id);
        }

        $newFilename = $existing['foto'];
        if ($hapusFoto && !empty($existing['foto'])) {
            safe_delete_candidate_photo($existing['foto']);
            $newFilename = null;
        }

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = handle_candidate_photo_upload($_FILES['foto'], $newFilename);
            if (!$upload['success']) {
                set_flash('danger', $upload['error']);
                redirect('admin/kandidat_edit.php?id=' . $id);
            }
            $newFilename = $upload['filename'];
        }

        $stmt = $pdo->prepare('
            UPDATE candidates
            SET nomor_urut = ?, nama = ?, kelas = ?, foto = ?, visi = ?, misi = ?, is_active = ?
            WHERE id = ?
        ');
        $stmt->execute([$nomorUrut, $nama, $kelas, $newFilename, $visi, $misi, $isActive, $id]);

        set_flash('success', 'Data kandidat berhasil diperbarui.');
        redirect('admin/kandidat.php');
    }

    if ($action === 'toggle_status') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE candidates SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?');
        $stmt->execute([$id]);
        set_flash('success', 'Status keaktifan kandidat berhasil diubah.');
        redirect('admin/kandidat.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('
            SELECT c.foto, COUNT(v.id) AS jumlah_suara
            FROM candidates c
            LEFT JOIN votes v ON v.candidate_id = c.id
            WHERE c.id = ?
            GROUP BY c.id
            LIMIT 1
        ');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            set_flash('danger', 'Kandidat tidak ditemukan.');
            redirect('admin/kandidat.php');
        }

        if ((int)$row['jumlah_suara'] > 0) {
            set_flash('warning', 'Kandidat sudah memiliki suara dan tidak dapat dihapus secara fisik. Silakan nonaktifkan.');
            redirect('admin/kandidat.php');
        }

        $del = $pdo->prepare('DELETE FROM candidates WHERE id = ?');
        $del->execute([$id]);
        safe_delete_candidate_photo($row['foto']);

        set_flash('success', 'Kandidat berhasil dihapus.');
        redirect('admin/kandidat.php');
    }

    set_flash('danger', 'Aksi kandidat tidak dikenal.');
    redirect('admin/kandidat.php');
} catch (Throwable $e) {
    error_log('Kandidat process error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan saat memproses data kandidat.');
    redirect('admin/kandidat.php');
}
