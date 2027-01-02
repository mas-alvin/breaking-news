<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$hasil = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id = $editId LIMIT 1");
$kategori = $hasil ? mysqli_fetch_assoc($hasil) : null;

if (!$kategori) {
    set_flash('Data kategori tidak ditemukan.', 'danger');
    header('Location: ' . url('admin/kategori.php'));
    exit;
}

$formError = '';
$valId = $kategori['id'];
$valNama = $kategori['nama'];
$valSlug = $kategori['slug'];
$valUrutan = (string) $kategori['urutan'];
$valTampilMenu = $kategori['tampil_di_menu'];
$valDeskripsi = $kategori['deskripsi'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valNama = trim($_POST['nama'] ?? '');
    $rawSlug = trim($_POST['slug'] ?? '');
    $valSlug = buat_slug($rawSlug !== '' ? $rawSlug : $valNama);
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

        $sql = "UPDATE kategori SET nama = '$safeNama', slug = '$safeSlug', tampil_di_menu = '$safeMenu', urutan = $safeUrutan, deskripsi = '$safeDesk' WHERE id = $editId";
        if (mysqli_query($koneksi, $sql)) {
            set_flash('Perubahan kategori "' . $valNama . '" berhasil disimpan.', 'success');
            header('Location: ' . url('admin/kategori.php'));
            exit;
        }
        $formError = 'Gagal memperbarui kategori (slug mungkin sudah digunakan).';
    }
}

$pageTitle = 'Edit Kategori #' . $editId . ' (Admin)';
$adminPageSubtitle = 'Edit Kategori Berita';
$adminActiveTab = 'kategori';
$adminPrimaryLinkHref = url('admin/kategori.php');
$adminPrimaryLinkLabel = '← Daftar Kategori';

$formMode = 'edit';
$formHeading = 'Edit Kategori (ID #' . $editId . ')';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-kategori-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
