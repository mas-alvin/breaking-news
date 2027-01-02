<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = preg_replace('/[^0-9]/', '', (string) ($_GET['id'] ?? '1')) ?: '1';

$pageTitle = 'Edit Kategori #' . $editId . ' (Admin UI Statis)';
$adminPageSubtitle = 'Edit Kategori Berita (UI Statis)';
$adminActiveTab = 'kategori';
$adminPrimaryLinkHref = url('admin/kategori.php');
$adminPrimaryLinkLabel = '← Daftar Kategori';

// Nilai statis hardcode — pada tahap backend diganti query SELECT * FROM kategori WHERE id = ?
$formMode = 'edit';
$formHeading = 'Edit Kategori (ID #' . $editId . ')';
$valNama = 'Akademik';
$valSlug = 'akademik';
$valUrutan = '2';
$valTampilMenu = 'Ya';
$valDeskripsi = 'Berita perkuliahan, KRS, kalender akademik, dan mutu prodi UIM';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-kategori-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
