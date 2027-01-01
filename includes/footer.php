<?php
$extraScripts = $extraScripts ?? [];
?>
<footer class="no-print mt-auto bg-slate-900 text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="<?= e(asset('img/logo-sekolah.svg')) ?>" alt="Logo <?= e($siteConfig['school_short']) ?>" class="w-10 h-10 rounded-xl">
                    <div>
                        <div class="text-sm font-bold text-white"><?= e($siteConfig['app_name']) ?></div>
                        <div class="text-xs text-slate-400"><?= e($siteConfig['school_name']) ?></div>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    <?= e($siteConfig['tagline']) ?> untuk Tahun Ajaran <?= e($siteConfig['academic_year']) ?>.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Portal Publik</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="<?= e(url('index.php')) ?>" class="hover:text-white transition-colors">Beranda Utama</a></li>
                    <li><a href="<?= e(url('panduan.php')) ?>" class="hover:text-white transition-colors">Panduan &amp; Jalur PPDB</a></li>
                    <li><a href="<?= e(url('pendaftaran.php')) ?>" class="hover:text-white transition-colors">Formulir Pendaftaran</a></li>
                    <li><a href="<?= e(url('cek-status.php')) ?>" class="hover:text-white transition-colors">Cek Status &amp; Pengumuman</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Akses Portal (Statis)</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="<?= e(url('login.php')) ?>" class="hover:text-white transition-colors">Masuk Akun PPDB</a></li>
                    <li><a href="<?= e(url('register.php')) ?>" class="hover:text-white transition-colors">Registrasi Akun Siswa</a></li>
                    <li><a href="<?= e(url('siswa/dashboard.php')) ?>" class="hover:text-white transition-colors">Dashboard Calon Siswa</a></li>
                    <li><a href="<?= e(url('admin/dashboard.php')) ?>" class="hover:text-white transition-colors">Panel Panitia / Admin</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Sekretariat PPDB</h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><?= e($siteConfig['address']) ?></li>
                    <li>Telp: <span class="text-slate-200"><?= e($siteConfig['phone']) ?></span></li>
                    <li>WhatsApp: <span class="text-slate-200"><?= e($siteConfig['whatsapp']) ?></span></li>
                    <li>Email: <span class="text-slate-200"><?= e($siteConfig['email']) ?></span></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; <?= date('Y') ?> <?= e($siteConfig['school_name']) ?>. Struktur Frontend Statis PHP &amp; Tailwind CSS.</p>
            <p>Tahun Ajaran <?= e($siteConfig['academic_year']) ?> • Gelombang I</p>
        </div>
    </div>
</footer>

<div id="app-toast-container" class="no-print fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

<script src="<?= e(asset('js/main.js')) ?>"></script>
<?php foreach ($extraScripts as $scriptPath): ?>
    <script src="<?= e(asset($scriptPath)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
