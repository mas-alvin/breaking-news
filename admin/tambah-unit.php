<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$formError = '';
$valNama = '';
$valSlug = '';
$valJenis = 'fakultas';
$valSingkatan = '';
$valKeterangan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valNama = trim($_POST['nama'] ?? '');
    $rawSlug = trim($_POST['slug'] ?? '');
    $valSlug = buat_slug($rawSlug !== '' ? $rawSlug : $valNama);
    $jenisInput = $_POST['jenis'] ?? 'fakultas';
    $valJenis = in_array($jenisInput, ['rektorat', 'fakultas', 'lembaga', 'ormawa'], true) ? $jenisInput : 'fakultas';
    $valSingkatan = strtoupper(trim($_POST['singkatan'] ?? ''));
    if ($valSingkatan === '') {
        $valSingkatan = strtoupper($valNama);
    }
    $valKeterangan = trim($_POST['keterangan'] ?? '');

    if ($valNama === '' || $valSlug === '') {
        $formError = 'Nama unit dan slug wajib diisi.';
    } else {
        $safeNama = mysqli_real_escape_string($koneksi, $valNama);
        $safeSlug = mysqli_real_escape_string($koneksi, $valSlug);
        $safeJenis = mysqli_real_escape_string($koneksi, $valJenis);
        $safeSingkatan = mysqli_real_escape_string($koneksi, $valSingkatan);
        $safeKet = mysqli_real_escape_string($koneksi, $valKeterangan);

        $sql = "INSERT INTO unit_kampus (nama, slug, jenis, singkatan, keterangan) VALUES ('$safeNama', '$safeSlug', '$safeJenis', '$safeSingkatan', '$safeKet')";
        if (mysqli_query($koneksi, $sql)) {
            set_flash('Unit "' . $valNama . '" berhasil ditambahkan.', 'success');
            header('Location: ' . url('admin/unit.php'));
            exit;
        }
        $formError = 'Gagal menyimpan unit (slug mungkin sudah digunakan).';
    }
}

$pageTitle = 'Tambah Unit & Fakultas (Admin)';
$adminPageSubtitle = 'Tambah Unit & Fakultas UIM';
$adminActiveTab = 'unit';
$adminPrimaryLinkHref = url('admin/unit.php');
$adminPrimaryLinkLabel = '← Daftar Unit';

$formMode = 'create';
$formHeading = 'Tambah Unit / Fakultas Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-unit-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
