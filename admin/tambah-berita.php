<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Tambah Berita Baru (Admin UI Statis)';
$adminPageSubtitle = 'Tambah Berita Baru (UI Statis)';
$adminActiveTab = 'berita';
$adminPrimaryLinkHref = url('admin/berita.php');
$adminPrimaryLinkLabel = '← Daftar Berita';

$formMode = 'create';
$formHeading = 'Tambah Berita Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-berita-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
