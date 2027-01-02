<?php
$showDeleteModal = $showDeleteModal ?? false;
$deleteActionUrl = $deleteActionUrl ?? '';
?>
<?php if ($showDeleteModal): ?>
<div id="delete-modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white border border-gray-300 max-w-md w-full p-5 space-y-4">
        <div class="border-b border-gray-200 pb-2">
            <h2 class="text-sm font-extrabold uppercase text-gray-900">Konfirmasi Hapus Data</h2>
        </div>
        <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
            Apakah Anda yakin ingin menghapus data: <strong id="delete-modal-title" class="text-gray-900"></strong>?
        </p>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" id="delete-cancel-btn" class="px-4 py-2 border border-gray-300 text-xs font-bold text-gray-700 hover:bg-gray-100 cursor-pointer">
                Batal
            </button>
            <?php if ($deleteActionUrl !== ''): ?>
                <form method="post" action="<?= e($deleteActionUrl) ?>" class="inline">
                    <input type="hidden" name="hapus_id" id="delete-modal-id" value="">
                    <button type="submit" id="delete-confirm-btn" class="px-4 py-2 bg-[#cc0000] hover:bg-[#990000] text-white text-xs font-bold cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            <?php else: ?>
                <button type="button" id="delete-confirm-btn" class="px-4 py-2 bg-[#cc0000] hover:bg-[#990000] text-white text-xs font-bold cursor-pointer">
                    Ya, Hapus
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<footer class="bg-[#f4f4f5] border-t border-gray-200 mt-10 py-5 text-center text-[11px] text-gray-500">
    Panel Redaksi &bull; Breaking News Universitas Islam Madura
</footer>

<script src="<?= e(asset('js/admin-berita.js')) ?>?v=<?= e((string) @filemtime(APP_ROOT . '/assets/js/admin-berita.js')) ?>"></script>
</body>
</html>
