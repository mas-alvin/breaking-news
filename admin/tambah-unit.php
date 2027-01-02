<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Tambah Unit & Fakultas (Admin UI Statis)';
$adminPageSubtitle = 'Tambah Unit & Fakultas UIM (UI Statis)';
$adminActiveTab = 'unit';
$adminPrimaryLinkHref = url('admin/unit.php');
$adminPrimaryLinkLabel = '← Daftar Unit';

$formMode = 'create';
$formHeading = 'Tambah Unit / Fakultas Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-unit-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
