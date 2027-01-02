<?php
$adminPageSubtitle = $adminPageSubtitle ?? 'Kelola Berita Kampus (UI Statis)';
$adminActiveTab = $adminActiveTab ?? 'berita';
$adminPrimaryLinkHref = $adminPrimaryLinkHref ?? url('admin/tambah-berita.php');
$adminPrimaryLinkLabel = $adminPrimaryLinkLabel ?? '+ Tambah Berita';
?>
<header class="bg-white border-b border-gray-200">
    <div class="max-w-[1140px] mx-auto px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="<?= e(url('index.php')) ?>" class="inline-block shrink-0">
                <img src="<?= e(asset('img/logo-breaking-uim.svg')) ?>"
                     alt="Breaking News Universitas Islam Madura"
                     class="h-11 sm:h-12 w-auto">
            </a>
            <div class="border-l border-gray-300 pl-3">
                <span class="inline-block bg-[#cc0000] text-white text-[10px] font-bold uppercase px-2 py-0.5 tracking-wide">
                    Panel Redaksi
                </span>
                <div class="text-xs font-bold text-gray-800 mt-0.5"><?= e($adminPageSubtitle) ?></div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <?php if (isset($_SESSION['admin_nama'])): ?>
                <span class="px-2.5 py-2 bg-gray-100 border border-gray-200 text-gray-700 text-[11px]">
                    <?= e($_SESSION['admin_nama']) ?>
                </span>
            <?php endif; ?>
            <a href="<?= e(url('index.php')) ?>"
               class="px-3.5 py-2 border border-gray-300 text-gray-700 hover:border-gray-900 hover:text-gray-900">
                &larr; Lihat Portal Berita
            </a>
            <a href="<?= e($adminPrimaryLinkHref) ?>"
               class="px-4 py-2 bg-[#cc0000] hover:bg-[#990000] text-white">
                <?= e($adminPrimaryLinkLabel) ?>
            </a>
            <a href="<?= e(url('logout.php')) ?>"
               class="px-3 py-2 border border-red-200 text-[#cc0000] hover:bg-[#cc0000] hover:text-white">
                Keluar
            </a>
        </div>
    </div>

    <!-- Navigasi Antar-Modul Internal Admin (Sesuai Normalisasi DB) -->
    <nav class="border-t border-gray-100 bg-gray-50" aria-label="Menu Modul Redaksi">
        <div class="max-w-[1140px] mx-auto px-4 py-2 flex flex-wrap items-center gap-1.5 text-[11px] font-bold uppercase">
            <a href="<?= e(url('admin/berita.php')) ?>"
               class="px-3 py-1.5 border <?= $adminActiveTab === 'berita' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-200 hover:border-[#cc0000] hover:text-[#cc0000]' ?>">
                Berita
            </a>
            <a href="<?= e(url('admin/kategori.php')) ?>"
               class="px-3 py-1.5 border <?= $adminActiveTab === 'kategori' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-200 hover:border-[#cc0000] hover:text-[#cc0000]' ?>">
                Kategori
            </a>
            <a href="<?= e(url('admin/unit.php')) ?>"
               class="px-3 py-1.5 border <?= $adminActiveTab === 'unit' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-200 hover:border-[#cc0000] hover:text-[#cc0000]' ?>">
                Unit &amp; Fakultas
            </a>
            <a href="<?= e(url('admin/poster.php')) ?>"
               class="px-3 py-1.5 border <?= $adminActiveTab === 'poster' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-200 hover:border-[#cc0000] hover:text-[#cc0000]' ?>">
                Poster Sidebar
            </a>
            <a href="<?= e(url('admin/topik.php')) ?>"
               class="px-3 py-1.5 border <?= $adminActiveTab === 'topik' ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-200 hover:border-[#cc0000] hover:text-[#cc0000]' ?>">
                Topik Populer
            </a>
        </div>
    </nav>
</header>
