<?php
require_once dirname(__DIR__) . '/config/app.php';

$pageTitle = 'Kelola Berita (Admin UI Statis)';
$adminPageSubtitle = 'Kelola Berita Kampus (UI Statis)';
$adminPrimaryLinkHref = url('admin/tambah-berita.php');
$adminPrimaryLinkLabel = '+ Tambah Berita';

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-6">
    <!-- Banner Feedback Aksi Statis -->
    <div id="crud-feedback-banner" class="hidden border px-4 py-3 text-xs flex items-center justify-between gap-3">
        <span id="crud-feedback-text" class="font-semibold"></span>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <!-- Ringkasan Angka Sederhana -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Total Berita di Daftar</div>
            <div id="stat-total-berita" class="text-2xl font-extrabold text-gray-900 mt-1">6</div>
        </div>
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tampil di Kabar Spesial</div>
            <div id="stat-kabar-spesial" class="text-2xl font-extrabold text-[#cc0000] mt-1">1</div>
        </div>
        <div class="border border-gray-200 bg-gray-50 p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Mode Aplikasi</div>
            <div class="text-sm font-extrabold text-gray-900 mt-1.5">Frontend Statis (Tanpa Database)</div>
        </div>
    </section>

    <!-- DAFTAR BERITA (READ / FILTER / LINK KE EDIT / DELETE) -->
    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                Daftar Berita Kampus
            </h1>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <input type="text"
                       id="admin-search-berita"
                       placeholder="Cari judul atau unit..."
                       class="border border-gray-300 px-3 py-1.5 w-48 sm:w-56 bg-white focus:outline-none focus:border-[#cc0000]">
                <select id="admin-filter-kategori" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Kategori</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Kemahasiswaan">Kemahasiswaan</option>
                    <option value="Beasiswa">Beasiswa</option>
                    <option value="Fakultas">Fakultas</option>
                    <option value="Riset">Riset</option>
                    <option value="PMB UIM">PMB UIM</option>
                    <option value="Wisuda">Wisuda</option>
                </select>
                <select id="admin-filter-posisi" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Posisi</option>
                    <option value="Hero Utama">Hero Utama</option>
                    <option value="Headlines">Headlines</option>
                    <option value="Kabar Spesial">Kabar Spesial</option>
                    <option value="Berita Terbaru">Berita Terbaru</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-extrabold uppercase text-gray-600">
                        <th class="py-3 px-4 w-10">No</th>
                        <th class="py-3 px-4">Berita</th>
                        <th class="py-3 px-4 whitespace-nowrap">Kategori / Unit</th>
                        <th class="py-3 px-4 whitespace-nowrap">Posisi</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tanggal</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-berita-tbody" class="divide-y divide-gray-200">
                    <tr data-berita-row
                        data-judul="Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027"
                        data-kategori="Akademik"
                        data-unit="REKTORAT UIM"
                        data-posisi="Hero Utama">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>1</td>
                        <td class="py-3 px-4">
                            <div class="flex items-start gap-3 min-w-[260px]">
                                <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>" alt="Thumbnail" class="w-16 h-11 object-cover border border-gray-200 shrink-0">
                                <div>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2">
                                        Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027
                                    </div>
                                    <a href="<?= e(url('berita.php')) ?>" class="text-[11px] text-[#cc0000] hover:underline">Lihat halaman &rarr;</a>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-[#cc0000] uppercase text-[10px]">REKTORAT UIM</div>
                            <div class="text-gray-600">Akademik</div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-800">Hero Utama</td>
                        <td class="py-3 px-4 whitespace-nowrap text-gray-600">01 Jan 2027</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tayang</span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-berita.php?id=1')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-berita-row
                        data-judul="Pendaftaran Beasiswa Tahfidz dan KIP-Kuliah PMB UIM Gelombang I Tahun 2027 Resmi Dibuka"
                        data-kategori="Beasiswa"
                        data-unit="BEASISWA"
                        data-posisi="Kabar Spesial">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>2</td>
                        <td class="py-3 px-4">
                            <div class="flex items-start gap-3 min-w-[260px]">
                                <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Thumbnail" class="w-16 h-11 object-cover border border-gray-200 shrink-0">
                                <div>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2">
                                        Pendaftaran Beasiswa Tahfidz dan KIP-Kuliah PMB UIM Gelombang I Tahun 2027 Resmi Dibuka
                                    </div>
                                    <a href="<?= e(url('berita.php')) ?>" class="text-[11px] text-[#cc0000] hover:underline">Lihat halaman &rarr;</a>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-[#cc0000] uppercase text-[10px]">BEASISWA</div>
                            <div class="text-gray-600">Beasiswa</div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-800">Kabar Spesial</td>
                        <td class="py-3 px-4 whitespace-nowrap text-gray-600">31 Des 2026</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tayang</span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-berita.php?id=2')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-berita-row
                        data-judul="Tim Riset Fakultas Teknik UIM Kembangkan Alat Pengering Tembakau dan Garam Berbasis Surya"
                        data-kategori="Riset"
                        data-unit="FAKULTAS TEKNIK"
                        data-posisi="Headlines">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>3</td>
                        <td class="py-3 px-4">
                            <div class="flex items-start gap-3 min-w-[260px]">
                                <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Thumbnail" class="w-16 h-11 object-cover border border-gray-200 shrink-0">
                                <div>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2">
                                        Tim Riset Fakultas Teknik UIM Kembangkan Alat Pengering Tembakau dan Garam Berbasis Surya
                                    </div>
                                    <a href="<?= e(url('berita.php')) ?>" class="text-[11px] text-[#cc0000] hover:underline">Lihat halaman &rarr;</a>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-[#cc0000] uppercase text-[10px]">FAKULTAS TEKNIK</div>
                            <div class="text-gray-600">Riset</div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-800">Headlines</td>
                        <td class="py-3 px-4 whitespace-nowrap text-gray-600">30 Des 2026</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tayang</span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-berita.php?id=3')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-berita-row
                        data-judul="Fakultas Ekonomi dan Bisnis UIM Gelar Seminar Nasional Kewirausahaan Santri Digital 2027"
                        data-kategori="Fakultas"
                        data-unit="FAKULTAS EKONOMI &amp; BISNIS"
                        data-posisi="Headlines">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>4</td>
                        <td class="py-3 px-4">
                            <div class="flex items-start gap-3 min-w-[260px]">
                                <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Thumbnail" class="w-16 h-11 object-cover border border-gray-200 shrink-0">
                                <div>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2">
                                        Fakultas Ekonomi dan Bisnis UIM Gelar Seminar Nasional Kewirausahaan Santri Digital 2027
                                    </div>
                                    <a href="<?= e(url('berita.php')) ?>" class="text-[11px] text-[#cc0000] hover:underline">Lihat halaman &rarr;</a>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-[#cc0000] uppercase text-[10px]">FAKULTAS EKONOMI &amp; BISNIS</div>
                            <div class="text-gray-600">Fakultas</div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-800">Headlines</td>
                        <td class="py-3 px-4 whitespace-nowrap text-gray-600">29 Des 2026</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tayang</span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-berita.php?id=4')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-berita-row
                        data-judul="Expo UKM UIM Pamekasan Tarik Ratusan Mahasiswa Baru Aktif Berorganisasi"
                        data-kategori="Kemahasiswaan"
                        data-unit="BEM &amp; UKM"
                        data-posisi="Berita Terbaru">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>5</td>
                        <td class="py-3 px-4">
                            <div class="flex items-start gap-3 min-w-[260px]">
                                <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Thumbnail" class="w-16 h-11 object-cover border border-gray-200 shrink-0">
                                <div>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2">
                                        Expo UKM UIM Pamekasan Tarik Ratusan Mahasiswa Baru Aktif Berorganisasi
                                    </div>
                                    <a href="<?= e(url('berita.php')) ?>" class="text-[11px] text-[#cc0000] hover:underline">Lihat halaman &rarr;</a>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-[#cc0000] uppercase text-[10px]">BEM &amp; UKM</div>
                            <div class="text-gray-600">Kemahasiswaan</div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-800">Berita Terbaru</td>
                        <td class="py-3 px-4 whitespace-nowrap text-gray-600">28 Des 2026</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tayang</span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-berita.php?id=5')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>

                    <tr data-berita-row
                        data-judul="Jadwal Yudisium dan Pengukuhan Wisuda Sarjana UIM Periode Awal 2027 Diumumkan"
                        data-kategori="Wisuda"
                        data-unit="FKIP UIM"
                        data-posisi="Berita Terbaru">
                        <td class="py-3 px-4 font-bold text-gray-500" data-col-no>6</td>
                        <td class="py-3 px-4">
                            <div class="flex items-start gap-3 min-w-[260px]">
                                <img src="<?= e(asset('img/news-wisuda.jpg')) ?>" alt="Thumbnail" class="w-16 h-11 object-cover border border-gray-200 shrink-0">
                                <div>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2">
                                        Jadwal Yudisium dan Pengukuhan Wisuda Sarjana UIM Periode Awal 2027 Diumumkan
                                    </div>
                                    <a href="<?= e(url('berita.php')) ?>" class="text-[11px] text-[#cc0000] hover:underline">Lihat halaman &rarr;</a>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-[#cc0000] uppercase text-[10px]">FKIP UIM</div>
                            <div class="text-gray-600">Wisuda</div>
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap font-semibold text-gray-800">Berita Terbaru</td>
                        <td class="py-3 px-4 whitespace-nowrap text-gray-600">27 Des 2026</td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-300">Draft</span>
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                            <a href="<?= e(url('admin/edit-berita.php?id=6')) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                            <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="admin-berita-empty" class="hidden p-6 text-center text-xs text-gray-500">
            Tidak ada berita yang cocok dengan filter pencarian.
        </div>
    </section>
</main>

<!-- Modal Konfirmasi Hapus -->
<div id="delete-modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white border border-gray-300 max-w-md w-full p-5 space-y-4">
        <div class="border-b border-gray-200 pb-2">
            <h2 class="text-sm font-extrabold uppercase text-gray-900">Konfirmasi Hapus Berita</h2>
        </div>
        <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
            Apakah Anda yakin ingin menghapus berita: <strong id="delete-modal-title" class="text-gray-900"></strong>?
        </p>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" id="delete-cancel-btn" class="px-4 py-2 border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-100 cursor-pointer">
                Batal
            </button>
            <button type="button" id="delete-confirm-btn" class="px-4 py-2 bg-[#cc0000] hover:bg-[#990000] text-white text-xs font-bold cursor-pointer">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
