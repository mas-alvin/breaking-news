<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = preg_replace('/[^0-9]/', '', (string) ($_GET['id'] ?? '2')) ?: '2';

$pageTitle = 'Edit Unit #' . $editId . ' (Admin UI Statis)';
$adminPageSubtitle = 'Edit Unit & Fakultas UIM (UI Statis)';
$adminActiveTab = 'unit';
$adminPrimaryLinkHref = url('admin/unit.php');
$adminPrimaryLinkLabel = '← Daftar Unit';

// Nilai statis hardcode — pada tahap backend diganti query SELECT * FROM unit_kampus WHERE id = ?
$formMode = 'edit';
$formHeading = 'Edit Unit / Fakultas (ID #' . $editId . ')';
$valNama = 'Fakultas Teknik';
$valSlug = 'teknik';
$valJenis = 'fakultas';
$valSingkatan = 'FT UIM';
$valKeterangan = 'Program studi Teknik Informatika, Sistem Informasi, dan Teknik Mesin';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-unit-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
