<?php
$pageTitle = 'Beranda';
$activePage = 'beranda';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="flex-1">
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-white border-b border-slate-200 bg-grid-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-18 lg:py-22">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-50 text-primary-800 border border-primary-200 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <?= e($siteConfig['status_pendaftaran']) ?> • TA <?= e($siteConfig['academic_year']) ?>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                        Penerimaan Peserta Didik Baru <span class="text-primary-700"><?= e($siteConfig['school_short']) ?></span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        <?= e($siteConfig['tagline']) ?>. Daftarkan diri Anda secara daring, unggah berkas persyaratan, dan pantau hasil verifikasi serta pengumuman seleksi dari mana saja.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="<?= e(url('pendaftaran.php')) ?>"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold text-white bg-primary-700 hover:bg-primary-800 shadow-sm transition-all">
                            <span>Isi Formulir Pendaftaran</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                        <a href="<?= e(url('cek-status.php')) ?>"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:border-slate-400 transition-all">
                            <svg class="w-4 h-4 text-primary-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                            </svg>
                            <span>Cek Status &amp; Pengumuman</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-200/80 max-w-xl">
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-slate-900"><?= e((string) $siteConfig['total_kuota']) ?></div>
                            <div class="text-xs sm:text-sm text-slate-500 font-medium">Total Daya Tampung</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-primary-700"><?= e((string) $siteConfig['total_pendaftar']) ?></div>
                            <div class="text-xs sm:text-sm text-slate-500 font-medium">Pendaftar Masuk</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600"><?= e((string) $siteConfig['terverifikasi']) ?></div>
                            <div class="text-xs sm:text-sm text-slate-500 font-medium">Berkas Terverifikasi</div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl bg-white p-3 border border-slate-200 shadow-lg">
                        <img src="<?= e(asset('img/hero-campus.svg')) ?>"
                             alt="Ilustrasi Portal PPDB Digital"
                             class="w-full h-auto rounded-xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jalur Pendaftaran & Kuota -->
    <section class="py-14 sm:py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary-700">Jalur &amp; Kuota</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Pilihan Jalur Pendaftaran PPDB</h2>
                    <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl">
                        Pilih satu jalur pendaftaran yang paling sesuai dengan domisili, prestasi, maupun kondisi calon peserta didik.
                    </p>
                </div>
                <a href="<?= e(url('panduan.php')) ?>" class="text-sm font-semibold text-primary-700 hover:text-primary-800 inline-flex items-center gap-1 shrink-0">
                    Lihat Syarat Lengkap &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($jalurPpdb as $jalur): ?>
                    <?php
                    $persentaseTerisi = (int) min(100, round(($jalur['terisi'] / max(1, $jalur['kuota_kursi'])) * 100));
                    ?>
                    <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-md hover:border-primary-200 transition-all flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold <?= e(jalur_badge_classes($jalur['kode'])) ?>">
                                Kuota <?= e((string) $jalur['kuota_persen']) ?>%
                            </span>
                            <span class="text-xs font-semibold text-slate-500"><?= e((string) $jalur['kuota_kursi']) ?> Kursi</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2"><?= e($jalur['nama']) ?></h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-5 flex-1"><?= e($jalur['deskripsi']) ?></p>

                        <div class="pt-4 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium">Pendaftar Terverifikasi</span>
                                <span class="font-bold text-slate-800"><?= e((string) $jalur['terisi']) ?> / <?= e((string) $jalur['kuota_kursi']) ?></span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-primary-600" style="width: <?= e((string) $persentaseTerisi) ?>%"></div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Alur Pendaftaran -->
    <section class="py-14 sm:py-16 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-primary-700">Alur Pendaftaran</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">4 Langkah Mudah Mengikuti PPDB</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2">
                    Seluruh tahapan pendaftaran dapat dilakukan secara daring hingga pengumuman hasil seleksi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php
                $steps = [
                    ['no' => '01', 'title' => 'Buat Akun & Isi Formulir', 'desc' => 'Lengkapi biodata calon siswa, alamat domisili, sekolah asal, dan pilih jalur pendaftaran.'],
                    ['no' => '02', 'title' => 'Unggah Berkas Persyaratan', 'desc' => 'Scan dokumen wajib seperti Kartu Keluarga, Akta Kelahiran, SKL, dan Rapor dalam format PDF/JPG.'],
                    ['no' => '03', 'title' => 'Verifikasi Panitia PPDB', 'desc' => 'Panitia memeriksa kelengkapan dan keabsahan dokumen secara daring. Pantau catatan secara berkala.'],
                    ['no' => '04', 'title' => 'Pengumuman & Daftar Ulang', 'desc' => 'Cek hasil kelulusan menggunakan nomor pendaftaran atau NISN lalu lakukan daftar ulang di sekolah.'],
                ];
                ?>
                <?php foreach ($steps as $step): ?>
                    <div class="relative rounded-2xl bg-slate-50 border border-slate-200 p-6">
                        <div class="w-11 h-11 rounded-xl bg-primary-700 text-white font-extrabold text-sm flex items-center justify-center mb-4 shadow-xs">
                            <?= e($step['no']) ?>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2"><?= e($step['title']) ?></h3>
                        <p class="text-sm text-slate-600 leading-relaxed"><?= e($step['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Jadwal & Persyaratan Ringkas -->
    <section class="py-14 sm:py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Timeline Jadwal -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-primary-700">Linimasa Resmi</span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Jadwal Pelaksanaan PPDB</h2>
                        </div>
                        <a href="<?= e(url('panduan.php#jadwal')) ?>" class="text-xs font-semibold text-primary-700 hover:underline">Detail &rarr;</a>
                    </div>

                    <div class="space-y-4">
                        <?php foreach ($jadwalPpdb as $item): ?>
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="space-y-1">
                                    <div class="text-sm font-bold text-slate-900"><?= e($item['tahap']) ?></div>
                                    <div class="text-xs font-semibold text-primary-700"><?= e($item['tanggal']) ?></div>
                                    <p class="text-xs text-slate-600 leading-relaxed"><?= e($item['keterangan']) ?></p>
                                </div>
                                <span class="self-start shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold <?= e(status_badge_classes($item['status'])) ?>">
                                    <?= e($item['label']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Checklist Dokumen -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
                        <span class="text-xs font-bold uppercase tracking-wider text-primary-700">Berkas Digital</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1 mb-5">Dokumen Persyaratan</h2>

                        <ul class="space-y-3">
                            <?php foreach ($dokumenSyarat as $dok): ?>
                                <li class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100 last:border-b-0 last:pb-0">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-0.5 w-5 h-5 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="text-sm font-semibold text-slate-800"><?= e($dok['nama']) ?></div>
                                            <div class="text-xs text-slate-500">Format: <?= e($dok['format']) ?> • Maks. <?= e($dok['maks']) ?></div>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md <?= $dok['wajib'] ? 'bg-primary-50 text-primary-700' : 'bg-slate-100 text-slate-600' ?>">
                                        <?= $dok['wajib'] ? 'Wajib' : 'Khusus Jalur' ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="rounded-2xl bg-primary-900 text-white p-6 shadow-sm">
                        <h3 class="text-base font-bold">Butuh Bantuan Pendaftaran?</h3>
                        <p class="text-sm text-primary-100 mt-1.5 leading-relaxed">
                            Tim panitia siap membantu kendala akun, berkas, atau titik zonasi pada jam layanan <?= e($siteConfig['hours']) ?>.
                        </p>
                        <div class="mt-4 pt-4 border-t border-primary-800 text-xs space-y-1 text-primary-100">
                            <div>WhatsApp Helpdesk: <strong class="text-white"><?= e($siteConfig['whatsapp']) ?></strong></div>
                            <div>Email: <strong class="text-white"><?= e($siteConfig['email']) ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion -->
    <section class="py-14 sm:py-16 bg-white border-t border-slate-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-primary-700">Pertanyaan Umum</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">FAQ Seputar PPDB Online</h2>
            </div>

            <div class="space-y-3" data-accordion-group>
                <?php foreach ($faqList as $idx => $faq): ?>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/60 overflow-hidden">
                        <button type="button"
                                class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-slate-900 hover:bg-slate-100/70 transition-colors"
                                data-accordion-trigger
                                aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                            <span><?= e($faq['tanya']) ?></span>
                            <svg class="w-5 h-5 text-slate-500 shrink-0 transition-transform duration-200 <?= $idx === 0 ? 'rotate-180' : '' ?>"
                                 data-accordion-icon
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="<?= $idx === 0 ? '' : 'hidden' ?> px-5 pb-4 text-sm text-slate-600 leading-relaxed" data-accordion-panel>
                            <?= e($faq['jawab']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="py-12 bg-primary-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight">Siap Mendaftar di <?= e($siteConfig['school_short']) ?>?</h2>
                <p class="text-sm sm:text-base text-primary-100 mt-1">
                    Pastikan seluruh dokumen digital telah disiapkan sebelum mengisi formulir pendaftaran online.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="<?= e(url('pendaftaran.php')) ?>" class="px-5 py-3 rounded-xl text-sm font-bold bg-white text-primary-900 hover:bg-primary-50 transition-colors">
                    Mulai Pendaftaran
                </a>
                <a href="<?= e(url('login.php')) ?>" class="px-5 py-3 rounded-xl text-sm font-bold border border-primary-400 text-white hover:bg-primary-700 transition-colors">
                    Masuk Portal Siswa
                </a>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
