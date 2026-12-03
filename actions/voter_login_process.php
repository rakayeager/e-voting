<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

require_csrf('login_pemilih.php');

$token = strtoupper(trim((string)($_POST['token'] ?? '')));
set_old_input(['token' => $token]);

if ($token === '') {
    set_flash('danger', 'Kode token wajib diisi.');
    redirect('login_pemilih.php');
}

try {
    $settings = get_election_settings($pdo);
    $isOpen = ($settings['status_pemilihan'] ?? 'ditutup') === 'dibuka';

    $stmt = $pdo->prepare('SELECT id, nama, kelas, token, rfid_uid, status_memilih FROM voters WHERE token = ? LIMIT 1');
    $stmt->execute([$token]);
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
            redirect('login_pemilih.php');
        }
    }

    if (!$isOpen) {
        set_flash('warning', 'Pemilihan saat ini sedang ditutup oleh administrator.');
        redirect('login_pemilih.php');
    }

    if (!$voter) {
        set_flash('danger', 'Token tidak terdaftar atau tidak valid.');
        redirect('login_pemilih.php');
    }

    if ($alreadyVoted) {
        set_flash('danger', 'Anda sudah menggunakan hak pilih. Setiap siswa hanya dapat memberikan satu suara.');
        redirect('login_pemilih.php');
    }

    clear_old_input();
    login_voter($voter);
    set_flash('success', 'Selamat datang, ' . $voter['nama'] . '. Silakan gunakan hak pilih Anda.');
    redirect('pemilih/dashboard.php');
} catch (Throwable $e) {
    error_log('Voter token login error: ' . $e->getMessage());
    set_flash('danger', 'Terjadi kesalahan sistem saat memverifikasi token.');
    redirect('login_pemilih.php');
}
