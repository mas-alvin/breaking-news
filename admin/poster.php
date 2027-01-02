<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Kelola Poster Sidebar (Admin UI Statis)';
$adminPageSubtitle = 'Kelola Poster Info Kampus (UI Statis)';
$adminActiveTab = 'poster';
$adminPrimaryLinkHref = url('admin/tambah-poster.php');
$adminPrimaryLinkLabel = '+ Tambah Poster';
$showDeleteModal = true;

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-6">
    <!-- Banner Feedback Aksi Statis -->
    <div id="crud-feedback-banner" class="hidden border px-4 py-3 text-xs flex items-center justify-between gap-3">
        <span id="crud-feedback-text" class="font-semibold"></span>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <!-- Ringkasan Angka Poster -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Total Poster Sidebar</div>
            <div id="stat-total-data" class="text-2xl font-extrabold text-gray-900 mt-1">6</div>
        </div>
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Poster Aktif Tayang</div>
            <div id="stat-highlight-data" class="text-2xl font-extrabold text-[#cc0000] mt-1">5</div>
        </div>
        <div class="border border-gray-200 bg-gray-50 p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tabel Database Terkait</div>
            <div class="text-sm font-extrabold text-gray-900 mt-1.5 font-mono">poster_sidebar</div>
        </div>
    </section>

    <!-- DAFTAR POSTER SIDEBAR -->
    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                Daftar Poster &amp; Banner Sidebar
            </h1>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <input type="text"
                       id="admin-search-input"
                       placeholder="Cari judul atau tautan..."
                       class="border border-gray-300 px-3 py-1.5 w-48 sm:w-56 bg-white focus:outline-none focus:border-[#cc0000]">
                <select id="admin-filter-1" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Tipe</option>
                    <option value="poster_utama">Poster Utama</option>
                    <option value="banner_kecil">Banner Kecil</option>
                </select>
                <select id="admin-filter-2" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-extrabold uppercase text-gray-600">
                        <th class="py-3 px-4 w-10">No</th>
                        <th class="py-3 px-4">Poster &amp; Judul</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tipe</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tautan</th>
                        <th class="py-3 px-4 whitespace-nowrap">Urutan</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-crud-tbody" class="divide-y divide-gray-200">
                    <tr data-crud-row data-highlight="1" data-item-label="Banner Selamat Datang Mahasiswa Baru UIM" data-search="Banner Selamat Datang Mahasiswa Baru UIM kategori.php" data-filter-1="banner_kecil" data-filter-2="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>1</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3 min-w-[240px]">
                                <img src="<?= e(asset('img/poster-banner-kecil.jpg')) ?>" alt="Poster" class="w-16 h-10 object-cover border border-gray-200 shrink-0">
                                <div class="font-bold text-gray-900">Banner Selamat Datang Mahasiswa Baru UIM</div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-700">Banner Kecil</td>
                        <td class="py-3 px-4 whitespace-nowrap font-mono text-gray-600">kategori.php?kat=pmb</td>
                        <td class="py-3 px-4 whitespace-nowrap font-bold text-gray-800">1</td>
                        <td class="py-3 px-4 whitespace-nowrap"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-poster.php?id=1')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Poster Penerimaan Mahasiswa Baru UIM 2027" data-search="Poster Penerimaan Mahasiswa Baru PMB UIM 2027" data-filter-1="poster_utama" data-filter-2="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>2</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3 min-w-[240px]">
                                <img src="<?= e(asset('img/poster-pmb-uim.jpg')) ?>" alt="Poster" class="w-11 h-14 object-cover border border-gray-200 shrink-0">
                                <div class="font-bold text-gray-900">Poster Penerimaan Mahasiswa Baru UIM 2027</div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-700">Poster Utama</td>
                        <td class="py-3 px-4 whitespace-nowrap font-mono text-gray-600">berita.php?topik=pmb</td>
                        <td class="py-3 px-4 whitespace-nowrap font-bold text-gray-800">2</td>
                        <td class="py-3 px-4 whitespace-nowrap"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-poster.php?id=2')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Poster Dies Natalis &amp; Seminar Nasional UIM" data-search="Poster Dies Natalis Seminar Nasional UIM" data-filter-1="poster_utama" data-filter-2="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>3</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3 min-w-[240px]">
                                <img src="<?= e(asset('img/poster-dies-natalis.jpg')) ?>" alt="Poster" class="w-11 h-14 object-cover border border-gray-200 shrink-0">
                                <div class="font-bold text-gray-900">Poster Dies Natalis &amp; Seminar Nasional UIM</div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-700">Poster Utama</td>
                        <td class="py-3 px-4 whitespace-nowrap font-mono text-gray-600">berita.php?topik=dies-natalis</td>
                        <td class="py-3 px-4 whitespace-nowrap font-bold text-gray-800">3</td>
                        <td class="py-3 px-4 whitespace-nowrap"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-poster.php?id=3')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Poster Beasiswa KIP-Kuliah &amp; Tahfidz UIM" data-search="Poster Beasiswa KIP Kuliah Tahfidz UIM" data-filter-1="poster_utama" data-filter-2="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>4</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3 min-w-[240px]">
                                <img src="<?= e(asset('img/poster-beasiswa-uim.jpg')) ?>" alt="Poster" class="w-11 h-14 object-cover border border-gray-200 shrink-0">
                                <div class="font-bold text-gray-900">Poster Beasiswa KIP-Kuliah &amp; Tahfidz UIM</div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-700">Poster Utama</td>
                        <td class="py-3 px-4 whitespace-nowrap font-mono text-gray-600">berita.php?topik=beasiswa</td>
                        <td class="py-3 px-4 whitespace-nowrap font-bold text-gray-800">4</td>
                        <td class="py-3 px-4 whitespace-nowrap"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-poster.php?id=4')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Poster Pengisian KRS &amp; Kalender Akademik UIM" data-search="Poster Pengisian KRS Kalender Akademik UIM" data-filter-1="poster_utama" data-filter-2="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>5</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3 min-w-[240px]">
                                <img src="<?= e(asset('img/poster-krs-akademik.jpg')) ?>" alt="Poster" class="w-11 h-14 object-cover border border-gray-200 shrink-0">
                                <div class="font-bold text-gray-900">Poster Pengisian KRS &amp; Kalender Akademik UIM</div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-700">Poster Utama</td>
                        <td class="py-3 px-4 whitespace-nowrap font-mono text-gray-600">berita.php?topik=krs</td>
                        <td class="py-3 px-4 whitespace-nowrap font-bold text-gray-800">5</td>
                        <td class="py-3 px-4 whitespace-nowrap"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-poster.php?id=5')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="0" data-item-label="Poster Arsip Wisuda Periode Sebelumnya" data-search="Poster Arsip Wisuda Periode Sebelumnya" data-filter-1="poster_utama" data-filter-2="Nonaktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>6</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3 min-w-[240px]">
                                <img src="<?= e(asset('img/news-wisuda.jpg')) ?>" alt="Poster" class="w-11 h-14 object-cover border border-gray-200 shrink-0">
                                <div class="font-bold text-gray-900">Poster Arsip Wisuda Periode Sebelumnya</div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-700">Poster Utama</td>
                        <td class="py-3 px-4 whitespace-nowrap font-mono text-gray-600">kategori.php?kat=wisuda</td>
                        <td class="py-3 px-4 whitespace-nowrap font-bold text-gray-800">6</td>
                        <td class="py-3 px-4 whitespace-nowrap"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-300">Nonaktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-poster.php?id=6')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="admin-crud-empty" class="hidden p-6 text-center text-xs text-gray-500">
            Tidak ada poster yang cocok dengan filter pencarian.
        </div>

        <?php require dirname(__DIR__) . '/includes/admin-pagination.php'; ?>
    </section>
</main>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
