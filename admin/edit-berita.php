<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$editId = preg_replace('/[^0-9]/', '', (string) ($_GET['id'] ?? '1')) ?: '1';

$pageTitle = 'Edit Berita #' . $editId . ' (Admin UI Statis)';
$adminPageSubtitle = 'Edit Berita Kampus (UI Statis)';
$adminActiveTab = 'berita';
$adminPrimaryLinkHref = url('admin/berita.php');
$adminPrimaryLinkLabel = '← Daftar Berita';

// Nilai statis hardcode — pada tahap backend diganti hasil query: SELECT * FROM berita WHERE id = ?
$formMode = 'edit';
$formHeading = 'Edit Berita (ID #' . $editId . ')';
$valJudul = 'Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027';
$valTanggal = '2027-01-01';
$valKategori = 'Akademik';
$valUnit = 'REKTORAT UIM';
$valPosisi = 'Hero Utama';
$valStatus = 'Tayang';
$valRingkasan = 'PAMEKASAN, Breaking-uim.ac.id | Rektor Universitas Islam Madura (UIM) menegaskan komitmen peningkatan mutu penelitian dosen dan mahasiswa serta percepatan layanan akademik terintegrasi.';
$valIsi = "Pimpinan Universitas Islam Madura (UIM) Pamekasan resmi menetapkan agenda prioritas pengembangan akademik tahun 2027 yang berfokus pada peningkatan mutu riset terapan, hilirisasi pengabdian masyarakat berbasis potensi lokal Madura, serta percepatan transformasi layanan administrasi mahasiswa berbasis digital.\n\nSejalan dengan arah kebijakan tersebut, Pusat Teknologi Informasi UIM memutakhirkan portal SIAKAD guna mempermudah proses pengisian KRS dan layanan akademik mandiri bagi mahasiswa.";
$valGambar = asset('img/news-hero-rektorat.jpg');
$valGambarLabel = 'Saat ini: news-hero-rektorat.jpg';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
require_once dirname(__DIR__) . '/includes/admin-berita-form.php';
require_once dirname(__DIR__) . '/includes/admin-footer.php';
