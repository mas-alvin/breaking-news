<?php
$adminPageSubtitle = $adminPageSubtitle ?? 'Kelola Berita Kampus (UI Statis)';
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
            <a href="<?= e(url('index.php')) ?>"
               class="px-3.5 py-2 border border-gray-300 text-gray-700 hover:border-gray-900 hover:text-gray-900">
                &larr; Lihat Portal Berita
            </a>
            <a href="<?= e($adminPrimaryLinkHref) ?>"
               class="px-4 py-2 bg-[#cc0000] hover:bg-[#990000] text-white">
                <?= e($adminPrimaryLinkLabel) ?>
            </a>
        </div>
    </div>
</header>
