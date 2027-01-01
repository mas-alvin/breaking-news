<footer class="bg-[#f4f4f5] border-t border-gray-200 mt-10 pt-8 pb-6 text-xs text-gray-700">
    <div class="max-w-[1140px] mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pb-8 border-b border-gray-200">
            <!-- Logo & Link Redaksi Kiri -->
            <div class="md:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-5 items-start">
                <div>
                    <a href="<?= e(url('index.php')) ?>" class="inline-block">
                        <img src="<?= e(asset('img/logo-breaking-uim.svg')) ?>"
                             alt="Logo Breaking News UIM"
                             class="h-10 w-auto">
                    </a>
                </div>

                <ul class="space-y-2 text-[11px] font-bold uppercase text-[#cc0000]">
                    <li><a href="<?= e(url('redaksi.php#profil')) ?>" class="hover:underline">PROFIL REDAKSI</a></li>
                    <li><a href="<?= e(url('redaksi.php#kode-etik')) ?>" class="hover:underline">KODE ETIK</a></li>
                    <li><a href="<?= e(url('redaksi.php#privasi')) ?>" class="hover:underline">PRIVACY POLICY</a></li>
                </ul>

                <ul class="space-y-2 text-[11px] font-bold uppercase text-[#cc0000]">
                    <li><a href="<?= e(url('redaksi.php#susunan')) ?>" class="hover:underline">REDAKSI</a></li>
                    <li><a href="<?= e(url('redaksi.php#pedoman')) ?>" class="hover:underline">PEDOMAN MEDIA</a></li>
                    <li><a href="<?= e(url('redaksi.php#kontributor')) ?>" class="hover:underline">PEDOMAN KONTRIBUTOR</a></li>
                    <li><a href="<?= e(url('redaksi.php#disclaimer')) ?>" class="hover:underline">DISCLAIMER</a></li>
                </ul>
            </div>

            <!-- Jaringan Sosial -->
            <div class="md:col-span-6">
                <h4 class="text-xs font-extrabold uppercase text-gray-900 mb-3">JARINGAN SOSIAL</h4>
                <div class="flex flex-wrap items-center gap-4 text-[11px] font-semibold text-gray-700">
                    <a href="<?= e(url('index.php')) ?>" class="inline-flex items-center gap-1.5 hover:text-[#cc0000]">
                        <span class="inline-flex items-center justify-center w-4 h-4 bg-[#cc0000] text-white text-[10px] font-bold">R</span>
                        <span>RSS Kampus</span>
                    </a>
                    <a href="<?= e(url('kategori.php?kat=akademik')) ?>" class="hover:text-[#cc0000]">Portal Akademik UIM</a>
                    <a href="<?= e(url('kategori.php?kat=pmb')) ?>" class="hover:text-[#cc0000]">PMB UIM Pamekasan</a>
                    <a href="<?= e(url('redaksi.php')) ?>" class="hover:text-[#cc0000]">Humas UIM</a>
                    <a href="<?= e(url('admin/berita.php')) ?>" class="text-[#cc0000] font-bold hover:underline">Kelola Berita (Admin)</a>
                </div>
            </div>
        </div>

        <div class="pt-5 text-center text-[11px] text-gray-500">
            Copyright &copy; <?= date('Y') ?> | Breaking News Universitas Islam Madura
        </div>
    </div>
</footer>

<button type="button"
        id="back-to-top-btn"
        aria-label="Kembali ke atas"
        class="hidden fixed bottom-5 right-5 z-40 w-9 h-9 bg-gray-900 hover:bg-[#cc0000] text-white flex items-center justify-center text-sm font-bold cursor-pointer transition-colors">
    &uarr;
</button>

<script src="<?= e(asset('js/main.js')) ?>?v=<?= e((string) @filemtime(APP_ROOT . '/assets/js/main.js')) ?>"></script>
</body>
</html>
