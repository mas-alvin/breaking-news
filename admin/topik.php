<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Kelola Topik Populer (Admin UI Statis)';
$adminPageSubtitle = 'Kelola Topik Populer Sidebar (UI Statis)';
$adminActiveTab = 'topik';
$adminPrimaryLinkHref = url('admin/tambah-topik.php');
$adminPrimaryLinkLabel = '+ Tambah Topik';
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

    <!-- Ringkasan Angka Topik -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Total Topik Populer</div>
            <div id="stat-total-data" class="text-2xl font-extrabold text-gray-900 mt-1">6</div>
        </div>
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Topik Aktif di Sidebar</div>
            <div id="stat-highlight-data" class="text-2xl font-extrabold text-[#cc0000] mt-1">5</div>
        </div>
        <div class="border border-gray-200 bg-gray-50 p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tabel Database Terkait</div>
            <div class="text-sm font-extrabold text-gray-900 mt-1.5 font-mono">topik_populer</div>
        </div>
    </section>

    <!-- DAFTAR TOPIK POPULER -->
    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                Daftar Topik Populer Kampus
            </h1>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <input type="text"
                       id="admin-search-input"
                       placeholder="Cari topik atau kata kunci..."
                       class="border border-gray-300 px-3 py-1.5 w-48 sm:w-56 bg-white focus:outline-none focus:border-[#cc0000]">
                <select id="admin-filter-1" class="border border-gray-300 px-2.5 py-1.5 bg-white">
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
                        <th class="py-3 px-4">Nama Topik</th>
                        <th class="py-3 px-4">Kata Kunci</th>
                        <th class="py-3 px-4">Urutan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-crud-tbody" class="divide-y divide-gray-200">
                    <tr data-crud-row data-highlight="1" data-item-label="PMB UIM 2027" data-search="PMB UIM 2027 PMB" data-filter-1="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>1</td>
                        <td class="py-3 px-4 font-bold text-gray-900 uppercase">
                            <span class="inline-block w-1.5 h-1.5 bg-[#cc0000] mr-2 align-middle"></span>PMB UIM 2027
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-600">PMB</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">1</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-topik.php?id=1')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="BEASISWA KIP &amp; TAHFIDZ" data-search="BEASISWA KIP TAHFIDZ BEASISWA" data-filter-1="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>2</td>
                        <td class="py-3 px-4 font-bold text-gray-900 uppercase">
                            <span class="inline-block w-1.5 h-1.5 bg-[#cc0000] mr-2 align-middle"></span>BEASISWA KIP &amp; TAHFIDZ
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-600">BEASISWA</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">2</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-topik.php?id=2')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="KRS SEMESTER GENAP" data-search="KRS SEMESTER GENAP KRS" data-filter-1="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>3</td>
                        <td class="py-3 px-4 font-bold text-gray-900 uppercase">
                            <span class="inline-block w-1.5 h-1.5 bg-[#cc0000] mr-2 align-middle"></span>KRS SEMESTER GENAP
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-600">KRS</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">3</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-topik.php?id=3')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="WISUDA UIM PAMEKASAN" data-search="WISUDA UIM PAMEKASAN WISUDA" data-filter-1="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>4</td>
                        <td class="py-3 px-4 font-bold text-gray-900 uppercase">
                            <span class="inline-block w-1.5 h-1.5 bg-[#cc0000] mr-2 align-middle"></span>WISUDA UIM PAMEKASAN
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-600">WISUDA</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">4</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-topik.php?id=4')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="INOVASI RISET MADURA" data-search="INOVASI RISET MADURA RISET" data-filter-1="Aktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>5</td>
                        <td class="py-3 px-4 font-bold text-gray-900 uppercase">
                            <span class="inline-block w-1.5 h-1.5 bg-[#cc0000] mr-2 align-middle"></span>INOVASI RISET MADURA
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-600">RISET</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">5</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-topik.php?id=5')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="0" data-item-label="DIES NATALIS UIM" data-search="DIES NATALIS UIM DIES" data-filter-1="Nonaktif">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>6</td>
                        <td class="py-3 px-4 font-bold text-gray-900 uppercase">
                            <span class="inline-block w-1.5 h-1.5 bg-gray-400 mr-2 align-middle"></span>DIES NATALIS UIM
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-600">DIES</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">6</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-300">Nonaktif</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-topik.php?id=6')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="admin-crud-empty" class="hidden p-6 text-center text-xs text-gray-500">
            Tidak ada topik populer yang cocok dengan filter pencarian.
        </div>

        <?php require dirname(__DIR__) . '/includes/admin-pagination.php'; ?>
    </section>
</main>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
