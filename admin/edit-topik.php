<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = preg_replace('/[^0-9]/', '', (string) ($_GET['id'] ?? '1')) ?: '1';

$pageTitle = 'Edit Topik #' . $editId . ' (Admin UI Statis)';
$adminPageSubtitle = 'Edit Topik Populer (UI Statis)';
$adminActiveTab = 'topik';
$adminPrimaryLinkHref = url('admin/topik.php');
$adminPrimaryLinkLabel = '← Daftar Topik';

// Nilai statis hardcode — pada tahap backend diganti query SELECT * FROM topik_populer WHERE id = ?
$formMode = 'edit';
$formHeading = 'Edit Topik Populer (ID #' . $editId . ')';
$valNama = 'PMB UIM 2027';
$valKataKunci = 'PMB';
$valUrutan = '1';
$valStatus = 'Aktif';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-topik-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
