<?php
/**
 * Application Configuration
 * E-Voting Sekolah — Sistem Pemilihan Ketua Organisasi Berbasis Web dan RFID
 */

date_default_timezone_set('Asia/Jakarta');

define('APP_NAME', 'E-Voting Sekolah');
define('APP_SUBTITLE', 'Sistem Pemilihan Ketua Organisasi');
define('APP_SCHOOL', 'SMK Negeri — XII RPL 1');
define('BASE_PATH', dirname(__DIR__));

// Auto-detect base URL relative to document root, defaulting to /evoting
if (!defined('BASE_URL')) {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: '') : '';
    $basePathNorm = str_replace('\\', '/', realpath(BASE_PATH) ?: BASE_PATH);
    if ($docRoot !== '' && strpos($basePathNorm, $docRoot) === 0) {
        $rel = substr($basePathNorm, strlen($docRoot));
        define('BASE_URL', rtrim($rel, '/'));
    } else {
        define('BASE_URL', '/evoting');
    }
}

define('SESSION_TIMEOUT', 1800); // 30 minutes
define('UPLOAD_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'kandidat');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
]);
