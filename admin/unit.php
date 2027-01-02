<?php
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/koneksi.php';
require_once dirname(__DIR__) . '/config/fungsi.php';

wajib_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hapusId = (int) $_POST['hapus_id'];
    $cekBerita = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM berita WHERE unit_id = $hapusId");
    $dataCek = $cekBerita ? mysqli_fetch_assoc($cekBerita) : ['jml' => 0];

    if ((int) $dataCek['jml'] > 0) {
        set_flash('Unit tidak dapat dihapus karena masih digunakan oleh berita.', 'danger');
    } else {
        mysqli_query($koneksi, "DELETE FROM unit_kampus WHERE id = $hapusId");
        set_flash('Unit kampus berhasil dihapus.', 'danger');
    }

    header('Location: ' . url('admin/unit.php'));
    exit;
}

$flash = get_flash();
$q = trim($_GET['q'] ?? '');
$f1 = trim($_GET['f1'] ?? '');
$perPage = (int) ($_GET['per_page'] ?? 5);
if (!in_array($perPage, [3, 5, 10], true)) {
    $perPage = 5;
}
$page = max(1, (int) ($_GET['page'] ?? 1));

$statHasil = mysqli_query($koneksi, "SELECT COUNT(*) AS total_all, SUM(CASE WHEN jenis = 'fakultas' THEN 1 ELSE 0 END) AS total_fakultas FROM unit_kampus");
$statRow = $statHasil ? mysqli_fetch_assoc($statHasil) : ['total_all' => 0, 'total_fakultas' => 0];

$where = 'WHERE 1=1';
if ($q !== '') {
    $safeQ = mysqli_real_escape_string($koneksi, $q);
    $where .= " AND (nama LIKE '%$safeQ%' OR slug LIKE '%$safeQ%' OR singkatan LIKE '%$safeQ%')";
}
if (in_array($f1, ['rektorat', 'fakultas', 'lembaga', 'ormawa'], true)) {
    $safeF1 = mysqli_real_escape_string($koneksi, $f1);
    $where .= " AND jenis = '$safeF1'";
}

$countHasil = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM unit_kampus $where");
$countRow = $countHasil ? mysqli_fetch_assoc($countHasil) : ['total' => 0];
$totalMatched = (int) $countRow['total'];
$totalPages = max(1, (int) ceil($totalMatched / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$daftarUnit = [];
$hasil = mysqli_query($koneksi, "SELECT * FROM unit_kampus $where ORDER BY id ASC LIMIT $perPage OFFSET $offset");
if ($hasil) {
    while ($row = mysqli_fetch_assoc($hasil)) {
        $daftarUnit[] = $row;
    }
}

$serverPagination = [
    'total' => $totalMatched,
    'per_page' => $perPage,
    'page' => $page,
    'total_pages' => $totalPages,
    'query' => [
        'q' => $q,
        'f1' => $f1,
        'per_page' => $perPage,
    ],
];

$pageTitle = 'Kelola Unit & Fakultas (Admin)';
$adminPageSubtitle = 'Kelola Unit & Fakultas UIM';
$adminActiveTab = 'unit';
$adminPrimaryLinkHref = url('admin/tambah-unit.php');
$adminPrimaryLinkLabel = '+ Tambah Unit';
$showDeleteModal = true;
$deleteActionUrl = url('admin/unit.php');

require_once dirname(__DIR__) . '/includes/head.php';
require_once dirname(__DIR__) . '/includes/admin-header.php';
?>

<main class="max-w-[1140px] mx-auto px-4 py-6 space-y-6">
    <div id="crud-feedback-banner" class="<?= $flash ? '' : 'hidden ' ?>border px-4 py-3 text-xs flex items-center justify-between gap-3 <?= ($flash['tipe'] ?? '') === 'danger' ? 'bg-red-50 border-red-300 text-[#990000]' : 'bg-emerald-50 border-emerald-300 text-emerald-900' ?>">
        <span id="crud-feedback-text" class="font-semibold"><?= e($flash['pesan'] ?? '') ?></span>
        <button type="button" id="crud-feedback-close" class="font-bold text-sm leading-none cursor-pointer">&times;</button>
    </div>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Total Unit Kampus</div>
            <div class="text-2xl font-extrabold text-gray-900 mt-1"><?= e((string) ($statRow['total_all'] ?? 0)) ?></div>
        </div>
        <div class="border border-gray-200 bg-white p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Unit Fakultas</div>
            <div class="text-2xl font-extrabold text-[#cc0000] mt-1"><?= e((string) ($statRow['total_fakultas'] ?? 0)) ?></div>
        </div>
        <div class="border border-gray-200 bg-gray-50 p-4">
            <div class="text-gray-500 uppercase font-bold tracking-wide">Tabel Database</div>
            <div class="text-sm font-extrabold text-gray-900 mt-1.5 font-mono">unit_kampus (MySQL)</div>
        </div>
    </section>

    <section class="border border-gray-300 bg-white">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h1 class="text-sm font-extrabold uppercase tracking-wide text-gray-900">
                Daftar Unit &amp; Fakultas UIM
            </h1>

            <form method="get" action="<?= e(url('admin/unit.php')) ?>" class="flex flex-wrap items-center gap-2 text-xs">
                <input type="hidden" name="per_page" value="<?= e((string) $perPage) ?>">
                <input type="text"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Cari nama unit atau slug..."
                       class="border border-gray-300 px-3 py-1.5 w-48 sm:w-56 bg-white focus:outline-none focus:border-[#cc0000]">
                <select name="f1" onchange="this.form.submit()" class="border border-gray-300 px-2.5 py-1.5 bg-white">
                    <option value="">Semua Jenis Unit</option>
                    <option value="fakultas" <?= $f1 === 'fakultas' ? 'selected' : '' ?>>Fakultas</option>
                    <option value="rektorat" <?= $f1 === 'rektorat' ? 'selected' : '' ?>>Rektorat</option>
                    <option value="lembaga" <?= $f1 === 'lembaga' ? 'selected' : '' ?>>Lembaga / UPT</option>
                    <option value="ormawa" <?= $f1 === 'ormawa' ? 'selected' : '' ?>>Ormawa</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-[#cc0000] text-white font-bold cursor-pointer">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-[11px] font-extrabold uppercase text-gray-600">
                        <th class="py-3 px-4 w-10">No</th>
                        <th class="py-3 px-4">Nama Unit / Fakultas</th>
                        <th class="py-3 px-4">Slug</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-crud-tbody" data-server-crud class="divide-y divide-gray-200">
                    <?php $no = $offset + 1; ?>
                    <?php foreach ($daftarUnit as $unit): ?>
                        <?php
                        $badgeClass = match ($unit['jenis']) {
                            'rektorat' => 'bg-red-50 text-[#cc0000] border-red-200',
                            'lembaga' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ormawa' => 'bg-amber-50 text-amber-800 border-amber-200',
                            default => 'bg-gray-100 text-gray-800 border-gray-300',
                        };
                        ?>
                        <tr data-crud-row
                            data-item-id="<?= e((string) $unit['id']) ?>"
                            data-item-label="<?= e($unit['nama']) ?>">
                            <td class="py-3 px-4 font-bold text-gray-500"><?= e((string) $no++) ?></td>
                            <td class="py-3 px-4 font-bold text-gray-900"><?= e($unit['nama']) ?></td>
                            <td class="py-3 px-4 font-mono text-gray-600"><?= e($unit['slug']) ?></td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2 py-0.5 text-[11px] font-bold border uppercase <?= e($badgeClass) ?>">
                                    <?= e($unit['jenis']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <a href="<?= e(url('admin/edit-unit.php?id=' . $unit['id'])) ?>" class="inline-block px-2.5 py-1 border border-gray-300 font-bold text-gray-700 hover:border-gray-900">Edit</a>
                                <button type="button" data-btn-delete class="px-2.5 py-1 border border-red-200 font-bold text-[#cc0000] hover:bg-[#cc0000] hover:text-white cursor-pointer">Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (count($daftarUnit) === 0): ?>
            <div class="p-6 text-center text-xs text-gray-500">
                Tidak ada unit kampus yang cocok dengan filter pencarian.
            </div>
        <?php endif; ?>

        <?php require dirname(__DIR__) . '/includes/admin-pagination.php'; ?>
    </section>
</main>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
