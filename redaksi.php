<?php
$pageTitle = 'Redaksi & Pedoman Media';
$activeMenu = '';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 pt-5 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM INFORMASI REDAKSI KIRI -->
        <div class="lg:col-span-8 min-w-0 space-y-8 text-sm text-gray-800 leading-relaxed">
            <div class="border-b border-gray-200 pb-3">
                <div class="text-[11px] text-gray-500 mb-1">
                    <a href="<?= e(url('index.php')) ?>" class="hover:text-[#cc0000]">Beranda</a> / Redaksi &amp; Pedoman Media
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold uppercase text-gray-900">
                    Redaksi Breaking News Universitas Islam Madura
                </h1>
            </div>

            <section id="profil" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Profil Redaksi</h2>
                <p>
                    <strong>Breaking News Universitas Islam Madura (UIM)</strong> adalah portal informasi resmi seputar aktivitas akademik, kemahasiswaan, penelitian, pengabdian masyarakat, beasiswa, dan agenda kampus Universitas Islam Madura, Pamekasan.
                </p>
            </section>

            <section id="susunan" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Susunan Redaksi</h2>
                <ul class="space-y-1.5 text-xs sm:text-sm">
                    <li><strong>Penanggung Jawab:</strong> Biro Humas &amp; Kerja Sama Universitas Islam Madura</li>
                    <li><strong>Pemimpin Redaksi:</strong> Redaktur Pelaksana Pers Kampus UIM</li>
                    <li><strong>Tim Liputan Fakultas:</strong> Koresponden Teknik, FAI, FEB, Pertanian, Hukum, FKIP, &amp; MIPA</li>
                    <li><strong>Alamat Redaksi:</strong> Jl. Pondok Pesantren Miftahul Ulum Bettet, Pamekasan, Madura 69351</li>
                    <li><strong>Email Redaksi:</strong> redaksi@uim.ac.id</li>
                </ul>
            </section>

            <section id="pedoman" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Pedoman Media Siber</h2>
                <p>
                    Seluruh publikasi berita di portal ini berpedoman pada asas akurasi, verifikasi sumber resmi di lingkungan civitas akademika UIM, serta keseimbangan informasi sesuai kaidah jurnalistik kampus.
                </p>
            </section>

            <section id="kode-etik" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Kode Etik</h2>
                <p>
                    Kontributor dan reporter kampus menjunjung tinggi integritas akademik, menghormati privasi mahasiswa dan dosen, serta menghindari penyebaran informasi yang belum terkonfirmasi.
                </p>
            </section>

            <section id="kontributor" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Pedoman Kontributor</h2>
                <p>
                    Unit Kegiatan Mahasiswa (UKM), Himpunan Mahasiswa Prodi, maupun unit fakultas dapat mengirimkan rilis kegiatan lengkap beserta foto dokumentasi asli (rasio 16:9) kepada tim Humas UIM untuk ditinjau sebelum ditayangkan.
                </p>
            </section>

            <section id="disclaimer" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Disclaimer</h2>
                <p>
                    Opini yang ditulis oleh mahasiswa atau dosen merupakan pandangan pribadi penulis dan tidak selalu mencerminkan sikap resmi institusi Universitas Islam Madura.
                </p>
            </section>

            <section id="privasi" class="space-y-2">
                <h2 class="text-sm font-extrabold uppercase text-[#cc0000] border-b border-gray-200 pb-1.5">Privacy Policy</h2>
                <p>
                    Portal ini hanya menyajikan berita dan pengumuman informasi kampus kepada publik tanpa mengumpulkan data sensitif pengunjung di tahap frontend statis ini.
                </p>
            </section>
        </div>

        <!-- SIDEBAR KANAN -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
