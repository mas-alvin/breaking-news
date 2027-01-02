<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Tambah Kategori Berita (Admin UI Statis)';
$adminPageSubtitle = 'Tambah Kategori Berita (UI Statis)';
$adminActiveTab = 'kategori';
$adminPrimaryLinkHref = url('admin/kategori.php');
$adminPrimaryLinkLabel = '← Daftar Kategori';

$formMode = 'create';
$formHeading = 'Tambah Kategori Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-kategori-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
