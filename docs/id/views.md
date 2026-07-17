# 🎨 View & Templating

Caramel memiliki mesin template yang unik dan intuitif dengan direktif bertema manis. Mendukung pewarisan layout, bagian konten, dan komponen yang dapat digunakan ulang — semuanya tanpa sintaks yang rumit.

---

## 📍 Lokasi File View

View diorganisir ke dalam tiga direktori:

```
views/
├── pages/         # View halaman individual
├── templates/     # Template layout
└── components/    # Komponen UI yang dapat digunakan ulang
```

| Direktori | Tujuan | Contoh |
|-----------|--------|--------|
| `pages/` | Konten halaman yang di-render oleh controller | `index.php`, `about.php`, `blog.php` |
| `templates/` | Pembungkus layout (kerangka HTML) | `client.php` |
| `components/` | Partial yang dapat digunakan ulang | `header.php`, `footer.php` |

---

## 📝 Merender View

View di-render dari controller menggunakan method `View::render()`:

```php
// Render dasar
return View::render('index');

// Render dengan data
return View::render('blog-show', [
    'title' => 'Postingan Saya',
    'content' => 'Konten postingan di sini...',
]);
```

Nama view dipetakan ke file di `views/pages/`:

- `'index'` → `views/pages/index.php`
- `'blog-show'` → `views/pages/blog-show.php`

---

## 🍮 Direktif Template Caramel

Caramel menggunakan empat direktif khusus untuk sistem template-nya:

| Direktif | Tujuan | Digunakan Di |
|----------|--------|-------------|
| `@template('name')` | Memperluas template layout | View halaman |
| `@recipe('name')` ... `@endrecipe` | Mendefinisikan bagian konten | View halaman |
| `@taste('name')` | Menampilkan konten bagian | Template |
| `@include('name')` | Menyertakan komponen | Di mana saja |

---

### 🏗️ `@template('name')` — Memperluas Layout

Mendeklarasikan bahwa view halaman harus dibungkus di dalam template layout. Letakkan ini di **bagian atas** file view Anda.

```php
@template('client')
```

Ini memberitahu mesin untuk memuat `views/templates/client.php` sebagai layout.

---

### 📦 `@recipe('name')` ... `@endrecipe` — Mendefinisikan Bagian Konten

Mendefinisikan blok konten bernama yang akan diinjeksikan ke dalam template layout. Anda dapat mendefinisikan beberapa recipe dalam satu view.

```php
@recipe('content')

<h1>Selamat Datang di Caramel</h1>
<p>Ini adalah konten halaman.</p>

@endrecipe
```

Anda bisa memiliki beberapa bagian:

```php
@recipe('title')
Judul Halaman Saya
@endrecipe

@recipe('content')
<h1>Konten Halaman</h1>
<p>Ini adalah area konten utama.</p>
@endrecipe

@recipe('sidebar')
<ul>
    <li>Link 1</li>
    <li>Link 2</li>
</ul>
@endrecipe
```

---

### 🍽️ `@taste('name')` — Menampilkan Bagian

Digunakan di dalam template layout untuk menampilkan konten yang didefinisikan oleh `@recipe` di view halaman. Bayangkan seperti "mencicipi" resep — mengonsumsi dan menampilkan kontennya.

```html
<html>
<head>
    <title>@taste('title')</title>
</head>
<body>
    <header>
        @include('header')
    </header>

    <main>
        @taste('content')
    </main>

    <aside>
        @taste('sidebar')
    </aside>

    <footer>
        @include('footer')
    </footer>
</body>
</html>
```

Jika `@taste('name')` tidak memiliki `@recipe('name')` yang cocok, maka akan menampilkan string kosong.

---

### 📎 `@include('name')` — Menyertakan Komponen

Menyertakan file komponen yang dapat digunakan ulang dari `views/components/`. Berguna untuk header, footer, navigasi, dan elemen UI bersama lainnya.

```php
@include('header')
@include('footer')
```

Ini memuat:
- `views/components/header.php`
- `views/components/footer.php`

Jika file komponen tidak ditemukan, komentar HTML tersembunyi akan di-render:
```html
<!-- Component not found: name -->
```

---

## 📋 Contoh Lengkap

### Template Layout — `views/templates/client.php`

```html
<html>
<head>
    <title>Caramel Framework</title>
</head>
<body>

    @taste('content')

</body>
</html>
```

### View Halaman — `views/pages/index.php`

```php
@template('client')

@recipe('content')

<h1>Selamat Datang di Caramel</h1>

<p>Halaman ini di-render menggunakan template Caramel.</p>

@endrecipe
```

### Output Hasil Render

```html
<html>
<head>
    <title>Caramel Framework</title>
</head>
<body>

<h1>Selamat Datang di Caramel</h1>

<p>Halaman ini di-render menggunakan template Caramel.</p>

</body>
</html>
```

---

## 🔄 Alur Rendering Template

```
1. Controller memanggil View::render('index')
2. Mesin membaca views/pages/index.php
3. Mendeteksi @template('client') → memuat views/templates/client.php
4. Mengekstrak blok @recipe('content') dari view halaman
5. Mengganti @taste('content') di template dengan konten recipe
6. Memproses direktif @include() yang tersisa
7. Mengembalikan string HTML final
```

---

## 📄 View Tanpa Template

Jika file view **tidak** menggunakan `@template()`, file tersebut di-render langsung tanpa pembungkusan layout:

```php
<!-- views/pages/simple.php -->
<h1>Halaman Sederhana</h1>
<p>Halaman ini tidak memiliki template layout.</p>
```

Direktif `@include()` di dalamnya tetap akan diproses.

---

## 🧩 Komponen

Komponen adalah file view kecil yang dapat digunakan ulang dan disimpan di `views/components/`. Ideal untuk:

- Bar navigasi
- Header dan footer
- Sidebar
- Pesan alert
- Elemen UI yang berulang

### Membuat Komponen

Buat file di `views/components/`:

```html
<!-- views/components/header.php -->
<header>
    <nav>
        <a href="/">Beranda</a>
        <a href="/about">Tentang</a>
        <a href="/blog">Blog</a>
        <a href="/contact">Kontak</a>
    </nav>
</header>
```

### Menggunakan Komponen

Sertakan di mana saja menggunakan `@include()`:

```php
@template('client')

@recipe('content')

@include('header')

<h1>Judul Halaman</h1>
<p>Konten halaman di sini.</p>

@include('footer')

@endrecipe
```

---

## 🔍 Method Helper View

Kelas `View` menyediakan method statis berikut:

| Method | Deskripsi |
|--------|-----------|
| `View::render($name, $data)` | Merender view halaman dengan data opsional |
| `View::renderComponent($name)` | Merender file komponen |
| `View::exists($name)` | Mengecek apakah file view ada |

### Mengecek Keberadaan View

```php
if (View::exists('blog-show')) {
    return View::render('blog-show');
} else {
    return '<h1>Halaman tidak ditemukan</h1>';
}
```

---

## ⚠️ Error Umum

| Error | Penyebab | Solusi |
|-------|----------|--------|
| View not found (500) | File tidak ada di `views/pages/` | Buat file view |
| Template not found (500) | File template tidak ada di `views/templates/` | Buat file template |
| Component not found | File komponen tidak ada di `views/components/` | Buat file komponen (render komentar HTML) |
| Bagian kosong | `@taste('name')` tidak memiliki `@recipe('name')` yang cocok | Tambahkan blok `@recipe` yang sesuai di view halaman |

---

## 📖 Dokumentasi Terkait

- [Controller](controllers.md)
- [Routing](routing.md)
- [Struktur Direktori](directory-structure.md)
- [Pengenalan](introduction.md)
