<?php
require_once dirname(__DIR__) . '/config/app.php';

$pageTitle = 'Tambah Poster Sidebar (Admin UI Statis)';
$adminPageSubtitle = 'Tambah Poster Sidebar (UI Statis)';
$adminActiveTab = 'poster';
$adminPrimaryLinkHref = url('admin/poster.php');
$adminPrimaryLinkLabel = '← Daftar Poster';

$formMode = 'create';
$formHeading = 'Tambah Poster Sidebar Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-poster-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
