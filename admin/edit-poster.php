<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = preg_replace('/[^0-9]/', '', (string) ($_GET['id'] ?? '2')) ?: '2';

$pageTitle = 'Edit Poster #' . $editId . ' (Admin UI Statis)';
$adminPageSubtitle = 'Edit Poster Sidebar (UI Statis)';
$adminActiveTab = 'poster';
$adminPrimaryLinkHref = url('admin/poster.php');
$adminPrimaryLinkLabel = '← Daftar Poster';

// Nilai statis hardcode — pada tahap backend diganti query SELECT * FROM poster_sidebar WHERE id = ?
$formMode = 'edit';
$formHeading = 'Edit Poster Sidebar (ID #' . $editId . ')';
$valJudul = 'Poster Penerimaan Mahasiswa Baru UIM 2027';
$valTipe = 'poster_utama';
$valTautan = 'berita.php?topik=pmb';
$valUrutan = '2';
$valStatus = 'Aktif';
$valGambar = asset('img/poster-pmb-uim.jpg');
$valGambarLabel = 'Saat ini: poster-pmb-uim.jpg';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-poster-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
