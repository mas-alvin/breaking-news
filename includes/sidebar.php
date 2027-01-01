<aside class="lg:col-span-4 space-y-6">
    <!-- Banner Kecil Atas -->
    <div>
        <a href="<?= e(url('kategori.php?kat=pmb')) ?>" class="inline-block max-w-[220px] border border-gray-200">
            <img src="<?= e(asset('img/poster-banner-kecil.jpg')) ?>"
                 alt="Informasi Resmi Universitas Islam Madura"
                 class="w-full h-auto block">
        </a>
    </div>

    <!-- 4 Poster Vertikal Pengumuman Kampus UIM -->
    <div class="space-y-4">
        <a href="<?= e(url('berita.php?topik=pmb')) ?>" class="block border border-gray-200 hover:opacity-95 transition-opacity">
            <img src="<?= e(asset('img/poster-pmb-uim.jpg')) ?>"
                 alt="Poster Penerimaan Mahasiswa Baru Universitas Islam Madura 2027"
                 class="w-full h-auto block">
        </a>
        <a href="<?= e(url('berita.php?topik=dies-natalis')) ?>" class="block border border-gray-200 hover:opacity-95 transition-opacity">
            <img src="<?= e(asset('img/poster-dies-natalis.jpg')) ?>"
                 alt="Poster Dies Natalis dan Seminar Nasional Universitas Islam Madura"
                 class="w-full h-auto block">
        </a>
        <a href="<?= e(url('berita.php?topik=beasiswa')) ?>" class="block border border-gray-200 hover:opacity-95 transition-opacity">
            <img src="<?= e(asset('img/poster-beasiswa-uim.jpg')) ?>"
                 alt="Poster Program Beasiswa KIP-Kuliah dan Tahfidz UIM"
                 class="w-full h-auto block">
        </a>
        <a href="<?= e(url('berita.php?topik=krs')) ?>" class="block border border-gray-200 hover:opacity-95 transition-opacity">
            <img src="<?= e(asset('img/poster-krs-akademik.jpg')) ?>"
                 alt="Poster Pengisian KRS dan Kalender Akademik UIM"
                 class="w-full h-auto block">
        </a>
    </div>

    <!-- Widget TOPIK POPULER -->
    <section>
        <h3 class="text-xs font-extrabold uppercase tracking-wide text-gray-900 border-b border-gray-200 pb-2 mb-3">
            <span class="border-b-2 border-[#cc0000] pb-2">TOPIK POPULER</span>
        </h3>
        <ul class="space-y-2.5 text-[11px] font-bold uppercase text-gray-800">
            <li class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 bg-[#cc0000] shrink-0"></span>
                <a href="<?= e(url('kategori.php?q=PMB')) ?>" class="hover:text-[#cc0000]">PMB UIM 2027</a>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 bg-[#cc0000] shrink-0"></span>
                <a href="<?= e(url('kategori.php?q=BEASISWA')) ?>" class="hover:text-[#cc0000]">BEASISWA KIP &amp; TAHFIDZ</a>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 bg-[#cc0000] shrink-0"></span>
                <a href="<?= e(url('kategori.php?q=KRS')) ?>" class="hover:text-[#cc0000]">KRS SEMESTER GENAP</a>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 bg-[#cc0000] shrink-0"></span>
                <a href="<?= e(url('kategori.php?q=WISUDA')) ?>" class="hover:text-[#cc0000]">WISUDA UIM PAMEKASAN</a>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 bg-[#cc0000] shrink-0"></span>
                <a href="<?= e(url('kategori.php?q=RISET')) ?>" class="hover:text-[#cc0000]">INOVASI RISET MADURA</a>
            </li>
        </ul>
    </section>

    <!-- Widget BERITA UTAMA -->
    <section>
        <h3 class="text-xs font-extrabold uppercase tracking-wide text-gray-900 border-b border-gray-200 pb-2 mb-3">
            <span class="border-b-2 border-[#cc0000] pb-2">BERITA UTAMA</span>
        </h3>

        <div class="space-y-4">
            <article>
                <a href="<?= e(url('berita.php?topik=rektorat')) ?>" class="block">
                    <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>"
                         alt="Rektor UIM Pimpin Rapat Koordinasi Akademik"
                         class="w-full aspect-16/10 object-cover mb-2">
                </a>
                <div class="text-[10px] mb-1">
                    <span class="font-bold uppercase text-[#cc0000]">REKTORAT</span>
                    <span class="text-gray-400 ml-1">01 Januari 2027</span>
                </div>
                <h4 class="text-sm font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                    <a href="<?= e(url('berita.php?topik=rektorat')) ?>">
                        Rektor UIM Tekankan Akselerasi Riset Terapan dan Penguatan Mutu Prodi Unggulan 2027
                    </a>
                </h4>
            </article>

            <article class="flex items-start gap-3">
                <a href="<?= e(url('berita.php?topik=beasiswa')) ?>" class="w-20 h-14 shrink-0 block">
                    <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>"
                         alt="Penyerahan Beasiswa Prestasi UIM"
                         class="w-full h-full object-cover">
                </a>
                <div class="min-w-0">
                    <div class="text-[10px] mb-0.5">
                        <span class="font-bold uppercase text-[#cc0000]">BEASISWA</span>
                        <span class="text-gray-400 ml-1">31 Des 2026</span>
                    </div>
                    <h4 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-2">
                        <a href="<?= e(url('berita.php?topik=beasiswa')) ?>">
                            Kuota Beasiswa KIP-Kuliah dan Hafidz Al-Qur'an UIM Resmi Ditambah
                        </a>
                    </h4>
                </div>
            </article>

            <article class="flex items-start gap-3">
                <a href="<?= e(url('berita.php?topik=wisuda')) ?>" class="w-20 h-14 shrink-0 block">
                    <img src="<?= e(asset('img/news-wisuda.jpg')) ?>"
                         alt="Wisuda Universitas Islam Madura"
                         class="w-full h-full object-cover">
                </a>
                <div class="min-w-0">
                    <div class="text-[10px] mb-0.5">
                        <span class="font-bold uppercase text-[#cc0000]">WISUDA</span>
                        <span class="text-gray-400 ml-1">30 Des 2026</span>
                    </div>
                    <h4 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-2">
                        <a href="<?= e(url('berita.php?topik=wisuda')) ?>">
                            Ratusan Wisudawan UIM Siap Terjun Mengabdi di Berbagai Sektor Industri
                        </a>
                    </h4>
                </div>
            </article>
        </div>
    </section>

    <!-- Widget KEMAHASISWAAN -->
    <section>
        <h3 class="text-xs font-extrabold uppercase tracking-wide text-gray-900 border-b border-gray-200 pb-2 mb-3">
            <span class="border-b-2 border-[#cc0000] pb-2">KEMAHASISWAAN</span>
        </h3>

        <div class="space-y-4">
            <article>
                <a href="<?= e(url('berita.php?topik=ukm')) ?>" class="block">
                    <img src="<?= e(asset('img/news-ukm.jpg')) ?>"
                         alt="Festival UKM dan BEM Universitas Islam Madura"
                         class="w-full aspect-16/10 object-cover mb-2">
                </a>
                <div class="text-[10px] mb-1">
                    <span class="font-bold uppercase text-[#cc0000]">BEM &amp; UKM</span>
                    <span class="text-gray-400 ml-1">30 Desember 2026</span>
                </div>
                <h4 class="text-sm font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                    <a href="<?= e(url('berita.php?topik=ukm')) ?>">
                        Expo UKM UIM Pamekasan Tarik Ratusan Mahasiswa Baru Aktif Berorganisasi
                    </a>
                </h4>
            </article>

            <article class="flex items-start gap-3">
                <a href="<?= e(url('berita.php?topik=riset')) ?>" class="w-20 h-14 shrink-0 block">
                    <img src="<?= e(asset('img/news-riset.jpg')) ?>"
                         alt="Tim Riset Mahasiswa UIM"
                         class="w-full h-full object-cover">
                </a>
                <div class="min-w-0">
                    <div class="text-[10px] mb-0.5">
                        <span class="font-bold uppercase text-[#cc0000]">FAKULTAS TEKNIK</span>
                        <span class="text-gray-400 ml-1">29 Des 2026</span>
                    </div>
                    <h4 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-2">
                        <a href="<?= e(url('berita.php?topik=riset')) ?>">
                            Tim Robotika Mahasiswa UIM Rancang Sistem Irigasi Pintar Berbasis IoT
                        </a>
                    </h4>
                </div>
            </article>

            <article class="flex items-start gap-3">
                <a href="<?= e(url('berita.php?topik=seminar')) ?>" class="w-20 h-14 shrink-0 block">
                    <img src="<?= e(asset('img/news-seminar.jpg')) ?>"
                         alt="Seminar Nasional Kampus UIM"
                         class="w-full h-full object-cover">
                </a>
                <div class="min-w-0">
                    <div class="text-[10px] mb-0.5">
                        <span class="font-bold uppercase text-[#cc0000]">SEMINAR</span>
                        <span class="text-gray-400 ml-1">28 Des 2026</span>
                    </div>
                    <h4 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000] line-clamp-2">
                        <a href="<?= e(url('berita.php?topik=seminar')) ?>">
                            Kuliah Umum Ekonomi Syariah Hadirkan Praktisi Perbankan Nasional
                        </a>
                    </h4>
                </div>
            </article>
        </div>
    </section>
</aside>
