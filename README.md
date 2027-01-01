# Aplikasi PPDB Online — Struktur Frontend Statis (PHP + Tailwind CSS + JS)

Struktur frontend statis untuk sistem Penerimaan Peserta Didik Baru (PPDB) yang dibangun menggunakan **HTML di dalam template `.php`**, **Tailwind CSS v4**, dan **JavaScript (Vanilla JS)** tanpa ketergantungan database/backend terlebih dahulu.

## Struktur Direktori

```text
ppdb/
├── config/
│   └── app.php                  # Konfigurasi statis sekolah, helper URL/escaping, dan data contoh
├── includes/
│   ├── head.php                 # Bagian <head> dan pemanggilan CSS Tailwind hasil build
│   ├── navbar.php               # Navbar responsif portal publik
│   ├── footer.php               # Footer publik & pemanggilan script JS
│   ├── portal-layout-start.php  # Layout shell (Sidebar + Topbar) untuk portal Siswa & Admin
│   └── portal-layout-end.php    # Penutup layout portal & script dashboard
├── src/
│   └── css/
│       └── input.css            # Entry point Tailwind CSS v4 (@theme, custom utilities)
├── assets/
│   ├── css/
│   │   └── app.css              # Output CSS Tailwind terkompilasi (siap pakai)
│   ├── js/
│   │   ├── main.js              # Navigasi mobile, accordion FAQ, tabs, modal/toast, demo login
│   │   ├── registration.js      # Wizard formulir multi-step, preview upload, simulasi bukti daftar
│   │   ├── status-check.js      # Simulasi pencarian status & pengumuman dari data dummy
│   │   └── dashboard.js         # Filter tabel pendaftar, verifikasi berkas, & portal siswa
│   └── img/
│       ├── logo-sekolah.svg     # Logo vektor sekolah
│       └── hero-campus.svg      # Ilustrasi vektor beranda
├── siswa/
│   ├── dashboard.php            # Ringkasan pendaftaran & kartu peserta calon siswa
│   ├── biodata.php              # Pratinjau biodata & nilai rapor siswa
│   └── berkas.php               # Manajemen unggah ulang & status berkas
├── admin/
│   ├── dashboard.php            # Statistik ringkas kuota & pendaftar panitia
│   ├── pendaftar.php            # Tabel pendaftar dengan filter & modal detail
│   ├── verifikasi.php           # Workbench verifikasi berkas peserta
│   └── pengumuman.php           # Rekap kelulusan & simulasi publikasi pengumuman
├── index.php                    # Halaman Beranda PPDB
├── panduan.php                  # Informasi jalur, kuota, syarat, dan jadwal lengkap
├── pendaftaran.php              # Formulir pendaftaran multi-step interaktif
├── cek-status.php               # Cek status pendaftaran & pengumuman kelulusan
├── login.php                    # Halaman masuk (Calon Siswa / Panitia)
└── register.php                 # Halaman registrasi akun baru calon siswa
```

## Menjalankan di Lokal (LAMPP / XAMPP)

1. Pastikan Apache pada LAMPP/XAMPP berjalan, lalu akses:
   `http://localhost/ppdb/`
2. File `assets/css/app.css` sudah dikompilasi sehingga tampilan langsung berjalan tanpa wajib menjalankan build terlebih dahulu.

## Pengembangan Tailwind CSS

Jika Anda menambah atau mengubah class Tailwind di file `.php` atau `.js`, jalankan watcher agar `assets/css/app.css` terbarui otomatis:

```bash
npm install
npm run dev
```

Untuk build produksi (minify):

```bash
npm run build
```
