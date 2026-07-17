# 🛣️ Routing

Routing di Caramel sederhana dan ekspresif. Route memetakan request HTTP yang masuk ke method controller tertentu, memungkinkan Anda mendefinisikan struktur URL aplikasi dengan rapi.

---

## 📍 Tempat Mendefinisikan Route

Semua route web didefinisikan di [`routers/web.php`](../../routers/web.php). File ini secara otomatis dimuat oleh titik masuk framework ([`index.php`](../../index.php)).

---

## 📝 Sintaks Dasar

```php
route::get($path, [$name, $handler]);
```

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| `$path` | `string` | Pola URL (misalnya, `/`, `/about`, `/blog/{slug}`) |
| `$name` | `string` | Nama unik untuk route (misalnya, `'homepage'`, `'blog.show'`) |
| `$handler` | `string` | Controller dan method dalam format `'controller:method'` |

---

## 🔧 Method HTTP

Caramel mendukung semua method HTTP yang umum:

```php
route::get('/path',    ['name', 'controller:method']);   // Request GET
route::post('/path',   ['name', 'controller:method']);   // Request POST
route::put('/path',    ['name', 'controller:method']);   // Request PUT
route::delete('/path', ['name', 'controller:method']);   // Request DELETE
route::patch('/path',  ['name', 'controller:method']);   // Request PATCH
```

---

## 📌 Contoh Route

### Route Statis

Route dengan path URL tetap:

```php
// Halaman utama
route::get('/', ['homepage', 'web:index']);

// Halaman tentang
route::get('/about', ['about', 'web:about']);

// Halaman layanan
route::get('/services', ['services', 'web:services']);
```

### Route Dinamis (dengan Parameter)

Route dengan segmen dinamis menggunakan placeholder `{parameter}`:

```php
// Halaman detail blog — {slug} adalah parameter dinamis
route::get('/blog/{slug}', ['blog.show', 'blog:show']);
```

Placeholder `{slug}` akan mencocokkan nilai apapun di URL dan meneruskannya sebagai argumen ke method controller:

- `/blog/getting-started` → `BlogController::show('getting-started')`
- `/blog/postingan-pertama` → `BlogController::show('postingan-pertama')`

### Parameter Ganda

Anda dapat mendefinisikan route dengan beberapa segmen dinamis:

```php
route::get('/blog/{category}/{slug}', ['blog.show', 'blog:show']);
```

Parameter diteruskan ke method controller sesuai urutan:

- `/blog/tutorial/getting-started` → `BlogController::show('tutorial', 'getting-started')`

### Route POST (Penanganan Form)

Tangani pengiriman form dengan route POST:

```php
route::get('/contact', ['contact', 'contact:index']);        // Tampilkan form
route::post('/contact', ['contact.store', 'contact:store']); // Proses pengiriman
```

---

## 🔍 Cara Kerja String Handler

String handler mengikuti format `'controller:method'`:

| Handler | File Controller | Nama Kelas | Method |
|---------|----------------|------------|--------|
| `'web:index'` | `controllers/web.php` | `WebController` | `index()` |
| `'web:about'` | `controllers/web.php` | `WebController` | `about()` |
| `'blog:index'` | `controllers/blog.php` | `BlogController` | `index()` |
| `'blog:show'` | `controllers/blog.php` | `BlogController` | `show($slug)` |
| `'contact:index'` | `controllers/contact.php` | `ContactController` | `index()` |
| `'contact:store'` | `controllers/contact.php` | `ContactController` | `store()` |

**Konvensi penamaan:**
- File controller: `controllers/{nama}.php` (huruf kecil)
- Nama kelas: `{Nama}Controller` (PascalCase + akhiran "Controller")

---

## 🔄 Siklus Dispatch Route

Ketika sebuah request masuk, `route::dispatch()` melakukan langkah-langkah berikut:

1. **Ambil info request** — Membaca method HTTP dan URI dari `$_SERVER`
2. **Bersihkan URI** — Menghapus query string dan menormalisasi slash
3. **Cocokkan route** — Iterasi melalui route yang terdaftar untuk menemukan kecocokan
4. **Ekstrak parameter** — Jika route memiliki placeholder `{param}`, ekstrak nilai dari URI
5. **Muat controller** — Memuat file controller dari direktori `controllers/`
6. **Instansiasi & panggil** — Membuat instance controller baru dan memanggil method yang cocok
7. **Output response** — Jika method mengembalikan string, string tersebut di-echo ke browser
8. **Fallback 404** — Jika tidak ada route yang cocok, halaman error 404 ditampilkan

---

## ⚠️ Penanganan Error

Caramel menyediakan pesan error yang jelas untuk masalah routing yang umum:

| Error | Kode Status | Penyebab |
|-------|-------------|----------|
| Page Not Found | `404` | Tidak ada route yang cocok dengan URI request |
| Controller file not found | `500` | File controller tidak ada di `controllers/` |
| Controller class not found | `500` | File ada tapi nama kelas tidak sesuai konvensi |
| Method not found | `500` | Kelas controller tidak memiliki method yang ditentukan |

---

## 📋 Contoh File Route Lengkap

Berikut contoh lengkap file [`routers/web.php`](../../routers/web.php):

```php
<?php

// Halaman utama
route::get('/', ['homepage', 'web:index']);

// Halaman statis
route::get('/about', ['about', 'web:about']);
route::get('/services', ['services', 'web:services']);

// Kontak (GET = tampilkan form, POST = proses pengiriman)
route::get('/contact', ['contact', 'contact:index']);
route::post('/contact', ['contact.store', 'contact:store']);

// Blog
route::get('/blog', ['blog', 'blog:index']);
route::get('/blog/{slug}', ['blog.show', 'blog:show']);
```

---

## 📖 Dokumentasi Terkait

- [Pengenalan](introduction.md)
- [Controller](controllers.md)
- [View & Templating](views.md)
- [Struktur Direktori](directory-structure.md)
