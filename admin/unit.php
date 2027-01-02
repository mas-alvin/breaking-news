<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

$pageTitle = 'Kelola Unit & Fakultas (Admin UI Statis)';
$adminPageSubtitle = 'Kelola Unit & Fakultas UIM (UI Statis)';
$adminActiveTab = 'unit';
$adminPrimaryLinkHref = url('admin/tambah-unit.php');
$adminPrimaryLinkLabel = '+ Tambah Unit';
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

    <!-- Ringkasan Angka Unit -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Total Unit Kampus</div>
            <div id="stat-total-data" class="text-2xl font-extrabold text-gray-900 mt-1">11</div>
        </div>
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Unit Fakultas</div>
            <div id="stat-highlight-data" class="text-2xl font-extrabold text-[#cc0000] mt-1">7</div>
        </div>
        <div class="border border-gray-200 bg-gray-50 p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tabel Database Terkait</div>
            <div class="text-sm font-extrabold text-gray-900 mt-1.5 font-mono">unit_kampus</div>
        </div>
    </section>

    <!-- DAFTAR UNIT & FAKULTAS -->
    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                Daftar Unit &amp; Fakultas UIM
            </h1>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <input type="text"
                       id="admin-search-input"
                       placeholder="Cari nama unit atau slug..."
                       class="border border-gray-300 px-3 py-1.5 w-48 sm:w-56 bg-white focus:outline-none focus:border-[#cc0000]">
                <select id="admin-filter-1" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Jenis Unit</option>
                    <option value="fakultas">Fakultas</option>
                    <option value="rektorat">Rektorat</option>
                    <option value="lembaga">Lembaga / UPT</option>
                    <option value="ormawa">Ormawa</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-extrabold uppercase text-gray-600">
                        <th class="py-3 px-4 w-10">No</th>
                        <th class="py-3 px-4">Nama Unit / Fakultas</th>
                        <th class="py-3 px-4">Slug</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-crud-tbody" class="divide-y divide-gray-200">
                    <tr data-crud-row data-highlight="0" data-item-label="Rektorat UIM" data-search="Rektorat UIM rektorat" data-filter-1="rektorat">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>1</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Rektorat UIM</td>
                        <td class="py-3 px-4 font-mono text-gray-600">rektorat</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-red-50 text-[#cc0000] border border-red-200 uppercase">Rektorat</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=1')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas Teknik" data-search="Fakultas Teknik teknik" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>2</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas Teknik</td>
                        <td class="py-3 px-4 font-mono text-gray-600">teknik</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=2')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas Agama Islam" data-search="Fakultas Agama Islam fai" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>3</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas Agama Islam</td>
                        <td class="py-3 px-4 font-mono text-gray-600">fai</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=3')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas Ekonomi &amp; Bisnis" data-search="Fakultas Ekonomi Bisnis feb" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>4</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas Ekonomi &amp; Bisnis</td>
                        <td class="py-3 px-4 font-mono text-gray-600">feb</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=4')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas Pertanian" data-search="Fakultas Pertanian pertanian" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>5</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas Pertanian</td>
                        <td class="py-3 px-4 font-mono text-gray-600">pertanian</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=5')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas Hukum" data-search="Fakultas Hukum hukum" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>6</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas Hukum</td>
                        <td class="py-3 px-4 font-mono text-gray-600">hukum</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=6')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas Keguruan (FKIP)" data-search="Fakultas Keguruan FKIP fkip" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>7</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas Keguruan (FKIP)</td>
                        <td class="py-3 px-4 font-mono text-gray-600">fkip</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=7')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="1" data-item-label="Fakultas MIPA" data-search="Fakultas MIPA mipa" data-filter-1="fakultas">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>8</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Fakultas MIPA</td>
                        <td class="py-3 px-4 font-mono text-gray-600">mipa</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-800 border border-gray-300 uppercase">Fakultas</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=8')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="0" data-item-label="LPPM UIM" data-search="LPPM UIM lppm" data-filter-1="lembaga">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>9</td>
                        <td class="py-3 px-4 font-bold text-gray-900">LPPM UIM</td>
                        <td class="py-3 px-4 font-mono text-gray-600">lppm</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">Lembaga</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=9')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="0" data-item-label="BEM &amp; UKM UIM" data-search="BEM UKM UIM bem" data-filter-1="ormawa">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>10</td>
                        <td class="py-3 px-4 font-bold text-gray-900">BEM &amp; UKM UIM</td>
                        <td class="py-3 px-4 font-mono text-gray-600">bem-ukm</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200 uppercase">Ormawa</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=10')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-crud-row data-highlight="0" data-item-label="Panitia PMB UIM" data-search="Panitia PMB UIM pmb" data-filter-1="lembaga">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>11</td>
                        <td class="py-3 px-4 font-bold text-gray-900">Panitia PMB UIM</td>
                        <td class="py-3 px-4 font-mono text-gray-600">pmb-uim</td>
                        <td class="py-3 px-4"><span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">Lembaga</span></td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-unit.php?id=11')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="admin-crud-empty" class="hidden p-6 text-center text-xs text-gray-500">
            Tidak ada unit kampus yang cocok dengan filter pencarian.
        </div>

        <?php require dirname(__DIR__) . '/includes/admin-pagination.php'; ?>
    </section>
</main>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
