<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/fungsi.php';

session_mulai();

if (isset($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/berita.php'));
    exit;
}

$error = '';
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identity === '' || $password === '') {
        $error = 'Username/email dan kata sandi wajib diisi.';
    } else {
        $safeIdentity = mysqli_real_escape_string($koneksi, $identity);
        $sql = "SELECT id, nama_lengkap, username, email, password, role FROM users WHERE username = '$safeIdentity' OR email = '$safeIdentity' LIMIT 1";
        $hasil = mysqli_query($koneksi, $sql);

        if ($hasil && mysqli_num_rows($hasil) === 1) {
            $user = mysqli_fetch_assoc($hasil);
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_nama'] = $user['nama_lengkap'];
                $_SESSION['admin_role'] = $user['role'];
                set_flash('Selamat datang, ' . $user['nama_lengkap'] . '.', 'success');
                header('Location: ' . url('admin/berita.php'));
                exit;
            }
        }
        $error = 'Username/email atau kata sandi tidak sesuai.';
    }
}

$pageTitle = 'Login Panel Redaksi';
require_once __DIR__ . '/includes/head.php';
?>

<div class="min-h-screen bg-[#f4f4f5] flex flex-col justify-center py-10 px-4">
    <div class="max-w-md w-full mx-auto bg-white border border-gray-300">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between gap-4">
            <a href="<?= e(url('index.php')) ?>" class="inline-block">
                <img src="<?= e(asset('img/logo-breaking-uim.svg')) ?>"
                     alt="Breaking News Universitas Islam Madura"
                     class="h-12 w-auto">
            </a>
            <span class="bg-[#cc0000] text-white text-[10px] font-bold uppercase px-2.5 py-1 tracking-wide">
                Login Redaksi
            </span>
        </div>

        <div class="p-6 space-y-5">
            <div>
                <h1 class="text-lg font-extrabold uppercase text-gray-900">Masuk Panel Admin</h1>
                <p class="text-xs text-gray-600 mt-1">
                    Silakan masuk menggunakan akun redaksi untuk mengelola berita, kategori, unit, poster, dan topik kampus.
                </p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="border border-red-300 bg-red-50 text-[#990000] px-3.5 py-2.5 text-xs font-semibold">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('login.php')) ?>" class="space-y-4 text-xs sm:text-sm">
                <div>
                    <label for="login-identity" class="block text-xs font-bold text-gray-800 mb-1">
                        Username atau Email
                    </label>
                    <input type="text"
                           id="login-identity"
                           name="identity"
                           value="<?= e($identity) ?>"
                           required
                           autofocus
                           placeholder="admin"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <div>
                    <label for="login-password" class="block text-xs font-bold text-gray-800 mb-1">
                        Kata Sandi
                    </label>
                    <input type="password"
                           id="login-password"
                           name="password"
                           required
                           placeholder="Masukkan kata sandi"
                           class="w-full border border-gray-300 px-3 py-2 text-xs sm:text-sm focus:outline-none focus:border-[#cc0000]">
                </div>

                <button type="submit"
                        class="w-full bg-[#cc0000] hover:bg-[#990000] text-white text-xs font-bold uppercase py-2.5 tracking-wide cursor-pointer">
                    Masuk ke Panel Redaksi
                </button>
            </form>

            <div class="border border-gray-200 bg-gray-50 p-3 text-[11px] text-gray-600 space-y-1">
                <div class="font-bold text-gray-800 uppercase">Akun Default Awal:</div>
                <div>Username: <code class="font-mono font-bold text-gray-900">admin</code> | Sandi: <code class="font-mono font-bold text-gray-900">admin123</code></div>
            </div>

            <div class="pt-2 border-t border-gray-200 text-center">
                <a href="<?= e(url('index.php')) ?>" class="text-xs font-bold text-gray-600 hover:text-[#cc0000]">
                    &larr; Kembali ke Portal Berita
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
