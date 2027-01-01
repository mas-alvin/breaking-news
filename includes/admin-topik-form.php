<?php
$formMode = $formMode ?? 'create';
$formHeading = $formHeading ?? ($formMode === 'edit' ? 'Edit Topik Populer' : 'Tambah Topik Populer Baru');
$submitLabel = $formMode === 'edit' ? 'Simpan Perubahan' : 'Simpan Topik';

$valNama = $valNama ?? '';
$valKataKunci = $valKataKunci ?? '';
$valUrutan = $valUrutan ?? '6';
$valStatus = $valStatus ?? 'Aktif';
?>
<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-5">
    <div class="text-[11px] text-gray-500 flex items-center gap-1.5">
        <a href="<?= e(url('admin/topik.php')) ?>" class="hover:text-[#cc0000]">Daftar Topik Populer</a>
        <span>/</span>
        <span class="text-gray-800 font-bold"><?= e($formHeading) ?></span>
    </div>

    <!-- Banner Feedback Simulasi Statis -->
    <div id="crud-feedback-banner" class="hidden border px-4 py-3 text-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span id="crud-feedback-text" class="font-semibold"></span>
            <a href="<?= e(url('admin/topik.php')) ?>" class="underline font-bold">Lihat Daftar Topik &rarr;</a>
        </div>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                <?= e($formHeading) ?>
            </h1>
            <a href="<?= e(url('admin/topik.php')) ?>" class="text-xs font-bold text-gray-600 hover:text-[#cc0000]">
                Batal &amp; Kembali
            </a>
        </div>

        <form data-crud-form
              data-form-mode="<?= e($formMode) ?>"
              data-entity-label="Topik Populer"
              class="p-5 space-y-4 text-xs sm:text-sm"
              novalidate>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label for="input-topik-nama" class="block text-xs font-bold text-gray-800 mb-1">
                        Nama Topik Populer <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-topik-nama"
                           name="nama"
                           value="<?= e($valNama) ?>"
                           data-title-input
                           required
                           placeholder="Contoh: PMB UIM 2027"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm uppercase focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-6">
                    <label for="input-topik-keyword" class="block text-xs font-bold text-gray-800 mb-1">
                        Kata Kunci Pencarian <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="text"
                           id="input-topik-keyword"
                           name="kata_kunci"
                           value="<?= e($valKataKunci) ?>"
                           required
                           placeholder="Contoh: PMB"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm font-mono focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-6">
                    <label for="input-topik-urutan" class="block text-xs font-bold text-gray-800 mb-1">
                        Urutan Tampil di Sidebar <span class="text-[#cc0000]">*</span>
                    </label>
                    <input type="number"
                           id="input-topik-urutan"
                           name="urutan"
                           min="1"
                           value="<?= e($valUrutan) ?>"
                           required
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div class="md:col-span-6">
                    <label for="input-topik-status" class="block text-xs font-bold text-gray-800 mb-1">
                        Status
                    </label>
                    <select id="input-topik-status" name="is_active" class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-[#cc0000]">
                        <option value="Aktif" <?= $valStatus === 'Aktif' ? 'selected' : '' ?>>Aktif (Tampilkan di Widget)</option>
                        <option value="Nonaktif" <?= $valStatus === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 border-t border-gray-200 flex flex-wrap items-center justify-between gap-2">
                <a href="<?= e(url('admin/topik.php')) ?>"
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
