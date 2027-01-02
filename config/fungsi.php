<?php

function session_mulai()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function wajib_login()
{
    session_mulai();
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ' . url('login.php'));
        exit;
    }
}

function set_flash($pesan, $tipe = 'success')
{
    session_mulai();
    $_SESSION['flash_message'] = $pesan;
    $_SESSION['flash_type'] = $tipe;
}

function get_flash()
{
    session_mulai();
    if (!isset($_SESSION['flash_message'])) {
        return null;
    }
    $data = [
        'pesan' => $_SESSION['flash_message'],
        'tipe' => $_SESSION['flash_type'] ?? 'success',
    ];
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    return $data;
}

function buat_slug($teks)
{
    $slug = strtolower(trim((string) $teks));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    return trim((string) $slug, '-');
}

function format_tanggal_id($tanggal, $singkat = false)
{
    if ($tanggal === '' || $tanggal === null) {
        return '-';
    }
    $parts = explode('-', (string) $tanggal);
    if (count($parts) !== 3) {
        return (string) $tanggal;
    }
    $bulanPanjang = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
    $bulanSingkat = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];
    $namaBulan = $singkat
        ? ($bulanSingkat[$parts[1]] ?? $parts[1])
        : ($bulanPanjang[$parts[1]] ?? $parts[1]);

    return $parts[2] . ' ' . $namaBulan . ' ' . $parts[0];
}

function gambar_url($path)
{
    $clean = ltrim((string) $path, '/');
    if ($clean === '') {
        return asset('img/news-hero-rektorat.jpg');
    }
    if (str_starts_with($clean, 'assets/')) {
        return url($clean);
    }
    return asset('img/' . $clean);
}

function upload_gambar($file, $prefix, $gambarLama = '')
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $gambarLama;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return $gambarLama;
    }
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    $targetDir = APP_ROOT . '/assets/img/uploads';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }
    $namaBaru = $prefix . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $namaBaru)) {
        return 'uploads/' . $namaBaru;
    }
    return $gambarLama;
}
