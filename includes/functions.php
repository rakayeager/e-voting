<?php
/**
 * Shared Helper Functions
 */

/**
 * Escape output for HTML context (XSS protection).
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build an application URL.
 */
function base_url(string $path = ''): string
{
    $base = defined('BASE_URL') ? BASE_URL : '/evoting';
    $clean = ltrim($path, '/');
    return $clean === '' ? ($base === '' ? '/' : $base . '/') : $base . '/' . $clean;
}

/**
 * Redirect to an internal path and terminate execution.
 */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Add a flash message to the session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and clear all flash messages.
 */
function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return is_array($messages) ? $messages : [];
}

/**
 * Fetch the singleton election settings row (id = 1).
 */
function get_election_settings(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM settings WHERE id = 1 LIMIT 1');
    $settings = $stmt->fetch();
    if (!$settings) {
        return [
            'id'               => 1,
            'nama_pemilihan'   => 'Pemilihan Ketua Organisasi Sekolah',
            'status_pemilihan' => 'ditutup',
            'waktu_dibuka'     => null,
            'waktu_ditutup'    => null,
            'updated_by'       => null,
        ];
    }
    return $settings;
}

/**
 * Generate a cryptographically secure, unambiguous unique voter token.
 */
function generate_unique_token(PDO $pdo, int $length = 8): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $maxIdx = strlen($alphabet) - 1;
    $checkStmt = $pdo->prepare('SELECT 1 FROM voters WHERE token = ? LIMIT 1');

    for ($attempt = 0; $attempt < 20; $attempt++) {
        $bytes = random_bytes($length);
        $token = '';
        for ($i = 0; $i < $length; $i++) {
            $token .= $alphabet[ord($bytes[$i]) % ($maxIdx + 1)];
        }
        $checkStmt->execute([$token]);
        if (!$checkStmt->fetchColumn()) {
            return $token;
        }
    }

    // Fallback longer token
    return strtoupper(bin2hex(random_bytes(5)));
}

/**
 * Format datetime string to readable Indonesian format.
 */
function format_datetime(?string $datetime): string
{
    if (empty($datetime)) {
        return '-';
    }
    $ts = strtotime($datetime);
    if ($ts === false) {
        return '-';
    }
    return date('d/m/Y H:i', $ts) . ' WIB';
}

/**
 * Validate and store an uploaded candidate photo securely.
 * Returns array ['success' => bool, 'filename' => ?string, 'error' => ?string].
 */
function handle_candidate_photo_upload(array $file, ?string $oldFilename = null): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => $oldFilename, 'error' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal mengunggah file foto (kode error: ' . (int)$file['error'] . ').'];
    }

    if ($file['size'] <= 0 || $file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran foto maksimal 2 MB.'];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'filename' => null, 'error' => 'File upload tidak valid.'];
    }

    // Validate MIME type via finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_MIMES[$mime])) {
        return ['success' => false, 'filename' => null, 'error' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'];
    }

    // Validate extension
    $origExt = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($origExt, $allowedExts, true)) {
        return ['success' => false, 'filename' => null, 'error' => 'Ekstensi file foto tidak diizinkan.'];
    }

    // Verify image integrity
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        return ['success' => false, 'filename' => null, 'error' => 'File bukan gambar yang valid.'];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $ext = ALLOWED_IMAGE_MIMES[$mime];
    $newFilename = 'cand_' . bin2hex(random_bytes(10)) . '.' . $ext;
    $destPath = UPLOAD_DIR . DIRECTORY_SEPARATOR . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal menyimpan file foto ke server.'];
    }

    if (!empty($oldFilename) && $oldFilename !== $newFilename) {
        safe_delete_candidate_photo($oldFilename);
    }

    return ['success' => true, 'filename' => $newFilename, 'error' => null];
}

/**
 * Safely delete a candidate photo inside UPLOAD_DIR.
 */
function safe_delete_candidate_photo(?string $filename): void
{
    if (empty($filename)) {
        return;
    }
    $safeName = basename($filename);
    if ($safeName !== $filename) {
        return;
    }
    $target = UPLOAD_DIR . DIRECTORY_SEPARATOR . $safeName;
    if (is_file($target)) {
        @unlink($target);
    }
}

/**
 * Return candidate photo URL or null if no valid photo exists.
 */
function candidate_photo_url(?string $filename): ?string
{
    if (empty($filename)) {
        return null;
    }
    $safeName = basename($filename);
    if (is_file(UPLOAD_DIR . DIRECTORY_SEPARATOR . $safeName)) {
        return base_url('uploads/kandidat/' . rawurlencode($safeName));
    }
    return null;
}

/**
 * Store old form input in session for UX on validation error.
 */
function set_old_input(array $data): void
{
    $_SESSION['old_input'] = $data;
}

function old_input(string $key, string $default = ''): string
{
    $val = $_SESSION['old_input'][$key] ?? $default;
    return (string)$val;
}

function clear_old_input(): void
{
    unset($_SESSION['old_input']);
}

/**
 * Get application branding settings (app_name, app_school, logo) from config/branding.json.
 */
function get_branding(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $defaults = [
        'app_name'   => APP_NAME,
        'app_school' => APP_SCHOOL,
        'logo'       => null,
    ];

    $file = BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'branding.json';
    if (is_file($file)) {
        $raw = @file_get_contents($file);
        $data = json_decode((string)$raw, true);
        if (is_array($data)) {
            $cached = [
                'app_name'   => trim((string)($data['app_name'] ?? '')) !== '' ? (string)$data['app_name'] : $defaults['app_name'],
                'app_school' => trim((string)($data['app_school'] ?? '')) !== '' ? (string)$data['app_school'] : $defaults['app_school'],
                'logo'       => !empty($data['logo']) ? (string)$data['logo'] : null,
            ];
            return $cached;
        }
    }

    $cached = $defaults;
    return $cached;
}

/**
 * Save application branding settings to config/branding.json.
 */
function save_branding(array $branding): bool
{
    $file = BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'branding.json';
    $payload = json_encode([
        'app_name'   => (string)($branding['app_name'] ?? APP_NAME),
        'app_school' => (string)($branding['app_school'] ?? APP_SCHOOL),
        'logo'       => !empty($branding['logo']) ? basename((string)$branding['logo']) : null,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return @file_put_contents($file, $payload) !== false;
}

/**
 * Return the URL of the active application logo (custom or default).
 */
function branding_logo_url(): string
{
    $branding = get_branding();
    if (!empty($branding['logo'])) {
        $safeName = basename($branding['logo']);
        $customPath = BASE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'branding' . DIRECTORY_SEPARATOR . $safeName;
        if (is_file($customPath)) {
            return base_url('uploads/branding/' . rawurlencode($safeName));
        }
    }
    return base_url('assets/img/logo.png');
}

/**
 * Validate and store an uploaded branding logo securely.
 */
function handle_branding_logo_upload(array $file, ?string $oldFilename = null): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => $oldFilename, 'error' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal mengunggah logo (kode error: ' . (int)$file['error'] . ').'];
    }

    if ($file['size'] <= 0 || $file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran logo maksimal 2 MB.'];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'filename' => null, 'error' => 'File upload tidak valid.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_MIMES[$mime])) {
        return ['success' => false, 'filename' => null, 'error' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.'];
    }

    $origExt = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if (!in_array($origExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return ['success' => false, 'filename' => null, 'error' => 'Ekstensi file logo tidak diizinkan.'];
    }

    if (@getimagesize($file['tmp_name']) === false) {
        return ['success' => false, 'filename' => null, 'error' => 'File bukan gambar yang valid.'];
    }

    $brandingDir = BASE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'branding';
    if (!is_dir($brandingDir)) {
        mkdir($brandingDir, 0755, true);
    }

    $ext = ALLOWED_IMAGE_MIMES[$mime];
    $newFilename = 'logo_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destPath = $brandingDir . DIRECTORY_SEPARATOR . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal menyimpan file logo ke server.'];
    }

    if (!empty($oldFilename) && $oldFilename !== $newFilename) {
        $oldPath = $brandingDir . DIRECTORY_SEPARATOR . basename($oldFilename);
        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    return ['success' => true, 'filename' => $newFilename, 'error' => null];
}

/**
 * Fetch top candidate(s) summary (only call when election is closed).
 */
function get_top_candidates_summary(PDO $pdo): array
{
    $rows = $pdo->query('
        SELECT c.id, c.nomor_urut, c.nama, c.kelas, c.foto, COUNT(v.id) AS jumlah_suara
        FROM candidates c
        LEFT JOIN votes v ON v.candidate_id = c.id
        GROUP BY c.id
        ORDER BY jumlah_suara DESC, c.nomor_urut ASC
    ')->fetchAll();

    $totalSah = 0;
    $maxVotes = 0;
    foreach ($rows as $r) {
        $v = (int)$r['jumlah_suara'];
        $totalSah += $v;
        if ($v > $maxVotes) {
            $maxVotes = $v;
        }
    }

    $leaders = [];
    if ($maxVotes > 0) {
        foreach ($rows as $r) {
            if ((int)$r['jumlah_suara'] === $maxVotes) {
                $r['persentase'] = $totalSah > 0 ? round(((int)$r['jumlah_suara'] / $totalSah) * 100, 1) : 0.0;
                $leaders[] = $r;
            }
        }
    }

    return [
        'total_suara_sah' => $totalSah,
        'max_votes'       => $maxVotes,
        'is_tie'          => count($leaders) > 1,
        'leaders'         => $leaders,
    ];
}
