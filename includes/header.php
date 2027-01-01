<?php
$activeMenu = $activeMenu ?? 'berita';
$searchQuery = $searchQuery ?? '';
?>
<header class="bg-white">
    <div class="max-w-[1140px] mx-auto px-4">
        <!-- Baris 1: Logo + Search + Tanggal -->
        <div class="py-3 flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="w-full md:w-auto flex items-center justify-between">
                <a href="<?= e(url('index.php')) ?>" class="inline-block shrink-0" aria-label="Beranda Breaking News Universitas Islam Madura">
                    <img src="<?= e(asset('img/logo-breaking-uim.svg')) ?>"
                         alt="Breaking News Universitas Islam Madura"
                         class="h-12 sm:h-14 w-auto">
                </a>

                <button type="button"
                        id="mobile-nav-toggle"
                        aria-controls="mobile-nav-drawer"
                        aria-expanded="false"
                        class="md:hidden p-2 border border-gray-300 text-gray-700 hover:bg-gray-100">
                    <span class="sr-only">Buka Menu</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <form action="<?= e(url('kategori.php')) ?>" method="get" class="flex w-full md:w-[360px] lg:w-[420px]">
                <label for="header-search-input" class="sr-only">Pencarian berita kampus</label>
                <input type="text"
                       id="header-search-input"
                       name="q"
                       value="<?= e($searchQuery) ?>"
                       placeholder="Pencarian"
                       class="w-full border border-gray-300 border-r-0 px-3 py-1.5 text-xs sm:text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#cc0000]">
                <button type="submit"
                        class="bg-[#cc0000] hover:bg-[#990000] text-white text-xs font-bold px-4 py-1.5 shrink-0 cursor-pointer transition-colors">
                    Pencarian
                </button>
            </form>

            <div class="hidden md:block text-[11px] font-bold text-gray-600 uppercase tracking-wide whitespace-nowrap">
                01 JANUARI 2027
            </div>
        </div>

        <!-- Baris 2: Primary Nav Kategori Kampus -->
        <nav class="hidden md:flex items-center justify-center flex-wrap gap-x-5 gap-y-2 py-2.5 border-t border-gray-100 text-[12px] font-extrabold uppercase tracking-tight" aria-label="Kategori Utama">
            <a href="<?= e(url('index.php')) ?>" class="<?= $activeMenu === 'berita' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">BERITA</a>
            <a href="<?= e(url('kategori.php?kat=akademik')) ?>" class="<?= $activeMenu === 'akademik' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">AKADEMIK</a>
            <a href="<?= e(url('kategori.php?kat=kemahasiswaan')) ?>" class="<?= $activeMenu === 'kemahasiswaan' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">KEMAHASISWAAN</a>
            <a href="<?= e(url('kategori.php?kat=beasiswa')) ?>" class="<?= $activeMenu === 'beasiswa' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">BEASISWA</a>
            <a href="<?= e(url('kategori.php?kat=fakultas')) ?>" class="<?= $activeMenu === 'fakultas' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">FAKULTAS</a>
            <a href="<?= e(url('kategori.php?kat=riset')) ?>" class="<?= $activeMenu === 'riset' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">RISET</a>
            <a href="<?= e(url('kategori.php?kat=prestasi')) ?>" class="<?= $activeMenu === 'prestasi' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">PRESTASI</a>
            <a href="<?= e(url('kategori.php?kat=pmb')) ?>" class="<?= $activeMenu === 'pmb' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">PMB UIM</a>
            <a href="<?= e(url('kategori.php?kat=wisuda')) ?>" class="<?= $activeMenu === 'wisuda' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">WISUDA</a>
            <a href="<?= e(url('kategori.php?kat=opini')) ?>" class="<?= $activeMenu === 'opini' ? 'text-[#cc0000]' : 'text-gray-900 hover:text-[#cc0000]' ?>">OPINI</a>
        </nav>

        <!-- Baris 3: Secondary Nav & Dropdown Fakultas -->
        <nav class="hidden md:flex items-center justify-center flex-wrap gap-x-4 gap-y-1.5 py-2 border-t border-b border-gray-200 text-[11px] font-medium text-gray-600" aria-label="Sub Navigasi Kampus">
            <a href="<?= e(url('index.php')) ?>" class="uppercase hover:text-[#cc0000]">TERKINI</a>

            <div class="relative" id="fakultas-dropdown-wrapper">
                <button type="button"
                        id="fakultas-dropdown-btn"
                        aria-expanded="false"
                        class="uppercase inline-flex items-center gap-1 hover:text-[#cc0000] cursor-pointer">
                    <span>FAKULTAS</span>
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="fakultas-dropdown-menu" class="hidden absolute left-0 top-full mt-1 w-52 bg-white border border-gray-200 z-40 py-1 text-xs text-gray-800 shadow-sm">
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=teknik')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas Teknik</a>
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=fai')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas Agama Islam</a>
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=feb')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas Ekonomi &amp; Bisnis</a>
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=pertanian')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas Pertanian</a>
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=hukum')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas Hukum</a>
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=fkip')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas Keguruan (FKIP)</a>
                    <a href="<?= e(url('kategori.php?kat=fakultas&unit=mipa')) ?>" class="block px-3 py-1.5 hover:bg-gray-100 hover:text-[#cc0000]">Fakultas MIPA</a>
                </div>
            </div>

            <a href="<?= e(url('kategori.php?kat=rektorat')) ?>" class="uppercase hover:text-[#cc0000]">REKTORAT</a>
            <a href="<?= e(url('kategori.php?kat=kemahasiswaan')) ?>" class="uppercase hover:text-[#cc0000]">BEM &amp; UKM</a>
            <a href="<?= e(url('kategori.php?kat=akademik')) ?>" class="uppercase hover:text-[#cc0000]">KALENDER AKADEMIK</a>
            <a href="<?= e(url('kategori.php?kat=beasiswa')) ?>" class="uppercase hover:text-[#cc0000]">BEASISWA</a>
            <a href="<?= e(url('kategori.php?kat=riset')) ?>" class="uppercase hover:text-[#cc0000]">LPPM &amp; RISET</a>
            <a href="<?= e(url('kategori.php?kat=wisuda')) ?>" class="uppercase hover:text-[#cc0000]">WISUDA</a>
            <a href="<?= e(url('kategori.php?kat=pmb')) ?>" class="uppercase hover:text-[#cc0000]">ADMISI PMB</a>
            <a href="<?= e(url('redaksi.php')) ?>" class="hover:text-[#cc0000]">Redaksi</a>
            <a href="<?= e(url('admin/berita.php')) ?>" class="text-[#cc0000] font-bold hover:underline">Kelola Berita</a>
        </nav>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-b border-gray-200 py-3 space-y-2 text-xs">
            <div class="grid grid-cols-2 gap-2 font-bold uppercase">
                <a href="<?= e(url('index.php')) ?>" class="py-1.5 px-2 bg-gray-50 text-[#cc0000]">BERITA</a>
                <a href="<?= e(url('kategori.php?kat=akademik')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">AKADEMIK</a>
                <a href="<?= e(url('kategori.php?kat=kemahasiswaan')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">KEMAHASISWAAN</a>
                <a href="<?= e(url('kategori.php?kat=beasiswa')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">BEASISWA</a>
                <a href="<?= e(url('kategori.php?kat=fakultas')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">FAKULTAS</a>
                <a href="<?= e(url('kategori.php?kat=riset')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">RISET</a>
                <a href="<?= e(url('kategori.php?kat=pmb')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">PMB UIM</a>
                <a href="<?= e(url('redaksi.php')) ?>" class="py-1.5 px-2 bg-gray-50 text-gray-800">REDAKSI</a>
                <a href="<?= e(url('admin/berita.php')) ?>" class="col-span-2 py-1.5 px-2 bg-red-50 text-[#cc0000]">KELOLA BERITA (ADMIN UI)</a>
            </div>
        </div>

        <!-- Baris 4: Pita Merah Kabar Spesial (Teks Berjalan) -->
        <div class="mt-2 bg-[#cc0000] text-white flex items-center text-xs overflow-hidden">
            <span class="bg-[#990000] px-3 py-1.5 font-bold whitespace-nowrap shrink-0 z-10">Kabar Spesial</span>
            <div class="breaking-marquee-wrap flex-1 overflow-hidden py-1.5">
                <div class="breaking-marquee-track">
                    <div class="flex items-center whitespace-nowrap">
                        <a href="<?= e(url('berita.php')) ?>" class="px-4 font-medium hover:underline">
                            Rektor UIM Resmi Buka Pendaftaran Mahasiswa Baru Gelombang I &amp; Beasiswa Tahfidz 2027
                        </a>
                        <span class="text-white/60">&bull;</span>
                        <a href="<?= e(url('berita.php')) ?>" class="px-4 font-medium hover:underline">
                            Pengisian KRS Semester Genap 2026/2027 Dibuka Mulai Senin Depan di Portal SIAKAD UIM
                        </a>
                        <span class="text-white/60">&bull;</span>
                        <a href="<?= e(url('berita.php')) ?>" class="px-4 font-medium hover:underline">
                            LPPM UIM Pamekasan Buka Penerimaan Proposal PKM dan Hibah Riset Mahasiswa 2027
                        </a>
                        <span class="text-white/60">&bull;</span>
                        <a href="<?= e(url('berita.php')) ?>" class="px-4 font-medium hover:underline">
                            Jadwal Yudisium dan Pengukuhan Wisuda UIM Periode Awal 2027 Telah Diterbitkan
                        </a>
                        <span class="text-white/60">&bull;</span>
                    </div>
                    <div class="flex items-center whitespace-nowrap" aria-hidden="true">
                        <a href="<?= e(url('berita.php')) ?>" tabindex="-1" class="px-4 font-medium hover:underline">
                            Rektor UIM Resmi Buka Pendaftaran Mahasiswa Baru Gelombang I &amp; Beasiswa Tahfidz 2027
                        </a>
                        <span class="text-white/60">&bull;</span>
                        <a href="<?= e(url('berita.php')) ?>" tabindex="-1" class="px-4 font-medium hover:underline">
                            Pengisian KRS Semester Genap 2026/2027 Dibuka Mulai Senin Depan di Portal SIAKAD UIM
                        </a>
                        <span class="text-white/60">&bull;</span>
                        <a href="<?= e(url('berita.php')) ?>" tabindex="-1" class="px-4 font-medium hover:underline">
                            LPPM UIM Pamekasan Buka Penerimaan Proposal PKM dan Hibah Riset Mahasiswa 2027
                        </a>
                        <span class="text-white/60">&bull;</span>
                        <a href="<?= e(url('berita.php')) ?>" tabindex="-1" class="px-4 font-medium hover:underline">
                            Jadwal Yudisium dan Pengukuhan Wisuda UIM Periode Awal 2027 Telah Diterbitkan
                        </a>
                        <span class="text-white/60">&bull;</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
