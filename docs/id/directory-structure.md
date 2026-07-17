# 📁 Struktur Direktori

Caramel mengikuti struktur direktori yang bersih dan intuitif. Setiap folder memiliki tujuan spesifik, sehingga mudah untuk navigasi dan memelihara proyek Anda.

---

## 📂 Gambaran Umum

```
Caramel/
├── assets/                  # Aset statis (CSS, JS, gambar)
│   ├── css/                 # File stylesheet
│   ├── js/                  # File JavaScript
│   └── image/               # File gambar
│
├── controllers/             # Kelas-kelas controller
│   ├── web.php              # WebController (halaman umum)
│   ├── blog.php             # BlogController (halaman blog)
│   └── contact.php          # ContactController (halaman kontak)
│
├── docs/                    # Dokumentasi
│   ├── en/                  # Dokumentasi bahasa Inggris
│   └── id/                  # Dokumentasi bahasa Indonesia
│
├── languages/               # File bahasa/terjemahan
│
├── libraries/               # Library pihak ketiga atau kustom
│
├── logs/                    # File log aplikasi
│
├── routers/                 # Definisi route
│   └── web.php              # Route web
│
├── system/                  # File inti framework
│   ├── Route.php            # Mesin routing
│   └── View.php             # Mesin view/template
│
├── views/                   # File view
│   ├── components/          # Komponen yang dapat digunakan ulang (header, footer, dll.)
│   │   ├── header.php       # Komponen header
│   │   └── footer.php       # Komponen footer
│   ├── pages/               # File view halaman
│   │   ├── index.php        # Halaman utama
│   │   ├── about.php        # Halaman tentang
│   │   ├── blog.php         # Halaman daftar blog
│   │   ├── blog-show.php    # Halaman detail blog
│   │   ├── contact.php      # Halaman kontak
│   │   └── services.php     # Halaman layanan
│   └── templates/           # Template layout
│       └── client.php       # Layout utama client
│
├── .env.example             # Template konfigurasi environment
├── .gitignore               # Aturan ignore Git
├── .htaccess                # Aturan rewrite URL Apache
├── index.php                # Titik masuk aplikasi
└── ReadMe.md                # README proyek
```

---

## 📄 Penjelasan File Utama

### [`index.php`](../../index.php) — Titik Masuk

Titik masuk tunggal untuk semua request HTTP. Apache `.htaccess` mengalihkan semua URL ke file ini. File ini:

1. Mendefinisikan konstanta `BASE_PATH`
2. Memuat file inti sistem (`View.php` dan `Route.php`)
3. Memuat definisi route dari `routers/web.php`
4. Memanggil `route::dispatch()` untuk menangani request

### [`.htaccess`](../../.htaccess) — URL Rewriting

Mengkonfigurasi Apache `mod_rewrite` untuk mengalihkan semua request (kecuali file dan direktori yang ada) ke `index.php`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>
```

### [`system/Route.php`](../../system/Route.php) — Mesin Routing

Kelas routing inti yang mendaftarkan route dan mengirim request ke method controller yang sesuai.

### [`system/View.php`](../../system/View.php) — Mesin Template

Mesin rendering view dengan direktif template unik Caramel (`@template`, `@recipe`, `@taste`, `@include`).

---

## 📂 Detail Direktori

### `controllers/`

Berisi kelas-kelas controller yang menangani logika bisnis untuk setiap route. File controller dinamai dengan huruf kecil (misalnya, `web.php`, `blog.php`) dan berisi kelas yang mengikuti konvensi `PascalCase` + `Controller` (misalnya, `WebController`, `BlogController`).

### `routers/`

Berisi file definisi route. Saat ini mendukung `web.php` untuk route web. Route memetakan pola URL ke method controller.

### `views/`

Diorganisir ke dalam tiga subdirektori:

| Subdirektori | Tujuan |
|-------------|--------|
| `pages/` | View halaman individual yang di-render oleh controller |
| `templates/` | Template layout yang membungkus konten halaman |
| `components/` | Komponen UI yang dapat digunakan ulang (header, footer, sidebar, dll.) |

### `assets/`

File statis yang dilayani langsung oleh web server. Diorganisir ke dalam subdirektori `css/`, `js/`, dan `image/`.

### `languages/`

Disediakan untuk file terjemahan/lokalisasi untuk dukungan multi-bahasa.

### `libraries/`

Disediakan untuk library pihak ketiga atau kelas utilitas kustom.

### `logs/`

Disediakan untuk file log aplikasi (error, info debug, dll.).

---

## 📖 Dokumentasi Terkait

- [Pengenalan](introduction.md)
- [Routing](routing.md)
- [Controller](controllers.md)
- [View & Templating](views.md)
