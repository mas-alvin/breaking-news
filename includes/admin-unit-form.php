<?php
$formMode = $formMode ?? 'create';
$formHeading = $formHeading ?? ($formMode === 'edit' ? 'Edit Unit / Fakultas' : 'Tambah Unit / Fakultas Baru');
$submitLabel = $formMode === 'edit' ? 'Simpan Perubahan' : 'Simpan Unit';

$valNama = $valNama ?? '';
$valSlug = $valSlug ?? '';
$valJenis = $valJenis ?? 'fakultas';
$valSingkatan = $valSingkatan ?? '';
$valKeterangan = $valKeterangan ?? '';
?>
<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-5">
    <div class="text-[11px] text-gray-500 flex items-center gap-1.5">
        <a href="<?= e(url('admin/unit.php')) ?>" class="hover:text-[#cc0000]">Daftar Unit &amp; Fakultas</a>
        <span>/</span>
        <span class="text-gray-800 font-bold"><?= e($formHeading) ?></span>
    </div>

    <!-- Banner Feedback Simulasi Statis -->
    <div id="crud-feedback-banner" class="hidden border px-4 py-3 text-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span id="crud-feedback-text" class="font-semibold"></span>
            <a href="<?= e(url('admin/unit.php')) ?>" class="underline font-bold">Lihat Daftar Unit &rarr;</a>
        </div>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                <?= e($formHeading) ?>
            </h1>
            <a href="<?= e(url('admin/unit.php')) ?>" class="text-xs font-bold text-gray-600 hover:text-[#cc0000]">
                Batal &amp; Kembali
            </a>
        </div>

        <form data-crud-form
              data-form-mode="<?= e($formMode) ?>"
              data-entity-label="Unit Kampus"
              class="p-5 space-y-4 text-xs sm:text-sm"
              novalidate>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label for="input-unit-nama" class="block text-xs font-bold text-gray-800 mb-1">
                        Nama Unit / Fakultas <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-unit-nama"
                           name="nama"
                           value="<?= e($valNama) ?>"
                           data-title-input
                           data-slug-source
                           required
                           placeholder="Contoh: Fakultas Teknik"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-6">
                    <label for="input-unit-slug" class="block text-xs font-bold text-gray-800 mb-1">
                        Slug URL <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-unit-slug"
                           name="slug"
                           value="<?= e($valSlug) ?>"
                           data-slug-target
                           required
                           placeholder="contoh: fakultas-teknik"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm font-mono focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-4">
                    <label for="input-unit-jenis" class="block text-xs font-bold text-gray-800 mb-1">
                        Jenis Unit <span class="text-[#cc0000]">*</span>
                    </label>
                    <select id="input-unit-jenis" name="jenis" required class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="fakultas" <?= $valJenis === 'fakultas' ? 'selected' : '' ?>>Fakultas</option>
                        <option value="rektorat" <?= $valJenis === 'rektorat' ? 'selected' : '' ?>>Rektorat</option>
                        <option value="lembaga" <?= $valJenis === 'lembaga' ? 'selected' : '' ?>>Lembaga / UPT</option>
                        <option value="ormawa" <?= $valJenis === 'ormawa' ? 'selected' : '' ?>>Ormawa (BEM &amp; UKM)</option>
                    </select>
                </div>

                <div class="md:col-span-4">
                    <label for="input-unit-singkatan" class="block text-xs font-bold text-gray-800 mb-1">
                        Label Tag Singkat
                    </label>
                    <input type="text"
                           id="input-unit-singkatan"
                           name="singkatan"
                           value="<?= e($valSingkatan) ?>"
                           placeholder="Contoh: FT UIM"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm uppercase focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-4">
                    <label for="input-unit-ket" class="block text-xs font-bold text-gray-800 mb-1">
                        Keterangan
                    </label>
                    <input type="text"
                           id="input-unit-ket"
                           name="keterangan"
                           value="<?= e($valKeterangan) ?>"
                           placeholder="Deskripsi singkat unit (opsional)"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>
            </div>

            <div class="pt-3 border-t border-gray-200 flex flex-wrap items-center justify-between gap-2">
                <a href="<?= e(url('admin/unit.php')) ?>"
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
