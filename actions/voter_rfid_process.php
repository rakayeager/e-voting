<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

require_csrf('login_rfid.php');

$rfidUid = strtoupper(trim((string)($_POST['rfid_uid'] ?? '')));
set_old_input(['rfid_uid' => $rfidUid]);

if ($rfidUid === '') {
    set_flash('danger', 'UID RFID wajib diisi atau ditempelkan pada reader.');
    redirect('login_rfid.php');
}

try {
    $settings = get_election_settings($pdo);
    $isOpen = ($settings['status_pemilihan'] ?? 'ditutup') === 'dibuka';

    $stmt = $pdo->prepare('SELECT id, nama, kelas, token, rfid_uid, status_memilih FROM voters WHERE rfid_uid = ? LIMIT 1');
    $stmt->execute([$rfidUid]);
    $voter = $stmt->fetch();

    if ($voter) {
        $voteCheck = $pdo->prepare('SELECT 1 FROM votes WHERE voter_id = ? LIMIT 1');
        $voteCheck->execute([$voter['id']]);
        $hasVoteRow = (bool)$voteCheck->fetchColumn();
        $alreadyVoted = ((int)$voter['status_memilih'] === 1 || $hasVoteRow);

        if (!$isOpen && $alreadyVoted) {
            clear_old_input();
            $_SESSION['closed_winner_notice'] = [
                'nama_pemilihan' => $settings['nama_pemilihan'] ?? APP_SUBTITLE,
                'voter_nama'     => $voter['nama'],
                'summary'        => get_top_candidates_summary($pdo),
            ];
            redirect('login_rfid.php');
        }
    }

    if (!$isOpen) {
        set_flash('warning', 'Pemilihan saat ini sedang ditutup oleh administrator.');
        redirect('login_rfid.php');
    }

    if (!$voter) {
        set_flash('danger', 'UID RFID tidak dikenal atau belum terdaftar pada sistem.');
        redirect('login_rfid.php');
    }

    if ($alreadyVoted) {
        set_flash('danger', 'Anda sudah menggunakan hak pilih. Setiap siswa hanya dapat memberikan satu suara.');
        redirect('login_rfid.php');
    }

    clear_old_input();
    login_voter($voter);
    set_flash('success', 'Kartu RFID terverifikasi. Selamat datang, ' . $voter['nama'] . '.');
    redirect('pemilih/dashboard.php');
} catch (Throwable $e) {
    error_log('Voter RFID login error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan sistem saat memverifikasi kartu RFID.');
    redirect('login_rfid.php');
}
