<?php
$pageTitle = 'Detail Berita Kampus';
$activeMenu = 'berita';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 pt-5 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM ARTIKEL KIRI -->
        <article class="lg:col-span-8 min-w-0">
            <!-- Breadcrumb -->
            <nav class="text-[11px] text-gray-500 mb-3 flex flex-wrap items-center gap-1.5" aria-label="Breadcrumb">
                <a href="<?= e(url('index.php')) ?>" class="hover:text-[#cc0000]">Beranda</a>
                <span>/</span>
                <a href="<?= e(url('kategori.php?kat=akademik')) ?>" class="text-[#cc0000] font-bold uppercase">REKTORAT &amp; AKADEMIK</a>
                <span>/</span>
                <span class="text-gray-700 truncate">Rektor UIM Pamekasan Dorong Riset Terapan 2027</span>
            </nav>

            <!-- Kategori & Tanggal -->
            <div class="text-[11px] mb-2">
                <span class="font-bold uppercase text-[#cc0000]">REKTORAT UIM</span>
                <span class="text-gray-400 mx-1.5">|</span>
                <span class="text-gray-500">Jumat, 01 Januari 2027 - 09:30 WIB</span>
            </div>

            <!-- Judul Artikel -->
            <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight text-gray-900">
                Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027
            </h1>

            <!-- Info Penulis & Share -->
            <div class="mt-4 py-2.5 border-y border-gray-200 flex flex-wrap items-center justify-between gap-3 text-xs text-gray-600">
                <div>
                    Oleh <strong class="text-gray-900">Tim Redaksi Kampus UIM</strong> &bull; Biro Humas &amp; Pers Mahasiswa
                </div>
                <div class="flex items-center gap-2">
                    <button type="button"
                            id="copy-article-link"
                            class="px-3 py-1 border border-gray-300 text-[11px] font-bold text-gray-700 hover:border-[#cc0000] hover:text-[#cc0000] cursor-pointer">
                        Salin Tautan
                    </button>
                </div>
            </div>

            <!-- Foto Utama Artikel -->
            <figure class="mt-5">
                <img src="<?= e(asset('img/news-hero-rektorat.jpg')) ?>"
                     alt="Rektor Universitas Islam Madura saat menyampaikan arah kebijakan akademik 2027"
                     class="w-full aspect-16/10 object-cover border border-gray-200">
                <figcaption class="mt-2 text-[11px] text-gray-500 italic">
                    Suasana pengarahan pimpinan Universitas Islam Madura (UIM) Pamekasan mengenai penguatan riset terapan dan layanan akademik digital tahun 2027. (Foto: Humas UIM)
                </figcaption>
            </figure>

            <!-- Isi Berita Hardcode (siap diganti query DB di tahap backend) -->
            <div class="mt-6 space-y-4 text-sm sm:text-[15px] leading-relaxed text-gray-800">
                <p>
                    <strong>PAMEKASAN, Breaking-uim.ac.id</strong> &mdash; Pimpinan Universitas Islam Madura (UIM) Pamekasan resmi menetapkan agenda prioritas pengembangan akademik tahun 2027 yang berfokus pada peningkatan mutu riset terapan, hilirisasi pengabdian masyarakat berbasis potensi lokal Madura, serta percepatan transformasi layanan administrasi mahasiswa berbasis digital.
                </p>

                <p>
                    Kebijakan tersebut disampaikan dalam rapat koordinasi pimpinan bersama seluruh dekan fakultas, ketua program studi, dan pengelola Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) di Auditorium Utama Kampus UIM, Bettet, Pamekasan.
                </p>

                <blockquote class="border-l-4 border-[#cc0000] pl-4 py-1 my-5 text-sm sm:text-base font-medium text-gray-900 bg-gray-50">
                    &ldquo;Perguruan tinggi Islam di daerah harus hadir menjawab persoalan nyata masyarakat melalui riset yang relevan, sekaligus memberi pelayanan akademik yang cepat, transparan, dan mudah diakses mahasiswa,&rdquo; tegas Rektor UIM dalam arahannya.
                </blockquote>

                <h2 class="text-lg font-extrabold text-gray-900 pt-2">Penguatan Layanan SIAKAD dan Beasiswa Mahasiswa</h2>
                <p>
                    Sejalan dengan arah kebijakan tersebut, Pusat Teknologi Informasi UIM telah memutakhirkan portal Sistem Informasi Akademik (SIAKAD) guna mempermudah proses pengisian Kartu Rencana Studi (KRS), konsultasi dosen wali, hingga pengunduhan surat keterangan aktif kuliah secara mandiri.
                </p>
                <p>
                    Di bidang kemahasiswaan, universitas juga memperluas skema bantuan pendidikan melalui jalur Beasiswa KIP-Kuliah, Beasiswa Tahfidz Al-Qur'an, serta dukungan pendanaan bagi mahasiswa yang mengikuti Program Kreativitas Mahasiswa (PKM) maupun kompetisi tingkat nasional.
                </p>

                <h2 class="text-lg font-extrabold text-gray-900 pt-2">Kesiapan Fakultas Menyambut Semester Genap</h2>
                <p>
                    Seluruh fakultas di lingkungan UIM &mdash; meliputi Fakultas Teknik, Fakultas Agama Islam, Fakultas Ekonomi dan Bisnis, Fakultas Pertanian, Fakultas Hukum, FKIP, dan Fakultas MIPA &mdash; diminta segera merampungkan jadwal perkuliahan dan pembukaan laboratorium sebelum masa aktif perkuliahan dimulai.
                </p>
            </div>

            <!-- Tag Topik -->
            <div class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap items-center gap-2 text-[11px]">
                <span class="font-bold uppercase text-gray-700 mr-1">TAG:</span>
                <a href="<?= e(url('kategori.php?q=REKTORAT')) ?>" class="px-2.5 py-1 bg-gray-100 hover:bg-[#cc0000] hover:text-white font-semibold text-gray-700">Rektorat UIM</a>
                <a href="<?= e(url('kategori.php?q=AKADEMIK')) ?>" class="px-2.5 py-1 bg-gray-100 hover:bg-[#cc0000] hover:text-white font-semibold text-gray-700">Akademik 2027</a>
                <a href="<?= e(url('kategori.php?q=RISET')) ?>" class="px-2.5 py-1 bg-gray-100 hover:bg-[#cc0000] hover:text-white font-semibold text-gray-700">Riset Terapan</a>
                <a href="<?= e(url('kategori.php?q=PMB')) ?>" class="px-2.5 py-1 bg-gray-100 hover:bg-[#cc0000] hover:text-white font-semibold text-gray-700">PMB UIM</a>
            </div>

            <!-- Berita Terkait di Bawah Artikel -->
            <section class="mt-8 pt-6 border-t border-gray-200">
                <h2 class="text-xs font-extrabold uppercase tracking-wide text-gray-900 border-b border-gray-200 pb-2 mb-4">
                    <span class="border-b-2 border-[#cc0000] pb-2">BERITA TERKAIT</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <article>
                        <a href="<?= e(url('berita.php')) ?>" class="block">
                            <img src="<?= e(asset('img/news-beasiswa.jpg')) ?>" alt="Beasiswa UIM" class="w-full aspect-16/10 object-cover mb-2">
                        </a>
                        <div class="text-[10px] text-gray-400 mb-1">31 Desember 2026</div>
                        <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Pendaftaran Beasiswa Tahfidz dan Prestasi UIM Gelombang I Dibuka
                            </a>
                        </h3>
                    </article>

                    <article>
                        <a href="<?= e(url('berita.php')) ?>" class="block">
                            <img src="<?= e(asset('img/news-riset.jpg')) ?>" alt="Riset Mahasiswa Teknik" class="w-full aspect-16/10 object-cover mb-2">
                        </a>
                        <div class="text-[10px] text-gray-400 mb-1">30 Desember 2026</div>
                        <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Mahasiswa Teknik UIM Kembangkan Alat Pengering Tembakau Surya
                            </a>
                        </h3>
                    </article>

                    <article>
                        <a href="<?= e(url('berita.php')) ?>" class="block">
                            <img src="<?= e(asset('img/news-seminar.jpg')) ?>" alt="Seminar Nasional UIM" class="w-full aspect-16/10 object-cover mb-2">
                        </a>
                        <div class="text-[10px] text-gray-400 mb-1">29 Desember 2026</div>
                        <h3 class="text-xs font-bold leading-snug text-gray-900 hover:text-[#cc0000]">
                            <a href="<?= e(url('berita.php')) ?>">
                                Fakultas Ekonomi UIM Gelar Seminar Nasional Kewirausahaan Digital
                            </a>
                        </h3>
                    </article>
                </div>
            </section>
        </article>

        <!-- SIDEBAR KANAN -->
        <?php require __DIR__ . '/includes/sidebar.php'; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
