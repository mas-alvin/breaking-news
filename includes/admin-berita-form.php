<?php
$formMode = $formMode ?? 'create';
$formHeading = $formHeading ?? ($formMode === 'edit' ? 'Edit Berita' : 'Tambah Berita Baru');
$submitLabel = $formMode === 'edit' ? 'Simpan Perubahan' : 'Terbitkan Berita';

$valJudul = $valJudul ?? '';
$valTanggal = $valTanggal ?? '2027-01-01';
$valKategori = $valKategori ?? 'Akademik';
$valUnit = $valUnit ?? 'REKTORAT UIM';
$valPosisi = $valPosisi ?? 'Berita Terbaru';
$valStatus = $valStatus ?? 'Tayang';
$valRingkasan = $valRingkasan ?? '';
$valIsi = $valIsi ?? '';
$valGambar = $valGambar ?? asset('img/news-hero-rektorat.jpg');
$valGambarLabel = $valGambarLabel ?? 'Default: news-hero-rektorat.jpg';
?>
<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-5">
    <div class="text-[11px] text-gray-500 flex items-center gap-1.5">
        <a href="<?= e(url('admin/berita.php')) ?>" class="hover:text-[#cc0000]">Daftar Berita</a>
        <span>/</span>
        <span class="text-gray-800 font-bold"><?= e($formHeading) ?></span>
    </div>

    <!-- Banner Feedback Simulasi Statis -->
    <div id="crud-feedback-banner" class="hidden border px-4 py-3 text-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span id="crud-feedback-text" class="font-semibold"></span>
            <a href="<?= e(url('admin/berita.php')) ?>" class="underline font-bold">Lihat Daftar Berita &rarr;</a>
        </div>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                <?= e($formHeading) ?>
            </h1>
            <a href="<?= e(url('admin/berita.php')) ?>" class="text-xs font-bold text-gray-600 hover:text-[#cc0000]">
                Batal &amp; Kembali
            </a>
        </div>

        <form id="berita-crud-form" data-form-mode="<?= e($formMode) ?>" class="p-5 space-y-4 text-xs sm:text-sm" novalidate>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-8">
                    <label for="input-judul" class="block text-xs font-bold text-gray-800 mb-1">
                        Judul Berita <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-judul"
                           name="judul"
                           value="<?= e($valJudul) ?>"
                           required
                           placeholder="Masukkan judul berita kampus UIM..."
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-4">
                    <label for="input-tanggal" class="block text-xs font-bold text-gray-800 mb-1">
                        Tanggal Publikasi <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="date"
                           id="input-tanggal"
                           name="tanggal"
                           value="<?= e($valTanggal) ?>"
                           required
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-3">
                    <label for="input-kategori" class="block text-xs font-bold text-gray-800 mb-1">
                        Kategori <span class="text-[#cc0000]">*</span>
                    </label>
                    <select id="input-kategori" name="kategori" required class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="Akademik" <?= $valKategori === 'Akademik' ? 'selected' : '' ?>>Akademik</option>
                        <option value="Kemahasiswaan" <?= $valKategori === 'Kemahasiswaan' ? 'selected' : '' ?>>Kemahasiswaan</option>
                        <option value="Beasiswa" <?= $valKategori === 'Beasiswa' ? 'selected' : '' ?>>Beasiswa</option>
                        <option value="Fakultas" <?= $valKategori === 'Fakultas' ? 'selected' : '' ?>>Fakultas</option>
                        <option value="Riset" <?= $valKategori === 'Riset' ? 'selected' : '' ?>>Riset</option>
                        <option value="Prestasi" <?= $valKategori === 'Prestasi' ? 'selected' : '' ?>>Prestasi</option>
                        <option value="PMB UIM" <?= $valKategori === 'PMB UIM' ? 'selected' : '' ?>>PMB UIM</option>
                        <option value="Wisuda" <?= $valKategori === 'Wisuda' ? 'selected' : '' ?>>Wisuda</option>
                        <option value="Opini" <?= $valKategori === 'Opini' ? 'selected' : '' ?>>Opini</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="input-unit" class="block text-xs font-bold text-gray-800 mb-1">
                        Unit / Fakultas <span class="text-[#cc0000]">*</span>
                    </label>
                    <select id="input-unit" name="unit" required class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="REKTORAT UIM" <?= $valUnit === 'REKTORAT UIM' ? 'selected' : '' ?>>REKTORAT UIM</option>
                        <option value="FAKULTAS TEKNIK" <?= $valUnit === 'FAKULTAS TEKNIK' ? 'selected' : '' ?>>FAKULTAS TEKNIK</option>
                        <option value="FAKULTAS AGAMA ISLAM" <?= $valUnit === 'FAKULTAS AGAMA ISLAM' ? 'selected' : '' ?>>FAKULTAS AGAMA ISLAM</option>
                        <option value="FAKULTAS EKONOMI & BISNIS" <?= $valUnit === 'FAKULTAS EKONOMI & BISNIS' ? 'selected' : '' ?>>FAKULTAS EKONOMI &amp; BISNIS</option>
                        <option value="FAKULTAS PERTANIAN" <?= $valUnit === 'FAKULTAS PERTANIAN' ? 'selected' : '' ?>>FAKULTAS PERTANIAN</option>
                        <option value="FAKULTAS HUKUM" <?= $valUnit === 'FAKULTAS HUKUM' ? 'selected' : '' ?>>FAKULTAS HUKUM</option>
                        <option value="FKIP UIM" <?= $valUnit === 'FKIP UIM' ? 'selected' : '' ?>>FKIP UIM</option>
                        <option value="FAKULTAS MIPA" <?= $valUnit === 'FAKULTAS MIPA' ? 'selected' : '' ?>>FAKULTAS MIPA</option>
                        <option value="BEM & UKM" <?= $valUnit === 'BEM & UKM' ? 'selected' : '' ?>>BEM &amp; UKM</option>
                        <option value="BEASISWA" <?= $valUnit === 'BEASISWA' ? 'selected' : '' ?>>BEASISWA</option>
                        <option value="PMB UIM" <?= $valUnit === 'PMB UIM' ? 'selected' : '' ?>>PMB UIM</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="input-posisi" class="block text-xs font-bold text-gray-800 mb-1">
                        Posisi Tayang
                    </label>
                    <select id="input-posisi" name="posisi" class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="Berita Terbaru" <?= $valPosisi === 'Berita Terbaru' ? 'selected' : '' ?>>Berita Terbaru</option>
                        <option value="Hero Utama" <?= $valPosisi === 'Hero Utama' ? 'selected' : '' ?>>Hero Utama</option>
                        <option value="Headlines" <?= $valPosisi === 'Headlines' ? 'selected' : '' ?>>Headlines</option>
                        <option value="Kabar Spesial" <?= $valPosisi === 'Kabar Spesial' ? 'selected' : '' ?>>Kabar Spesial (Teks Berjalan)</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="input-status" class="block text-xs font-bold text-gray-800 mb-1">
                        Status
                    </label>
                    <select id="input-status" name="status" class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="Tayang" <?= $valStatus === 'Tayang' ? 'selected' : '' ?>>Tayang</option>
                        <option value="Draft" <?= $valStatus === 'Draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>

                <div class="md:col-span-8 space-y-4">
                    <div>
                        <label for="input-ringkasan" class="block text-xs font-bold text-gray-800 mb-1">
                            Ringkasan / Lead Berita <span class="text-[#cc0000]">*</span>
                        </label>
                        <textarea id="input-ringkasan"
                                  name="ringkasan"
                                  rows="3"
                                  required
                                  placeholder="PAMEKASAN, Breaking-uim.ac.id | Ringkasan singkat isi berita..."
                                  class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]"><?= e($valRingkasan) ?></textarea>
                    </div>

                    <div>
                        <label for="input-isi" class="block text-xs font-bold text-gray-800 mb-1">
                            Isi Berita Lengkap <span class="text-[#cc0000]">*</span>
                        </label>
                        <textarea id="input-isi"
                                  name="isi"
                                  rows="7"
                                  required
                                  placeholder="Tulis isi lengkap berita kampus di sini..."
                                  class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]"><?= e($valIsi) ?></textarea>
                    </div>
                </div>

                <div class="md:col-span-4 space-y-2">
                    <label for="input-gambar" class="block text-xs font-bold text-gray-800">
                        Foto Berita (16:9)
                    </label>
                    <div class="border border-gray-300 bg-gray-50 p-3">
                        <img id="preview-gambar"
                             src="<?= e($valGambar) ?>"
                             data-default-src="<?= e($valGambar) ?>"
                             alt="Pratinjau foto berita"
                             class="w-full aspect-16/10 object-cover border border-gray-200 mb-2">
                        <input type="file"
                               id="input-gambar"
                               name="gambar"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="block w-full text-[11px] text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:border file:border-gray-300 file:bg-white file:text-xs file:font-bold file:text-gray-800 hover:file:border-[#cc0000]">
                        <p id="preview-gambar-name"
                           data-default-label="<?= e($valGambarLabel) ?>"
                           class="text-[11px] text-gray-500 mt-1.5 truncate"><?= e($valGambarLabel) ?></p>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-gray-200 flex flex-wrap items-center justify-between gap-2">
                <a href="<?= e(url('admin/berita.php')) ?>"
                   class="px-4 py-2 border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-100">
                    &larr; Kembali ke Daftar
                </a>
                <div class="flex items-center gap-2">
                    <button type="reset"
                            id="btn-reset-form"
                            class="px-4 py-2 border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-100 cursor-pointer">
                        Reset
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-[#cc0000] hover:bg-[#990000] text-white text-xs font-bold cursor-pointer">
                        <?= e($submitLabel) ?>
                    </button>
                </div>
            </div>
        </form>
    </section>
</main>
