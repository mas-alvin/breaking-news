<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$hasil = mysqli_query($koneksi, "SELECT * FROM unit_kampus WHERE id = $editId LIMIT 1");
$unit = $hasil ? mysqli_fetch_assoc($hasil) : null;

if (!$unit) {
    set_flash('Data unit kampus tidak ditemukan.', 'danger');
    header('Location: ' . url('admin/unit.php'));
    exit;
}

$formError = '';
$valId = $unit['id'];
$valNama = $unit['nama'];
$valSlug = $unit['slug'];
$valJenis = $unit['jenis'];
$valSingkatan = $unit['singkatan'];
$valKeterangan = $unit['keterangan'];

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

        $sql = "UPDATE unit_kampus SET nama = '$safeNama', slug = '$safeSlug', jenis = '$safeJenis', singkatan = '$safeSingkatan', keterangan = '$safeKet' WHERE id = $editId";
        if (mysqli_query($koneksi, $sql)) {
            set_flash('Perubahan unit "' . $valNama . '" berhasil disimpan.', 'success');
            header('Location: ' . url('admin/unit.php'));
            exit;
        }
        $formError = 'Gagal memperbarui unit (slug mungkin sudah digunakan).';
    }
}

$pageTitle = 'Edit Unit #' . $editId . ' (Admin)';
$adminPageSubtitle = 'Edit Unit & Fakultas UIM';
$adminActiveTab = 'unit';
$adminPrimaryLinkHref = url('admin/unit.php');
$adminPrimaryLinkLabel = '← Daftar Unit';

$formMode = 'edit';
$formHeading = 'Edit Unit / Fakultas (ID #' . $editId . ')';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-unit-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
