<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Kelola Kategori Berita (Admin UI Statis)';
$adminPageSubtitle = 'Kelola Kategori Berita (UI Statis)';
$adminActiveTab = 'kategori';
$adminPrimaryLinkHref = url('admin/tambah-kategori.php');
$adminPrimaryLinkLabel = '+ Tambah Kategori';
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

    <!-- Ringkasan Angka Kategori -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Total Kategori</div>
            <div id="stat-total-data" class="text-2xl font-extrabold text-gray-900 mt-1">10</div>
        </div>
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tampil di Menu Utama</div>
            <div id="stat-highlight-data" class="text-2xl font-extrabold text-[#cc0000] mt-1">9</div>
        </div>
        <div class="border border-gray-200 bg-gray-50 p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tabel Database Terkait</div>
            <div class="text-sm font-extrabold text-gray-900 mt-1.5 font-mono">kategori</div>
        </div>
    </section>

    <!-- DAFTAR KATEGORI BERITA -->
    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                Daftar Kategori Berita Kampus
            </h1>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <input type="text"
                       id="admin-search-input"
                       placeholder="Cari nama kategori atau slug..."
                       class="border border-gray-300 px-3 py-1.5 w-48 sm:w-56 bg-white focus:outline-none focus:border-[#cc0000]">
                <select id="admin-filter-1" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Status Menu</option>
                    <option value="Ya">Tampil di Menu</option>
                    <option value="Tidak">Disembunyikan</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-extrabold uppercase text-gray-600">
                        <th class="py-3 px-4 w-10">No</th>
                        <th class="py-3 px-4">Nama Kategori</th>
                        <th class="py-3 px-4">Slug</th>
                        <th class="py-3 px-4">Urutan</th>
                        <th class="py-3 px-4">Tampil di Menu</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-crud-tbody" class="divide-y divide-gray-200">
                    <tr data-crud-row data-highlight="1" data-item-label="Berita Kampus" data-search="Berita Kampus berita" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>1</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Berita Kampus</td>
                        <td class="py-3 px-4 font-mono text-gray-600">berita</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">1</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=1')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Akademik" data-search="Akademik akademik" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>2</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Akademik</td>
                        <td class="py-3 px-4 font-mono text-gray-600">akademik</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">2</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=2')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Kemahasiswaan" data-search="Kemahasiswaan kemahasiswaan" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>3</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Kemahasiswaan</td>
                        <td class="py-3 px-4 font-mono text-gray-600">kemahasiswaan</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">3</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=3')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Beasiswa" data-search="Beasiswa beasiswa" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>4</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Beasiswa</td>
                        <td class="py-3 px-4 font-mono text-gray-600">beasiswa</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">4</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=4')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas" data-search="Fakultas fakultas" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>5</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas</td>
                        <td class="py-3 px-4 font-mono text-gray-600">fakultas</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">5</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=5')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Riset" data-search="Riset riset" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>6</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Riset</td>
                        <td class="py-3 px-4 font-mono text-gray-600">riset</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">6</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=6')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Prestasi" data-search="Prestasi prestasi" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>7</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Prestasi</td>
                        <td class="py-3 px-4 font-mono text-gray-600">prestasi</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">7</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=7')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="PMB UIM" data-search="PMB UIM pmb" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>8</td>
                        <td class="py-3 px-4 font-bold text-gray-900">PMB UIM</td>
                        <td class="py-3 px-4 font-mono text-gray-600">pmb</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">8</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=8')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Wisuda" data-search="Wisuda wisuda" data-filter-1="Ya">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>9</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Wisuda</td>
                        <td class="py-3 px-4 font-mono text-gray-600">wisuda</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">9</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Ya</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=9')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="0" data-item-label="Opini &amp; Kolom" data-search="Opini Kolom opini" data-filter-1="Tidak">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>10</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Opini &amp; Kolom</td>
                        <td class="py-3 px-4 font-mono text-gray-600">opini</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">10</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-300">Tidak</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-kategori.php?id=10')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="admin-crud-empty" class="hidden p-6 text-center text-xs text-gray-500">
            Tidak ada kategori yang cocok dengan filter pencarian.
        </div>

        <?php require dirname(__DIR__) . '/includes/admin-pagination.php'; ?>
    </section>
</main>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
