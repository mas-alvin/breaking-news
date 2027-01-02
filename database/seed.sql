USE db_breaking_uim;

INSERT IGNORE INTO users (id, nama_lengkap, username, email, password, role) VALUES
(1, 'Administrator Redaksi UIM', 'admin', 'redaksi@uim.ac.id', '$2y$10$CXOKlgkE/aLnVy87k3o.muTMfp/43SsBNtRnfzPPsENVOH29g1vUK', 'admin');

INSERT IGNORE INTO kategori (id, nama, slug, tampil_di_menu, urutan, deskripsi) VALUES
(1, 'Berita Kampus', 'berita', 'Ya', 1, 'Berita utama seputar Universitas Islam Madura'),
(2, 'Akademik', 'akademik', 'Ya', 2, 'Berita perkuliahan, KRS, kalender akademik, dan mutu prodi UIM'),
(3, 'Kemahasiswaan', 'kemahasiswaan', 'Ya', 3, 'Kegiatan BEM, UKM, dan organisasi mahasiswa UIM'),
(4, 'Beasiswa', 'beasiswa', 'Ya', 4, 'Informasi KIP-Kuliah, tahfidz, dan beasiswa prestasi'),
(5, 'Fakultas', 'fakultas', 'Ya', 5, 'Kabar kegiatan dari seluruh fakultas di UIM'),
(6, 'Riset', 'riset', 'Ya', 6, 'Penelitian dosen, mahasiswa, dan pengabdian LPPM'),
(7, 'Prestasi', 'prestasi', 'Ya', 7, 'Capaian kompetisi mahasiswa dan dosen UIM'),
(8, 'PMB UIM', 'pmb', 'Ya', 8, 'Penerimaan Mahasiswa Baru Universitas Islam Madura'),
(9, 'Wisuda', 'wisuda', 'Ya', 9, 'Informasi yudisium, wisuda, dan ikatan alumni'),
(10, 'Opini & Kolom', 'opini', 'Tidak', 10, 'Tulisan gagasan civitas akademika UIM');

INSERT IGNORE INTO unit_kampus (id, nama, slug, jenis, singkatan, keterangan) VALUES
(1, 'Rektorat UIM', 'rektorat', 'rektorat', 'REKTORAT UIM', 'Pimpinan dan Biro Administrasi Universitas Islam Madura'),
(2, 'Fakultas Teknik', 'teknik', 'fakultas', 'FAKULTAS TEKNIK', 'Program studi Teknik Informatika, Sistem Informasi, dan Teknik Mesin'),
(3, 'Fakultas Agama Islam', 'fai', 'fakultas', 'FAKULTAS AGAMA ISLAM', 'Pendidikan Agama Islam dan Ekonomi Syariah'),
(4, 'Fakultas Ekonomi & Bisnis', 'feb', 'fakultas', 'FAKULTAS EKONOMI & BISNIS', 'Program studi Akuntansi dan Manajemen'),
(5, 'Fakultas Pertanian', 'pertanian', 'fakultas', 'FAKULTAS PERTANIAN', 'Program studi Agroteknologi dan Agribisnis'),
(6, 'Fakultas Hukum', 'hukum', 'fakultas', 'FAKULTAS HUKUM', 'Program studi Ilmu Hukum'),
(7, 'Fakultas Keguruan (FKIP)', 'fkip', 'fakultas', 'FKIP UIM', 'Pendidikan Bahasa Inggris, Matematika, dan PGSD'),
(8, 'Fakultas MIPA', 'mipa', 'fakultas', 'FAKULTAS MIPA', 'Program studi Biologi dan Farmasi'),
(9, 'LPPM UIM', 'lppm', 'lembaga', 'LPPM UIM', 'Lembaga Penelitian dan Pengabdian kepada Masyarakat'),
(10, 'BEM & UKM UIM', 'bem-ukm', 'ormawa', 'BEM & UKM', 'Badan Eksekutif Mahasiswa dan Unit Kegiatan Mahasiswa'),
(11, 'Panitia PMB UIM', 'pmb-uim', 'lembaga', 'PMB UIM', 'Panitia Penerimaan Mahasiswa Baru UIM Pamekasan');

INSERT IGNORE INTO berita (id, kategori_id, unit_id, penulis_id, judul, slug, ringkasan, isi, gambar, posisi, status, tanggal_publikasi, views) VALUES
(1, 2, 1, 1, 'Rektor UIM Pamekasan Dorong Riset Terapan dan Akselerasi Layanan Akademik Digital di Tahun 2027', 'rektor-uim-pamekasan-dorong-riset-terapan-2027', 'PAMEKASAN, Breaking-uim.ac.id | Rektor Universitas Islam Madura (UIM) menegaskan komitmen peningkatan mutu penelitian dosen dan mahasiswa serta percepatan layanan akademik terintegrasi.', 'Pimpinan Universitas Islam Madura (UIM) Pamekasan resmi menetapkan agenda prioritas pengembangan akademik tahun 2027 yang berfokus pada peningkatan mutu riset terapan, hilirisasi pengabdian masyarakat berbasis potensi lokal Madura, serta percepatan transformasi layanan administrasi mahasiswa berbasis digital.\n\nSejalan dengan arah kebijakan tersebut, Pusat Teknologi Informasi UIM memutakhirkan portal SIAKAD guna mempermudah proses pengisian KRS, konsultasi dosen wali, hingga pengunduhan surat keterangan aktif kuliah secara mandiri.', 'news-hero-rektorat.jpg', 'Hero Utama', 'Tayang', '2027-01-01', 128),
(2, 4, 11, 1, 'Pendaftaran Beasiswa Tahfidz dan KIP-Kuliah PMB UIM Gelombang I Tahun 2027 Resmi Dibuka', 'pendaftaran-beasiswa-tahfidz-kip-kuliah-uim-2027', 'PAMEKASAN, Breaking-uim.ac.id | Panitia Penerimaan Mahasiswa Baru UIM membuka kesempatan potongan UKT hingga 100 persen bagi penghafal Al-Qur''an dan pendaftar KIP-Kuliah.', 'Calon mahasiswa baru Universitas Islam Madura dapat memilih jalur beasiswa tahfidz Al-Qur''an, prestasi akademik, maupun KIP-Kuliah sejak dibukanya Gelombang I pada awal tahun 2027.\n\nPanitia PMB UIM menyediakan layanan konsultasi langsung maupun daring setiap hari kerja untuk membantu kelengkapan berkas calon pendaftar.', 'news-beasiswa.jpg', 'Kabar Spesial', 'Tayang', '2026-12-31', 94),
(3, 6, 2, 1, 'Tim Riset Fakultas Teknik UIM Kembangkan Alat Pengering Tembakau dan Garam Berbasis Surya', 'tim-riset-fakultas-teknik-uim-alat-pengering-surya', 'PAMEKASAN, Breaking-uim.ac.id | Inovasi mahasiswa Teknik UIM diproyeksikan membantu kelompok tani lokal di Pamekasan dan Sumenep.', 'Mahasiswa dan dosen Fakultas Teknik UIM berhasil menguji prototipe pengering tenaga surya terintegrasi sensor kelembapan otomatis untuk mempercepat proses pascapanen petani garam dan tembakau di Madura.', 'news-riset.jpg', 'Headlines', 'Tayang', '2026-12-30', 81),
(4, 5, 4, 1, 'Fakultas Ekonomi dan Bisnis UIM Gelar Seminar Nasional Kewirausahaan Santri Digital 2027', 'feb-uim-gelar-seminar-nasional-kewirausahaan-santri-digital', 'PAMEKASAN, Breaking-uim.ac.id | Seminar menghadirkan praktisi industri halal dan pelaku UMKM muda untuk membekali mahasiswa strategi pemasaran digital.', 'Kegiatan seminar nasional diikuti mahasiswa lintas prodi di Auditorium UIM dengan sesi praktik pengembangan usaha berbasis ekonomi syariah dan pemasaran produk lokal Madura.', 'news-seminar.jpg', 'Headlines', 'Tayang', '2026-12-29', 76),
(5, 3, 10, 1, 'Expo UKM UIM Pamekasan Tarik Ratusan Mahasiswa Baru Aktif Berorganisasi', 'expo-ukm-uim-pamekasan-tarik-mahasiswa-baru', 'PAMEKASAN, Breaking-uim.ac.id | Sebanyak 18 Unit Kegiatan Mahasiswa memamerkan program kerja unggulan di halaman kampus.', 'Expo UKM menghadirkan stan olahraga, seni islami, pers mahasiswa, hingga robotika guna menyaring minat dan bakat mahasiswa Universitas Islam Madura di semester baru.', 'news-ukm.jpg', 'Berita Terbaru', 'Tayang', '2026-12-28', 65),
(6, 9, 7, 1, 'Jadwal Yudisium dan Pengukuhan Wisuda Sarjana UIM Periode Awal 2027 Diumumkan', 'jadwal-yudisium-pengukuhan-wisuda-uim-2027', 'PAMEKASAN, Breaking-uim.ac.id | Panitia wisuda mengimbau calon wisudawan segera melengkapi berkas yudisium dan verifikasi data ijazah.', 'Prosesi wisuda sarjana Universitas Islam Madura akan dilaksanakan di Auditorium Utama dengan persiapan gladi bersih dua hari sebelumnya. Calon wisudawan diminta memastikan validasi transkrip dan repositori tugas akhir.', 'news-wisuda.jpg', 'Berita Terbaru', 'Draft', '2026-12-27', 42);

INSERT IGNORE INTO poster_sidebar (id, judul, gambar, tautan, tipe, urutan, status) VALUES
(1, 'Banner Selamat Datang Mahasiswa Baru UIM', 'poster-banner-kecil.jpg', 'kategori.php?kat=pmb', 'banner_kecil', 1, 'Aktif'),
(2, 'Poster Penerimaan Mahasiswa Baru UIM 2027', 'poster-pmb-uim.jpg', 'berita.php?slug=pendaftaran-beasiswa-tahfidz-kip-kuliah-uim-2027', 'poster_utama', 2, 'Aktif'),
(3, 'Poster Dies Natalis & Seminar Nasional UIM', 'poster-dies-natalis.jpg', 'berita.php?slug=feb-uim-gelar-seminar-nasional-kewirausahaan-santri-digital', 'poster_utama', 3, 'Aktif'),
(4, 'Poster Beasiswa KIP-Kuliah & Tahfidz UIM', 'poster-beasiswa-uim.jpg', 'kategori.php?kat=beasiswa', 'poster_utama', 4, 'Aktif'),
(5, 'Poster Pengisian KRS & Kalender Akademik UIM', 'poster-krs-akademik.jpg', 'kategori.php?kat=akademik', 'poster_utama', 5, 'Aktif'),
(6, 'Poster Arsip Wisuda Periode Sebelumnya', 'news-wisuda.jpg', 'kategori.php?kat=wisuda', 'poster_utama', 6, 'Nonaktif');

INSERT IGNORE INTO topik_populer (id, nama, kata_kunci, urutan, status) VALUES
(1, 'PMB UIM 2027', 'PMB', 1, 'Aktif'),
(2, 'BEASISWA KIP & TAHFIDZ', 'BEASISWA', 2, 'Aktif'),
(3, 'KRS SEMESTER GENAP', 'KRS', 3, 'Aktif'),
(4, 'WISUDA UIM PAMEKASAN', 'WISUDA', 4, 'Aktif'),
(5, 'INOVASI RISET MADURA', 'RISET', 5, 'Aktif'),
(6, 'DIES NATALIS UIM', 'DIES', 6, 'Nonaktif');
