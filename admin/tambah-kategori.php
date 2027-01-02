<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$formError = '';
$valNama = '';
$valSlug = '';
$valUrutan = '11';
$valTampilMenu = 'Ya';
$valDeskripsi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valNama = trim($_POST['nama'] ?? '');
    $valSlug = trim($_POST['slug'] ?? '');
    if ($valSlug === '') {
        $valSlug = buat_slug($valNama);
    } else {
        $valSlug = buat_slug($valSlug);
    }
    $valUrutan = (string) max(1, (int) ($_POST['urutan'] ?? 1));
    $valTampilMenu = ($_POST['tampil_di_menu'] ?? 'Ya') === 'Tidak' ? 'Tidak' : 'Ya';
    $valDeskripsi = trim($_POST['deskripsi'] ?? '');

    if ($valNama === '' || $valSlug === '') {
        $formError = 'Nama kategori dan slug wajib diisi.';
    } else {
        $safeNama = mysqli_real_escape_string($koneksi, $valNama);
        $safeSlug = mysqli_real_escape_string($koneksi, $valSlug);
        $safeUrutan = (int) $valUrutan;
        $safeMenu = mysqli_real_escape_string($koneksi, $valTampilMenu);
        $safeDesk = mysqli_real_escape_string($koneksi, $valDeskripsi);

        $sql = "INSERT INTO kategori (nama, slug, tampil_di_menu, urutan, deskripsi) VALUES ('$safeNama', '$safeSlug', '$safeMenu', $safeUrutan, '$safeDesk')";
        if (mysqli_query($koneksi, $sql)) {
            set_flash('Kategori "' . $valNama . '" berhasil ditambahkan.', 'success');
            header('Location: ' . url('admin/kategori.php'));
            exit;
        }
        $formError = 'Gagal menyimpan kategori (slug mungkin sudah digunakan).';
    }
}

$pageTitle = 'Tambah Kategori Berita (Admin)';
$adminPageSubtitle = 'Tambah Kategori Berita';
$adminActiveTab = 'kategori';
$adminPrimaryLinkHref = url('admin/kategori.php');
$adminPrimaryLinkLabel = '← Daftar Kategori';

$formMode = 'create';
$formHeading = 'Tambah Kategori Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-kategori-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
