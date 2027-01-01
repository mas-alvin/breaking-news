<?php
require_once dirname(__DIR__) . '/config/app.php';

$pageTitle = 'Tambah Topik Populer (Admin UI Statis)';
$adminPageSubtitle = 'Tambah Topik Populer (UI Statis)';
$adminActiveTab = 'topik';
$adminPrimaryLinkHref = url('admin/topik.php');
$adminPrimaryLinkLabel = '← Daftar Topik';

$formMode = 'create';
$formHeading = 'Tambah Topik Populer Baru';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-topik-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
