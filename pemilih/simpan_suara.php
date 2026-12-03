<?php
/**
 * Transactional Vote Submission Endpoint (4-Layer Anti-Double Voting)
 */
require_once dirname(__DIR__) . '/includes/bootstrap.php';

// Layer 1: Session authentication check (strictly voter session, never admin)
require_voter();

// Layer 2a: POST & CSRF validation
require_csrf('pemilih/kandidat.php');

$voterId = (int)$_SESSION['voter_id'];
$candidateId = (int)($_POST['candidate_id'] ?? 0);

if ($candidateId <= 0) {
    set_flash('danger', 'Pilihan kandidat tidak valid.');
    redirect('pemilih/kandidat.php');
}

try {
    // Layer 4: Database Transaction with consistent lock ordering (settings -> voters -> votes)
    $pdo->beginTransaction();

    // 1. Lock settings row and verify election is open
    $settingsStmt = $pdo->query('SELECT status_pemilihan FROM settings WHERE id = 1 FOR UPDATE');
    $settings = $settingsStmt->fetch();
    if (!$settings || $settings['status_pemilihan'] !== 'dibuka') {
        $pdo->rollBack();
        set_flash('warning', 'Pemilihan sedang ditutup. Suara tidak dapat disimpan.');
        redirect('pemilih/dashboard.php');
    }

    // 2. Lock voter row and verify status_memilih = 0
    $voterStmt = $pdo->prepare('SELECT id, status_memilih FROM voters WHERE id = ? FOR UPDATE');
    $voterStmt->execute([$voterId]);
    $voter = $voterStmt->fetch();

    if (!$voter) {
        $pdo->rollBack();
        set_flash('danger', 'Data pemilih tidak valid.');
        redirect('login_pemilih.php');
    }

    if ((int)$voter['status_memilih'] !== 0) {
        $pdo->rollBack();
        set_flash('danger', 'Anda sudah menggunakan hak pilih. Setiap siswa hanya dapat memberikan satu suara.');
        redirect('pemilih/sukses.php');
    }

    // 3. Double-check votes table before insert
    $voteExistsStmt = $pdo->prepare('SELECT 1 FROM votes WHERE voter_id = ? LIMIT 1');
    $voteExistsStmt->execute([$voterId]);
    if ($voteExistsStmt->fetchColumn()) {
        $pdo->rollBack();
        set_flash('danger', 'Anda sudah menggunakan hak pilih. Setiap siswa hanya dapat memberikan satu suara.');
        redirect('pemilih/sukses.php');
    }

    // 4. Verify selected candidate exists and is active
    $candStmt = $pdo->prepare('SELECT id FROM candidates WHERE id = ? AND is_active = 1 LIMIT 1');
    $candStmt->execute([$candidateId]);
    if (!$candStmt->fetchColumn()) {
        $pdo->rollBack();
        set_flash('danger', 'Kandidat tidak ditemukan atau sudah tidak aktif.');
        redirect('pemilih/kandidat.php');
    }

    // 5. Insert vote (protected by Layer 3: UNIQUE KEY uq_vote_voter on voter_id)
    $insertVote = $pdo->prepare('INSERT INTO votes (voter_id, candidate_id, created_at) VALUES (?, ?, NOW())');
    $insertVote->execute([$voterId, $candidateId]);

    // 6. Mark voter as having voted
    $updateVoter = $pdo->prepare('UPDATE voters SET status_memilih = 1 WHERE id = ? AND status_memilih = 0');
    $updateVoter->execute([$voterId]);

    if ($updateVoter->rowCount() !== 1) {
        throw new RuntimeException('Gagal memperbarui status pemilih secara konsisten.');
    }

    $pdo->commit();

    $_SESSION['vote_just_submitted'] = true;
    redirect('pemilih/sukses.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Vote PDO error (voter_id=' . $voterId . '): ' . $e->getMessage());

    // Handle UNIQUE constraint violation (SQLSTATE 23000) safely
    if ($e->getCode() === '23000') {
        set_flash('danger', 'Anda sudah menggunakan hak pilih. Setiap siswa hanya dapat memberikan satu suara.');
        redirect('pemilih/sukses.php');
    }

    set_flash('danger', 'Terjadi kesalahan saat menyimpan suara. Silakan coba lagi.');
    redirect('pemilih/kandidat.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Vote general error (voter_id=' . $voterId . '): ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan sistem saat menyimpan suara.');
    redirect('pemilih/kandidat.php');
}
