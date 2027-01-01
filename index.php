<?php
$pageTitle = 'Beranda';
$activeMenu = 'berita';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 pt-4 pb-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM UTAMA KIRI -->
        <div class="lg:col-span-8 space-y-8 min-w-0">

            <!-- 1. HERO LEAD STORY -->
            <section>
                <article>
                    <a href="<?= e(url('berita.php')) ?>" class="block">
                        <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>"
                             alt="Rektor Universitas Islam Madura menyampaikan kebijakan akademik 2027"
                             class="w-full aspect-16/10 object-cover">
                    </a>
                    <div class="mt-2.5 text-[11px] text-gray-500">01 Januari 2027</div>
                    <h1 class="mt-1 text-xl sm:text-2xl font-extrabold leading-snug text-gray-900 hover:text-[#cc0000]">
                        <a href="<?= e(url('berita.php')) ?>">
                            Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027
                        </a>
                    </h1>
                    <p class="mt-2 text-xs sm:text-[13px] text-gray-600 leading-relaxed">
                        PAMEKASAN, Breaking-uim.ac.id | Rektor Universitas Islam Madura (UIM) menegaskan komitmen peningkatan mutu penelitian dosen dan mahasiswa serta percepatan layanan akademik terintegrasi [...]
                    </p>
                </article>
            </section>

            <!-- 2. BERITA TERKAIT (CAROUSEL 3 KOLOM) -->
            <section data-carousel>
                <div class="border-b border-gray-200 pb-2 mb-4 flex items-center justify-between">
                    <h2 class="text-xs font-extrabold uppercase tracking-wide text-gray-900">BERITA TERKAIT</h2>
                </div>

                <div class="relative">
                    <button type="button"
                            data-carousel-prev
                            aria-label="Sebelumnya"
                            class="hidden sm:flex items-center justify-center w-6 h-6 bg-white/95 border border-gray-300 text-gray-700 hover:text-[#cc0000] text-xs font-bold absolute -left-2.5 top-12 z-10 cursor-pointer">
                        &lsaquo;
                    </button>

                    <div data-carousel-track class="grid grid-flow-col auto-cols-[80%] sm:auto-cols-[31.8%] gap-4 overflow-x-auto scroll-smooth snap-x no-scrollbar">
                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Seminar Nasional UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <div class="text-[10px] text-gray-400 mb-1">31 Desember 2026</div>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-4">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Fakultas Ekonomi dan Bisnis UIM Gelar Seminar Nasional Kewirausahaan Santri Digital 2027
                                </a>
                            </h3>
                        </article>

                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Riset Mahasiswa Teknik UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <div class="text-[10px] text-gray-400 mb-1">30 Desember 2026</div>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-4">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Tim Riset Fakultas Teknik UIM Kembangkan Alat Pengering Tembakau dan Garam Berbasis Surya
                                </a>
                            </h3>
                        </article>

                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Beasiswa Mahasiswa UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <div class="text-[10px] text-gray-400 mb-1">29 Desember 2026</div>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-4">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Ratusan Mahasiswa Baru UIM Terima SK Beasiswa KIP-Kuliah dan Jalur Tahfidz Al-Qur'an
                                </a>
                            </h3>
                        </article>

                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Festival UKM UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <div class="text-[10px] text-gray-400 mb-1">28 Desember 2026</div>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-4">
                                <a href="<?= e(url('berita.php')) ?>">
                                    BEM UIM Sukses Gelar Pekan Kreativitas Mahasiswa dan Bazar UMKM Mitra Kampus Pamekasan
                                </a>
                            </h3>
                        </article>
                    </div>

                    <button type="button"
                            data-carousel-next
                            aria-label="Berikutnya"
                            class="hidden sm:flex items-center justify-center w-6 h-6 bg-white/95 border border-gray-300 text-gray-700 hover:text-[#cc0000] text-xs font-bold absolute -right-2.5 top-12 z-10 cursor-pointer">
                        &rsaquo;
                    </button>
                </div>
            </section>

            <!-- 3. HEADLINES (CAROUSEL 3 KOLOM + 6 ITEM HORIZONTAL) -->
            <section class="space-y-6">
                <div class="border-b border-gray-200 pb-2">
                    <h2 class="text-xs font-extrabold uppercase tracking-wide text-gray-900">HEADLINES</h2>
                </div>

                <!-- Carousel Headlines -->
                <div class="relative" data-carousel>
                    <button type="button"
                            data-carousel-prev
                            aria-label="Sebelumnya"
                            class="hidden sm:flex items-center justify-center w-6 h-6 bg-white/95 border border-gray-300 text-gray-700 hover:text-[#cc0000] text-xs font-bold absolute -left-2.5 top-12 z-10 cursor-pointer">
                        &lsaquo;
                    </button>

                    <div data-carousel-track class="grid grid-flow-col auto-cols-[80%] sm:auto-cols-[31.8%] gap-4 overflow-x-auto scroll-smooth snap-x no-scrollbar">
                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-wisuda.jpg')) ?>" alt="Wisuda UIM Pamekasan" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Wisuda Sarjana UIM Pamekasan Kukuhkan Lulusan Berdaya Saing di Dunia Industri dan Pesantren
                                </a>
                            </h3>
                        </article>

                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Musyawarah Kerja BEM UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Buka Rapat Kerja Ormawa UIM, Wakil Rektor III Dorong Program Mahasiswa Berdampak Nyata
                                </a>
                            </h3>
                        </article>

                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Simposium Fakultas Agama Islam UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Fakultas Agama Islam UIM Hadirkan Pakar Pendidikan Islam Bahas Kurikulum Merdeka Belajar
                                </a>
                            </h3>
                        </article>

                        <article class="snap-start">
                            <a href="<?= e(url('berita.php')) ?>" class="block">
                                <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Laboratorium Komputer UIM" class="w-full aspect-16/10 object-cover mb-2">
                            </a>
                            <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Prodi Teknik Informatika UIM Perbarui Fasilitas Laboratorium Jaringan dan Kecerdasan Buatan
                                </a>
                            </h3>
                        </article>
                    </div>

                    <button type="button"
                            data-carousel-next
                            aria-label="Berikutnya"
                            class="hidden sm:flex items-center justify-center w-6 h-6 bg-white/95 border border-gray-300 text-gray-700 hover:text-[#cc0000] text-xs font-bold absolute -right-2.5 top-12 z-10 cursor-pointer">
                        &rsaquo;
                    </button>
                </div>

                <!-- 6 Daftar Berita Horizontal -->
                <div class="space-y-5 pt-2">
                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>" alt="Rapat Senat UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">REKTORAT UIM</span>
                                <span class="text-gray-400 ml-1.5">01 Januari 2027</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Senat Akademik UIM Tetapkan Kalender Perkuliahan Semester Genap dan Jadwal Pengisian KRS Online
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Bagian Akademik Universitas Islam Madura merilis edaran resmi jadwal perwalian, registrasi ulang, dan pengisian Kartu Rencana Studi [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Beasiswa Mahasiswa UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">BEASISWA</span>
                                <span class="text-gray-400 ml-1.5">31 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Pendaftaran Beasiswa Tahfidz dan Prestasi Akademik UIM Gelombang I Resmi Dibuka Mulai Januari
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Panitia Penerimaan Mahasiswa Baru Universitas Islam Madura membuka kesempatan potongan UKT hingga 100 persen bagi penghafal Al-Qur'an [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Penelitian Mahasiswa Pertanian" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">FAKULTAS PERTANIAN</span>
                                <span class="text-gray-400 ml-1.5">30 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Dukung Ketahanan Pangan Madura, Fakultas Pertanian UIM Salurkan Pupuk Hayati ke Kelompok Tani
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Program pengabdian masyarakat dosen dan mahasiswa Fakultas Pertanian UIM menyasar lahan produktif di wilayah Pamekasan bagian utara [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Seminar Hukum UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">FAKULTAS HUKUM</span>
                                <span class="text-gray-400 ml-1.5">29 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Lembaga Konsultasi dan Bantuan Hukum Fakultas Hukum UIM Gelar Penyuluhan Hukum Desa Binaan
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Mahasiswa semester akhir Fakultas Hukum UIM turun mendampingi masyarakat desa dalam literasi regulasi administrasi kependudukan dan pertanahan [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Kegiatan UKM UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">KEMAHASISWAAN</span>
                                <span class="text-gray-400 ml-1.5">28 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    UKM Olahraga dan Seni UIM Siapkan Kontingen untuk Pekan Olahraga Mahasiswa Regional Jawa Timur
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Seleksi atlet mahasiswa di lingkungan Universitas Islam Madura mulai memasuki tahap pemusatan latihan intensif di kompleks GOR kampus [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-wisuda.jpg')) ?>" alt="Pengukuhan Lulusan FKIP UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">FKIP UIM</span>
                                <span class="text-gray-400 ml-1.5">27 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    FKIP UIM Lepas Ratusan Mahasiswa Peserta Asistensi Mengajar ke Sekolah Mitra se-Madura
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Program penguatan kompetensi calon pendidik ini menempatkan mahasiswa di jenjang SMP dan SMA/MA untuk praktik pembelajaran inovatif [...]
                            </p>
                        </div>
                    </article>
                </div>
            </section>

            <!-- 4. BLOK RUBRIK AKADEMIK (MENGGANTIKAN POSISI OTOMOTIF DI REFERENSI) -->
            <section class="space-y-6">
                <div class="border-b border-gray-200 pb-2">
                    <h2 class="text-xs font-extrabold uppercase tracking-wide text-gray-900">AKADEMIK</h2>
                </div>

                <!-- 3 Kartu Mini Atas -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <article>
                        <a href="<?= e(url('berita.php')) ?>" class="block">
                            <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>" alt="Edaran Akademik UIM" class="w-full aspect-16/10 object-cover mb-2">
                        </a>
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">AKADEMIK</span>
                            <span class="text-gray-400 ml-1">01 Januari 2027</span>
                        </div>
                        <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                            <a href="<?= e(url('berita.php')) ?>">
                                Jadwal Pengisian KRS dan Bimbingan Akademik Semester Genap 2026/2027 Dibuka
                            </a>
                        </h3>
                    </article>

                    <article>
                        <a href="<?= e(url('berita.php')) ?>" class="block">
                            <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Hibah Penelitian LPPM UIM" class="w-full aspect-16/10 object-cover mb-2">
                        </a>
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">LPPM UIM</span>
                            <span class="text-gray-400 ml-1">30 Desember 2026</span>
                        </div>
                        <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                            <a href="<?= e(url('berita.php')) ?>">
                                LPPM UIM Buka Penerimaan Proposal PKM dan Hibah Riset Internal Mahasiswa
                            </a>
                        </h3>
                    </article>

                    <article>
                        <a href="<?= e(url('berita.php')) ?>" class="block">
                            <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Akreditasi Prodi UIM" class="w-full aspect-16/10 object-cover mb-2">
                        </a>
                        <div class="text-[10px] mb-1">
                            <span class="font-bold uppercase text-[#cc0000]">MUTU KAMPUS</span>
                            <span class="text-gray-400 ml-1">29 Desember 2026</span>
                        </div>
                        <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                            <a href="<?= e(url('berita.php')) ?>">
                                Tiga Program Studi di Lingkungan UIM Raih Peringkat Akreditasi Baik Sekali
                            </a>
                        </h3>
                    </article>
                </div>

                <!-- 3 Item List Horizontal -->
                <div class="space-y-5 pt-1">
                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Workshop Penulisan Skripsi" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">PERPUSTAKAAN</span>
                                <span class="text-gray-400 ml-1.5">28 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    UPT Perpustakaan UIM Gelar Pelatihan Manajemen Referensi Zotero dan Akses Jurnal Nasional
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Ratusan mahasiswa tingkat akhir mengikuti pendampingan teknik sitasi ilmiah dan penelusuran repositori tugas akhir di gedung perpustakaan pusat [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Pertukaran Mahasiswa Merdeka UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">MBKM UIM</span>
                                <span class="text-gray-400 ml-1.5">27 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    24 Mahasiswa UIM Lolos Seleksi Program Pertukaran Mahasiswa Merdeka ke Kampus Mitra Luar Jawa
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Para peserta akan menempuh perkuliahan satu semester sekaligus konversi 20 SKS pada program studi serumpun di perguruan tinggi mitra [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Sistem Informasi Akademik UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">PUSAT IT UIM</span>
                                <span class="text-gray-400 ml-1.5">26 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Pemutakhiran Portal SIAKAD UIM Hadirkan Fitur Cek Transkrip dan Surat Aktif Kuliah Mandiri
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Mahasiswa kini dapat mengunduh surat keterangan aktif kuliah bertanda tangan elektronik tanpa perlu antre di loket administrasi fakultas [...]
                            </p>
                        </div>
                    </article>
                </div>
            </section>

            <!-- 5. BERITA TERBARU + PAGINATION -->
            <section class="space-y-6">
                <div class="border-b border-gray-200 pb-2">
                    <h2 class="text-xs font-extrabold uppercase tracking-wide text-gray-900">BERITA TERBARU</h2>
                </div>

                <!-- Halaman 1 Berita Terbaru -->
                <div data-latest-page="1" class="space-y-6">
                    <!-- Split Lead Feature -->
                    <article class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="sm:col-span-6 block">
                            <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>"
                                 alt="Berita Terbaru Rektorat UIM"
                                 class="w-full aspect-16/10 object-cover">
                        </a>
                        <div class="sm:col-span-6">
                            <div class="text-[10px] mb-1.5">
                                <span class="font-bold uppercase text-[#cc0000]">PAMEKASAN</span>
                                <span class="text-gray-400 ml-1.5">01 Januari 2027</span>
                            </div>
                            <h3 class="text-base sm:text-lg font-extrabold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    UIM Pamekasan Siapkan Gedung Kuliah Terpadu dan Fasilitas Inkubator Bisnis Mahasiswa
                                </a>
                            </h3>
                            <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                                PAMEKASAN, Breaking-uim.ac.id | Pembangunan sarana penunjang pembelajaran modern ditargetkan memperkuat ekosistem kewirausahaan dan praktik mahasiswa lintas fakultas [...]
                            </p>
                        </div>
                    </article>

                    <!-- Carousel 3 Kolom Berita Terbaru -->
                    <div class="relative" data-carousel>
                        <button type="button"
                                data-carousel-prev
                                aria-label="Sebelumnya"
                                class="hidden sm:flex items-center justify-center w-6 h-6 bg-white/95 border border-gray-300 text-gray-700 hover:text-[#cc0000] text-xs font-bold absolute -left-2.5 top-12 z-10 cursor-pointer">
                            &lsaquo;
                        </button>

                        <div data-carousel-track class="grid grid-flow-col auto-cols-[80%] sm:auto-cols-[31.8%] gap-4 overflow-x-auto scroll-smooth snap-x no-scrollbar">
                            <article class="snap-start">
                                <a href="<?= e(url('berita.php')) ?>" class="block">
                                    <img src="<?= e(asset('img/news-wisuda.jpg')) ?>" alt="Yudisium UIM" class="w-full aspect-16/10 object-cover mb-2">
                                </a>
                                <div class="text-[10px] text-gray-400 mb-1">28 Desember 2026</div>
                                <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                    <a href="<?= e(url('berita.php')) ?>">
                                        Jadwal Yudisium dan Pendaftaran Wisuda Periode I Tahun 2027 Diumumkan
                                    </a>
                                </h3>
                            </article>

                            <article class="snap-start">
                                <a href="<?= e(url('berita.php')) ?>" class="block">
                                    <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Bakti Sosial Mahasiswa UIM" class="w-full aspect-16/10 object-cover mb-2">
                                </a>
                                <div class="text-[10px] text-gray-400 mb-1">27 Desember 2026</div>
                                <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                    <a href="<?= e(url('berita.php')) ?>">
                                        UKM KSR PMI Unit UIM Gelar Donor Darah dan Layanan Kesehatan Gratis Kampus
                                    </a>
                                </h3>
                            </article>

                            <article class="snap-start">
                                <a href="<?= e(url('berita.php')) ?>" class="block">
                                    <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Kuliah Tamu MIPA UIM" class="w-full aspect-16/10 object-cover mb-2">
                                </a>
                                <div class="text-[10px] text-gray-400 mb-1">26 Desember 2026</div>
                                <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                    <a href="<?= e(url('berita.php')) ?>">
                                        Fakultas MIPA UIM Gelar Kuliah Tamu Bioteknologi Pangan Berkelanjutan
                                    </a>
                                </h3>
                            </article>

                            <article class="snap-start">
                                <a href="<?= e(url('berita.php')) ?>" class="block">
                                    <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Mahasiswa Berprestasi UIM" class="w-full aspect-16/10 object-cover mb-2">
                                </a>
                                <div class="text-[10px] text-gray-400 mb-1">25 Desember 2026</div>
                                <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-3">
                                    <a href="<?= e(url('berita.php')) ?>">
                                        Mahasiswa PAI UIM Raih Juara I Musabaqah Karya Tulis Ilmiah Al-Qur'an
                                    </a>
                                </h3>
                            </article>
                        </div>

                        <button type="button"
                                data-carousel-next
                                aria-label="Berikutnya"
                                class="hidden sm:flex items-center justify-center w-6 h-6 bg-white/95 border border-gray-300 text-gray-700 hover:text-[#cc0000] text-xs font-bold absolute -right-2.5 top-12 z-10 cursor-pointer">
                            &rsaquo;
                        </button>
                    </div>

                    <!-- List Bawah Berita Terbaru -->
                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Penerimaan Mahasiswa Baru UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">PMB UIM</span>
                                <span class="text-gray-400 ml-1.5">24 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Sosialisasi Jalur Masuk Universitas Islam Madura Mulai Sasar Sekolah dan Pondok Pesantren
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Tim promosi PMB UIM mengunjungi puluhan SMA, SMK, dan Madrasah Aliyah di empat kabupaten di Madura untuk memperkenalkan program studi unggulan [...]
                            </p>
                        </div>
                    </article>
                </div>

                <!-- Halaman 2 Berita Terbaru (ditampilkan saat klik Pagination 2) -->
                <div data-latest-page="2" class="hidden space-y-5">
                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Kerja Sama Riset UIM" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">KERJA SAMA</span>
                                <span class="text-gray-400 ml-1.5">22 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    UIM Tandatangani MoU Magang Industri dengan Sejumlah Perusahaan Digital Jawa Timur
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Kerja sama ini membuka jalur penempatan magang bersertifikat bagi mahasiswa Fakultas Teknik dan Fakultas Ekonomi dan Bisnis [...]
                            </p>
                        </div>
                    </article>

                    <article class="flex flex-col sm:flex-row gap-4 items-start">
                        <a href="<?= e(url('berita.php')) ?>" class="w-full sm:w-56 aspect-16/10 shrink-0 block">
                            <img src="<?= e(asset('img/news-ukm.jpg')) ?>" alt="Pengukuhan Pengurus Himpunan" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="text-[10px] mb-1">
                                <span class="font-bold uppercase text-[#cc0000]">ORMAWA</span>
                                <span class="text-gray-400 ml-1.5">20 Desember 2026</span>
                            </div>
                            <h3 class="text-sm sm:text-[15px] font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                                <a href="<?= e(url('berita.php')) ?>">
                                    Pelantikan Pengurus Himpunan Mahasiswa Prodi Periode 2027 Berlangsung Khidmat di Aula UIM
                                </a>
                            </h3>
                            <p class="mt-1.5 text-xs text-gray-600 leading-relaxed line-clamp-2">
                                PAMEKASAN, Breaking-uim.ac.id | Pengurus baru diharapkan mampu menggerakkan kegiatan ilmiah mahasiswa serta memperkuat literasi digital di lingkungan kampus [...]
                            </p>
                        </div>
                    </article>
                </div>

                <!-- Pagination Kotak Merah Sesuai Referensi -->
                <div class="pt-4 flex items-center justify-center gap-1.5 text-xs font-bold" data-pagination>
                    <button type="button" data-page-btn="1" class="w-7 h-7 bg-[#cc0000] text-white cursor-pointer">1</button>
                    <button type="button" data-page-btn="2" class="w-7 h-7 text-gray-700 hover:bg-gray-100 cursor-pointer">2</button>
                    <a href="<?= e(url('kategori.php')) ?>" class="w-7 h-7 flex items-center justify-center text-gray-700 hover:bg-gray-100">3</a>
                    <span class="px-1.5 text-gray-400">...</span>
                    <a href="<?= e(url('kategori.php')) ?>" class="px-2 h-7 flex items-center justify-center text-gray-700 hover:bg-gray-100">24</a>
                    <button type="button" data-page-next aria-label="Halaman berikutnya" class="w-7 h-7 bg-[#cc0000] text-white hover:bg-[#990000] cursor-pointer">&raquo;</button>
                </div>
            </section>
        </div>

        <!-- SIDEBAR KANAN -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
