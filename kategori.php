<?php
$kat = strtolower(trim($_GET['kat'] ?? ''));
$unit = strtolower(trim($_GET['unit'] ?? ''));
$searchQuery = trim($_GET['q'] ?? '');

$pageTitle = $searchQuery !== ''
    ? 'Pencarian: ' . $searchQuery
    : ($kat !== '' ? 'Kanal ' . strtoupper($kat) : 'Indeks Berita Kampus');
$activeMenu = $kat !== '' ? $kat : 'berita';

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 pt-5 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM INDEKS BERITA KIRI -->
        <div class="lg:col-span-8 min-w-0 space-y-6">
            <div class="border-b border-gray-200 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <div class="text-[11px] text-gray-500 mb-1">
                        <a href="<?= e(url('index.php')) ?>" class="hover:text-[#cc0000]">Beranda</a> / Indeks Berita Kampus UIM
                    </div>
                    <h1 id="category-heading" class="text-lg sm:text-xl font-extrabold uppercase text-gray-900">
                        <?php if ($searchQuery !== ''): ?>
                            Hasil Pencarian: "<?= e($searchQuery) ?>"
                        <?php elseif ($unit !== ''): ?>
                            Berita Unit: <?= e(strtoupper($unit)) ?>
                        <?php elseif ($kat !== ''): ?>
                            Kanal Berita: <?= e(strtoupper($kat)) ?>
                        <?php else: ?>
                            Indeks Seluruh Berita Kampus UIM
                        <?php endif; ?>
                    </h1>
                </div>

                <a href="<?= e(url('kategori.php')) ?>" class="text-xs font-bold text-[#cc0000] hover:underline shrink-0">
                    Tampilkan Semua
                </a>
            </div>

            <!-- Filter Cepat Kategori Hardcode -->
            <div class="flex flex-wrap gap-1.5 text-[11px] font-bold uppercase" id="category-quick-filters">
                <a href="<?= e(url('kategori.php')) ?>" class="px-3 py-1 border <?= $kat === '' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">Semua</a>
                <a href="<?= e(url('kategori.php?kat=akademik')) ?>" class="px-3 py-1 border <?= $kat === 'akademik' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">Akademik</a>
                <a href="<?= e(url('kategori.php?kat=kemahasiswaan')) ?>" class="px-3 py-1 border <?= $kat === 'kemahasiswaan' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">Kemahasiswaan</a>
                <a href="<?= e(url('kategori.php?kat=beasiswa')) ?>" class="px-3 py-1 border <?= $kat === 'beasiswa' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">Beasiswa</a>
                <a href="<?= e(url('kategori.php?kat=riset')) ?>" class="px-3 py-1 border <?= $kat === 'riset' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">Riset</a>
                <a href="<?= e(url('kategori.php?kat=pmb')) ?>" class="px-3 py-1 border <?= $kat === 'pmb' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">PMB UIM</a>
                <a href="<?= e(url('kategori.php?kat=wisuda')) ?>" class="px-3 py-1 border <?= $kat === 'wisuda' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000]' ?>">Wisuda</a>
            </div>

            <!-- Daftar Berita Hardcode (difilter ringan oleh JS berdasarkan ?kat / ?unit / ?q) -->
            <div id="category-news-list" class="space-y-5">
                <article data-news-item data-kat="akademik rektorat" data-unit="rektorat" class="flex flex-col sm:flex-row gap-4 items-start pb-5 border-b border-gray-100">
                    <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                        <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>" alt="Rektorat UIM" class="w-full h-full object-cover">
                    </a>
                    <div class="min-w-0">
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">REKTORAT &amp; AKADEMIK</span>
                            <span class="text-gray-400 ml-1.5">01 Januari 2027</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027
                            </a>
                        </h2>
                        <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                            PAMEKASAN, Breaking-uim.ac.id | Rapat koordinasi pimpinan Universitas Islam Madura memfokuskan kebijakan akademik tahun 2027 pada peningkatan riset dan layanan KRS online [...]
                        </p>
                    </div>
                </article>

                <article data-news-item data-kat="beasiswa pmb" data-unit="pmb" class="flex flex-col sm:flex-row gap-4 items-start pb-5 border-b border-gray-100">
                    <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                        <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Beasiswa KIP dan Tahfidz UIM" class="w-full h-full object-cover">
                    </a>
                    <div class="min-w-0">
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">BEASISWA &amp; PMB UIM</span>
                            <span class="text-gray-400 ml-1.5">31 Desember 2026</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Pendaftaran Beasiswa Tahfidz dan KIP-Kuliah PMB UIM Gelombang I Tahun 2027 Resmi Dibuka
                            </a>
                        </h2>
                        <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                            PAMEKASAN, Breaking-uim.ac.id | Calon mahasiswa baru Universitas Islam Madura dapat memilih jalur beasiswa tahfidz Al-Qur'an, prestasi akademik, maupun KIP-Kuliah [...]
                        </p>
                    </div>
                </article>

                <article data-news-item data-kat="riset fakultas prestasi" data-unit="teknik" class="flex flex-col sm:flex-row gap-4 items-start pb-5 border-b border-gray-100">
                    <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                        <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Riset Fakultas Teknik UIM" class="w-full h-full object-cover">
                    </a>
                    <div class="min-w-0">
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">FAKULTAS TEKNIK</span>
                            <span class="text-gray-400 ml-1.5">30 Desember 2026</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Tim Riset Fakultas Teknik UIM Kembangkan Alat Pengering Tembakau dan Garam Berbasis Surya
                            </a>
                        </h2>
                        <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                            PAMEKASAN, Breaking-uim.ac.id | Inovasi mahasiswa Teknik Informatika dan Teknik Mesin UIM diproyeksikan membantu kelompok tani lokal di Pamekasan dan Sumenep [...]
                        </p>
                    </div>
                </article>

                <article data-news-item data-kat="fakultas akademik opini" data-unit="feb" class="flex flex-col sm:flex-row gap-4 items-start pb-5 border-b border-gray-100">
                    <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                        <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Seminar Nasional FEB UIM" class="w-full h-full object-cover">
                    </a>
                    <div class="min-w-0">
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">FAKULTAS EKONOMI &amp; BISNIS</span>
                            <span class="text-gray-400 ml-1.5">29 Desember 2026</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                FEB UIM Gelar Seminar Nasional Kewirausahaan Santri Digital dan Ekonomi Syariah Madura
                            </a>
                        </h2>
                        <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                            PAMEKASAN, Breaking-uim.ac.id | Kegiatan menghadirkan praktisi industri halal dan pelaku UMKM muda untuk membekali mahasiswa dengan strategi pemasaran digital [...]
                        </p>
                    </div>
                </article>

                <article data-news-item data-kat="kemahasiswaan prestasi karier" data-unit="bem" class="flex flex-col sm:flex-row gap-4 items-start pb-5 border-b border-gray-100">
                    <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                        <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Expo UKM dan BEM UIM" class="w-full h-full object-cover">
                    </a>
                    <div class="min-w-0">
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">KEMAHASISWAAN</span>
                            <span class="text-gray-400 ml-1.5">28 Desember 2026</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Expo UKM dan Pekan Kreativitas Mahasiswa UIM Tarik Ratusan Pengunjung di Halaman Kampus
                            </a>
                        </h2>
                        <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                            PAMEKASAN, Breaking-uim.ac.id | Sebanyak 18 Unit Kegiatan Mahasiswa memamerkan program kerja unggulan mulai dari jurnalistik kampus, robotika, hingga seni islami [...]
                        </p>
                    </div>
                </article>

                <article data-news-item data-kat="wisuda akademik fakultas" data-unit="fkip" class="flex flex-col sm:flex-row gap-4 items-start pb-5 border-b border-gray-100">
                    <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                        <img src="<?= e(asset('img/news-wisuda.jpg')) ?>" alt="Wisuda UIM Pamekasan" class="w-full h-full object-cover">
                    </a>
                    <div class="min-w-0">
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">WISUDA &amp; ALUMNI</span>
                            <span class="text-gray-400 ml-1.5">27 Desember 2026</span>
                        </div>
                        <h2 class="text-sm sm:text-base font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Jadwal Yudisium dan Pengukuhan Wisuda Sarjana Universitas Islam Madura Periode Awal 2027
                            </a>
                        </h2>
                        <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                            PAMEKASAN, Breaking-uim.ac.id | Panitia wisuda mengimbau calon wisudawan segera melengkapi berkas yudisium, unggah repositori skripsi, dan verifikasi data ijazah [...]
                        </p>
                    </div>
                </article>
            </div>

            <div id="category-empty-state" class="hidden border border-gray-200 p-6 text-center text-xs text-gray-600">
                Tidak ada berita yang cocok dengan filter atau kata kunci tersebut.
                <a href="<?= e(url('kategori.php')) ?>" class="text-[#cc0000] font-bold hover:underline ml-1">Lihat semua berita</a>
            </div>
        </div>

        <!-- SIDEBAR KANAN -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
