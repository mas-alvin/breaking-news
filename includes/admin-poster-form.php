<?php
$formMode = $formMode ?? 'create';
$formHeading = $formHeading ?? ($formMode === 'edit' ? 'Edit Poster Sidebar' : 'Tambah Poster Sidebar Baru');
$submitLabel = $formMode === 'edit' ? 'Simpan Perubahan' : 'Simpan Poster';

$valJudul = $valJudul ?? '';
$valTipe = $valTipe ?? 'poster_utama';
$valTautan = $valTautan ?? '';
$valUrutan = $valUrutan ?? '6';
$valStatus = $valStatus ?? 'Aktif';
$valGambar = $valGambar ?? asset('img/poster-pmb-uim.jpg');
$valGambarLabel = $valGambarLabel ?? 'Default: poster-pmb-uim.jpg';
?>
<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-5">
    <div class="text-[11px] text-gray-500 flex items-center gap-1.5">
        <a href="<?= e(url('admin/poster.php')) ?>" class="hover:text-[#cc0000]">Daftar Poster Sidebar</a>
        <span>/</span>
        <span class="text-gray-800 font-bold"><?= e($formHeading) ?></span>
    </div>

    <!-- Banner Feedback Simulasi Statis -->
    <div id="crud-feedback-banner" class="hidden border px-4 py-3 text-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span id="crud-feedback-text" class="font-semibold"></span>
            <a href="<?= e(url('admin/poster.php')) ?>" class="underline font-bold">Lihat Daftar Poster &rarr;</a>
        </div>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                <?= e($formHeading) ?>
            </h1>
            <a href="<?= e(url('admin/poster.php')) ?>" class="text-xs font-bold text-gray-600 hover:text-[#cc0000]">
                Batal &amp; Kembali
            </a>
        </div>

        <form data-crud-form
              data-form-mode="<?= e($formMode) ?>"
              data-entity-label="Poster Sidebar"
              class="p-5 space-y-4 text-xs sm:text-sm"
              novalidate>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-8 space-y-4">
                    <div>
                        <label for="input-poster-judul" class="block text-xs font-bold text-gray-800 mb-1">
                            Judul Poster / Pengumuman <span class="text-[#cc0000]">*</span>
                        </label>
                        <input type="text"
                               id="input-poster-judul"
                               name="judul"
                               value="<?= e($valJudul) ?>"
                               data-title-input
                               required
                               placeholder="Contoh: Penerimaan Mahasiswa Baru UIM 2027"
                               class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="input-poster-tipe" class="block text-xs font-bold text-gray-800 mb-1">
                                Tipe Penempatan <span class="text-[#cc0000]">*</span>
                            </label>
                            <select id="input-poster-tipe" name="tipe" required class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                                <option value="poster_utama" <?= $valTipe === 'poster_utama' ? 'selected' : '' ?>>Poster Vertikal Utama (3:4)</option>
                                <option value="banner_kecil" <?= $valTipe === 'banner_kecil' ? 'selected' : '' ?>>Banner Kecil Atas (16:9)</option>
                            </select>
                        </div>

                        <div>
                            <label for="input-poster-urutan" class="block text-xs font-bold text-gray-800 mb-1">
                                Urutan Tampil <span class="text-[#cc0000]">*</span>
                            </label>
                            <input type="number"
                                   id="input-poster-urutan"
                                   name="urutan"
                                   min="1"
                                   value="<?= e($valUrutan) ?>"
                                   required
                                   class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="input-poster-tautan" class="block text-xs font-bold text-gray-800 mb-1">
                                Tautan Tujuan (URL) <span class="text-[#cc0000]">*</span>
                            </label>
                            <input type="text"
                                   id="input-poster-tautan"
                                   name="tautan"
                                   value="<?= e($valTautan) ?>"
                                   required
                                   placeholder="Contoh: kategori.php?kat=pmb"
                                   class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm font-mono focus:outline-none focus:border-[#cc0000]">
                        </div>

                        <div>
                            <label for="input-poster-status" class="block text-xs font-bold text-gray-800 mb-1">
                                Status Tayang
                            </label>
                            <select id="input-poster-status" name="is_active" class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                                <option value="Aktif" <?= $valStatus === 'Aktif' ? 'selected' : '' ?>>Aktif (Tampilkan di Sidebar)</option>
                                <option value="Nonaktif" <?= $valStatus === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif (Arsip)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-4 space-y-2">
                    <label for="input-gambar" class="block text-xs font-bold text-gray-800">
                        Gambar Poster
                    </label>
                    <div class="border border-gray-300 bg-gray-50 p-3">
                        <img id="preview-gambar"
                             src="<?= e($valGambar) ?>"
                             data-default-src="<?= e($valGambar) ?>"
                             alt="Pratinjau poster sidebar"
                             class="w-full max-h-64 object-contain bg-white border border-gray-200 mb-2">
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
                <a href="<?= e(url('admin/poster.php')) ?>"
                   class="px-4 py-2 border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-100">
                    &larr; Kembali ke Daftar
                </a>
                <div class="flex items-center gap-2">
                    <button type="reset"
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
