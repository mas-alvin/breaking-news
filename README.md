# Breaking News Universitas Islam Madura (UIM)

Frontend statis portal berita dan informasi kampus **Universitas Islam Madura** menggunakan **PHP (markup HTML statis hardcode)**, **Tailwind CSS v4**, dan **Vanilla JavaScript**.

## Struktur Direktori

```text
├── config/
│   └── app.php                # Helper URL (url(), asset(), e()) tanpa array data dummy
├── includes/
│   ├── head.php               # Tag <head> dan pemanggilan assets/css/app.css
│   ├── header.php             # Masthead logo UIM, pencarian, tanggal, navigasi 2 baris, ticker Kabar Spesial
│   ├── sidebar.php            # Banner poster info UIM, Topik Populer, Berita Utama, Kemahasiswaan
│   └── footer.php             # Footer redaksi & tombol kembali ke atas
├── src/css/input.css          # Konfigurasi tema Tailwind CSS v4
├── assets/
│   ├── css/app.css            # Hasil build CSS Tailwind siap pakai
│   ├── js/main.js             # Interaksi menu, dropdown fakultas, carousel, pagination, scroll top
│   ├── js/admin-berita.js     # Interaksi UI statis CRUD berita (Create, Edit, Filter, Delete)
│   └── img/                   # Logo Breaking News UIM + foto berita & poster kampus lokal
├── admin/
│   ├── berita.php             # Daftar berita kampus, filter, dan hapus (UI statis)
│   ├── tambah-berita.php      # Halaman tambah berita baru (UI statis)
│   └── edit-berita.php        # Halaman edit berita (UI statis)
├── index.php                  # Beranda utama portal berita
├── berita.php                 # Halaman detail berita
├── kategori.php               # Indeks berita per kategori / fakultas / pencarian
└── redaksi.php                # Informasi redaksi, kode etik, dan pedoman media
```

## Menjalankan di Lokal (LAMPP)

Akses langsung melalui Apache LAMPP:
`http://localhost/ppdb/`

## Build Tailwind CSS (Jika Mengedit Class CSS)

```bash
npm install
npm run dev
```

Untuk build produksi:

```bash
npm run build
```
