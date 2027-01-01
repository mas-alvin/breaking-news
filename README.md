# Breaking News Universitas Islam Madura (UIM)

Frontend statis portal berita dan informasi kampus **Universitas Islam Madura** menggunakan **PHP (markup HTML statis hardcode)**, **Tailwind CSS v4**, dan **Vanilla JavaScript**.

## Struktur Direktori

```text
├── config/
│   └── app.php                # Helper URL (url(), asset(), e()) tanpa array data dummy
├── includes/
│   ├── head.php                # Tag <head> dan pemanggilan assets/css/app.css
│   ├── header.php              # Masthead logo UIM, pencarian, tanggal, navigasi 2 baris, ticker Kabar Spesial
│   ├── sidebar.php             # Banner poster info UIM, Topik Populer, Berita Utama, Kemahasiswaan
│   ├── footer.php              # Footer redaksi & tombol kembali ke atas
│   ├── admin-header.php        # Header & navigasi modul internal panel admin redaksi
│   ├── admin-footer.php        # Footer admin & modal konfirmasi hapus bersama
│   ├── admin-pagination.php    # Komponen pagination tabel admin
│   ├── admin-berita-form.php   # Partial form tambah/edit berita
│   ├── admin-kategori-form.php # Partial form tambah/edit kategori
│   ├── admin-unit-form.php     # Partial form tambah/edit unit/fakultas
│   ├── admin-poster-form.php   # Partial form tambah/edit poster sidebar
│   └── admin-topik-form.php    # Partial form tambah/edit topik populer
├── src/css/input.css           # Konfigurasi tema Tailwind CSS v4
├── assets/
│   ├── css/app.css             # Hasil build CSS Tailwind siap pakai
│   ├── js/main.js              # Interaksi portal publik (dropdown, carousel, pagination, scroll top)
│   ├── js/admin-berita.js      # Interaksi tabel admin (filter, pagination, modal hapus) & form statis
│   └── img/                    # Logo Breaking News UIM + foto berita & poster kampus lokal
├── admin/                      # Panel admin statis (Berita, Kategori, Unit, Poster, Topik) tanpa link publik
│   ├── berita.php              # Daftar berita + filter + pagination + hapus
│   ├── tambah-berita.php       # Tambah berita baru
│   ├── edit-berita.php         # Edit berita
│   ├── kategori.php            # Daftar kategori + pagination + hapus
│   ├── tambah-kategori.php     # Tambah kategori
│   ├── edit-kategori.php       # Edit kategori
│   ├── unit.php                # Daftar unit & fakultas + pagination + hapus
│   ├── tambah-unit.php         # Tambah unit & fakultas
│   ├── edit-unit.php           # Edit unit & fakultas
│   ├── poster.php              # Daftar poster sidebar + pagination + hapus
│   ├── tambah-poster.php       # Tambah poster sidebar
│   ├── edit-poster.php         # Edit poster sidebar
│   ├── topik.php               # Daftar topik populer + pagination + hapus
│   ├── tambah-topik.php        # Tambah topik populer
│   └── edit-topik.php          # Edit topik populer
├── index.php                   # Beranda utama portal berita
├── berita.php                  # Halaman detail berita
├── kategori.php                # Indeks berita per kategori / fakultas / pencarian
└── redaksi.php                 # Informasi redaksi, kode etik, dan pedoman media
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
