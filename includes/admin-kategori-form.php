<?php
$formMode = $formMode ?? 'create';
$formHeading = $formHeading ?? ($formMode === 'edit' ? 'Edit Kategori Berita' : 'Tambah Kategori Berita');
$submitLabel = $formMode === 'edit' ? 'Simpan Perubahan' : 'Simpan Kategori';
$formError = $formError ?? '';

$valId = $valId ?? '';
$valNama = $valNama ?? '';
$valSlug = $valSlug ?? '';
$valUrutan = $valUrutan ?? '1';
$valTampilMenu = $valTampilMenu ?? 'Ya';
$valDeskripsi = $valDeskripsi ?? '';
?>
<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-5">
    <div class="text-[11px] text-gray-500 flex items-center gap-1.5">
        <a href="<?= e(url('admin/kategori.php')) ?>" class="hover:text-[#cc0000]">Daftar Kategori</a>
        <span>/</span>
        <span class="text-gray-800 font-bold"><?= e($formHeading) ?></span>
    </div>

    <?php if ($formError !== ''): ?>
        <div class="border border-red-300 bg-red-50 text-[#990000] px-4 py-3 text-xs font-semibold">
            <?= e($formError) ?>
        </div>
    <?php endif; ?>

    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                <?= e($formHeading) ?>
            </h1>
            <a href="<?= e(url('admin/kategori.php')) ?>" class="text-xs font-bold text-gray-600 hover:text-[#cc0000]">
                Batal &amp; Kembali
            </a>
        </div>

        <form method="post"
              data-crud-form
              data-server-form
              data-form-mode="<?= e($formMode) ?>"
              data-entity-label="Kategori"
              class="p-5 space-y-4 text-xs sm:text-sm">
            <?php if ($formMode === 'edit'): ?>
                <input type="hidden" name="id" value="<?= e((string) $valId) ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label for="input-kategori-nama" class="block text-xs font-bold text-gray-800 mb-1">
                        Nama Kategori <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-kategori-nama"
                           name="nama"
                           value="<?= e($valNama) ?>"
                           data-title-input
                           data-slug-source
                           required
                           placeholder="Contoh: Beasiswa &amp; Prestasi"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-6">
                    <label for="input-kategori-slug" class="block text-xs font-bold text-gray-800 mb-1">
                        Slug URL <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-kategori-slug"
                           name="slug"
                           value="<?= e($valSlug) ?>"
                           data-slug-target
                           required
                           placeholder="contoh: beasiswa-prestasi"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm font-mono focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-4">
                    <label for="input-kategori-urutan" class="block text-xs font-bold text-gray-800 mb-1">
                        Urutan Tampil di Menu <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="number"
                           id="input-kategori-urutan"
                           name="urutan"
                           min="1"
                           value="<?= e((string) $valUrutan) ?>"
                           required
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-4">
                    <label for="input-kategori-menu" class="block text-xs font-bold text-gray-800 mb-1">
                        Tampil di Navigasi Utama
                    </label>
                    <select id="input-kategori-menu" name="tampil_di_menu" class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="Ya" <?= $valTampilMenu === 'Ya' ? 'selected' : '' ?>>Ya (Tampilkan di Header)</option>
                        <option value="Tidak" <?= $valTampilMenu === 'Tidak' ? 'selected' : '' ?>>Tidak (Sembunyikan)</option>
                    </select>
                </div>

                <div class="md:col-span-4">
                    <label for="input-kategori-ket" class="block text-xs font-bold text-gray-800 mb-1">
                        Catatan Singkat
                    </label>
                    <input type="text"
                           id="input-kategori-ket"
                           name="deskripsi"
                           value="<?= e($valDeskripsi) ?>"
                           placeholder="Keterangan rubrik (opsional)"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>
            </div>

            <div class="pt-3 border-t border-gray-200 flex flex-wrap items-center justify-between gap-2">
                <a href="<?= e(url('admin/kategori.php')) ?>"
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
