<?php if (isset($serverPagination) && is_array($serverPagination)): ?>
<?php
$spTotal = (int) ($serverPagination['total'] ?? 0);
$spPerPage = max(1, (int) ($serverPagination['per_page'] ?? 5));
$spPage = max(1, (int) ($serverPagination['page'] ?? 1));
$spTotalPages = max(1, (int) ($serverPagination['total_pages'] ?? 1));
$spStart = $spTotal > 0 ? (($spPage - 1) * $spPerPage) + 1 : 0;
$spEnd = min($spTotal, $spPage * $spPerPage);
$spQuery = $serverPagination['query'] ?? [];

$buildPageUrl = function ($targetPage) use ($spQuery) {
    $params = array_merge($spQuery, ['page' => $targetPage]);
    return '?' . http_build_query($params);
};
?>
<?php if ($spTotal > 0): ?>
<div id="admin-pagination-bar" class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
    <div class="flex items-center gap-3 text-gray-600">
        <span>Menampilkan <?= e((string) $spStart) ?>–<?= e((string) $spEnd) ?> dari <?= e((string) $spTotal) ?> data</span>
        <form method="get" class="inline-flex items-center gap-1.5">
            <?php foreach ($spQuery as $qKey => $qVal): ?>
                <?php if ($qKey !== 'per_page' && $qKey !== 'page' && $qVal !== ''): ?>
                    <input type="hidden" name="<?= e((string) $qKey) ?>" value="<?= e((string) $qVal) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <span>Tampil:</span>
            <select name="per_page" onchange="this.form.submit()" class="border border-gray-300 bg-white px-2 py-1 text-xs focus:outline-none focus:border-[#cc0000]">
                <option value="3" <?= $spPerPage === 3 ? 'selected' : '' ?>>3</option>
                <option value="5" <?= $spPerPage === 5 ? 'selected' : '' ?>>5</option>
                <option value="10" <?= $spPerPage === 10 ? 'selected' : '' ?>>10</option>
            </select>
        </form>
    </div>

    <div class="flex items-center gap-1 font-bold">
        <?php if ($spPage > 1): ?>
            <a href="<?= e($buildPageUrl($spPage - 1)) ?>" class="w-7 h-7 flex items-center justify-center bg-white text-gray-700 border border-gray-300 hover:border-[#cc0000] hover:text-[#cc0000]">&laquo;</a>
        <?php else: ?>
            <span class="w-7 h-7 flex items-center justify-center border border-gray-200 text-gray-300 bg-white">&laquo;</span>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $spTotalPages; $p++): ?>
            <a href="<?= e($buildPageUrl($p)) ?>"
               class="w-7 h-7 flex items-center justify-center border <?= $p === $spPage ? 'bg-[#cc0000] text-white border-[#cc0000]' : 'bg-white text-gray-700 border-gray-300 hover:border-[#cc0000] hover:text-[#cc0000]' ?>">
                <?= e((string) $p) ?>
            </a>
        <?php endfor; ?>

        <?php if ($spPage < $spTotalPages): ?>
            <a href="<?= e($buildPageUrl($spPage + 1)) ?>" class="w-7 h-7 flex items-center justify-center bg-white text-gray-700 border border-gray-300 hover:border-[#cc0000] hover:text-[#cc0000]">&raquo;</a>
        <?php else: ?>
            <span class="w-7 h-7 flex items-center justify-center border border-gray-200 text-gray-300 bg-white">&raquo;</span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php else: ?>
<div id="admin-pagination-bar" class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
    <div class="flex items-center gap-3 text-gray-600">
        <span id="admin-pagination-info">Menampilkan 1–3 dari 6 data</span>
        <label class="inline-flex items-center gap-1.5">
            <span>Tampil:</span>
            <select id="admin-per-page" class="border border-gray-300 bg-white px-2 py-1 text-xs focus:outline-none focus:border-[#cc0000]">
                <option value="3" selected>3</option>
                <option value="5">5</option>
                <option value="10">10</option>
            </select>
        </label>
    </div>

    <div id="admin-pagination-controls" class="flex items-center gap-1 font-bold"></div>
</div>
<?php endif; ?>
